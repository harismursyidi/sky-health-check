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
  var SEV_HINTS = { critical: 'act now', high: 'act in days', medium: 'schedule it', low: 'hardening' };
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

  // Warm paper, forest and copper. Deliberately not the navy-and-teal
  // look used by other security reports.
  var C = {
    // Near-black ink for the cover band and headings; no saturated blue panels.
    navy: [23, 23, 26],
    navy2: [36, 36, 40],
    navy3: [23, 23, 26],
    // Indigo accent used sparingly for kickers, rules and small details only.
    teal: [79, 70, 229],
    tealDark: [67, 56, 202],
    ink: [24, 24, 27],
    slate: [63, 63, 70],
    muted: [113, 113, 122],
    faint: [161, 161, 170],
    line: [223, 223, 227],
    soft: [244, 244, 245],
    code: [250, 250, 249],
    paper: [251, 250, 248],
    white: [255, 255, 255],
    sand: [232, 214, 186],
    critical: [185, 28, 28],
    high: [180, 83, 9],
    medium: [146, 102, 6],
    low: [82, 82, 91],
    pass: [21, 128, 61],
    info: [79, 70, 229],
    none: [161, 161, 170]
  };

  function sevColor(sev) {
    return C[sev] || C.low;
  }

  function tint(c, amount) {
    return c.map(function (v) { return Math.round(v + (255 - v) * amount); });
  }

  function blend(base, over, amount) {
    return base.map(function (v, i) { return Math.round(v + (over[i] - v) * amount); });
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

  function buildPdf(snapshot, JsPDF, opts) {
    opts = opts || {};
    var doc = new JsPDF({ unit: 'mm', format: 'a4', orientation: 'portrait', compress: true });
    var W = 210;
    var H = 297;
    var M = 18;
    var CW = W - 2 * M;
    var TOP = 20;
    var BOTTOM = H - 22;
    var PT = 0.3528;
    var brand = snapshot.brand || {};
    var company = (brand.company || '').trim();
    var domain = snapshot.domain || '';
    var st = { y: TOP, dry: false, bar: null };
    var logo = null;
    var indexSlots = [];
    var sectionSlots = [];
    var sectionPages = {};
    var findingPages = {};
    var pageSection = {};
    var currentSection = '';
    var openFinding = null;
    var indexRight = 140;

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
    doc.setLineHeightFactor(1.15);

    function fill(c) { doc.setFillColor(c[0], c[1], c[2]); }
    function stroke(c) { doc.setDrawColor(c[0], c[1], c[2]); }
    function color(c) { doc.setTextColor(c[0], c[1], c[2]); }
    function font(size, style, family) {
      doc.setFont(family || 'helvetica', style || 'normal');
      doc.setFontSize(size);
    }
    function lineH(size, factor) { return size * PT * (factor || 1.45); }
    function width(text, size, style, family) {
      font(size, style, family);
      return doc.getTextWidth(pdfText(text));
    }
    function wrap(text, size, style, w, family) {
      font(size, style, family);
      return doc.splitTextToSize(pdfText(text), w);
    }
    function put(text, x, y, o) {
      if (st.dry) return;
      doc.text(pdfText(text), x, y, Object.assign({ baseline: 'top' }, o || {}));
    }
    function closeBar() {
      if (!st.bar || st.dry) return;
      fill(st.bar.color);
      doc.rect(st.bar.x, st.bar.y0, 1.1, Math.max(0, st.y - st.bar.y0), 'F');
    }

    function paintPaper() {
      if (st.dry) return;
      fill(C.paper);
      doc.rect(0, 0, W, H, 'F');
    }

    function pageNo() {
      var info = doc.internal.getCurrentPageInfo && doc.internal.getCurrentPageInfo();
      return info ? info.pageNumber : doc.getNumberOfPages();
    }

    function markSection(name) {
      currentSection = name;
      if (!st.dry) {
        pageSection[pageNo()] = name;
        if (name && !sectionPages[name]) sectionPages[name] = pageNo();
      }
    }

    function newPage() {
      var bar = st.bar;
      if (bar) { st.y = Math.min(st.y, BOTTOM); closeBar(); }
      doc.addPage();
      paintPaper();
      st.y = TOP;
      if (currentSection && !st.dry) pageSection[pageNo()] = currentSection;
      if (openFinding && !st.dry) {
        font(8, 'bold', 'courier');
        color(C.muted);
        put(openFinding.ref + '  continued', M + 4, st.y);
        font(9, 'normal');
        color(C.slate);
        put(openFinding.title, M + 32, st.y);
        st.y += 6;
        if (bar) bar.y0 = st.y;
      } else if (bar) {
        bar.y0 = TOP;
      }
    }

    function ensure(h) {
      if (st.dry) return;
      if (st.y + h > BOTTOM) newPage();
    }

    function measure(fn) {
      var saved = { y: st.y, dry: st.dry };
      st.dry = true;
      st.y = 0;
      fn();
      var h = st.y;
      st.y = saved.y;
      st.dry = saved.dry;
      return h;
    }

    // Paragraph that can break across pages line by line.
    function para(text, o) {
      o = o || {};
      var size = o.size || 9.5;
      var x = o.x != null ? o.x : M;
      var w = o.w || (M + CW - x);
      var h = lineH(size, o.lh);
      var ls = wrap(text, size, o.style, w, o.family);
      var keep = Math.min(ls.length, o.keep || 2);
      ensure(h * keep);
      ls.forEach(function (ln) {
        ensure(h);
        font(size, o.style, o.family);
        color(o.color || C.slate);
        put(ln, x, st.y);
        st.y += h;
      });
      st.y += o.gap != null ? o.gap : 2.2;
    }

    function label(text, x, o) {
      o = o || {};
      font(o.size || 7, 'bold');
      color(o.color || C.tealDark);
      put(String(text).toUpperCase(), x, st.y, { charSpace: o.charSpace != null ? o.charSpace : 0.35 });
      st.y += o.after != null ? o.after : 4.4;
    }

    // A small solid square used as a severity indicator next to text, instead
    // of a pill/chip or a bordered card. One recurring mark, no boxes.
    function dot(sev, x, y, informational) {
      if (st.dry) return;
      fill(informational ? C.info : sevColor(sev));
      doc.rect(x, y, 2.2, 2.2, 'F');
    }

    // Dotted leader line between two x positions, used on the contents page
    // so entries read like a typeset table of contents rather than a table.
    function dotLeader(x1, x2, y) {
      if (st.dry || x2 - x1 < 3) return;
      fill(C.faint);
      var step = 1.6;
      for (var dx = x1; dx < x2 - 0.6; dx += step) {
        doc.circle(dx, y, 0.18, 'F');
      }
    }

    // One filled pie slice, drawn as a polygon (centre, then points walked
    // around the arc). jsPDF has no native arc primitive, so the arc is
    // approximated with a point every ~4 degrees, which is smooth at print
    // size.
    function pieSlice(cx, cy, r, a0, a1, c) {
      if (st.dry || a1 <= a0) return;
      fill(c);
      var steps = Math.max(1, Math.ceil((a1 - a0) / 4));
      var deltas = [];
      var px = cx, py = cy;
      for (var i = 0; i <= steps; i++) {
        var a = (a0 + (a1 - a0) * (i / steps)) * Math.PI / 180;
        var nx = cx + r * Math.cos(a);
        var ny = cy + r * Math.sin(a);
        deltas.push([nx - px, ny - py]);
        px = nx; py = ny;
      }
      doc.lines(deltas, cx, cy, [1, 1], 'F', true);
    }

    // A severity breakdown drawn as a donut, with the total in the middle.
    // This is the cover's one chart, standing in for the old text-heavy
    // tiles and definitions paragraph.
    function severityDonut(cx, cy, r, innerR) {
      var total = SEV_ORDER.reduce(function (n, sev) { return n + (snapshot.counts[sev] || 0); }, 0);
      if (!st.dry) {
        if (!total) {
          fill(C.pass);
          doc.circle(cx, cy, r, 'F');
        } else {
          var a0 = -90;
          SEV_ORDER.forEach(function (sev) {
            var n = snapshot.counts[sev] || 0;
            if (!n) return;
            var sweep = 360 * n / total;
            pieSlice(cx, cy, r, a0, a0 + sweep, sevColor(sev));
            a0 += sweep;
          });
        }
        fill(C.paper);
        doc.circle(cx, cy, innerR, 'F');
      }
      font(16, 'bold', 'times');
      color(C.ink);
      var totalTxt = String(total);
      doc.text(pdfText(totalTxt), cx, cy - 1, { align: 'center', baseline: 'middle' });
      font(6.6, 'bold');
      color(C.muted);
      doc.text(total === 1 ? 'ISSUE' : 'ISSUES', cx, cy + 4.2, { align: 'center', baseline: 'middle', charSpace: 0.3 });
    }

    function codeBox(lines, x, w) {
      var size = 7.6;
      var pad = 3;
      var h = lineH(size, 1.4);
      var wrapped = [];
      lines.forEach(function (ln) {
        wrap(ln, size, 'normal', w - 2 * pad, 'courier').forEach(function (part) { wrapped.push(part); });
      });
      var boxH = wrapped.length * h + 2.4;
      ensure(Math.min(boxH, BOTTOM - TOP));
      if (!st.dry) {
        fill(C.code);
        doc.rect(x, st.y, w, boxH, 'F');
        fill(C.faint);
        doc.rect(x, st.y, 0.6, boxH, 'F');
      }
      var y = st.y + 1.6;
      wrapped.forEach(function (ln) {
        font(size, 'normal', 'courier');
        color(C.slate);
        put(ln, x + pad, y);
        y += h;
      });
      st.y += boxH + 3;
    }

    function bullets(items, x, o) {
      o = o || {};
      var size = o.size || 9.2;
      items.forEach(function (text, i) {
        var indent = o.numbered ? 5.2 : 4;
        var ls = wrap(text, size, 'normal', M + CW - x - indent);
        var h = lineH(size);
        ensure(h * Math.min(2, ls.length));
        if (o.numbered) {
          font(size, 'bold');
          color(C.tealDark);
          put((i + 1) + '.', x, st.y);
        } else if (!st.dry) {
          fill(C.ink);
          doc.circle(x + 1.1, st.y + size * PT * 0.55, 0.45, 'F');
        }
        ls.forEach(function (ln) {
          ensure(h);
          font(size, 'normal');
          color(C.slate);
          put(ln, x + indent, st.y);
          st.y += h;
        });
        st.y += 1.1;
      });
      st.y += 1.2;
    }

    // minAfter keeps the heading on the same page as the start of its content.
    function sectionTitle(num, title, intro, minAfter) {
      var draw = function () {
        if (num) {
          font(7.5, 'bold');
          color(C.muted);
          put(num, M, st.y, { charSpace: 1.2 });
          st.y += 5.5;
        }
        font(17, 'bold', 'times');
        color(C.ink);
        put(title, M, st.y);
        st.y += 7.5;
        if (!st.dry) {
          stroke(C.line);
          doc.setLineWidth(0.3);
          doc.line(M, st.y, M + CW, st.y);
        }
        st.y += 5.5;
        if (intro) para(intro, { size: 9.5, color: C.muted, gap: 5 });
      };
      ensure(measure(draw) + (minAfter || 20));
      draw();
    }

    function subTitle(text) {
      ensure(18);
      font(12.5, 'bold', 'times');
      color(C.ink);
      put(text, M, st.y);
      st.y += 7.5;
    }

    function fitLogo(boxW, boxH) {
      if (!logo) return null;
      var w = boxW;
      var h = w / logo.ratio;
      if (h > boxH) { h = boxH; w = h * logo.ratio; }
      return { w: w, h: h };
    }

    function drawLogo(x, y, boxW, boxH) {
      var size = fitLogo(boxW, boxH);
      if (!size || st.dry) return size;
      try {
        doc.addImage(logo.data, logo.fmt, x, y + (boxH - size.h) / 2, size.w, size.h, undefined, 'FAST');
      } catch (e) { return null; }
      return size;
    }

    /* ----- cover ----- */

    function cover() {
      fill(C.paper);
      doc.rect(0, 0, W, H, 'F');

      // A single dark band across the top third carries the title. Everything
      // below sits directly on the paper: no second colour block, no cards.
      var bandH = 80;
      fill(C.navy);
      doc.rect(0, 0, W, bandH, 'F');

      var nameX = M;
      if (logo) {
        var fitted = fitLogo(26, 9);
        fill(C.white);
        doc.rect(M, 9, fitted.w + 5, 14, 'F');
        drawLogo(M + 2.5, 11, fitted.w, 9);
        nameX = M + fitted.w + 10;
      }
      if (company) {
        font(6.5, 'bold');
        color([161, 161, 170]);
        put('PREPARED BY', nameX, 10, { charSpace: 0.45 });
        font(10.5, 'bold');
        color(C.white);
        put((wrap(company, 10.5, 'bold', 100)[0] || ''), nameX, 16);
      }
      font(8, 'normal');
      color([161, 161, 170]);
      doc.text(pdfText(formatLongDate(snapshot.startedAt) || ''), W - M, 12, { align: 'right', baseline: 'top' });

      st.y = 38;
      font(8, 'bold');
      color([165, 180, 252]);
      put('WEBSITE HEALTH ASSESSMENT', M, st.y, { charSpace: 1.2 });
      st.y += 10;
      font(27, 'bold', 'times');
      color(C.white);
      put('Assessment report', M, st.y);
      st.y += 13;
      var dSize = 13;
      while (dSize > 9 && width(domain, dSize, 'bold', 'courier') > CW) dSize -= 0.4;
      font(dSize, 'bold', 'courier');
      color([212, 212, 216]);
      put(domain, M, st.y);

      fill(C.teal);
      doc.rect(0, bandH, W, 0.8, 'F');

      /* ----- result, as a short line above the chart ----- */
      st.y = bandH + 13;
      var head = snapshot.headline;
      font(7.5, 'bold');
      color(C.muted);
      put('RESULT', M, st.y, { charSpace: 0.4 });
      st.y += 6;
      if (!st.dry) { fill(head.severity ? sevColor(head.severity) : C.pass); doc.rect(M, st.y + 1.6, 2.2, 2.2, 'F'); }
      font(13.5, 'bold', 'times');
      color(C.ink);
      put(head.text, M + 5, st.y);
      st.y += 13;

      /* ----- the one chart: a severity donut with a legend beside it ----- */
      var chartTop = st.y;
      var r = 20, innerR = 12;
      var cx = M + r + 1, cy = chartTop + r + 6;
      severityDonut(cx, cy, r, innerR);
      var legendX = M + 2 * r + 16;
      var rowH2 = 13.5;
      SEV_ORDER.forEach(function (sev, i) {
        var ly = chartTop + i * rowH2;
        dot(sev, legendX, ly + 1.3, false);
        font(10, 'bold');
        color(C.ink);
        put(String(snapshot.counts[sev] || 0), legendX + 5, ly - 1.3);
        font(7, 'bold');
        color(C.muted);
        put(severityLabel(sev).toUpperCase() + '  -  ' + SEV_HINTS[sev], legendX + 5, ly + 4.2, { charSpace: 0.25 });
      });
      st.y = chartTop + Math.max(2 * r + 12, 4 * rowH2) + 4;

      /* ----- facts, as a compact single-row strip ----- */
      var cov = snapshot.coverage;
      var facts = [
        ['Date', formatLongDate(snapshot.startedAt) || '-'],
        ['Profile', snapshot.profileLabel],
        ['Checks', cov.completed + ' of ' + cov.requested],
        ['Duration', formatDuration(snapshot.durationMs)],
        ['Report ID', snapshot.investigationId || '-']
      ];
      stroke(C.line);
      doc.setLineWidth(0.3);
      doc.line(M, st.y, M + CW, st.y);
      st.y += 7;
      var fw = CW / facts.length;
      facts.forEach(function (cell, i) {
        var cx2 = M + i * fw;
        var fam = cell[0] === 'Report ID' ? 'courier' : 'helvetica';
        font(6.6, 'bold');
        color(C.muted);
        put(cell[0].toUpperCase(), cx2, st.y, { charSpace: 0.3 });
        var vSize = 9;
        while (vSize > 6 && width(cell[1], vSize, 'bold', fam) > fw - 3) vSize -= 0.4;
        font(vSize, 'bold', fam);
        color(C.ink);
        put(cell[1], cx2, st.y + 5);
      });
      st.y += 13;
      stroke(C.line);
      doc.line(M, st.y, M + CW, st.y);
      st.y += 9;

      /* ----- how to read this report, as one compact row of three ----- */
      var guide = [
        ['Contents', 'next page, with page numbers'],
        ['Findings', 'Found, Change, Example, Confirm'],
        ['Check results', 'every check and what it returned']
      ];
      var gw = CW / guide.length;
      guide.forEach(function (g, i) {
        var gx = M + i * gw;
        font(9, 'bold');
        color(C.ink);
        put(g[0], gx, st.y);
        font(7.6, 'normal');
        color(C.muted);
        wrap(g[1], 7.6, 'normal', gw - 4).slice(0, 2).forEach(function (ln, j) { put(ln, gx, st.y + 5 + j * 3.6); });
      });
      st.y += 17;

      /* ----- footer: a rule and small text, not a colour block ----- */
      var foot = Math.max(st.y + 4, 262);
      stroke(C.line);
      doc.setLineWidth(0.3);
      doc.line(M, foot, M + CW, foot);
      font(7.2, 'normal');
      color(C.muted);
      wrap(snapshot.disclaimer, 7.2, 'normal', CW).slice(0, 2).forEach(function (ln, i) {
        put(ln, M, foot + 4 + i * 3.6);
      });
    }

    // One row per check area: how many checks ran, and a tiny stacked bar
    // of pass versus each severity found there. Used on the contents page
    // as a brief, visual stand-in for reading the full check-results table.
    function areaSummaries() {
      var map = {}, order = [];
      (snapshot.posture || []).forEach(function (row) {
        if (!map[row.area]) { map[row.area] = { area: row.area, total: 0, pass: 0, sev: {} }; order.push(row.area); }
        var a = map[row.area];
        a.total++;
        var counted = row.status && row.status !== 'pass' && row.status !== 'info' &&
          row.status !== 'review' && row.status !== 'not_checked' && row.severity;
        if (counted) a.sev[row.severity] = (a.sev[row.severity] || 0) + 1;
        else a.pass++;
      });
      return order.map(function (k) { return map[k]; });
    }

    function contentsPage() {
      markSection('Contents');
      sectionTitle('', 'Contents', 'Dots lead to the page a finding starts on. Every finding uses the same four fields.', 12);
      var keys = [
        ['Found', 'What the check returned.'],
        ['Change', 'What to do, in order.'],
        ['Example', 'A configuration you can copy.'],
        ['Confirm', 'The command that shows the fix worked.']
      ];
      var kw = (CW - 6) / 2;
      keys.forEach(function (k, i) {
        var cx = M + (i % 2) * (kw + 6);
        var cy = st.y + Math.floor(i / 2) * 8;
        font(8, 'bold');
        color(C.tealDark);
        put(k[0].toUpperCase(), cx, cy, { charSpace: 0.3 });
        font(8, 'normal');
        color(C.slate);
        put(k[1], cx + 22, cy);
      });
      st.y += 20;

      var areas = areaSummaries();
      if (areas.length) {
        subTitle('By category');
        font(7, 'bold');
        color(C.muted);
        put('AREA', M, st.y, { charSpace: 0.3 });
        put('CHECKS', M + 56, st.y, { charSpace: 0.3 });
        put('RESULT', M + CW - 2, st.y, { align: 'right', charSpace: 0.3 });
        st.y += 4.5;
        stroke(C.line);
        doc.setLineWidth(0.3);
        doc.line(M, st.y, M + CW, st.y);
        st.y += 5.5;
        var barX = M + 56, barW = 42, barH2 = 3;
        areas.forEach(function (a) {
          ensure(8);
          font(9, 'bold');
          color(C.ink);
          put(a.area, M, st.y);
          font(8.4, 'normal');
          color(C.muted);
          put(String(a.total), M + 56, st.y);
          var bx = barX + 9;
          if (!st.dry) {
            fill(C.soft);
            doc.rect(bx, st.y + 0.5, barW, barH2, 'F');
            var seg = bx;
            SEV_ORDER.forEach(function (sev) {
              var n = a.sev[sev] || 0;
              if (!n) return;
              var segW = (barW * n) / a.total;
              fill(sevColor(sev));
              doc.rect(seg, st.y + 0.5, segW, barH2, 'F');
              seg += segW;
            });
          }
          var worst = SEV_ORDER.filter(function (s) { return a.sev[s]; })[0];
          font(8.4, 'bold');
          color(worst ? sevColor(worst) : C.pass);
          var note = worst ? (a.sev[worst] + ' ' + severityLabel(worst) + (SEV_ORDER.filter(function (s) { return a.sev[s]; }).length > 1 ? ', +more' : '')) : 'Clear';
          put(note, M + CW - 2, st.y, { align: 'right' });
          st.y += 8.4;
        });
        st.y += 4;
        stroke(C.line);
        doc.line(M, st.y, M + CW, st.y);
        st.y += 9;
      }

      subTitle('Findings');
      indexRight = M + CW - 2;
      var sevColX = M + CW - 26;
      font(7, 'bold');
      color(C.muted);
      put('FINDING', M + 14, st.y, { charSpace: 0.3 });
      put('SEVERITY', sevColX - 20, st.y, { charSpace: 0.3 });
      put('PAGE', M + CW - 2, st.y, { align: 'right', charSpace: 0.3 });
      st.y += 4.5;
      stroke(C.line);
      doc.setLineWidth(0.3);
      doc.line(M, st.y, M + CW, st.y);
      st.y += 6;
      var listed = (snapshot.lists && snapshot.lists.all) || [];
      if (!listed.length) {
        para('No issues found in completed checks.', { size: 10, color: C.slate });
      }
      listed.forEach(function (item) {
        ensure(8);
        indexSlots.push({ y: st.y + 1.4, ref: item.ref, page: pageNo() });
        font(8, 'normal', 'courier');
        color(C.faint);
        put(item.ref, M, st.y + 1.4);
        font(9.3, 'normal');
        color(C.ink);
        var name = titleFor(item);
        while (width(name, 9.3) > sevColX - 26 - (M + 14) && name.length > 8) name = name.slice(0, -2);
        if (name !== titleFor(item)) name += '...';
        put(name, M + 14, st.y + 1.4);
        var nameEnd = M + 14 + width(name, 9.3);
        font(8.3, 'bold');
        color(item.informational ? C.muted : sevColor(item.severity));
        var sevTxt = item.informational ? 'Note' : severityLabel(item.severity);
        put(sevTxt, sevColX - 20, st.y + 1.4);
        dotLeader(nameEnd + 2, sevColX - 22, st.y + 3.2);
        st.y += 7.6;
      });
      st.y += 4;
      stroke(C.line);
      doc.line(M, st.y, M + CW, st.y);
      st.y += 9;

      subTitle('Also in this report');
      ['Check results', 'Checks run'].forEach(function (name) {
        ensure(8);
        sectionSlots.push({ y: st.y + 1.4, name: name, page: pageNo() });
        font(9.3, 'normal');
        color(C.ink);
        put(name, M, st.y + 1.4);
        dotLeader(M + width(name, 9.3) + 2, M + CW - 10, st.y + 3.2);
        st.y += 7.6;
      });
    }

    /* ----- posture table ----- */

    function postureTable() {
      if (!snapshot.posture.length) return;
      newPage();
      markSection('Check results');
      st.y += 4;
      sectionTitle('', 'Check results', 'A pass is a check that returned nothing the rules flag.', 24);
      var cols = [24, 38, CW - 24 - 38 - 29, 29];
      var size = 8.4;
      var h = lineH(size, 1.35);

      function header() {
        font(7, 'bold');
        color(C.muted);
        var hx = M;
        ['AREA', 'CHECK', 'RESULT', 'STATUS'].forEach(function (t, i) {
          put(t, hx + (i ? 2.5 : 0), st.y, { charSpace: 0.3 });
          hx += cols[i];
        });
        st.y += 4.5;
        stroke(C.line);
        doc.setLineWidth(0.3);
        doc.line(M, st.y, M + CW, st.y);
        st.y += 3.5;
      }

      ensure(20);
      header();
      var lastArea = null;
      snapshot.posture.forEach(function (row, idx) {
        var resLines = wrap(row.result, size, 'normal', cols[2] - 5);
        var checkLines = wrap(row.check, size, 'bold', cols[1] - 5);
        var rowH = Math.max(resLines.length, checkLines.length) * h + 4.4;
        if (st.y + rowH > BOTTOM) {
          newPage();
          header();
          lastArea = null;
        }
        if (row.area !== lastArea) {
          stroke(C.line);
          doc.setLineWidth(0.25);
          doc.line(M, st.y, M + CW, st.y);
          font(size, 'bold');
          color(C.navy);
          put(row.area, M + 2.5, st.y + 2.2);
        }
        lastArea = row.area;
        font(size, 'bold');
        color(C.ink);
        checkLines.forEach(function (ln, i) { put(ln, M + cols[0] + 2.5, st.y + 2.2 + i * h); });
        font(size, 'normal');
        color(C.slate);
        resLines.forEach(function (ln, i) { put(ln, M + cols[0] + cols[1] + 2.5, st.y + 2.2 + i * h); });

        var sc = row.status === 'pass' ? C.muted : (row.status === 'info' || row.status === 'review') ? C.slate : row.status === 'not_checked' ? C.faint : sevColor(row.severity);
        font(size, row.status === 'pass' ? 'normal' : 'bold');
        color(sc);
        put(postureStatusLabel(row), M + cols[0] + cols[1] + cols[2], st.y + 2.2);
        st.y += rowH;
      });
      stroke(C.line);
      doc.setLineWidth(0.25);
      doc.line(M, st.y, M + CW, st.y);
      st.y += 6;
    }

    /* ----- detailed findings ----- */

    function findingBlock(item) {
      var labelX = M + 3;
      var x = M + 26;
      var w = CW - 28;
      var sevWord = item.informational ? 'Note' : severityLabel(item.severity);
      if (confidenceOf(item) === 'partial') sevWord += ', partial';

      function field(title, fn) {
        ensure(8);
        var y0 = st.y;
        font(7, 'bold');
        color(C.teal);
        put(title.toUpperCase(), labelX, y0, { charSpace: 0.3 });
        fn();
        if (st.y < y0 + 5) st.y = y0 + 5;
        st.y += 1.5;
      }

      ensure(30);
      openFinding = { ref: item.ref, title: titleFor(item) };
      if (!st.dry) findingPages[item.ref] = pageNo();

      // Plain typeset header: ref, title and severity as text and a small
      // colour mark, not a bordered card.
      var y0 = st.y;
      font(8, 'bold', 'courier');
      color(C.faint);
      put(item.ref, M, y0 + 0.4);
      var sevSize = 8.3;
      font(sevSize, 'bold');
      var sevW = width(sevWord.toUpperCase(), sevSize, 'bold');
      var titleW = CW - 16 - sevW - 8;
      font(12.5, 'bold', 'times');
      color(C.ink);
      put(wrap(titleFor(item), 12.5, 'bold', titleW, 'times')[0] || '', M + 15, y0 - 1.1);
      if (!st.dry) {
        fill(item.informational ? C.info : sevColor(item.severity));
        doc.rect(M + CW - 3 - sevW - 3.6, y0 + 1.5, 2.2, 2.2, 'F');
      }
      font(sevSize, 'bold');
      color(item.informational ? C.info : sevColor(item.severity));
      put(sevWord.toUpperCase(), M + CW - 3, y0, { align: 'right', charSpace: 0.3 });
      var area = areaFor(item);
      if (area) {
        font(7.3, 'normal');
        color(C.muted);
        put(area, M + CW - 3, y0 + 6.4, { align: 'right' });
      }
      st.y = y0 + 13;
      stroke(C.line);
      doc.setLineWidth(0.3);
      doc.line(M, st.y, M + CW, st.y);
      st.y += 5.5;

      var lines = returnedLines(item);
      if (lines.length) field('Found', function () { bullets(lines, x, { size: 9 }); });

      var rem = remediationFor(item).filter(function (r) { return (r.steps && r.steps.length) || r.text; });
      if (rem.length) {
        field('Change', function () {
          rem.forEach(function (r) {
            if (r.heading) {
              ensure(8);
              font(9.5, 'bold');
              color(C.navy);
              put(r.heading, x, st.y);
              st.y += 4.6;
            }
            if (r.steps.length) bullets(r.steps, x, { numbered: true, size: 9 });
            else para(r.text, { x: x, w: w, size: 9, gap: 1.4 });
          });
        });
      }

      var ex = exampleFor(item);
      if (ex.length) field('Example', function () { codeBox(ex, x, w); });

      var v = verifyFor(item, domain);
      field('Confirm', function () {
        if (v.commands.length) codeBox(v.commands, x, w);
        para(v.expect, { x: x, w: w, size: 9, gap: 1 });
      });

      var refs = referencesFor(item);
      if (refs.length) {
        refs.forEach(function (r) {
          ensure(4.2);
          font(7.5, 'normal');
          color(C.tealDark);
          if (!st.dry) doc.textWithLink(pdfText(r), x, st.y + 2.6, { url: r });
          st.y += 4;
        });
        st.y += 1;
      }

      closeBar();
      st.bar = null;
      openFinding = null;
      st.y += 7;
    }

    function detailedFindings() {
      newPage();
      markSection('Findings');
      sectionTitle('', 'Findings', 'Numbers match the contents list.', 18);
      if (!snapshot.lists.all.length) {
        para('No issues found in completed checks.', { size: 10, color: C.slate });
        return;
      }
      snapshot.lists.all.forEach(findingBlock);
    }

    /* ----- scope and method ----- */

    function scopeAndMethod() {
      newPage();
      markSection('Checks run');
      sectionTitle('', 'Checks run');
      var cov = snapshot.coverage;
      var cols = [44, CW - 44 - 26, 26];
      var size = 8.4;
      var h = lineH(size, 1.35);
      font(7, 'bold');
      color(C.muted);
      put('CHECK', M, st.y, { charSpace: 0.3 });
      put('WHAT IT COVERS', M + cols[0], st.y, { charSpace: 0.3 });
      put('STATUS', M + cols[0] + cols[1], st.y, { charSpace: 0.3 });
      st.y += 4.5;
      stroke(C.line);
      doc.setLineWidth(0.3);
      doc.line(M, st.y, M + CW, st.y);
      st.y += 4;
      cov.requestedIds.forEach(function (id, idx) {
        var m = MODULES[id] || { label: humanizeId(id), covers: '' };
        var ls = wrap(m.covers, size, 'normal', cols[1] - 5);
        var rowH = Math.max(1, ls.length) * h + 3.4;
        ensure(rowH);
        font(size, 'bold');
        color(C.ink);
        put(m.label, M, st.y + 1.4);
        font(size, 'normal');
        color(C.slate);
        ls.forEach(function (ln, i) { put(ln, M + cols[0], st.y + 1.4 + i * h); });
        var status = cov.okIds.indexOf(id) !== -1 ? ['Completed', C.muted] : cov.failIds.indexOf(id) !== -1 ? ['Failed', C.critical] : ['Skipped', C.faint];
        font(size, 'normal');
        color(status[1]);
        put(status[0], M + cols[0] + cols[1], st.y + 1.4);
        st.y += rowH;
      });
      stroke(C.line);
      doc.setLineWidth(0.25);
      doc.line(M, st.y, M + CW, st.y);
      st.y += 8;

      // Limitations, disclaimer and report details stay together on one page.
      var closing = function () {
        subTitle('Limitations');
        bullets(LIMITATIONS, M, { size: 9 });
        st.y += 3;
        reportDetails();
      };
      ensure(measure(closing));
      closing();
    }

    function reportDetails() {
      var rows = [
        ['Prepared by', company || 'Not specified'],
        ['Domain', domain],
        ['Check run', formatUtc(snapshot.startedAt) || '-'],
        ['Check profile', snapshot.profileLabel + ', ' + snapshot.coverage.completed + ' of ' + snapshot.coverage.requested + ' checks completed'],
        ['Report ID', snapshot.investigationId || '-'],
        ['PDF generated', formatUtc(opts.generatedAt || new Date().toISOString())]
      ];
      subTitle('Report details');
      rows.forEach(function (r) {
        ensure(5.2);
        font(8.6, 'normal');
        color(C.muted);
        put(r[0], M, st.y);
        font(8.6, r[0] === 'Report ID' || r[0] === 'Domain' ? 'bold' : 'normal', r[0] === 'Report ID' || r[0] === 'Domain' ? 'courier' : 'helvetica');
        color(C.ink);
        put(r[1], M + 36, st.y);
        st.y += 5.2;
      });
      st.y += 2;
      para(snapshot.disclaimer, { size: 8.4, color: C.muted, gap: 0 });
    }

    /* ----- running header and footer ----- */

    // A slim rule above and below the body, not a full-bleed colour bar.
    function chrome() {
      var total = doc.getNumberOfPages();
      for (var p = 2; p <= total; p++) {
        doc.setPage(p);
        font(7.5, 'bold');
        color(C.ink);
        put(domain, M, 9, { charSpace: 0.2 });
        font(7, 'bold');
        color(C.muted);
        doc.text(pdfText((pageSection[p] || '').toUpperCase() || (company || 'Assessment').toUpperCase()), W - M, 9.3, { align: 'right', baseline: 'top', charSpace: 0.4 });
        stroke(C.line);
        doc.setLineWidth(0.3);
        doc.line(M, 14.5, W - M, 14.5);

        doc.line(M, H - 14.5, W - M, H - 14.5);
        font(7.2, 'normal');
        color(C.muted);
        put((formatLongDate(snapshot.startedAt) ? 'Checked ' + formatLongDate(snapshot.startedAt) : 'Website health report') +
          (snapshot.investigationId ? '  |  ' + snapshot.investigationId : ''), M, H - 11.5);
        doc.text('Page ' + p + ' of ' + total, W - M, H - 11.5, { align: 'right', baseline: 'top' });
      }
    }

    function writeIndexPages() {
      if (!indexSlots.length) return;
      indexSlots.forEach(function (slot) {
        var n = findingPages[slot.ref];
        if (!n) return;
        doc.setPage(slot.page || 2);
        font(9, 'bold');
        color(C.navy);
        put(String(n), indexRight, slot.y, { align: 'right' });
      });
      sectionSlots.forEach(function (slot) {
        var n = sectionPages[slot.name];
        if (!n) return;
        doc.setPage(slot.page || 2);
        font(9, 'bold');
        color(C.navy);
        put(String(n), indexRight, slot.y, { align: 'right' });
      });
    }

    cover();
    doc.addPage();
    paintPaper();
    st.y = TOP;
    contentsPage();
    detailedFindings();
    postureTable();
    scopeAndMethod();
    chrome();
    writeIndexPages();
    if (opts.returnDoc !== false) return doc;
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

    var checklist = document.getElementById('inv-checklist');
    if (checklist) {
      checklist.querySelectorAll('.inv-export-actions').forEach(function (el) { el.remove(); });
    }
  }

  function openPdfInBrowser(btn) {
    var snapshot = currentSnapshot();
    if (!snapshot) return;
    var JsPDF = global.jspdf && global.jspdf.jsPDF;
    if (typeof JsPDF !== 'function') {
      alert('PDF library failed to load. Hard-refresh the page and try again.');
      return;
    }
    // Built synchronously so window.open still counts as part of the click.
    var url;
    try {
      url = URL.createObjectURL(buildPdf(snapshot, JsPDF).output('blob'));
    } catch (err) {
      console.error(err);
      alert('Could not build the PDF. Try Download .md instead.');
      return;
    }
    global.__hrLastPdfUrl = url;
    window.open(url, '_blank');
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
