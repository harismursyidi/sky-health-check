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
        '<h2 class="hr-h2">Focus first</h2>' +
        '<p class="hr-lead">Confirmed issues to fix first, ordered by severity. Low-priority and informational items are in the full report.</p>' +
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
              '<div><dt>Observation</dt><dd>' + escapeHtml(observationFor(item)) + '</dd></div>' +
              (impactFor(item) ? '<div><dt>Why it matters</dt><dd>' + escapeHtml(impactFor(item)) + '</dd></div>' : '') +
              (nextStepFor(item) ? '<div><dt>First step</dt><dd>' + escapeHtml(nextStepFor(item)) + '</dd></div>' : '') +
              (v.commands.length ? '<div><dt>Verify</dt><dd><code>' + escapeHtml(v.commands[0]) + '</code></dd></div>' : '') +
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
    lines.push('- **Overall result:** ' + snapshot.headline.text);
    lines.push('');
    lines.push('## Executive summary');
    lines.push('');
    summaryParagraphs(snapshot).forEach(function (p) { lines.push(p); lines.push(''); });

    lines.push('## Focus first');
    lines.push('');
    if (!snapshot.focus.length) {
      lines.push(snapshot.findingsCount === 0
        ? 'No issues found in completed checks.'
        : 'No confirmed high or medium priority issues from this check.');
      lines.push('');
    } else {
      snapshot.focus.forEach(function (item, i) {
        lines.push((i + 1) + '. **' + titleFor(item) + '** (' + severityLabel(item.severity) + '): ' + (nextStepFor(item) || observationFor(item)));
      });
      lines.push('');
    }
    if (snapshot.needsVerify.length) {
      lines.push('## Needs verification');
      lines.push('');
      snapshot.needsVerify.forEach(function (item) {
        lines.push('- **' + titleFor(item) + ':** ' + (observationFor(item) || 'Partial evidence'));
      });
      lines.push('');
    }

    if (snapshot.posture.length) {
      lines.push('## Security posture overview');
      lines.push('');
      lines.push('| Area | Check | Result | Status |');
      lines.push('| --- | --- | --- | --- |');
      snapshot.posture.forEach(function (r) {
        lines.push('| ' + r.area + ' | ' + r.check + ' | ' + r.result.replace(/\|/g, '/') + ' | ' + postureStatusLabel(r) + ' |');
      });
      lines.push('');
    }

    lines.push('## Detailed findings');
    lines.push('');
    if (!snapshot.lists.all.length) {
      lines.push('No issues found in completed checks.');
      lines.push('');
    } else {
      snapshot.lists.all.forEach(function (item) {
        lines.push('### ' + item.ref + ' ' + titleFor(item) + ' [' + (item.informational ? 'INFORMATIONAL' : severityLabel(item.severity).toUpperCase()) + ']');
        lines.push('');
        lines.push('- **Observed:** ' + observationFor(item));
        evidenceFor(item).forEach(function (e) { lines.push('- **Evidence:** ' + e); });
        if (impactFor(item)) lines.push('- **Why it matters:** ' + impactFor(item));
        if (riskFor(item)) lines.push('- **Risk if not addressed:** ' + riskFor(item));
        lines.push('');
        remediationFor(item).forEach(function (r) {
          if (r.heading) lines.push('**' + r.heading + '**');
          if (r.text) lines.push(r.text);
          r.steps.forEach(function (s, i) { lines.push((i + 1) + '. ' + s); });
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
        lines.push('**Verify:** ' + v.expect);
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
    navy: [22, 56, 43],
    navy2: [32, 74, 58],
    navy3: [22, 56, 43],
    teal: [180, 83, 9],
    tealDark: [146, 64, 14],
    ink: [28, 25, 23],
    slate: [68, 64, 60],
    muted: [120, 113, 108],
    faint: [168, 162, 154],
    line: [226, 220, 208],
    soft: [246, 243, 236],
    code: [243, 238, 230],
    paper: [255, 252, 247],
    white: [255, 255, 255],
    sand: [232, 214, 186],
    critical: [190, 18, 60],
    high: [194, 65, 12],
    medium: [161, 98, 7],
    low: [87, 83, 78],
    pass: [21, 128, 61],
    info: [67, 56, 202],
    none: [168, 162, 154]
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
    var TOP = 30;
    var BOTTOM = H - 22;
    var PT = 0.3528;
    var brand = snapshot.brand || {};
    var company = (brand.company || '').trim();
    var domain = snapshot.domain || '';
    var st = { y: TOP, dry: false, bar: null };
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

    function newPage() {
      var bar = st.bar;
      if (bar) { st.y = Math.min(st.y, BOTTOM); closeBar(); }
      doc.addPage();
      paintPaper();
      st.y = TOP;
      if (bar) bar.y0 = TOP;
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

    function chip(text, x, y, fg, bg) {
      var size = 6.8;
      var t = String(text).toUpperCase();
      var w = width(t, size, 'bold') + 0.25 * t.length + 3.8;
      if (!st.dry) {
        fill(bg);
        doc.roundedRect(x, y, w, 4.8, 1.1, 1.1, 'F');
        font(size, 'bold');
        color(fg);
        put(t, x + 1.9, y + 1.15, { charSpace: 0.25 });
      }
      return w;
    }

    function sevChip(sev, x, y, informational) {
      if (informational) return chip('Informational', x, y, C.info, tint(C.info, 0.88));
      var c = sevColor(sev);
      return chip(severityLabel(sev), x, y, c, tint(c, 0.86));
    }

    function codeBox(lines, x, w) {
      var size = 7.6;
      var pad = 2.6;
      var h = lineH(size, 1.4);
      var wrapped = [];
      lines.forEach(function (ln) {
        wrap(ln, size, 'normal', w - 2 * pad, 'courier').forEach(function (part) { wrapped.push(part); });
      });
      var boxH = wrapped.length * h + 2 * pad - 0.8;
      ensure(Math.min(boxH, BOTTOM - TOP));
      if (!st.dry) {
        fill(C.code);
        stroke(C.line);
        doc.setLineWidth(0.2);
        doc.roundedRect(x, st.y, w, boxH, 1.2, 1.2, 'FD');
      }
      var y = st.y + pad;
      wrapped.forEach(function (ln) {
        font(size, 'normal', 'courier');
        color(C.ink);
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
          fill(C.teal);
          doc.rect(x + 0.3, st.y + size * PT * 0.42, 1.3, 1.3, 'F');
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
        font(9, 'bold');
        color(C.tealDark);
        put(num, M, st.y, { charSpace: 0.5 });
        st.y += 5;
        font(18, 'bold');
        color(C.navy);
        put(title, M, st.y);
        st.y += 9;
        if (!st.dry) {
          fill(C.teal);
          doc.rect(M, st.y, 14, 0.9, 'F');
        }
        st.y += 6;
        if (intro) para(intro, { size: 9.5, color: C.muted, gap: 5 });
      };
      ensure(measure(draw) + (minAfter || 20));
      draw();
    }

    function subTitle(text) {
      ensure(18);
      font(11.5, 'bold');
      color(C.navy);
      put(text, M, st.y);
      st.y += 7;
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
      var left = 16;
      var panelX = 150;
      var contentW = panelX - left - 10;

      fill(C.paper);
      doc.rect(0, 0, W, H, 'F');
      fill(C.navy);
      doc.rect(panelX, 0, W - panelX, H, 'F');
      fill(C.teal);
      doc.rect(panelX - 1.6, 0, 1.6, H, 'F');

      // Spine: who prepared it, running top to bottom.
      var spineX = panelX + 8;
      var spineW = W - panelX - 16;
      var spineY = 22;
      if (logo) {
        var fitted = fitLogo(spineW - 6, 16);
        var cardW = fitted.w + 6;
        fill(C.white);
        doc.roundedRect(spineX, spineY, cardW, 22, 1.5, 1.5, 'F');
        drawLogo(spineX + 3, spineY + 3, fitted.w, 16);
        spineY += 30;
      }
      font(7, 'bold');
      color(C.sand);
      put(company ? 'PREPARED BY' : 'REPORT', spineX, spineY, { charSpace: 0.4 });
      spineY += 6;
      var nameLines = wrap(company || 'Website health report', 12, 'bold', spineW);
      nameLines.forEach(function (ln) {
        font(12, 'bold');
        color(C.white);
        put(ln, spineX, spineY);
        spineY += 5.4;
      });

      font(7, 'bold');
      color(C.sand);
      put('CONFIDENTIAL', spineX, 268, { charSpace: 0.5 });
      font(7.5, 'normal');
      color(C.sand);
      wrap('For the owner of ' + domain + '.', 7.5, 'normal', spineW).forEach(function (ln, i) {
        put(ln, spineX, 274 + i * 3.6);
      });

      // Main column.
      st.y = 24;
      label('Passive external check', left, { color: C.teal, size: 8, charSpace: 0.7, after: 8 });
      font(30, 'bold');
      color(C.navy);
      put('Website', left, st.y);
      put('health report', left, st.y + 12);
      st.y += 28;
      var dSize = 15;
      while (dSize > 9 && width(domain, dSize, 'bold', 'courier') > contentW) dSize -= 0.5;
      font(dSize, 'bold', 'courier');
      color(C.teal);
      put(domain, left, st.y);
      st.y += dSize * 0.45 + 6;
      fill(C.teal);
      doc.rect(left, st.y, 28, 1.1, 'F');
      st.y += 12;

      label('Overall result', left, { color: C.muted, after: 5 });
      var head = snapshot.headline;
      fill(head.severity ? sevColor(head.severity) : C.pass);
      doc.circle(left + 2.2, st.y + 3.4, 2.1, 'F');
      font(16, 'bold');
      color(C.navy);
      put(head.text, left + 8, st.y + 0.4);
      st.y += 16;

      var tileW = (contentW - 9) / 4;
      SEV_ORDER.forEach(function (sev, i) {
        var tx = left + i * (tileW + 3);
        font(20, 'bold');
        color(snapshot.counts[sev] ? C.navy : C.faint);
        put(String(snapshot.counts[sev]), tx, st.y);
        fill(sevColor(sev));
        doc.rect(tx, st.y + 9.2, 12, 1.1, 'F');
        font(7, 'bold');
        color(C.muted);
        put(severityLabel(sev).toUpperCase(), tx, st.y + 12.4, { charSpace: 0.35 });
      });
      st.y += 22;
      if (snapshot.counts.informational) {
        font(8, 'normal');
        color(C.muted);
        put('Plus ' + plural(snapshot.counts.informational, 'informational observation') + ', recorded for context only.', left, st.y);
        st.y += 8;
      }

      st.y += 6;
      var cov = snapshot.coverage;
      var cells = [
        ['Assessment date', formatLongDate(snapshot.startedAt) || '-'],
        ['Time of check', formatTimeUtc(snapshot.startedAt) || '-'],
        ['Check profile', snapshot.profileLabel],
        ['Duration', formatDuration(snapshot.durationMs)],
        ['Checks completed', cov.completed + ' of ' + cov.requested],
        ['Report ID', snapshot.investigationId || '-']
      ];
      var colW = contentW / 2;
      cells.forEach(function (cell, i) {
        var cx = left + (i % 2) * colW;
        var cy = st.y + Math.floor(i / 2) * 16;
        font(6.6, 'bold');
        color(C.teal);
        put(cell[0].toUpperCase(), cx, cy, { charSpace: 0.35 });
        var mono = cell[0] === 'Report ID';
        var vs = 10;
        while (vs > 6.5 && width(cell[1], vs, 'bold', mono ? 'courier' : 'helvetica') > colW - 6) vs -= 0.4;
        font(vs, 'bold', mono ? 'courier' : 'helvetica');
        color(C.ink);
        put(cell[1], cx, cy + 4.6);
      });

      var tocY = 218;
      font(7, 'bold');
      color(C.teal);
      put('IN THIS REPORT', left, tocY, { charSpace: 0.4 });
      ['01   Executive summary', '02   Priority actions', '03   Security posture', '04   Detailed findings', '05   Scope and method'].forEach(function (line, i) {
        font(9.5, 'normal');
        color(C.navy);
        put(line, left, tocY + 6 + i * 5.2);
      });

      var dl = wrap(snapshot.disclaimer, 7.4, 'normal', contentW);
      font(7.4, 'normal');
      color(C.muted);
      dl.forEach(function (ln, i) { put(ln, left, 274 + i * 3.4); });
    }

    /* ----- executive summary ----- */

    function executiveSummary() {
      sectionTitle('01', 'Executive summary');
      summaryParagraphs(snapshot).forEach(function (p) { para(p, { size: 10, color: C.slate, gap: 3.2, lh: 1.5 }); });
      st.y += 2;

      var cov = snapshot.coverage;
      var issueTotal = SEV_ORDER.reduce(function (n, s) { return n + snapshot.counts[s]; }, 0);
      var tiles = [
        ['Issues to address', String(issueTotal), null],
        ['Highest severity', snapshot.headline.severity ? severityLabel(snapshot.headline.severity) : 'None', snapshot.headline.severity],
        ['Checks completed', cov.completed + ' / ' + cov.requested, null],
        ['Check duration', formatDuration(snapshot.durationMs), null]
      ];
      var tw = (CW - 3 * 4) / 4;
      ensure(26);
      tiles.forEach(function (t, i) {
        var tx = M + i * (tw + 4);
        fill(C.soft);
        stroke(C.line);
        doc.setLineWidth(0.2);
        doc.roundedRect(tx, st.y, tw, 21, 1.5, 1.5, 'FD');
        font(6.8, 'bold');
        color(C.muted);
        put(t[0].toUpperCase(), tx + 4, st.y + 4, { charSpace: 0.3 });
        font(15, 'bold');
        color(t[2] ? sevColor(t[2]) : C.navy);
        put(t[1], tx + 4, st.y + 10);
      });
      st.y += 21 + 7;

      // Severity distribution bar.
      if (issueTotal) {
        ensure(18);
        label('Issues by severity', M, { color: C.muted, after: 4.5 });
        var x = M;
        SEV_ORDER.forEach(function (sev) {
          var n = snapshot.counts[sev];
          if (!n) return;
          var w = CW * n / issueTotal;
          fill(sevColor(sev));
          doc.rect(x, st.y, w, 3.4, 'F');
          x += w;
        });
        st.y += 6.5;
        var lx = M;
        SEV_ORDER.forEach(function (sev) {
          fill(sevColor(sev));
          doc.rect(lx, st.y + 0.6, 2.6, 2.6, 'F');
          font(8, 'normal');
          color(C.slate);
          var t = severityLabel(sev) + '  ' + snapshot.counts[sev];
          put(t, lx + 4, st.y);
          lx += width(t, 8) + 12;
        });
        st.y += 9;
      }

      if (cov.failed || cov.skipped) {
        var names = cov.failIds.concat(cov.skipIds).map(function (id) { return (MODULES[id] && MODULES[id].label) || id; });
        callout('Coverage gap', 'These checks did not complete, so the related areas were not evaluated: ' + joinList(names) + '.', C.medium);
      }
    }

    function callout(title, text, accent) {
      var x = M + 5;
      var w = CW - 9;
      var body = function () {
        st.y += 3.6;
        label(title, x, { color: accent, after: 4.6 });
        para(text, { x: x, w: w, size: 9, color: C.slate, gap: 0 });
        st.y += 3.4;
      };
      var h = measure(body);
      ensure(h);
      if (!st.dry) {
        fill(tint(accent, 0.92));
        doc.rect(M, st.y, CW, h, 'F');
        fill(accent);
        doc.rect(M, st.y, 1.1, h, 'F');
      }
      body();
      st.y += 5;
    }

    /* ----- priority actions ----- */

    function priorityActions() {
      st.y += 4;
      sectionTitle('02', 'Priority actions', 'The confirmed issues to fix first, ordered by severity. Each one is covered in full, with fix steps and a verification command, under Detailed findings.', 42);
      if (!snapshot.focus.length) {
        callout('Nothing urgent', snapshot.findingsCount === 0
          ? 'No issues were found in the completed checks.'
          : 'No confirmed high or medium priority issues. The remaining low-priority items are listed under Detailed findings.', C.pass);
      }
      snapshot.focus.forEach(function (item, idx) {
        var x = M + 15;
        var w = CW - 20;
        var body = function () {
          st.y += 4.5;
          var cx = x;
          cx += sevChip(item.severity, cx, st.y) + 2;
          var eff = effortFor(item);
          if (eff) cx += chip('Effort: ' + eff, cx, st.y, C.slate, C.line) + 2;
          font(7.5, 'bold', 'courier');
          color(C.muted);
          put(item.ref, M + CW - 4, st.y + 1, { align: 'right' });
          st.y += 7.5;
          wrap(titleFor(item), 12, 'bold', w).forEach(function (ln) {
            font(12, 'bold');
            color(C.navy);
            put(ln, x, st.y);
            st.y += lineH(12, 1.3);
          });
          st.y += 1.5;
          para(observationFor(item), { x: x, w: w, size: 9.2, color: C.slate, gap: 2.2 });
          var step = nextStepFor(item);
          if (step) {
            label('First step', x, { after: 4.2 });
            para(step, { x: x, w: w, size: 9.2, color: C.ink, gap: 0 });
          }
          st.y += 4;
        };
        var h = measure(body);
        ensure(h);
        if (!st.dry) {
          fill(C.soft);
          stroke(C.line);
          doc.setLineWidth(0.2);
          doc.roundedRect(M, st.y, CW, h, 1.6, 1.6, 'FD');
          fill(sevColor(item.severity));
          doc.rect(M, st.y + 1.6, 1.1, h - 3.2, 'F');
          fill(C.teal);
          doc.roundedRect(M + 5, st.y + 5, 7, 7, 1.2, 1.2, 'F');
          font(10, 'bold');
          color(C.white);
          doc.text(String(idx + 1), M + 8.5, st.y + 8.5, { align: 'center', baseline: 'middle' });
        }
        body();
        st.y += 4;
      });

      if (snapshot.needsVerify.length) {
        callout('Needs verification', 'Evidence for these items is incomplete, so confirm them before acting: ' +
          snapshot.needsVerify.map(function (i) { return titleFor(i); }).join('; ') + '.', C.info);
      }
    }

    /* ----- posture table ----- */

    function postureTable() {
      if (!snapshot.posture.length) return;
      st.y += 4;
      sectionTitle('03', 'Security posture overview', 'What each completed check observed. Pass means nothing was flagged; it is not a guarantee.', 30);
      var cols = [24, 38, CW - 24 - 38 - 29, 29];
      var size = 8.4;
      var h = lineH(size, 1.35);

      function header() {
        fill(C.navy);
        doc.rect(M, st.y, CW, 7.5, 'F');
        font(7, 'bold');
        color(C.white);
        var hx = M;
        ['Area', 'Check', 'Observed result', 'Status'].forEach(function (t, i) {
          put(t.toUpperCase(), hx + 2.5, st.y + 2.5, { charSpace: 0.3 });
          hx += cols[i];
        });
        st.y += 7.5;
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
        if (idx % 2 === 1) {
          fill(C.soft);
          doc.rect(M, st.y, CW, rowH, 'F');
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

        var sc = row.status === 'pass' ? C.pass : (row.status === 'info' || row.status === 'review') ? C.info : row.status === 'not_checked' ? C.none : sevColor(row.severity);
        var saved = st.y;
        chip(postureStatusLabel(row), M + cols[0] + cols[1] + cols[2] + 2.5, saved + 1.6, sc, tint(sc, 0.86));
        st.y = saved + rowH;
      });
      stroke(C.line);
      doc.setLineWidth(0.25);
      doc.line(M, st.y, M + CW, st.y);
      st.y += 6;
    }

    /* ----- detailed findings ----- */

    function findingBlock(item) {
      var x = M + 6;
      var w = CW - 8;

      var headerBody = function () {
        st.y += 4;
        var cx = x;
        font(8, 'bold', 'courier');
        color(C.muted);
        put(item.ref, cx, st.y + 0.9);
        cx += width(item.ref, 8, 'bold', 'courier') + 3;
        cx += sevChip(item.severity, cx, st.y, item.informational) + 2;
        var conf = confidenceOf(item);
        cx += chip(conf === 'partial' ? 'Partial evidence' : 'Confirmed', cx, st.y,
          conf === 'partial' ? C.medium : C.tealDark, conf === 'partial' ? tint(C.medium, 0.88) : tint(C.tealDark, 0.9)) + 2;
        var eff = effortFor(item);
        if (eff) chip('Effort: ' + eff, cx, st.y, C.slate, C.line);
        var area = areaFor(item);
        if (area) {
          font(7.5, 'normal');
          color(C.muted);
          put(area, M + CW - 4, st.y + 1, { align: 'right' });
        }
        st.y += 8;
        wrap(titleFor(item), 13, 'bold', w - 4).forEach(function (ln) {
          font(13, 'bold');
          color(C.navy);
          put(ln, x, st.y);
          st.y += lineH(13, 1.3);
        });
        st.y += 2.5;
      };

      var hh = measure(headerBody);
      ensure(hh + 30);
      if (!st.dry) {
        fill(C.soft);
        doc.rect(M, st.y, CW, hh, 'F');
      }
      st.bar = { x: M, y0: st.y, color: item.informational ? C.info : sevColor(item.severity) };
      headerBody();
      st.y += 4;

      function section(title, fn) {
        ensure(14);
        label(title, x, { after: 4.6 });
        fn();
        st.y += 1.2;
      }

      section('Observed', function () { para(observationFor(item), { x: x, w: w, size: 9.5, color: C.ink }); });
      var ev = evidenceFor(item);
      if (ev.length) section('Evidence from the check', function () { bullets(ev, x); });
      var impact = impactFor(item);
      var urgency = urgencyFor(item);
      if (impact || urgency) {
        section('Why it matters', function () {
          if (impact) para(impact, { x: x, w: w });
          if (urgency) para('Urgency: ' + urgency, { x: x, w: w, style: 'italic', color: C.muted });
        });
      }
      var risk = riskFor(item);
      if (risk) section('Risk if not addressed', function () { para(risk, { x: x, w: w }); });

      var rem = remediationFor(item);
      if (rem.length) {
        section('How to fix', function () {
          rem.forEach(function (r) {
            if (r.heading) {
              ensure(12);
              font(9.5, 'bold');
              color(C.navy);
              put(r.heading, x, st.y);
              st.y += 5;
            }
            if (r.text) para(r.text, { x: x, w: w, gap: 1.6 });
            if (r.steps.length) bullets(r.steps, x, { numbered: true });
          });
        });
      }
      var ex = exampleFor(item);
      if (ex.length) section('Example configuration', function () { codeBox(ex, x, w); });
      var v = verifyFor(item, domain);
      section('How to verify', function () {
        if (v.commands.length) codeBox(v.commands, x, w);
        para('Expected: ' + v.expect, { x: x, w: w, size: 9 });
      });
      var refs = referencesFor(item);
      if (refs.length) {
        section('References', function () {
          refs.forEach(function (r) {
            ensure(4.5);
            font(8, 'normal');
            color(C.tealDark);
            if (!st.dry) doc.textWithLink(pdfText(r), x, st.y + 2.8, { url: r });
            st.y += 4.4;
          });
        });
      }
      st.y += 1;
      closeBar();
      st.bar = null;
      st.y += 9;
    }

    function detailedFindings() {
      if (st.y > TOP + 110) newPage();
      else st.y += 8;
      sectionTitle('04', 'Detailed findings', 'Every flagged issue, most severe first. Each entry records what was observed, why it matters, how to fix it and how to confirm the fix.', 60);
      if (!snapshot.lists.all.length) {
        callout('No findings', 'No issues were found in the completed checks.', C.pass);
        return;
      }
      snapshot.lists.all.forEach(findingBlock);
    }

    /* ----- scope and method ----- */

    function scopeAndMethod() {
      newPage();
      sectionTitle('05', 'Scope, method and limitations');
      subTitle('Checks performed');
      var cov = snapshot.coverage;
      var cols = [44, CW - 44 - 26, 26];
      var size = 8.4;
      var h = lineH(size, 1.35);
      fill(C.navy);
      doc.rect(M, st.y, CW, 7.5, 'F');
      font(7, 'bold');
      color(C.white);
      put('CHECK', M + 2.5, st.y + 2.5, { charSpace: 0.3 });
      put('WHAT IT COVERS', M + cols[0] + 2.5, st.y + 2.5, { charSpace: 0.3 });
      put('STATUS', M + cols[0] + cols[1] + 2.5, st.y + 2.5, { charSpace: 0.3 });
      st.y += 7.5;
      cov.requestedIds.forEach(function (id, idx) {
        var m = MODULES[id] || { label: humanizeId(id), covers: '' };
        var ls = wrap(m.covers, size, 'normal', cols[1] - 5);
        var rowH = Math.max(1, ls.length) * h + 3.4;
        ensure(rowH);
        if (idx % 2 === 1) {
          fill(C.soft);
          doc.rect(M, st.y, CW, rowH, 'F');
        }
        font(size, 'bold');
        color(C.ink);
        put(m.label, M + 2.5, st.y + 1.7);
        font(size, 'normal');
        color(C.slate);
        ls.forEach(function (ln, i) { put(ln, M + cols[0] + 2.5, st.y + 1.7 + i * h); });
        var status = cov.okIds.indexOf(id) !== -1 ? ['Completed', C.pass] : cov.failIds.indexOf(id) !== -1 ? ['Failed', C.critical] : ['Skipped', C.none];
        chip(status[0], M + cols[0] + cols[1] + 2.5, st.y + (rowH - 4.8) / 2, status[1], tint(status[1], 0.86));
        st.y += rowH;
      });
      stroke(C.line);
      doc.setLineWidth(0.25);
      doc.line(M, st.y, M + CW, st.y);
      st.y += 8;

      subTitle('Severity and confidence');
      var defs = SEVERITY_DEFINITIONS.map(function (d) { return { chipFn: function (y) { sevChip(d[0], M, y); }, text: d[1] }; }).concat([
        { chipFn: function (y) { chip('Confirmed', M, y, C.tealDark, tint(C.tealDark, 0.9)); }, text: 'The check observed the issue directly.' },
        { chipFn: function (y) { chip('Partial evidence', M, y, C.medium, tint(C.medium, 0.88)); }, text: 'Part of the supporting data was missing. Verify before acting.' },
        { chipFn: function (y) { sevChip(null, M, y, true); }, text: 'Recorded for context. Not counted as an issue and not ranked as a priority.' }
      ]);
      defs.forEach(function (d) {
        var ls = wrap(d.text, 9, 'normal', CW - 32);
        ensure(ls.length * lineH(9) + 3);
        d.chipFn(st.y);
        font(9, 'normal');
        color(C.slate);
        ls.forEach(function (ln, i) { put(ln, M + 32, st.y + 0.6 + i * lineH(9)); });
        st.y += Math.max(6.4, ls.length * lineH(9) + 2.2);
      });
      st.y += 6;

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
      var body = function () {
        st.y += 4.5;
        label('Report details', M + 6, { color: C.tealDark, after: 6 });
        rows.forEach(function (r) {
          font(8.6, 'bold');
          color(C.muted);
          put(r[0], M + 6, st.y);
          font(8.6, r[0] === 'Report ID' || r[0] === 'Domain' ? 'bold' : 'normal', r[0] === 'Report ID' || r[0] === 'Domain' ? 'courier' : 'helvetica');
          color(C.ink);
          put(r[1], M + 40, st.y);
          st.y += 5.2;
        });
        st.y += 2;
        para(snapshot.disclaimer, { x: M + 6, w: CW - 12, size: 8.4, color: C.muted, gap: 0 });
        st.y += 4;
      };
      var h = measure(body);
      ensure(h);
      if (!st.dry) {
        fill(C.soft);
        stroke(C.line);
        doc.setLineWidth(0.2);
        doc.roundedRect(M, st.y, CW, h, 1.6, 1.6, 'FD');
        fill(C.navy);
        doc.rect(M, st.y + 1.6, 1.1, h - 3.2, 'F');
      }
      body();
    }

    /* ----- running header and footer ----- */

    function chrome() {
      var total = doc.getNumberOfPages();
      for (var p = 2; p <= total; p++) {
        doc.setPage(p);
        var hx = M;
        if (logo) {
          var s = drawLogo(M, 9.5, 24, 7);
          if (s) hx = M + s.w + 3.5;
        }
        font(8.5, 'bold');
        color(C.navy);
        put(company || 'Website Security & Health Report', hx, 11.2);
        font(8, 'normal', 'courier');
        color(C.muted);
        doc.text(pdfText(domain), W - M, 11.4, { align: 'right', baseline: 'top' });
        stroke(C.teal);
        doc.setLineWidth(0.45);
        doc.line(M, 19.4, W - M, 19.4);

        stroke(C.line);
        doc.setLineWidth(0.3);
        doc.line(M, H - 14.5, W - M, H - 14.5);
        font(7.2, 'normal');
        color(C.muted);
        put((formatLongDate(snapshot.startedAt) ? 'Checked ' + formatLongDate(snapshot.startedAt) : 'Website health report') +
          (snapshot.investigationId ? '  |  ' + snapshot.investigationId : ''), M, H - 11.5);
        doc.text('CONFIDENTIAL', W / 2, H - 11.5, { align: 'center', baseline: 'top' });
        doc.text('Page ' + p + ' of ' + total, W - M, H - 11.5, { align: 'right', baseline: 'top' });
      }
    }

    cover();
    doc.addPage();
    paintPaper();
    st.y = TOP;
    executiveSummary();
    priorityActions();
    postureTable();
    detailedFindings();
    scopeAndMethod();
    chrome();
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
