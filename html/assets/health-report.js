/**
 * Public sky-health-check branded report.
 * Pure model helpers and the PDF builder live on window.SkyHealthReport so
 * node fixture tests can render the exact same report the browser opens.
 * UI hooks enhance the investigation page without changing the private site source.
 */
(function (global) {
  'use strict';

  var SEV_RANK = { critical: 0, high: 1, medium: 2, low: 3 };
  var SEV_ORDER = ['critical', 'high', 'medium', 'low'];
  var BRAND_KEY = 'skyHealthReportBrand';

  var CONCEPT_LABELS = {
    csp: 'Content Security Policy (CSP)',
    hsts: 'HTTPS Enforcement (HSTS)',
    x_frame_options: 'Clickjacking Protection (X-Frame-Options)',
    x_content_type_options: 'MIME-Type Protection (X-Content-Type-Options)',
    referrer_policy: 'Referrer Policy',
    permissions_policy: 'Browser Feature Restrictions (Permissions-Policy)',
    cookie_security: 'Cookie Security Flags',
    version_disclosure: 'Software Version Disclosure',
    https_redirect: 'HTTP to HTTPS Redirect',
    ssl_certificate: 'TLS Certificate Validity',
    ssl_certificate_expiry: 'TLS Certificate Expiry',
    www_consistency: 'www Subdomain HTTPS Consistency',
    tls_protocol: 'TLS Protocol and Cipher Strength',
    dns_a_record: 'DNS Address Record (A)',
    dnssec: 'DNSSEC Signing',
    caa: 'Certificate Authority Authorization (CAA)',
    domain_expiry: 'Domain Registration Renewal',
    domain_transfer_lock: 'Domain Transfer Lock',
    mx_records: 'Email Delivery (MX Records)',
    dangling_mail_host: 'Unresolvable Mail Host (MX)',
    spf: 'Email Sender Policy (SPF)',
    spf_hygiene: 'SPF Syntax and Lookup Limit',
    dkim: 'Email Signing (DKIM)',
    dmarc: 'Email Impersonation Policy (DMARC)',
    dmarc_reporting: 'DMARC Aggregate Reporting',
    robots_txt: 'Crawler Rules (robots.txt)',
    page_speed: 'Server Response Time',
    subdomain_exposure: 'Public Subdomain Footprint',
    dangling_dns: 'Dangling DNS Record (Subdomain Takeover Risk)',
    open_ports: 'Website Reachability (Ports 80 and 443)',
    dns_propagation: 'DNS Consistency Across Public Resolvers',
    network_path: 'Network Path Quality'
  };

  var ORPHAN_TITLES = {
    security_grade_low: 'Low HTTP Security Header Grade'
  };

  var MODULES = {
    whois: { label: 'Domain registration', area: 'Domain', covers: 'Registrar record, expiry date and transfer lock (RDAP / WHOIS).' },
    dns: { label: 'DNS records', area: 'DNS', covers: 'A, AAAA, MX, NS, TXT and CAA records, plus DNSSEC.' },
    ssl: { label: 'TLS certificate', area: 'Encryption', covers: 'Certificate validity, chain, hostname match, expiry, protocol and cipher.' },
    security_headers: { label: 'HTTP security headers', area: 'Web', covers: 'Browser security headers, HTTP to HTTPS redirect, cookies and version disclosure.' },
    robots: { label: 'robots.txt', area: 'Web', covers: 'Crawler rules and sitemap references.' },
    mx: { label: 'Email security', area: 'Email', covers: 'MX, SPF, DKIM (common selectors only) and DMARC.' },
    speed: { label: 'Response time', area: 'Web', covers: 'Time to first byte and page size, measured from the checker.' },
    subdomains: { label: 'Subdomains', area: 'DNS', covers: 'Publicly listed subdomains and dangling CNAME records.' },
    reverse_ip: { label: 'Shared hosting', area: 'Hosting', covers: 'Other domains observed on the same IP address.' },
    geo: { label: 'Server location', area: 'Hosting', covers: 'IP geolocation and network owner.' },
    ping: { label: 'Latency', area: 'Network', covers: 'ICMP round-trip time from the checker.' },
    dns_propagation: { label: 'DNS consistency', area: 'DNS', covers: 'A record answers from six public resolvers.' },
    traceroute: { label: 'Network path', area: 'Network', covers: 'Route from the checker to the server.' },
    ports: { label: 'Website reachability', area: 'Network', covers: 'Whether ports 80 and 443 accept connections.' }
  };

  var PATTERN_IMPACT = {
    browser_hardening_incomplete: 'Browsers are not told to insist on HTTPS for return visits, will run any script that ends up injected into a page, and will let other sites frame your pages for clickjacking. Each header blocks a different attack, so missing all three removes several layers at once.',
    transport_security_critical: 'Visitors may see certificate warnings or connect over unencrypted HTTP, where traffic can be read or altered in transit and browsers mark the site as not secure.',
    email_authentication_incomplete: 'Receiving mail servers cannot reliably reject forged email that uses this domain, which makes phishing in your name easier and can hurt deliverability of real mail.',
    domain_hijack_exposure: 'Without a transfer lock or DNSSEC, someone who gains access to the registrar account, or who can spoof DNS answers, has fewer obstacles to redirecting the domain.'
  };

  // Summary findings that restate other findings; folded into the matching item as evidence.
  var SUPPORTING_FINDINGS = { security_grade_low: 'security_headers' };

  // Findings that are worth recording but too indirect to rank as priorities.
  var INFORMATIONAL_FINDINGS = { network_path_high_loss: true, dns_answers_vary: true };

  var HEADER_NAMES = {
    hsts: 'strict-transport-security',
    csp: 'content-security-policy',
    x_frame_options: 'x-frame-options',
    x_content_type_options: 'x-content-type-options',
    referrer_policy: 'referrer-policy',
    permissions_policy: 'permissions-policy'
  };

  var VERIFY = {
    https_redirect: { cmd: ["curl -sI http://{d}/ | grep -iE '^(HTTP|location)'"], expect: 'A 301 or 308 status with a Location header pointing to https://{d}/.' },
    ssl_certificate: { cmd: ['echo | openssl s_client -connect {d}:443 -servername {d} 2>/dev/null | openssl x509 -noout -subject -issuer -dates'], expect: 'The certificate covers {d}, is issued by a public CA, and notAfter is in the future.' },
    ssl_certificate_expiry: { cmd: ['echo | openssl s_client -connect {d}:443 -servername {d} 2>/dev/null | openssl x509 -noout -enddate'], expect: 'notAfter is more than 30 days away and automatic renewal is enabled.' },
    tls_protocol: { cmd: ["echo | openssl s_client -connect {d}:443 -servername {d} 2>/dev/null | grep -E 'Protocol|Cipher'"], expect: 'TLS 1.2 or 1.3 with a modern AEAD cipher such as AES-GCM or ChaCha20.' },
    www_consistency: { cmd: ['curl -sI https://www.{d}/'], expect: 'The request succeeds without a certificate error.' },
    dns_a_record: { cmd: ['dig +short A {d}'], expect: 'One or more IPv4 addresses belonging to your web host.' },
    dnssec: { cmd: ['dig +short DS {d}', 'dig +dnssec SOA {d} | grep RRSIG'], expect: 'A DS record is returned and the SOA answer includes RRSIG signatures.' },
    caa: { cmd: ['dig +short CAA {d}'], expect: 'Records such as 0 issue "letsencrypt.org" that name only the certificate authorities you use.' },
    domain_expiry: { cmd: ["whois {d} | grep -i expir"], expect: 'An expiry date more than 60 days away, with auto-renew enabled at the registrar.' },
    domain_transfer_lock: { cmd: ['whois {d} | grep -i status'], expect: 'clientTransferProhibited is listed.' },
    mx_records: { cmd: ['dig +short MX {d}'], expect: 'The MX hosts of your email provider.' },
    dangling_mail_host: { cmd: ['dig +short MX {d}', 'dig +short A <mx-host>'], expect: 'Every MX host resolves to an address.' },
    spf: { cmd: ['dig +short TXT {d} | grep spf1'], expect: 'Exactly one record that starts with v=spf1 and ends in -all or ~all.' },
    spf_hygiene: { cmd: ['dig +short TXT {d} | grep spf1'], expect: 'One SPF record, no more than 10 DNS-querying mechanisms, and no ptr.' },
    dkim: { cmd: ['dig +short TXT <selector>._domainkey.{d}'], expect: 'A v=DKIM1 record with a public key (p=...). Your email provider tells you the selector.' },
    dmarc: { cmd: ['dig +short TXT _dmarc.{d}'], expect: 'A record with p=quarantine or p=reject.' },
    dmarc_reporting: { cmd: ['dig +short TXT _dmarc.{d}'], expect: 'The record includes rua=mailto:... so aggregate reports reach you.' },
    robots_txt: { cmd: ["curl -s -o /dev/null -w '%{http_code}\\n' https://{d}/robots.txt"], expect: 'HTTP status 200.' },
    page_speed: { cmd: ["curl -s -o /dev/null -w 'TTFB %{time_starttransfer}s\\n' https://{d}/"], expect: 'Time to first byte under about 0.8 seconds, tested from more than one location.' },
    subdomain_exposure: { cmd: ['dig +short A <subdomain>.{d}'], expect: 'Only subdomains you actively use still resolve.' },
    dangling_dns: { cmd: ['dig +short CNAME <subdomain>.{d}'], expect: 'No CNAME points at a deprovisioned service.' },
    open_ports: { cmd: ['curl -sI https://{d}/', 'nc -vz {d} 443'], expect: 'HTTPS returns a response and port 443 accepts connections.' },
    dns_propagation: { cmd: ['dig @8.8.8.8 +short A {d}', 'dig @1.1.1.1 +short A {d}', 'dig @9.9.9.9 +short A {d}'], expect: 'Every resolver returns your current host addresses.' },
    network_path: { cmd: ['mtr -rwc 20 {d}'], expect: 'Close to 0% loss at the final hop. Loss only at middle hops is usually ICMP rate limiting.' },
    version_disclosure: { cmd: ["curl -sI https://{d}/ | grep -iE '^(server|x-powered-by)'"], expect: 'No version numbers, for example "nginx" rather than "nginx/1.24.0".' },
    cookie_security: { cmd: ['curl -sI https://{d}/ | grep -i set-cookie'], expect: 'Every cookie includes Secure, HttpOnly and a SameSite attribute.' }
  };

  var SEVERITY_DEFINITIONS = [
    ['critical', 'The site, certificate or domain is broken or about to break. Act immediately.'],
    ['high', 'Likely to cause visible problems or be abused soon. Act within days.'],
    ['medium', 'Weakens security or reliability. Plan a fix within the next few weeks.'],
    ['low', 'Hardening or hygiene improvement. Address when convenient.']
  ];

  var LIMITATIONS = [
    'Passive and external only: public DNS, the HTTPS response of the home page, the TLS certificate and registry data. No login, no authenticated pages and no attempt to exploit anything.',
    'Results reflect what the checker saw from its own network at the time of the check. A CDN or firewall can present different headers or addresses to other visitors.',
    'DKIM is checked against common selectors only, so a missing result may mean an unlisted selector rather than missing signing.',
    'A check that completed without findings is not a guarantee. It means nothing was observed that the rules flag.',
    'This is not a penetration test, vulnerability assessment, compliance audit or uptime guarantee.'
  ];

  var DISCLAIMER = 'Point-in-time passive website health check. Not a security certification, penetration test, or uptime guarantee.';

  /* ---------- small helpers ---------- */

  function escapeHtml(s) {
    return String(s == null ? '' : s)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#39;');
  }

  function severityRank(sev) {
    return Object.prototype.hasOwnProperty.call(SEV_RANK, sev) ? SEV_RANK[sev] : 4;
  }

  function worseSeverity(a, b) {
    return severityRank(a) <= severityRank(b) ? a : b;
  }

  function severityLabel(sev) {
    return { critical: 'Critical', high: 'High', medium: 'Medium', low: 'Low' }[sev] || 'Info';
  }

  function humanizeId(id) {
    var s = String(id || '').replace(/_/g, ' ');
    return s.charAt(0).toUpperCase() + s.slice(1);
  }

  function withDomain(s, domain) {
    return String(s || '').replace(/\{d\}/g, domain || 'example.com');
  }

  function plural(n, one, many) {
    return n + ' ' + (n === 1 ? one : (many || one + 's'));
  }

  function joinList(parts) {
    if (parts.length <= 1) return parts.join('');
    return parts.slice(0, -1).join(', ') + ' and ' + parts[parts.length - 1];
  }

  function formatUtc(iso) {
    if (!iso) return '';
    var d = new Date(iso);
    if (isNaN(d.getTime())) return String(iso);
    return d.toISOString().replace('T', ' ').replace(/\.\d{3}Z$/, ' UTC').replace(/:\d\d UTC$/, ' UTC');
  }

  var MONTHS = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];

  function formatLongDate(iso) {
    var d = iso ? new Date(iso) : null;
    if (!d || isNaN(d.getTime())) return '';
    return d.getUTCDate() + ' ' + MONTHS[d.getUTCMonth()] + ' ' + d.getUTCFullYear();
  }

  function formatTimeUtc(iso) {
    var d = iso ? new Date(iso) : null;
    if (!d || isNaN(d.getTime())) return '';
    var pad = function (n) { return (n < 10 ? '0' : '') + n; };
    return pad(d.getUTCHours()) + ':' + pad(d.getUTCMinutes()) + ' UTC';
  }

  function formatDuration(ms) {
    var n = Number(ms) || 0;
    if (n < 1000) return n + ' ms';
    return (n / 1000).toFixed(n >= 10000 ? 0 : 1) + ' s';
  }

  /* ---------- issue model ---------- */

  function findingsById(report) {
    var map = {};
    (report.findings || []).forEach(function (f) {
      if (f && f.id) map[f.id] = f;
    });
    return map;
  }

  function explainedFindingIds(report) {
    var ids = {};
    var intel = report.intelligence || {};
    (intel.grouped_issues || []).forEach(function (g) {
      (g.member_findings || []).forEach(function (id) { ids[id] = true; });
    });
    (intel.individual_findings || []).forEach(function (ind) {
      if (ind.finding_id) ids[ind.finding_id] = true;
    });
    return ids;
  }

  function orphanFindings(report) {
    var explained = explainedFindingIds(report);
    return (report.findings || []).filter(function (f) {
      return f && f.id && !explained[f.id];
    });
  }

  function confidenceOf(item) {
    if (!item) return 'confirmed';
    if (item.type === 'group') {
      var members = item.data && item.data.member_concepts ? item.data.member_concepts : [];
      var partial = members.some(function (m) { return m && m.confidence === 'partial'; });
      return partial ? 'partial' : 'confirmed';
    }
    return (item.data && item.data.confidence) || 'confirmed';
  }

  function buildIssueLists(report) {
    var intel = report.intelligence || {};
    var byId = findingsById(report);
    var items = [];

    function moduleOf(id) {
      return (byId[id] && byId[id].module) || '';
    }

    (intel.grouped_issues || []).forEach(function (group) {
      var ids = (group.member_findings || []).slice();
      items.push({
        type: 'group',
        severity: group.severity || 'medium',
        data: group,
        findingIds: ids,
        module: moduleOf(ids[0]),
        supporting: []
      });
    });
    (intel.individual_findings || []).forEach(function (ind) {
      var raw = byId[ind.finding_id] || {};
      items.push({
        type: 'individual',
        severity: raw.severity || 'low',
        data: ind,
        findingIds: ind.finding_id ? [ind.finding_id] : [],
        module: raw.module || '',
        supporting: []
      });
    });

    orphanFindings(report).forEach(function (f) {
      var targetModule = SUPPORTING_FINDINGS[f.id];
      var target = null;
      if (targetModule) {
        items.forEach(function (it) {
          if (it.module !== targetModule) return;
          if (!target || severityRank(it.severity) < severityRank(target.severity)) target = it;
        });
      }
      if (target) {
        target.supporting.push(f);
        target.findingIds.push(f.id);
        target.severity = worseSeverity(target.severity, f.severity || 'low');
        return;
      }
      items.push({
        type: 'orphan',
        severity: f.severity || 'low',
        data: {
          finding_id: f.id,
          concept_id: null,
          what_happened: f.message || f.id,
          what_to_do: f.recommendation || '',
          why_it_matters: '',
          confidence: 'confirmed',
          action_steps: []
        },
        findingIds: [f.id],
        module: f.module || '',
        supporting: []
      });
    });

    items.forEach(function (it) {
      it.informational = it.findingIds.length > 0 && it.findingIds.every(function (id) {
        return INFORMATIONAL_FINDINGS[id];
      });
      it.evidence = it.findingIds.map(function (id) { return byId[id]; }).filter(Boolean);
    });

    items.sort(function (a, b) {
      if (a.informational !== b.informational) return a.informational ? 1 : -1;
      return severityRank(a.severity) - severityRank(b.severity);
    });
    items.forEach(function (it, i) {
      it.ref = 'F-' + (i < 9 ? '0' : '') + (i + 1);
    });

    return {
      all: items,
      priority: items.filter(function (i) { return severityRank(i.severity) <= 1 && !i.informational; }),
      other: items.filter(function (i) { return severityRank(i.severity) > 1 || i.informational; })
    };
  }

  function conceptIdsOf(item) {
    if (item.type === 'group') {
      return ((item.data && item.data.member_concepts) || []).map(function (m) { return m.concept_id; }).filter(Boolean);
    }
    return item.data && item.data.concept_id ? [item.data.concept_id] : [];
  }

  function titleFor(item) {
    if (!item) return 'Issue';
    var d = item.data || {};
    if (item.type === 'group') return d.group_as || d.name || 'Combined issue';
    if (item.type === 'orphan') return ORPHAN_TITLES[d.finding_id] || d.what_happened || 'Finding';
    if (d.concept_id && CONCEPT_LABELS[d.concept_id]) return CONCEPT_LABELS[d.concept_id];
    if (d.name) return d.name;
    if (d.concept_id) return humanizeId(d.concept_id);
    return d.what_happened || 'Finding';
  }

  function areaFor(item) {
    var m = MODULES[item && item.module];
    return m ? m.label : '';
  }

  function observationFor(item) {
    var d = (item && item.data) || {};
    return d.what_happened || '';
  }

  function evidenceFor(item) {
    var obs = observationFor(item);
    return (item.evidence || []).map(function (f) { return f.message || ''; }).filter(function (m) {
      return m && m !== obs;
    });
  }

  // Probe output, not the generated explanation. A grouped issue keeps the
  // individual check messages and drops the summary sentence.
  function returnedLines(item) {
    var ev = evidenceFor(item);
    if (ev.length) return ev;
    var obs = observationFor(item);
    return obs ? [obs] : [];
  }

  function firstChange(item) {
    var blocks = remediationFor(item);
    var i;
    for (i = 0; i < blocks.length; i++) {
      if (blocks[i].steps && blocks[i].steps.length) return blocks[i].steps[0];
      if (blocks[i].text) return blocks[i].text;
    }
    return '';
  }

  function impactFor(item) {
    var d = item.data || {};
    if (item.type === 'group') return PATTERN_IMPACT[d.pattern_id] || '';
    var text = d.why_it_matters || '';
    if (d.who_is_affected) text += (text ? ' ' : '') + 'This affects ' + String(d.who_is_affected).replace(/\.$/, '') + '.';
    return text;
  }

  var ACRONYMS = /\b(ssl|tls|xss|csrf|dns|dnssec|http|https|mime|csp|hsts|url|urls|ip|mx|spf|dkim|dmarc|ca|cdn|api)\b/gi;

  // SIE threat lists arrive as lowercase ids ("ssl stripping, sensitive url disclosure").
  function riskFor(item) {
    var d = item.data || {};
    var text = item.type === 'group' ? '' : (d.if_ignored || '');
    var m = /^(.*?exposed to:\s*)([^.]+?)(\.?)$/i.exec(text);
    if (!m) return text;
    var list = m[2].split(/,\s*/).map(function (t) {
      return t.replace(ACRONYMS, function (w) { return w.toUpperCase() === 'URLS' ? 'URLs' : w.toUpperCase(); });
    });
    list[0] = list[0].charAt(0).toUpperCase() + list[0].slice(1);
    return m[1] + joinList(list) + '.';
  }

  function urgencyFor(item) {
    var d = item.data || {};
    return item.type === 'group' ? '' : (d.should_i_worry || '');
  }

  function nextStepFor(item) {
    var d = item.data || {};
    if (item.type === 'group' && d.member_concepts && d.member_concepts.length) {
      return d.member_concepts[0].what_to_do || d.what_to_do || '';
    }
    return d.what_to_do || '';
  }

  function effortFor(item) {
    var d = item.data || {};
    var levels = [];
    if (item.type === 'group') {
      (d.member_concepts || []).forEach(function (m) { if (m.difficulty) levels.push(m.difficulty); });
    } else if (d.difficulty) {
      levels.push(d.difficulty);
    }
    if (!levels.length) return '';
    var rank = { quick: 0, moderate: 1, involved: 2, complex: 2 };
    var worst = levels.reduce(function (a, b) { return (rank[b] || 0) > (rank[a] || 0) ? b : a; });
    return humanizeId(worst);
  }

  // Remediation as [{heading, text, steps}] so groups keep each member's steps.
  function remediationFor(item) {
    var d = item.data || {};
    if (item.type === 'group') {
      return (d.member_concepts || []).map(function (m) {
        return {
          heading: CONCEPT_LABELS[m.concept_id] || m.name || humanizeId(m.concept_id),
          text: m.what_to_do || '',
          steps: m.action_steps || []
        };
      });
    }
    if (!d.what_to_do && !(d.action_steps || []).length) return [];
    return [{ heading: '', text: d.what_to_do || '', steps: d.action_steps || [] }];
  }

  function exampleFor(item) {
    var d = item.data || {};
    if (item.type === 'group') {
      return (d.member_concepts || []).map(function (m) { return m.example_fix; }).filter(Boolean);
    }
    return d.example_fix ? [d.example_fix] : [];
  }

  function referencesFor(item) {
    var d = item.data || {};
    return (d.references || []).filter(function (r) { return typeof r === 'string' && /^https?:\/\//.test(r); });
  }

  function verifyFor(item, domain) {
    var concepts = conceptIdsOf(item);
    var headers = [];
    var commands = [];
    var expects = [];
    concepts.forEach(function (c) {
      if (HEADER_NAMES[c]) {
        headers.push(HEADER_NAMES[c]);
        return;
      }
      var v = VERIFY[c];
      if (!v) return;
      v.cmd.forEach(function (cmd) {
        var full = withDomain(cmd, domain);
        if (commands.indexOf(full) === -1) commands.push(full);
      });
      expects.push(withDomain(v.expect, domain));
    });
    if (headers.length) {
      commands.unshift('curl -sI https://' + (domain || 'example.com') + "/ | grep -iE '" + headers.join('|') + "'");
      expects.unshift(headers.length > 1
        ? 'Each of these headers appears in the response with the value from the example configuration.'
        : 'The header appears in the response with the value from the example configuration.');
    }
    if (!expects.length) expects.push('Re-run this check after the change and confirm the finding no longer appears.');
    return { commands: commands, expect: expects.join(' ') };
  }

  function buildFocusFirst(report, lists) {
    var confirmed = [];
    var needsVerify = [];
    var source = (lists && lists.all) ? lists.all : buildIssueLists(report).all;
    source.forEach(function (item) {
      var conf = confidenceOf(item);
      if (conf === 'partial' || conf === 'not_evaluated') needsVerify.push(item);
      else if (!item.informational && severityRank(item.severity) <= 2) confirmed.push(item);
    });
    var seen = {};
    var focus = [];
    confirmed.forEach(function (item) {
      if (focus.length >= 3) return;
      var key = titleFor(item) + '|' + observationFor(item);
      if (seen[key]) return;
      seen[key] = true;
      focus.push(item);
    });
    return { focus: focus, needsVerify: needsVerify };
  }

  function coverageSummary(report) {
    var meta = report.meta || {};
    var mods = report.modules || {};
    var requested = meta.modules_requested || Object.keys(mods);
    var completed = 0;
    var failed = 0;
    var skipped = 0;
    var okIds = [];
    var failIds = [];
    var skipIds = [];
    requested.forEach(function (id) {
      var st = (mods[id] && mods[id].status) || 'skipped';
      if (st === 'ok') { completed++; okIds.push(id); }
      else if (st === 'error') { failed++; failIds.push(id); }
      else { skipped++; skipIds.push(id); }
    });
    if (!requested.length) {
      completed = meta.modules_completed || 0;
      failed = meta.modules_failed || 0;
      skipped = meta.modules_skipped || 0;
    }
    return {
      requested: requested.length || (completed + failed + skipped),
      requestedIds: requested.slice(),
      completed: completed,
      failed: failed,
      skipped: skipped,
      okIds: okIds,
      failIds: failIds,
      skipIds: skipIds
    };
  }

  /* ---------- posture overview ---------- */

  function buildPosture(report) {
    var mods = report.modules || {};
    var requested = (report.meta && report.meta.modules_requested) || Object.keys(mods);
    var byId = findingsById(report);
    var rows = [];
    var reportedMissing = {};

    function worst(ids) {
      var sev = null;
      var info = true;
      ids.forEach(function (id) {
        if (!byId[id]) return;
        if (!INFORMATIONAL_FINDINGS[id]) info = false;
        sev = sev ? worseSeverity(sev, byId[id].severity) : byId[id].severity;
      });
      return sev ? { severity: sev, informational: info } : null;
    }

    // resultFn returns '' to skip the row, or [text, ok]. ok=false with no
    // matching finding is shown as "Review" so a negative result never reads as Pass.
    function add(moduleId, area, check, ids, resultFn) {
      if (requested.indexOf(moduleId) === -1 && !mods[moduleId]) return;
      var m = mods[moduleId];
      if (!m || m.status !== 'ok') {
        if (reportedMissing[moduleId]) return;
        reportedMissing[moduleId] = true;
        rows.push({
          area: area,
          check: (MODULES[moduleId] && MODULES[moduleId].label) || check,
          status: 'not_checked',
          severity: null,
          result: 'Check did not complete, so this area was not evaluated.'
        });
        return;
      }
      var out = '';
      try { out = resultFn(m.data || {}) || ''; } catch (e) { out = ''; }
      if (!out) return;
      var text = typeof out === 'string' ? out : out[0];
      var ok = typeof out === 'string' ? true : out[1] !== false;
      var w = worst(ids);
      var status = w ? (w.informational ? 'info' : 'attention') : (ok ? 'pass' : 'review');
      rows.push({
        area: area,
        check: check,
        status: status,
        severity: w && !w.informational ? w.severity : null,
        result: text
      });
    }

    function has(obj, key) {
      return obj && Object.prototype.hasOwnProperty.call(obj, key);
    }

    add('ssl', 'Encryption', 'TLS certificate', ['ssl_invalid', 'ssl_expiring_soon'], function (s) {
      if (!has(s, 'valid')) return '';
      if (!s.valid) return ['Not valid' + (s.invalid_reason ? ': ' + s.invalid_reason : '') + '.', false];
      var parts = ['Valid'];
      if (s.issuer) parts.push('issued by ' + s.issuer);
      if (s.valid_to) parts.push('expires ' + String(s.valid_to).slice(0, 10) + (s.days_remaining != null ? ' (' + s.days_remaining + ' days)' : ''));
      return [parts.join(', ') + '.', true];
    });
    add('ssl', 'Encryption', 'Protocol and cipher', ['tls_weak_crypto'], function (s) {
      if (!s.protocol) return '';
      var weak = !!(s.weak_protocol || s.weak_signature);
      return [s.protocol + (s.cipher ? ' with ' + s.cipher : '') + (weak ? '. Weak settings detected.' : '.'), !weak];
    });
    add('ssl', 'Encryption', 'www subdomain', ['www_ssl_invalid'], function (s) {
      var w = s.www;
      if (!w || !w.host) return '';
      if (!w.resolves) return [w.host + ' does not resolve.', true];
      return w.valid ? [w.host + ' serves a valid certificate.', true] : [w.host + ' certificate problem' + (w.reason ? ': ' + w.reason : '') + '.', false];
    });

    add('security_headers', 'Web', 'HTTP to HTTPS redirect', ['https_not_redirected'], function (h) {
      if (h.https_redirect === 'https') return ['Plain HTTP requests redirect to HTTPS.', true];
      if (h.https_redirect === 'closed') return ['Port 80 did not answer, so only HTTPS is offered.', true];
      if (h.https_redirect === 'stays') return ['Plain HTTP requests are served over HTTP without a redirect.', false];
      return '';
    });
    add('security_headers', 'Web', 'Security headers', ['security_grade_low', 'hsts_missing', 'csp_missing', 'x_frame_options_missing', 'x_content_type_options_missing', 'referrer_policy_missing', 'permissions_policy_missing'], function (h) {
      if (!h.grade) return '';
      var missing = (h.headers || []).filter(function (x) { return x.status === 'fail'; }).length;
      return ['Grade ' + h.grade + ': ' + h.score + ' of ' + h.total + ' recommended headers set' + (missing ? ', ' + missing + ' missing.' : '.'), /^[AB]/.test(h.grade)];
    });
    add('security_headers', 'Web', 'Version disclosure', ['version_disclosed'], function (h) {
      if (!has(h, 'version_disclosure')) return '';
      var v = h.version_disclosure || [];
      if (!v.length) return ['No software version numbers in response headers.', true];
      return ['Response headers reveal ' + v.map(function (x) { return x.value || x.name || x; }).join(', ') + '.', false];
    });
    add('security_headers', 'Web', 'Cookie flags', ['cookie_flags_missing'], function (h) {
      if (!has(h, 'cookies')) return '';
      var c = h.cookies || {};
      if (!c.count) return ['The home page sets no cookies.', true];
      var gaps = [];
      if (c.missing_secure) gaps.push(c.missing_secure + ' without Secure');
      if (c.missing_httponly) gaps.push(c.missing_httponly + ' without HttpOnly');
      if (c.missing_samesite) gaps.push(c.missing_samesite + ' without SameSite');
      return [plural(c.count, 'cookie') + ' set' + (gaps.length ? ': ' + gaps.join(', ') + '.' : ', all with Secure, HttpOnly and SameSite.'), !gaps.length];
    });
    add('speed', 'Web', 'Response time', ['speed_slow'], function (s) {
      if (!s.ttfb && !s.total) return '';
      return 'Time to first byte ' + (s.ttfb || s.total) + (s.size ? ', page size ' + s.size : '') + (s.rating ? ' (' + s.rating + ')' : '') + ', measured from the checker.';
    });
    add('robots', 'Web', 'robots.txt', ['robots_missing'], function (r) {
      if (!has(r, 'found')) return '';
      if (!r.found) return ['No robots.txt at /robots.txt.', false];
      var n = (r.sitemaps || []).length;
      return ['Present' + (n ? ', lists ' + plural(n, 'sitemap') : ', no sitemap listed') + '.', true];
    });

    add('whois', 'Domain', 'Registration expiry', ['domain_expired', 'domain_expiring_soon'], function (w) {
      if (!w.expiry_date) return has(w, 'expiry_date') ? ['Expiry date not published by the registry.', true] : '';
      return 'Expires ' + w.expiry_date + (w.days_remaining != null ? ' (' + w.days_remaining + ' days)' : '') + '.';
    });
    add('whois', 'Domain', 'Transfer lock', ['domain_unlocked'], function (w) {
      if (!has(w, 'transfer_lock')) return '';
      var t = w.transfer_lock || {};
      if (!t.known) return ['Lock status not published by the registry.', true];
      return t.locked ? ['Transfer lock is on.', true] : ['Transfer lock is off.', false];
    });

    add('dns', 'DNS', 'Address records', ['dns_no_a_record'], function (d) {
      if (!has(d, 'records')) return '';
      var a = (d.records && d.records.A) || [];
      var aaaa = (d.records && d.records.AAAA) || [];
      if (!a.length) return ['No A record found.', false];
      return plural(a.length, 'IPv4 address', 'IPv4 addresses') + (aaaa.length ? ' and ' + plural(aaaa.length, 'IPv6 address', 'IPv6 addresses') : ', no IPv6') + '.';
    });
    add('dns', 'DNS', 'DNSSEC', ['dnssec_incomplete', 'dnssec_off'], function (d) {
      if (!has(d, 'dnssec')) return '';
      if (d.dnssec === 'on') return ['Signed and validated.', true];
      if (d.dnssec === 'partial' || d.dnssec === 'incomplete') return ['Partially configured.', false];
      return ['Not enabled.', false];
    });
    add('dns', 'DNS', 'CAA records', ['caa_missing'], function (d) {
      if (!has(d, 'caa')) return '';
      var caa = d.caa || [];
      return caa.length
        ? [plural(caa.length, 'CAA record') + ' restrict which CAs may issue certificates.', true]
        : ['No CAA record, so any CA may issue certificates.', false];
    });
    add('dns_propagation', 'DNS', 'Resolver consistency', ['dns_propagation_inconsistent', 'dns_answers_vary', 'dns_propagation_incomplete'], function (p) {
      var results = p.results || [];
      if (!results.length) return '';
      var answered = results.filter(function (r) { return !r.error; });
      var failed = results.length - answered.length;
      var sets = {};
      var empty = 0;
      answered.forEach(function (r) {
        var recs = (r.records || []).slice().sort().join(',');
        if (recs) sets[recs] = true;
        else empty++;
      });
      var n = Object.keys(sets).length;
      var text = answered.length + ' of ' + results.length + ' public resolvers answered';
      if (answered.length) text += empty ? ', ' + empty + ' with no address' : (n <= 1 ? ' with the same addresses' : ' with ' + n + ' different address sets');
      text += '.';
      if (failed) text += ' ' + plural(failed, 'resolver') + ' could not be queried from the checker.';
      return [text, !empty];
    });
    add('subdomains', 'DNS', 'Subdomains', ['dangling_cname', 'subdomains_exposed'], function (s) {
      if (!has(s, 'public_names_total') && !has(s, 'total')) return '';
      var total = s.public_names_total != null ? s.public_names_total : (s.total || 0);
      var dangling = (s.dangling || []).length;
      return [plural(total, 'public subdomain') + ' found' + (dangling ? ', ' + dangling + ' dangling.' : ', none dangling.'), !dangling];
    });

    add('mx', 'Email', 'Mail servers (MX)', ['mx_missing', 'mx_host_dangling'], function (m) {
      if (!has(m, 'mx')) return '';
      var x = m.mx || {};
      if (x.null_mx) return ['Null MX published: the domain does not accept email.', true];
      var recs = x.records || [];
      if (!recs.length) return ['No MX record.', false];
      return plural(recs.length, 'MX record') + ': ' + recs.map(function (r) { return r.target; }).filter(Boolean).slice(0, 3).join(', ') + '.';
    });
    add('mx', 'Email', 'SPF', ['spf_missing', 'spf_multiple', 'spf_lookup_limit', 'spf_deprecated_ptr', 'spf_permissive'], function (m) {
      if (!has(m, 'spf')) return '';
      var s = m.spf || {};
      if (!s.record) return ['No SPF record.', false];
      return s.record + (s.dns_lookups != null ? ' (' + s.dns_lookups + ' DNS lookups)' : '');
    });
    add('mx', 'Email', 'DKIM', ['dkim_missing'], function (m) {
      if (!has(m, 'dkim')) return '';
      var k = m.dkim || {};
      return k.found ? ['Record found at selector "' + (k.selector || 'unknown') + '".', true] : ['Not found at common selectors.', false];
    });
    add('mx', 'Email', 'DMARC', ['dmarc_missing', 'dmarc_not_enforced', 'dmarc_no_rua'], function (m) {
      if (!has(m, 'dmarc')) return '';
      var d = m.dmarc || {};
      if (!d.found) return ['No DMARC record.', false];
      return ['Policy p=' + (d.policy || 'none') + (d.rua ? ', reports sent to ' + d.rua : ', no aggregate report address') + '.', d.policy === 'reject' || d.policy === 'quarantine'];
    });

    add('ports', 'Network', 'Ports 80 and 443', ['website_unreachable', 'https_unreachable'], function (p) {
      if (!has(p, 'open_ports')) return '';
      var open = (p.open_ports || []).map(function (x) { return x.port; });
      var has80 = open.indexOf(80) !== -1;
      var has443 = open.indexOf(443) !== -1;
      if (has80 && has443) return ['Both ports accept connections.', true];
      if (has443) return ['Port 443 accepts connections, port 80 does not.', true];
      if (has80) return ['Port 80 accepts connections, port 443 does not.', false];
      return ['Neither port accepted a connection.', false];
    });

    return rows;
  }

  /* ---------- snapshot ---------- */

  function headlineFor(items, coverage) {
    var top = null;
    items.forEach(function (i) {
      if (i.informational) return;
      top = top ? worseSeverity(top, i.severity) : i.severity;
    });
    var gaps = coverage.failed + coverage.skipped;
    if (!top) {
      return {
        severity: null,
        text: gaps ? 'No issues found in completed checks' : 'No issues found',
        detail: gaps ? 'Some checks did not complete, so coverage is partial.' : 'Every requested check completed without a flagged issue.'
      };
    }
    return {
      severity: top,
      text: {
        critical: 'Critical issues found',
        high: 'High-priority issues found',
        medium: 'Improvements recommended',
        low: 'Minor improvements only'
      }[top],
      detail: ''
    };
  }

  function buildSnapshot(report, brand) {
    var lists = buildIssueLists(report);
    var focusPack = buildFocusFirst(report, lists);
    var cov = coverageSummary(report);
    var meta = report.meta || {};
    var input = report.input || {};
    var profile = input.profile === 'full' ? 'full' : 'standard';
    var counts = { critical: 0, high: 0, medium: 0, low: 0, informational: 0 };
    lists.all.forEach(function (i) {
      if (i.informational) counts.informational++;
      else if (Object.prototype.hasOwnProperty.call(counts, i.severity)) counts[i.severity]++;
    });
    return {
      domain: input.domain || '',
      profile: profile,
      profileLabel: profile === 'full' ? 'Full check' : 'Quick check',
      investigationId: report.investigation_id || '',
      startedAt: meta.started_at || null,
      finishedAt: meta.finished_at || null,
      durationMs: meta.duration_ms || 0,
      overallStatus: report.overall_status || 'ok',
      executiveSummary: (report.intelligence && report.intelligence.executive_summary) || '',
      lists: lists,
      focus: focusPack.focus,
      needsVerify: focusPack.needsVerify,
      coverage: cov,
      counts: counts,
      headline: headlineFor(lists.all, cov),
      posture: buildPosture(report),
      brand: brand || { company: '', logoDataUrl: '' },
      findingsCount: (report.findings || []).length,
      disclaimer: DISCLAIMER
    };
  }

  function summaryParagraphs(snapshot) {
    var c = snapshot.coverage;
    var counts = snapshot.counts;
    var when = formatLongDate(snapshot.startedAt);
    var time = formatTimeUtc(snapshot.startedAt);
    var p1 = 'This report covers a ' + snapshot.profileLabel.toLowerCase() + ' of ' + snapshot.domain +
      (when ? ' run on ' + when + (time ? ' at ' + time : '') : '') + '. ' +
      c.completed + ' of ' + c.requested + ' checks completed';
    var gaps = [];
    if (c.failed) gaps.push(c.failed + ' failed');
    if (c.skipped) gaps.push(c.skipped + ' skipped');
    p1 += gaps.length ? ' (' + gaps.join(', ') + '), so coverage is partial.' : '.';

    var sevParts = [];
    SEV_ORDER.forEach(function (s) { if (counts[s]) sevParts.push(counts[s] + ' ' + s); });
    var issueTotal = SEV_ORDER.reduce(function (n, s) { return n + counts[s]; }, 0);
    var p2;
    if (!issueTotal) {
      p2 = 'No issues were flagged in the completed checks.';
    } else {
      p2 = 'The check identified ' + plural(issueTotal, 'issue') + ' that ' + (issueTotal === 1 ? 'needs' : 'need') + ' attention: ' + joinList(sevParts) + ' priority.';
    }
    if (counts.informational) {
      p2 += ' ' + (counts.informational === 1
        ? 'One further observation is informational and needs no action unless the site is misbehaving.'
        : counts.informational + ' further observations are informational and need no action unless the site is misbehaving.');
    }
    var p3 = '';
    if (snapshot.focus.length) {
      var first = snapshot.focus[0];
      p3 = 'Start with ' + titleFor(first) + ' (' + severityLabel(first.severity).toLowerCase() + '). ' + observationFor(first);
    }
    return [p1, p2, p3].filter(Boolean);
  }

  /* ---------- brand storage ---------- */

  function loadBrand() {
    try {
      var raw = localStorage.getItem(BRAND_KEY);
      if (!raw) return { company: '', logoDataUrl: '' };
      var parsed = JSON.parse(raw);
      return {
        company: String(parsed.company || '').slice(0, 120),
        logoDataUrl: String(parsed.logoDataUrl || '')
      };
    } catch (e) {
      return { company: '', logoDataUrl: '' };
    }
  }

  function saveBrand(brand) {
    try {
      localStorage.setItem(BRAND_KEY, JSON.stringify({
        company: brand.company || '',
        logoDataUrl: brand.logoDataUrl || ''
      }));
    } catch (e) { /* ignore quota */ }
  }

  function clearBrand() {
    try { localStorage.removeItem(BRAND_KEY); } catch (e) {}
  }

  /* ---------- on-screen HTML ---------- */

  function renderFocusHtml(snapshot) {
    var focus = snapshot.focus || [];
    var verify = snapshot.needsVerify || [];
    var head = '<section class="hr-focus">' +
      '<div class="hr-section-head">' +
        '<h2 class="hr-h2">Open findings</h2>' +
        '<p class="hr-lead">The highest confirmed items. The PDF has every check result, the change, and the command to recheck.</p>' +
      '</div>';

    if (!focus.length) {
      var emptyMsg = snapshot.findingsCount === 0
        ? 'No issues found in completed checks.'
        : 'No confirmed high or medium priority issues. Review the remaining findings in the PDF report.';
      head += '<p class="hr-empty">' + escapeHtml(emptyMsg) + '</p>';
    } else {
      head += '<ol class="hr-focus-list">';
      focus.forEach(function (item, idx) {
        var v = verifyFor(item, snapshot.domain);
        head += '<li class="hr-focus-item sev-' + escapeHtml(item.severity || 'low') + '">' +
          '<div class="hr-focus-num">' + (idx + 1) + '</div>' +
          '<div class="hr-focus-body">' +
            '<div class="hr-focus-title-row">' +
              '<span class="hr-sev" data-sev="' + escapeHtml(item.severity || 'low') + '">' +
                escapeHtml(severityLabel(item.severity)) + '</span>' +
              '<h3 class="hr-focus-title">' + escapeHtml(titleFor(item)) + '</h3>' +
            '</div>' +
            '<dl class="hr-focus-dl">' +
              '<div><dt>Found</dt><dd>' + escapeHtml(returnedLines(item).join(' ')) + '</dd></div>' +
              (firstChange(item) ? '<div><dt>Change</dt><dd>' + escapeHtml(firstChange(item)) + '</dd></div>' : '') +
              (v.commands.length ? '<div><dt>Confirm</dt><dd><code>' + escapeHtml(v.commands[0]) + '</code></dd></div>' : '') +
            '</dl>' +
          '</div>' +
        '</li>';
      });
      head += '</ol>';
    }

    if (verify.length) {
      head += '<div class="hr-verify">' +
        '<h3 class="hr-h3">Needs verification</h3>' +
        '<p class="hr-lead">Evidence for these items is incomplete. Confirm before treating them as proven.</p>' +
        '<ul class="hr-verify-list">';
      verify.forEach(function (item) {
        head += '<li><strong>' + escapeHtml(titleFor(item)) + ':</strong> ' +
          escapeHtml(observationFor(item) || 'Partial evidence') + '</li>';
      });
      head += '</ul></div>';
    }
    head += '</section>';
    return head;
  }

  function renderCoverageHtml(snapshot) {
    var c = snapshot.coverage;
    var missing = [];
    if (c.failed) missing.push(c.failed + ' failed');
    if (c.skipped) missing.push(c.skipped + ' skipped');
    var note = missing.length
      ? ('Coverage gap: ' + missing.join(', ') + '. Completed checks are not automatically passes.')
      : 'All requested checks completed. A completed check is not automatically a pass.';
    return '<section class="hr-coverage">' +
      '<div class="hr-section-head"><h2 class="hr-h2">What was checked</h2></div>' +
      '<dl class="hr-cov-stats">' +
        '<div><dt>Completed</dt><dd>' + c.completed + '</dd></div>' +
        '<div><dt>Failed</dt><dd>' + c.failed + '</dd></div>' +
        '<div><dt>Skipped</dt><dd>' + c.skipped + '</dd></div>' +
        '<div><dt>Duration</dt><dd>' + escapeHtml(formatDuration(snapshot.durationMs)) + '</dd></div>' +
      '</dl>' +
      '<p class="hr-cov-note">' + escapeHtml(note) + '</p>' +
      '<p class="hr-disclaimer">' + escapeHtml(snapshot.disclaimer) + '</p>' +
    '</section>';
  }

  /* ---------- Markdown ---------- */

  function buildMarkdown(snapshot) {
    var lines = [];
    var brand = snapshot.brand || {};
    lines.push('# Website Security & Health Report: ' + snapshot.domain);
    lines.push('');
    if (brand.company) lines.push('- **Prepared by:** ' + brand.company);
    lines.push('- **Profile:** ' + snapshot.profileLabel);
    if (snapshot.startedAt) lines.push('- **Checked at:** ' + formatUtc(snapshot.startedAt));
    if (snapshot.investigationId) lines.push('- **Report ID:** ' + snapshot.investigationId);
    lines.push('- **Result:** ' + snapshot.headline.text);
    lines.push('');

    if (snapshot.posture.length) {
      lines.push('## Check results');
      lines.push('');
      lines.push('| Area | Check | Result | Status |');
      lines.push('| --- | --- | --- | --- |');
      snapshot.posture.forEach(function (r) {
        lines.push('| ' + r.area + ' | ' + r.check + ' | ' + r.result.replace(/\|/g, '/') + ' | ' + postureStatusLabel(r) + ' |');
      });
      lines.push('');
    }

    lines.push('## Findings');
    lines.push('');
    if (!snapshot.lists.all.length) {
      lines.push('No issues found in completed checks.');
      lines.push('');
    } else {
      snapshot.lists.all.forEach(function (item) {
        var tag = item.informational ? 'NOTE' : severityLabel(item.severity).toUpperCase();
        if (confidenceOf(item) === 'partial') tag += ', PARTIAL';
        lines.push('### ' + item.ref + ' ' + titleFor(item) + ' [' + tag + ']');
        lines.push('');
        lines.push('Found:');
        returnedLines(item).forEach(function (e) { lines.push('- ' + e); });
        lines.push('');
        remediationFor(item).forEach(function (r) {
          if (r.heading) lines.push('**' + r.heading + '**');
          if (r.steps.length) r.steps.forEach(function (s, i) { lines.push((i + 1) + '. ' + s); });
          else if (r.text) lines.push(r.text);
          lines.push('');
        });
        var ex = exampleFor(item);
        if (ex.length) {
          lines.push('```');
          ex.forEach(function (e) { lines.push(e); });
          lines.push('```');
          lines.push('');
        }
        var v = verifyFor(item, snapshot.domain);
        lines.push('Confirm: ' + v.expect);
        if (v.commands.length) {
          lines.push('');
          lines.push('```');
          v.commands.forEach(function (cmd) { lines.push(cmd); });
          lines.push('```');
        }
        lines.push('');
      });
    }
    var c = snapshot.coverage;
    lines.push('## What was checked');
    lines.push('');
    lines.push('- **Completed:** ' + c.completed);
    lines.push('- **Failed:** ' + c.failed);
    lines.push('- **Skipped:** ' + c.skipped);
    lines.push('- **Duration:** ' + formatDuration(snapshot.durationMs));
    lines.push('');
    lines.push('_' + snapshot.disclaimer + '_');
    lines.push('');
    return lines.join('\n');
  }

  function postureStatusLabel(row) {
    if (row.status === 'pass') return 'Pass';
    if (row.status === 'info') return 'Info';
    if (row.status === 'not_checked') return 'Not checked';
    if (row.status === 'review') return 'Review';
    return severityLabel(row.severity);
  }

  /* ---------- PDF (vector, jsPDF) ---------- */

  // Light, modern layout set in Inter with a violet accent. The fonts are
  // optional: without them the same layout falls back to Helvetica.
  var PDF_FONTS = {
    normal: 'Inter-Regular.ttf',
    medium: 'Inter-Medium.ttf',
    semibold: 'Inter-SemiBold.ttf',
    bold: 'Inter-Bold.ttf',
    mono: 'JetBrainsMono-Regular.ttf'
  };

  var AREA_DESC = {
    Encryption: 'HTTPS certificate, protocol and cipher',
    Web: 'Security headers, redirects, cookies and speed',
    Domain: 'Registration expiry and transfer lock',
    DNS: 'Records, DNSSEC, CAA and resolver consistency',
    Email: 'Spoofing protection with SPF, DKIM and DMARC',
    Network: 'Reachability, latency and network path',
    Hosting: 'Server location and shared hosting'
  };

  var P = {
    accent: '#5B3DF5',
    accentMid: '#B9AEFF',
    accentSoft: '#ECE9FF',
    ringTrack: '#E4E0FA',
    ink: '#0B0B14',
    body: '#374151',
    muted: '#6B7280',
    faint: '#9CA3AF',
    line: '#E5E7EB',
    hair: '#EEF0F3',
    panel: '#F6F6FB',
    track: '#E9E9F1',
    white: '#FFFFFF',
    code: '#1F2937',
    critical: '#DC2626',
    high: '#EA580C',
    medium: '#CA8A04',
    low: '#64748B',
    pass: '#16A34A'
  };

  function hexRgb(h) {
    return [parseInt(h.slice(1, 3), 16), parseInt(h.slice(3, 5), 16), parseInt(h.slice(5, 7), 16)];
  }

  function pdfText(s) {
    return String(s == null ? '' : s)
      .replace(/[\u2014\u2013\u2012\u2212]/g, '-')
      .replace(/[\u2018\u2019\u201B]/g, "'")
      .replace(/[\u201C\u201D]/g, '"')
      .replace(/\u2026/g, '...')
      .replace(/\u2192/g, '->')
      .replace(/\u2265/g, '>=')
      .replace(/\u2264/g, '<=')
      .replace(/[\u2022\u25CF]/g, '-')
      .replace(/[\u00A0\u2009\u202F]/g, ' ')
      .replace(/[^\x09\x0A\x0D\x20-\xFF]/g, '');
  }

  // Posture rows grouped by area, with pass and issue counts per area.
  function areaRows(snapshot) {
    var map = {};
    var order = [];
    (snapshot.posture || []).forEach(function (row) {
      var a = map[row.area];
      if (!a) {
        a = map[row.area] = { area: row.area, rows: [], total: 0, pass: 0, issues: 0, notes: 0, skipped: 0, sev: {} };
        order.push(row.area);
      }
      a.rows.push(row);
      a.total++;
      if (row.status === 'pass') a.pass++;
      else if (row.status === 'attention' && row.severity) {
        a.issues++;
        a.sev[row.severity] = (a.sev[row.severity] || 0) + 1;
      } else if (row.status === 'not_checked') a.skipped++;
      else a.notes++;
    });
    return order.map(function (k) {
      var a = map[k];
      a.evaluated = a.total - a.skipped;
      a.worst = SEV_ORDER.filter(function (s) { return a.sev[s]; })[0] || null;
      return a;
    });
  }

  function rowTone(row) {
    if (row.status === 'pass') return { label: 'Pass', color: P.muted, dot: P.pass };
    if (row.status === 'attention') return { label: severityLabel(row.severity), color: P[row.severity] || P.low };
    if (row.status === 'not_checked') return { label: 'Not checked', color: P.faint };
    if (row.status === 'info') return { label: 'Note', color: P.accent };
    return { label: 'Review', color: P.low };
  }

  function areaTone(a) {
    if (a.worst) return { label: a.issues + (a.issues === 1 ? ' issue' : ' issues'), color: P[a.worst], sub: 'Highest: ' + severityLabel(a.worst) };
    if (!a.evaluated) return { label: 'Not checked', color: P.faint, sub: '' };
    if (a.notes) return { label: 'Note', color: P.low, sub: a.notes + (a.notes === 1 ? ' item to review' : ' items to review') };
    return { label: 'Clear', color: P.pass, sub: '' };
  }

  function itemTone(item) {
    if (item.informational) return { label: 'Note', color: P.accent };
    return { label: severityLabel(item.severity), color: P[item.severity] || P.low };
  }

  function registerFonts(doc, fonts) {
    var out = { inter: false, mono: false, has: {} };
    if (!fonts) return out;
    ['normal', 'medium', 'semibold', 'bold'].forEach(function (style) {
      if (!fonts[style]) return;
      try {
        doc.addFileToVFS(PDF_FONTS[style], fonts[style]);
        doc.addFont(PDF_FONTS[style], 'Inter', style);
        out.has[style] = true;
      } catch (e) { out.has[style] = false; }
    });
    out.inter = !!(out.has.normal && out.has.bold);
    if (fonts.mono) {
      try {
        doc.addFileToVFS(PDF_FONTS.mono, fonts.mono);
        doc.addFont(PDF_FONTS.mono, 'JetBrainsMono', 'normal');
        out.mono = true;
      } catch (e) { out.mono = false; }
    }
    return out;
  }

  function buildPdf(snapshot, JsPDF, opts) {
    opts = opts || {};
    var doc = new JsPDF({ unit: 'mm', format: 'a4', orientation: 'portrait', compress: true });
    var W = 210;
    var H = 297;
    var M = 20;
    var CW = W - 2 * M;
    var TOP = 30;
    var BOTTOM = H - 24;
    var brand = snapshot.brand || {};
    var company = (brand.company || '').trim();
    var domain = snapshot.domain || '';
    var cov = snapshot.coverage || {};
    var items = (snapshot.lists && snapshot.lists.all) || [];
    var areas = areaRows(snapshot);
    var fonts = registerFonts(doc, opts.fonts);
    var y = TOP;
    var section = '';
    var pageSection = {};
    var sectionPages = {};
    var sectionSlots = [];
    var findingPages = {};
    var indexSlots = [];
    var logo = null;

    if (brand.logoDataUrl) {
      try {
        var props = doc.getImageProperties(brand.logoDataUrl);
        if (props && props.width && props.height) logo = { data: brand.logoDataUrl, ratio: props.width / props.height, fmt: props.fileType || 'PNG' };
      } catch (e) { logo = null; }
    }

    doc.setProperties({
      title: 'Website Security & Health Report - ' + domain,
      subject: 'Passive external website health check',
      author: company || '',
      creator: 'sky-health-check'
    });
    doc.setLineHeightFactor(1.45);

    /* ----- drawing helpers ----- */

    function fillC(c) { var v = hexRgb(c); doc.setFillColor(v[0], v[1], v[2]); }
    function drawC(c) { var v = hexRgb(c); doc.setDrawColor(v[0], v[1], v[2]); }
    function inkC(c) { var v = hexRgb(c); doc.setTextColor(v[0], v[1], v[2]); }
    function font(style, size) {
      if (style === 'mono') doc.setFont(fonts.mono ? 'JetBrainsMono' : 'courier', 'normal');
      else if (fonts.inter) doc.setFont('Inter', fonts.has[style] ? style : (style === 'medium' ? 'normal' : 'bold'));
      else doc.setFont('helvetica', style === 'semibold' || style === 'bold' ? 'bold' : 'normal');
      doc.setFontSize(size);
    }
    function txt(s, x, yy, o) {
      doc.text(Array.isArray(s) ? s.map(pdfText) : pdfText(s), x, yy, o || {});
    }
    function tw(s) { return doc.getTextWidth(pdfText(s)); }
    function wrap(s, w) { return doc.splitTextToSize(pdfText(s), w); }
    function lh(size, f) { return size * 0.3528 * (f || 1.45); }
    function clip(s, w) {
      var t = pdfText(s);
      if (tw(t) <= w) return t;
      while (t.length > 4 && tw(t + '...') > w) t = t.slice(0, -1);
      return t.replace(/\s+$/, '') + '...';
    }
    function pill(x, yy, w, h, c) { fillC(c); doc.roundedRect(x, yy, w, h, h / 2, h / 2, 'F'); }
    function rule(yy, c, x1, x2) {
      drawC(c || P.line);
      doc.setLineWidth(0.25);
      doc.line(x1 == null ? M : x1, yy, x2 == null ? W - M : x2, yy);
    }
    function dot(x, yy, c, r) { fillC(c); doc.circle(x, yy, r || 1, 'F'); }
    function caps(s, x, yy) {
      font('semibold', 7);
      inkC(P.faint);
      txt(String(s).toUpperCase(), x, yy, { charSpace: 0.5 });
    }
    // charSpace is not included in jsPDF's right alignment, so measure it here.
    function capsRight(s, x, yy) {
      var t = String(s).toUpperCase();
      font('semibold', 7);
      caps(t, x - tw(t) - 0.5 * (t.length - 1), yy);
    }
    // A label with a coloured dot, right-aligned at x.
    function toneRight(tone, x, yy, size) {
      font('semibold', size || 9);
      inkC(tone.color);
      txt(tone.label, x, yy, { align: 'right' });
      dot(x - tw(tone.label) - 2.8, yy - 1.1, tone.dot || tone.color);
    }
    function arcPts(cx, cy, r, a0, a1) {
      var n = Math.max(2, Math.ceil(Math.abs(a1 - a0) / 3));
      var pts = [];
      for (var i = 0; i <= n; i++) {
        var a = ((a0 + ((a1 - a0) * i) / n) * Math.PI) / 180;
        pts.push([cx + r * Math.cos(a), cy + r * Math.sin(a)]);
      }
      return pts;
    }
    // jsPDF has no arc primitive, so a ring segment is a filled polygon.
    function ring(cx, cy, r, th, a0, a1, c, roundCaps) {
      if (a1 - a0 <= 0.01) return;
      fillC(c);
      var pts = arcPts(cx, cy, r + th / 2, a0, a1).concat(arcPts(cx, cy, r - th / 2, a0, a1).reverse());
      var d = [];
      for (var i = 1; i < pts.length; i++) d.push([pts[i][0] - pts[i - 1][0], pts[i][1] - pts[i - 1][1]]);
      doc.lines(d, pts[0][0], pts[0][1], [1, 1], 'F', true);
      if (roundCaps) {
        [a0, a1].forEach(function (a) {
          var t = (a * Math.PI) / 180;
          doc.circle(cx + r * Math.cos(t), cy + r * Math.sin(t), th / 2, 'F');
        });
      }
    }
    function drawLogo(x, yy, maxW, maxH) {
      if (!logo) return false;
      var h = maxH;
      var w = h * logo.ratio;
      if (w > maxW) { w = maxW; h = w / logo.ratio; }
      try {
        doc.addImage(logo.data, logo.fmt, x, yy + (maxH - h) / 2, w, h, undefined, 'FAST');
        return true;
      } catch (e) { return false; }
    }

    /* ----- pages ----- */

    function pageNo() {
      var info = doc.internal.getCurrentPageInfo && doc.internal.getCurrentPageInfo();
      return info ? info.pageNumber : doc.getNumberOfPages();
    }
    function startSection(name) {
      doc.addPage();
      section = name;
      pageSection[pageNo()] = name;
      if (!sectionPages[name]) sectionPages[name] = pageNo();
      y = TOP;
    }
    function ensure(h) {
      if (y + h <= BOTTOM) return;
      doc.addPage();
      pageSection[pageNo()] = section;
      y = TOP;
    }
    function pageTitle(title, sub) {
      font('bold', 24);
      inkC(P.ink);
      txt(title, M, y + 8);
      y += 16;
      if (sub) {
        font('normal', 10);
        inkC(P.muted);
        var ls = wrap(sub, CW);
        txt(ls, M, y);
        y += (ls.length - 1) * lh(10) + 11;
      } else {
        y += 4;
      }
    }
    function subHead(text) {
      ensure(22);
      font('bold', 13);
      inkC(P.ink);
      txt(text, M, y + 4.5);
      y += 11;
    }

    /* ----- cover ----- */

    function cover() {
      if (!drawLogo(M, 16, 46, 12) && company) {
        font('bold', 13);
        inkC(P.ink);
        txt(clip(company, 110), M, 25);
      }
      font('medium', 9);
      inkC(P.muted);
      txt(formatLongDate(snapshot.startedAt) || '', W - M, 25, { align: 'right' });

      [62, 44, 80, 36, 70, 28, 88, 52, 40, 66].forEach(function (len, i) {
        pill(W - M - len, 62 + i * 9, len, 4.2, i === 6 ? P.accent : i === 2 ? P.accentMid : P.accentSoft);
      });

      fillC(P.accent);
      doc.rect(M, 170, 14, 1.6, 'F');
      font('semibold', 8.5);
      inkC(P.accent);
      txt('WEBSITE SECURITY ASSESSMENT', M, 182, { charSpace: 0.9 });
      var ds = 44;
      font('bold', ds);
      while (ds > 26 && tw(domain) > CW) { ds -= 1; font('bold', ds); }
      // Long hostnames break after a dot or hyphen, never inside a label.
      function breakHost() {
        var lines = [''];
        (domain.match(/[^.\-]+[.\-]?/g) || [domain]).forEach(function (part) {
          var cur = lines[lines.length - 1];
          if (cur && tw(cur + part) > CW) lines.push(part);
          else lines[lines.length - 1] = cur + part;
        });
        return lines;
      }
      var dl = breakHost();
      while (dl.length > 2 && ds > 18) { ds -= 2; font('bold', ds); dl = breakHost(); }
      dl = dl.slice(0, 3).map(function (l) { return clip(l, CW); });
      var dy = 182 + ds * 0.42;
      inkC(P.ink);
      txt(dl, M, dy, { lineHeightFactor: 1.15 });
      dy += (dl.length - 1) * lh(ds, 1.15);
      font('normal', 15);
      inkC(P.muted);
      txt('Security and health report', M, dy + 11);

      rule(250, P.line);
      var meta = [
        company ? ['Prepared by', company] : ['Profile', snapshot.profileLabel || '-'],
        ['Date', formatLongDate(snapshot.startedAt) || '-'],
        ['Report', snapshot.investigationId || '-']
      ];
      meta.forEach(function (cell, i) {
        var x = M + i * (CW / 3);
        caps(cell[0], x, 259);
        var size = 9.5;
        var cw = CW / 3 - 4;
        font('medium', size);
        inkC(P.ink);
        if (i === 0 && tw(cell[1]) > cw) {
          txt(wrap(cell[1], cw).slice(0, 2).map(function (l) { return clip(l, cw); }), x, 265.5, { lineHeightFactor: 1.3 });
          return;
        }
        while (size > 8 && tw(cell[1]) > cw) { size -= 0.5; font('medium', size); }
        txt(clip(cell[1], cw), x, 265.5);
      });
      fillC(P.accent);
      doc.rect(0, H - 6, W, 6, 'F');
    }

    /* ----- summary ----- */

    function summary() {
      startSection('Summary');
      var when = formatLongDate(snapshot.startedAt);
      var time = formatTimeUtc(snapshot.startedAt);
      var gaps = [];
      if (cov.failed) gaps.push(cov.failed + ' could not run');
      if (cov.skipped) gaps.push(cov.skipped + ' skipped');
      pageTitle('Summary', 'Passive external check' + (when ? ' on ' + when + (time ? ', ' + time : '') : '') + '. ' +
        cov.completed + ' of ' + cov.requested + ' checks completed' + (gaps.length ? ' (' + gaps.join(', ') + ')' : '') + '.');

      var py = y;
      var ph = 64;
      fillC(P.panel);
      doc.roundedRect(M, py, CW, ph, 4, 4, 'F');

      var passed = 0;
      var evaluated = 0;
      areas.forEach(function (a) { passed += a.pass; evaluated += a.evaluated; });
      var pct = evaluated ? Math.round((100 * passed) / evaluated) : (cov.requested ? Math.round((100 * cov.completed) / cov.requested) : 0);
      var ringLabel = evaluated ? 'checks passed' : 'checks completed';
      var cx = M + 34;
      var cy = py + ph / 2;
      ring(cx, cy, 20, 6.5, 0, 360, P.ringTrack, false);
      if (pct > 0) ring(cx, cy, 20, 6.5, -90, -90 + 3.6 * pct, P.accent, pct < 100);
      font('bold', 22);
      inkC(P.ink);
      txt(pct + '%', cx, cy + 2, { align: 'center' });
      font('medium', 7.5);
      inkC(P.muted);
      txt(ringLabel, cx, cy + 8, { align: 'center' });

      var bx = M + 80;
      var notes = items.filter(function (i) { return i.informational; }).length;
      var real = items.length - notes;
      font('semibold', 10.5);
      inkC(P.ink);
      txt('Findings by severity', bx, py + 13);
      font('normal', 8.5);
      inkC(P.muted);
      txt(real ? real + (real === 1 ? ' finding' : ' findings') + ' in total' + (notes ? ', plus ' + notes + (notes === 1 ? ' note' : ' notes') : '')
        : 'No findings in completed checks' + (notes ? ', ' + notes + (notes === 1 ? ' note' : ' notes') : ''), bx, py + 18.5);
      var max = Math.max.apply(null, [1].concat(SEV_ORDER.map(function (s) { return snapshot.counts[s] || 0; })));
      SEV_ORDER.forEach(function (s, i) {
        var ry = py + 28 + i * 8.5;
        var n = snapshot.counts[s] || 0;
        font('medium', 9);
        inkC(P.body);
        txt(severityLabel(s), bx, ry + 2.6);
        pill(bx + 20, ry, 52, 3.4, P.track);
        if (n) pill(bx + 20, ry, Math.max(3.4, (52 * n) / max), 3.4, P[s]);
        font('semibold', 10);
        inkC(n ? P.ink : P.faint);
        txt(String(n), W - M - 6, ry + 2.9, { align: 'right' });
      });
      y = py + ph + 14;

      if (areas.length) {
        var rowH = areas.length > 6 ? 14 : 16;
        font('bold', 15);
        inkC(P.ink);
        txt('By category', M, y + 4);
        font('normal', 9);
        inkC(P.muted);
        txt('What each area covers, and what the check found there.', M, y + 10.5);
        y += 21;
        caps('Category', M, y);
        caps('Checks passed', M + 98, y);
        capsRight('Result', W - M, y);
        y += 3;
        rule(y, P.line);
        areas.forEach(function (a) {
          var ty = y + rowH / 2;
          font('semibold', 10.5);
          inkC(P.ink);
          txt(a.area, M, ty - 0.6);
          font('normal', 8.5);
          inkC(P.muted);
          txt(AREA_DESC[a.area] || '', M, ty + 4.2);
          font('medium', 9.5);
          inkC(a.evaluated ? P.ink : P.faint);
          txt(a.evaluated ? a.pass + ' / ' + a.evaluated : '-', M + 98, ty + 1.4);
          pill(M + 112, ty - 0.8, 26, 2.6, P.track);
          if (a.evaluated && a.pass) pill(M + 112, ty - 0.8, Math.max(2.6, (26 * a.pass) / a.evaluated), 2.6, a.pass === a.evaluated ? P.pass : P.accent);
          var tone = areaTone(a);
          toneRight(tone, W - M, tone.sub ? ty - 0.6 : ty + 1.4, 9.5);
          if (tone.sub) {
            font('normal', 7.8);
            inkC(P.muted);
            txt(tone.sub, W - M, ty + 4.2, { align: 'right' });
          }
          y += rowH;
          rule(y, P.hair);
        });
      } else if (!items.length) {
        dot(M + 1.4, y + 2.6, P.pass, 1.4);
        font('semibold', 11);
        inkC(P.ink);
        txt('No issues found', M + 5, y + 3.8);
        font('normal', 9);
        inkC(P.muted);
        txt(wrap('Every completed check returned without a finding. A passive check cannot prove a site is secure; see the limitations at the end of this report.', CW - 5), M + 5, y + 9.5, { lineHeightFactor: 1.4 });
        y += 18;
      }

      var parts = [];
      if (items.length) parts.push('Findings');
      if (areas.length) parts.push('All checks');
      parts.push('About this report');
      var ny = y + 11;
      caps('In this report', M, ny);
      ny += 6.5;
      var colW = CW / 3;
      parts.forEach(function (name, i) {
        var x = M + i * colW;
        font('semibold', 9.5);
        inkC(P.ink);
        txt(name, x, ny);
        sectionSlots.push({ page: pageNo(), x: x + tw(name) + 2.5, y: ny, name: name });
      });
    }

    /* ----- findings ----- */

    function findings() {
      if (!items.length) return;
      startSection('Findings');
      pageTitle('Findings', 'Most severe first. Each finding shows what we found, how to fix it, and how to check the fix.');
      caps('No.', M, y);
      caps('Finding', M + 16, y);
      caps('Category', M + 106, y);
      caps('Severity', M + 136, y);
      capsRight('Page', W - M, y);
      y += 3;
      rule(y, P.line);
      items.forEach(function (item) {
        ensure(9);
        var ry = y + 6;
        font('medium', 8.5);
        inkC(P.faint);
        txt(item.ref, M, ry);
        font('medium', 9.5);
        inkC(P.ink);
        txt(clip(titleFor(item), 86), M + 16, ry);
        font('normal', 8.5);
        inkC(P.muted);
        txt(clip((MODULES[item.module] || {}).area || areaFor(item), 28), M + 106, ry);
        var tone = itemTone(item);
        dot(M + 137, ry - 1.1, tone.color);
        font('semibold', 8.5);
        inkC(tone.color);
        txt(tone.label, M + 140, ry);
        indexSlots.push({ page: pageNo(), y: ry, ref: item.ref });
        y += 9;
        rule(y, P.hair);
      });
      y += 12;
      items.forEach(function (item) {
        var h = findingCard(item, 0);
        ensure(h);
        findingPages[item.ref] = pageNo();
        findingCard(item, h);
        y += h + 6;
      });
    }

    // Called with bg = 0 to measure, then with the measured height to draw.
    function findingCard(item, bg) {
      var draw = bg > 0;
      var x0 = M + 7;
      var iw = CW - 14;
      var top = y;
      var tone = itemTone(item);
      if (draw) {
        fillC(P.panel);
        doc.roundedRect(M, top, CW, bg, 4, 4, 'F');
      }
      font('semibold', 9);
      var sevW = tw(tone.label) + 5;
      font('semibold', 12.5);
      var tl = wrap(titleFor(item), iw - 13 - sevW - 6).slice(0, 2);
      var hy = top + 9.5;
      if (draw) {
        font('medium', 8.5);
        inkC(P.faint);
        txt(item.ref, x0, hy);
        font('semibold', 12.5);
        inkC(P.ink);
        txt(tl, x0 + 13, hy, { lineHeightFactor: 1.25 });
        toneRight(tone, W - M - 7, hy, 9);
      }
      var yy = hy + (tl.length - 1) * lh(12.5, 1.25) + 5.4;
      if (draw) {
        font('normal', 8.5);
        inkC(P.muted);
        txt(areaFor(item) || (MODULES[item.module] || {}).area || '', x0 + 13, yy);
      }
      yy += 9;

      var wL = 74;
      var xR = x0 + wL + 8;
      var wR = iw - wL - 8;
      var found = returnedLines(item);
      var rem = remediationFor(item).filter(function (r) { return r.text || (r.steps && r.steps.length); });
      var hL = column('What we found', x0, wL, yy, draw, function (cy) { return listBlock(found, x0, wL, cy, draw); });
      var hR = column('How to fix', xR, wR, yy, draw, function (cy) { return fixBlock(rem, item, xR, wR, cy, draw); });
      yy += Math.max(hL, hR);

      var ex = exampleFor(item);
      var cmds = verifyFor(item, domain).commands.map(function (c) { return '$ ' + c; });
      var half = (iw - 6) / 2;
      if (ex.length && cmds.length && codeRows(ex, half).length <= 3 && codeRows(cmds, half).length <= 3) {
        // Short example and check side by side, padded to the same height.
        yy += 6;
        var rowsN = Math.max(codeRows(ex, half).length, codeRows(cmds, half).length);
        codeBlock('Example', ex, x0, half, yy, draw, rowsN);
        yy += codeBlock('Check the fix', cmds, x0 + half + 6, half, yy, draw, rowsN);
      } else {
        if (ex.length) { yy += 6; yy += codeBlock('Example', ex, x0, iw, yy, draw); }
        if (cmds.length) { yy += 6; yy += codeBlock('Check the fix', cmds, x0, iw, yy, draw); }
      }
      return yy - top + 7;
    }

    function codeRows(lines, w) {
      font('mono', 7.8);
      var rows = [];
      lines.forEach(function (s) {
        String(s).split('\n').forEach(function (part) {
          wrap(part, w - 7).forEach(function (l) { rows.push(l); });
        });
      });
      return rows;
    }

    function column(label, x, w, y0, draw, body) {
      if (draw) caps(label, x, y0);
      return 5.5 + body(y0 + 5.5);
    }

    function listBlock(list, x, w, y0, draw) {
      var size = 9;
      var step = lh(size, 1.4);
      var yy = y0;
      font('normal', size);
      if (list.length <= 1) {
        var ls = wrap(list[0] || '', w);
        if (draw) { inkC(P.body); txt(ls, x, yy, { lineHeightFactor: 1.4 }); }
        return (ls.length - 1) * step + 1.5;
      }
      list.forEach(function (line) {
        font('normal', size);
        var ls2 = wrap(line, w - 4);
        if (draw) {
          dot(x + 1, yy - 1.1, P.faint);
          font('normal', size);
          inkC(P.body);
          txt(ls2, x + 4, yy, { lineHeightFactor: 1.4 });
        }
        yy += ls2.length * step + 1.2;
      });
      return yy - y0 - step - 1.2 + 1.5;
    }

    function fixBlock(rem, item, x, w, y0, draw) {
      var size = 9;
      var step = lh(size, 1.4);
      var yy = y0;
      if (!rem.length) return listBlock([nextStepFor(item) || 'Re-run the check after any change to confirm the result.'], x, w, y0, draw);
      if (rem.length === 1) {
        var r = rem[0];
        if (r.text) return listBlock([r.text], x, w, y0, draw);
        return listBlock(r.steps.slice(0, 3), x, w, y0, draw);
      }
      rem.forEach(function (r, i) {
        font('semibold', size);
        if (draw) { inkC(P.ink); txt(clip(r.heading, w), x, yy); }
        yy += step;
        font('normal', size);
        var ls = wrap(r.text || r.steps[0] || '', w);
        if (draw) { inkC(P.body); txt(ls, x, yy, { lineHeightFactor: 1.4 }); }
        yy += ls.length * step + (i < rem.length - 1 ? 2.2 : 0);
      });
      return yy - y0 - step + 1.5;
    }

    // Returns the height used: label, then a white box sized to its rows.
    function codeBlock(label, lines, x, w, y0, draw, minRows) {
      var size = 7.8;
      var step = lh(size, 1.5);
      var rows = codeRows(lines, w);
      var n = Math.max(rows.length, minRows || 0);
      var pad = 2.8;
      var cap = size * 0.3528 * 0.72;
      var boxY = y0 + 3;
      var boxH = pad + cap + (n - 1) * step + 0.8 + pad;
      if (draw) {
        caps(label, x, y0);
        fillC(P.white);
        doc.roundedRect(x, boxY, w, boxH, 2.2, 2.2, 'F');
        font('mono', size);
        inkC(P.code);
        txt(rows, x + 3.5, boxY + pad + cap, { lineHeightFactor: 1.5 });
      }
      return 3 + boxH;
    }

    /* ----- all checks ----- */

    function allChecks() {
      if (!areas.length) return;
      startSection('All checks');
      pageTitle('All checks', 'Every check that ran, what it returned, and the result.');
      var w1 = 44;
      var x2 = M + 48;
      var w2 = 92;
      caps('Check', M, y);
      caps('Result', x2, y);
      capsRight('Status', W - M, y);
      y += 3;
      rule(y, P.line);
      y += 4;
      areas.forEach(function (a) {
        ensure(22);
        fillC(P.panel);
        doc.roundedRect(M, y, CW, 8.5, 2, 2, 'F');
        font('semibold', 9.5);
        inkC(P.ink);
        txt(a.area, M + 3.5, y + 5.6);
        font('normal', 8);
        inkC(P.muted);
        txt(a.evaluated ? a.pass + ' of ' + a.evaluated + ' passed' : 'Not checked', W - M - 3.5, y + 5.6, { align: 'right' });
        y += 9.5;
        a.rows.forEach(function (row) {
          font('medium', 9);
          var cl = wrap(row.check, w1);
          font('normal', 8.6);
          var rl = wrap(row.result, w2);
          var rh = Math.max(cl.length * lh(9, 1.4), rl.length * lh(8.6, 1.4)) + 4.6;
          ensure(rh);
          var by = y + 5.2;
          font('medium', 9);
          inkC(P.ink);
          txt(cl, M, by, { lineHeightFactor: 1.4 });
          font('normal', 8.6);
          inkC(P.body);
          txt(rl, x2, by, { lineHeightFactor: 1.4 });
          toneRight(rowTone(row), W - M, by, 8.6);
          y += rh;
          rule(y, P.hair);
        });
        y += 6;
      });
    }

    /* ----- about ----- */

    function about() {
      startSection('About this report');
      pageTitle('About this report', 'What was checked, how to read the severity levels, and what a passive check cannot tell you.');

      subHead('Checks run');
      caps('Check', M, y);
      caps('What it covers', M + 50, y);
      capsRight('Status', W - M, y);
      y += 3;
      rule(y, P.line);
      (cov.requestedIds || []).forEach(function (id) {
        var m = MODULES[id] || { label: humanizeId(id), covers: '' };
        font('normal', 8.5);
        var ls = wrap(m.covers, 92);
        var rh = Math.max(1, ls.length) * lh(8.5, 1.4) + 4.4;
        ensure(rh);
        var by = y + 5;
        font('medium', 9);
        inkC(P.ink);
        txt(m.label, M, by);
        font('normal', 8.5);
        inkC(P.body);
        txt(ls, M + 50, by, { lineHeightFactor: 1.4 });
        var ok = (cov.okIds || []).indexOf(id) !== -1;
        var failed = (cov.failIds || []).indexOf(id) !== -1;
        toneRight(ok ? { label: 'Completed', color: P.muted, dot: P.pass } : failed ? { label: 'Failed', color: P.critical } : { label: 'Skipped', color: P.faint }, W - M, by, 8.6);
        y += rh;
        rule(y, P.hair);
      });
      y += 10;

      subHead('Severity levels');
      SEVERITY_DEFINITIONS.forEach(function (d) {
        font('normal', 9);
        var ls = wrap(d[1], CW - 26);
        ensure(ls.length * lh(9, 1.4) + 3);
        dot(M + 1, y + 2.4, P[d[0]]);
        font('semibold', 9);
        inkC(P.ink);
        txt(severityLabel(d[0]), M + 4.5, y + 3.5);
        font('normal', 9);
        inkC(P.body);
        txt(ls, M + 26, y + 3.5, { lineHeightFactor: 1.4 });
        y += ls.length * lh(9, 1.4) + 3;
      });
      y += 9;

      subHead('Limitations');
      LIMITATIONS.forEach(function (t) {
        font('normal', 9);
        var ls = wrap(t, CW - 4);
        ensure(ls.length * lh(9, 1.4) + 2);
        dot(M + 1, y + 2.4, P.faint);
        inkC(P.body);
        txt(ls, M + 4, y + 3.5, { lineHeightFactor: 1.4 });
        y += ls.length * lh(9, 1.4) + 2;
      });
      y += 9;

      var details = [
        ['Prepared by', company || 'Not specified'],
        ['Domain', domain],
        ['Check run', formatUtc(snapshot.startedAt) || '-'],
        ['Check profile', (snapshot.profileLabel || '-') + ', ' + cov.completed + ' of ' + cov.requested + ' checks completed'],
        ['Report ID', snapshot.investigationId || '-'],
        ['PDF generated', formatUtc(opts.generatedAt || new Date().toISOString())]
      ];
      ensure(22 + details.length * 6 + 14);
      subHead('Report details');
      details.forEach(function (r) {
        font('normal', 9);
        inkC(P.muted);
        txt(r[0], M, y + 3.5);
        if (r[0] === 'Report ID') font('mono', 8.6); else font('medium', 9);
        inkC(P.ink);
        txt(clip(r[1], CW - 40), M + 40, y + 3.5);
        y += 6;
      });
      y += 4;
      font('normal', 8);
      inkC(P.faint);
      var dl = wrap(snapshot.disclaimer || DISCLAIMER, CW);
      txt(dl, M, y + 3);
    }

    /* ----- running header and footer, then page references ----- */

    function chrome() {
      var total = doc.getNumberOfPages();
      for (var p = 2; p <= total; p++) {
        doc.setPage(p);
        font('medium', 8);
        inkC(P.faint);
        txt(domain, M, 14);
        txt(pageSection[p] || '', W - M, 14, { align: 'right' });
        rule(17.5, P.hair);
        rule(H - 16, P.hair);
        font('normal', 7.5);
        inkC(P.faint);
        txt(company ? 'Prepared by ' + company : 'Website security assessment', M, H - 11);
        txt('Page ' + p + ' of ' + total, W - M, H - 11, { align: 'right' });
      }
    }

    function writePageRefs() {
      indexSlots.forEach(function (s) {
        var n = findingPages[s.ref];
        if (!n) return;
        doc.setPage(s.page);
        font('semibold', 9);
        inkC(P.ink);
        txt(String(n), W - M, s.y, { align: 'right' });
      });
      sectionSlots.forEach(function (s) {
        var n = sectionPages[s.name];
        if (!n) return;
        doc.setPage(s.page);
        font('normal', 9.5);
        inkC(P.muted);
        txt('page ' + n, s.x, s.y);
      });
    }

    cover();
    summary();
    findings();
    allChecks();
    about();
    chrome();
    writePageRefs();
    return doc;
  }

  function pdfFilename(snapshot) {
    return ((snapshot.domain || 'domain').replace(/[^a-z0-9.\-]/gi, '-') || 'domain') + '-health-report.pdf';
  }

  /* ---------- UI wiring (browser only) ---------- */

  function ensureMounts() {
    var results = document.getElementById('inv-results');
    if (!results) return null;
    var branding = document.getElementById('inv-branding');
    if (!branding) {
      branding = document.createElement('div');
      branding.id = 'inv-branding';
      branding.className = 'inv-section';
      branding.setAttribute('aria-label', 'Report branding');
      results.insertBefore(branding, results.firstChild);
    }
    var focus = document.getElementById('inv-focus-first');
    if (!focus) {
      focus = document.createElement('div');
      focus.id = 'inv-focus-first';
      focus.className = 'inv-section';
      focus.setAttribute('aria-label', 'Focus first');
      var after = document.getElementById('inv-domains') || document.getElementById('inv-overview') || branding;
      if (after && after.nextSibling) results.insertBefore(focus, after.nextSibling);
      else results.appendChild(focus);
    }
    var exportBar = document.getElementById('inv-export-bar');
    if (!exportBar) {
      exportBar = document.createElement('div');
      exportBar.id = 'inv-export-bar';
      exportBar.className = 'inv-section';
      exportBar.setAttribute('aria-label', 'Export report');
      var checklist = document.getElementById('inv-checklist');
      if (checklist) results.insertBefore(exportBar, checklist);
      else results.appendChild(exportBar);
    }
    return { branding: branding, focus: focus, exportBar: exportBar };
  }

  function renderBrandingPanel(mount, brand) {
    mount.innerHTML =
      '<div class="hr-brand-panel">' +
        '<div class="hr-brand-panel-head">' +
          '<h3 class="hr-brand-panel-title">White-label this report</h3>' +
          '<p class="hr-brand-panel-help">Add your company name and logo to the PDF cover and page headers. Stored only in this browser.</p>' +
        '</div>' +
        '<div class="hr-brand-fields">' +
          '<label class="hr-field">Company name' +
            '<input type="text" id="hr-company" maxlength="120" placeholder="Acme Security" value="' +
              escapeHtml(brand.company || '') + '">' +
          '</label>' +
          '<label class="hr-field">Logo (PNG or JPEG)' +
            '<input type="file" id="hr-logo" accept="image/png,image/jpeg">' +
          '</label>' +
          '<div class="hr-brand-actions">' +
            '<button type="button" class="hr-btn" id="hr-brand-apply">Apply</button>' +
            '<button type="button" class="hr-btn hr-btn-ghost" id="hr-brand-clear">Clear</button>' +
          '</div>' +
        '</div>' +
        '<div class="hr-brand-preview" id="hr-brand-preview">' +
          (brand.logoDataUrl ? '<img src="' + escapeHtml(brand.logoDataUrl) + '" alt="">' : '') +
          (brand.company ? '<span>' + escapeHtml(brand.company) + '</span>' : '<span class="hr-muted">No branding yet</span>') +
        '</div>' +
      '</div>';

    var fileInput = document.getElementById('hr-logo');
    var pendingLogo = brand.logoDataUrl || '';
    if (fileInput) {
      fileInput.addEventListener('change', function () {
        var file = fileInput.files && fileInput.files[0];
        if (!file) return;
        if (file.type !== 'image/png' && file.type !== 'image/jpeg') {
          alert('Please choose a PNG or JPEG logo.');
          fileInput.value = '';
          return;
        }
        if (file.size > 1.5 * 1024 * 1024) {
          alert('Logo must be under 1.5 MB.');
          fileInput.value = '';
          return;
        }
        var reader = new FileReader();
        reader.onload = function () {
          pendingLogo = String(reader.result || '');
          var prev = document.getElementById('hr-brand-preview');
          if (prev) {
            prev.innerHTML = '<img src="' + escapeHtml(pendingLogo) + '" alt=""><span>' +
              escapeHtml((document.getElementById('hr-company') || {}).value || 'Logo ready') + '</span>';
          }
        };
        reader.readAsDataURL(file);
      });
    }
    var applyBtn = document.getElementById('hr-brand-apply');
    if (applyBtn) {
      applyBtn.addEventListener('click', function () {
        var company = ((document.getElementById('hr-company') || {}).value || '').trim();
        saveBrand({ company: company, logoDataUrl: pendingLogo });
        if (global.__invReport) enhanceReport(global.__invReport);
      });
    }
    var clearBtn = document.getElementById('hr-brand-clear');
    if (clearBtn) {
      clearBtn.addEventListener('click', function () {
        clearBrand();
        pendingLogo = '';
        if (fileInput) fileInput.value = '';
        if (global.__invReport) enhanceReport(global.__invReport);
        else renderBrandingPanel(mount, { company: '', logoDataUrl: '' });
      });
    }
  }

  function renderExportBar(mount) {
    mount.innerHTML =
      '<div class="hr-export-bar">' +
        '<div>' +
          '<h3 class="hr-export-title">Export</h3>' +
          '<p class="hr-export-help">Open PDF builds the full report with a cover page and opens it in a new tab, ready to save or print.</p>' +
        '</div>' +
        '<div class="hr-export-actions">' +
          '<button type="button" class="hr-btn" id="hr-print">Open PDF</button>' +
          '<button type="button" class="hr-btn hr-btn-ghost" id="hr-copy-md">Copy Markdown</button>' +
          '<button type="button" class="hr-btn hr-btn-ghost" id="hr-dl-md">Download .md</button>' +
        '</div>' +
      '</div>';
    var printBtn = document.getElementById('hr-print');
    if (printBtn) printBtn.addEventListener('click', function () { openPdfInBrowser(printBtn); });
    var copyBtn = document.getElementById('hr-copy-md');
    if (copyBtn) copyBtn.addEventListener('click', function () { copyMarkdown(copyBtn); });
    var dlBtn = document.getElementById('hr-dl-md');
    if (dlBtn) dlBtn.addEventListener('click', function () { downloadMarkdown(); });
  }

  function currentSnapshot() {
    if (!global.__invReport) return null;
    return buildSnapshot(global.__invReport, loadBrand());
  }

  function enhanceReport(report) {
    var mounts = ensureMounts();
    if (!mounts) return;
    var brand = loadBrand();
    var snapshot = buildSnapshot(report, brand);
    global.__hrSnapshot = snapshot;
    renderBrandingPanel(mounts.branding, brand);
    mounts.focus.innerHTML = renderFocusHtml(snapshot) + renderCoverageHtml(snapshot);
    renderExportBar(mounts.exportBar);
    loadPdfFonts();

    var checklist = document.getElementById('inv-checklist');
    if (checklist) {
      checklist.querySelectorAll('.inv-export-actions').forEach(function (el) { el.remove(); });
    }
  }

  var FONT_BASE = (function () {
    try {
      var s = global.document && global.document.currentScript;
      if (s && s.src) return s.src.split('?')[0].replace(/[^\/]*$/, '') + 'fonts/';
    } catch (e) { /* use the default */ }
    return '/assets/fonts/';
  })();
  var pdfFonts = { data: null, settled: false, promise: null };

  function bufferToBase64(buf) {
    var bytes = new Uint8Array(buf);
    var out = '';
    for (var i = 0; i < bytes.length; i += 0x8000) {
      out += String.fromCharCode.apply(null, bytes.subarray(i, i + 0x8000));
    }
    return btoa(out);
  }

  // Fetched once in the background; the PDF falls back to Helvetica if this fails.
  function loadPdfFonts() {
    if (pdfFonts.promise) return pdfFonts.promise;
    var keys = Object.keys(PDF_FONTS);
    if (!global.fetch) {
      pdfFonts.settled = true;
      pdfFonts.promise = Promise.resolve(null);
      return pdfFonts.promise;
    }
    pdfFonts.promise = Promise.all(keys.map(function (k) {
      return fetch(FONT_BASE + PDF_FONTS[k]).then(function (r) {
        if (!r.ok) throw new Error('HTTP ' + r.status);
        return r.arrayBuffer();
      }).then(bufferToBase64);
    })).then(function (list) {
      var out = {};
      keys.forEach(function (k, i) { out[k] = list[i]; });
      pdfFonts.data = out;
      return out;
    }).catch(function (err) {
      console.warn('PDF fonts unavailable, using Helvetica.', err);
      return null;
    }).then(function (v) {
      pdfFonts.settled = true;
      return v;
    });
    return pdfFonts.promise;
  }

  function openPdfInBrowser(btn) {
    var snapshot = currentSnapshot();
    if (!snapshot) return;
    var JsPDF = global.jspdf && global.jspdf.jsPDF;
    if (typeof JsPDF !== 'function') {
      alert('PDF library failed to load. Hard-refresh the page and try again.');
      return;
    }
    loadPdfFonts();
    if (!pdfFonts.settled) {
      // Open the tab inside the click so pop-up blockers allow it, then fill it.
      var win = window.open('', '_blank');
      pdfFonts.promise.then(function () { showPdf(snapshot, JsPDF, btn, win); });
      return;
    }
    showPdf(snapshot, JsPDF, btn, null);
  }

  function showPdf(snapshot, JsPDF, btn, win) {
    var url;
    try {
      url = URL.createObjectURL(buildPdf(snapshot, JsPDF, { fonts: pdfFonts.data }).output('blob'));
    } catch (err) {
      console.error(err);
      if (win) win.close();
      alert('Could not build the PDF. Try Download .md instead.');
      return;
    }
    global.__hrLastPdfUrl = url;
    if (win) win.location.href = url;
    else window.open(url, '_blank');
    var note = document.getElementById('hr-pdf-note');
    if (!note && btn && btn.parentNode) {
      note = document.createElement('p');
      note.id = 'hr-pdf-note';
      note.className = 'hr-export-help';
      btn.parentNode.parentNode.appendChild(note);
    }
    if (note) {
      // window.open returns null in some embedded browsers even when the tab opens, so stay neutral.
      note.innerHTML = 'If the PDF did not open in a new tab, <a href="' + url + '" target="_blank" rel="noopener">open it here</a> or <a href="' + url +
        '" download="' + escapeHtml(pdfFilename(snapshot)) + '">download it</a>.';
    }
    setTimeout(function () { URL.revokeObjectURL(url); }, 10 * 60 * 1000);
  }

  function copyMarkdown(btn) {
    var snapshot = currentSnapshot();
    if (!snapshot) return;
    var md = buildMarkdown(snapshot);
    if (navigator.clipboard && navigator.clipboard.writeText) {
      navigator.clipboard.writeText(md).then(function () {
        if (btn) {
          var old = btn.textContent;
          btn.textContent = 'Copied';
          setTimeout(function () { btn.textContent = old; }, 1600);
        }
      });
    }
  }

  function downloadMarkdown() {
    var snapshot = currentSnapshot();
    if (!snapshot) return;
    var domain = (snapshot.domain || 'domain').replace(/[^a-z0-9.\-]/gi, '-');
    var blob = new Blob([buildMarkdown(snapshot)], { type: 'text/markdown;charset=utf-8' });
    var url = URL.createObjectURL(blob);
    var a = document.createElement('a');
    a.href = url;
    a.download = domain + '-health-report.md';
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
    setTimeout(function () { URL.revokeObjectURL(url); }, 800);
  }

  function hookRender() {
    var prev = global.invRenderReport;
    if (typeof prev !== 'function') return;
    if (prev.__hrWrapped) return;
    function wrapped(report) {
      prev(report);
      try { enhanceReport(report); } catch (e) { console.error(e); }
    }
    wrapped.__hrWrapped = true;
    global.invRenderReport = wrapped;
    global.copyActionPlan = function (btn) { copyMarkdown(btn); };
    global.downloadMarkdownReport = function () { downloadMarkdown(); };
    global.printHealthReport = function () { openPdfInBrowser(); };
  }

  global.SkyHealthReport = {
    buildSnapshot: buildSnapshot,
    buildIssueLists: buildIssueLists,
    buildFocusFirst: buildFocusFirst,
    buildPosture: buildPosture,
    coverageSummary: coverageSummary,
    buildMarkdown: buildMarkdown,
    buildPdf: buildPdf,
    pdfFilename: pdfFilename,
    titleFor: titleFor,
    verifyFor: verifyFor,
    orphanFindings: orphanFindings,
    formatUtc: formatUtc,
    loadBrand: loadBrand,
    saveBrand: saveBrand,
    clearBrand: clearBrand
  };

  if (global.document) {
    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', hookRender);
    } else {
      hookRender();
    }
  }
})(typeof window !== 'undefined' ? window : globalThis);
