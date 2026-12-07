<?php
$current_slug = 'learn';
$page_title = 'How to Read a Website Health Report — sky-health-check';
$page_desc = 'Learn how to interpret each section of the sky-health-check Website Health Check report — priority issues, SSL, DNS, email, headers, and performance findings.';
$page_url = 'https://www.example.com/learn/how-to-read-website-health-report/';
$canonical = 'https://www.example.com/learn/how-to-read-website-health-report/';
$jsonld = '{"@context":"https://schema.org","@type":"Article","headline":"How to Read a Website Health Report","url":"https://www.example.com/learn/how-to-read-website-health-report/","description":"Guide to interpreting Website Health Check report sections and findings.","publisher":{"@type":"Organization","name":"sky-health-check","url":"https://www.example.com"}}';
?>
<?php include '../../_includes/head.php'; ?>
<?php include '../../_includes/learn-article-styles.php'; ?>

<div class="tool-content" style="max-width:740px;margin:0 auto">

  <div class="breadcrumb">
    <a href="/">Home</a><span>›</span>
    <a href="/learn/">Learn</a><span>›</span>
    How to Read a Health Report
  </div>

  <h1>How to Read a Website Health Report</h1>
  <p class="intro">The <a href="/website-investigation/">Website Health Check</a> turns technical signals into a structured report you can act on without a networking degree. This guide explains what each section means, how severity levels work, and what to do when a finding looks alarming but is actually expected for your setup.</p>

  <div class="learn-section">
    <h2>Report Layout at a Glance</h2>
    <p>When you submit a domain, the report opens with a summary of overall health and a short list of <strong>priority issues</strong> — problems that affect security, availability, or email delivery right now. Below that, individual modules break down SSL, DNS, email authentication, security headers, robots.txt, and page performance.</p>
    <p>Each module uses plain-language explanations alongside technical evidence. You do not need to parse raw certificate dumps or DNS zone files; the report highlights what passed, what failed, and why it matters. An action checklist at the end collects concrete next steps you can hand to a developer or tackle yourself in the DNS panel.</p>
    <p>Results reflect a point-in-time snapshot from our servers. Re-run the check after you make changes — DNS propagation and CDN cache updates can take minutes to hours before the public view matches your edits.</p>
  </div>

  <div class="learn-section">
    <h2>Understanding Priority Issues vs. Other Findings</h2>
    <p><strong>Priority issues</strong> deserve attention before you ignore anything else. Examples include an expired SSL certificate, MX records that do not resolve, or a complete absence of SPF when you send business email from the domain. These directly break trust, mail delivery, or visitor access.</p>
    <p><strong>Other findings</strong> are improvements worth scheduling but not emergencies. A missing <code>Permissions-Policy</code> header or a slightly slow time-to-first-byte will not take your site offline today, but fixing them hardens security and improves experience over time.</p>
    <p>Do not treat every yellow indicator as a crisis. A brochure site on a managed platform may deliberately omit advanced headers your host controls at the edge. Read the explanation text — it often notes whether a gap is a hard failure or a best-practice recommendation.</p>
    <p>When sharing the report with a contractor, forward the priority section first. It sets scope: fix what is broken, then discuss enhancements.</p>
  </div>

  <div class="learn-section">
    <h2>SSL and HTTPS Section</h2>
    <p>The SSL module inspects the certificate presented on port 443 for the hostname you entered. It reports validity dates, issuer, hostname coverage (Subject Alternative Names), and whether the connection negotiates modern TLS versions.</p>
    <p>What to look for:</p>
    <ul>
      <li><strong>Valid and trusted</strong> — Green status means browsers will not show certificate warnings for this hostname.</li>
      <li><strong>Hostname match</strong> — A cert issued only for <code>www.example.com</code> will fail on the bare apex unless you redirect consistently.</li>
      <li><strong>Expiry horizon</strong> — Certificates nearing expiration trigger warnings so you can renew before visitors see errors.</li>
      <li><strong>Protocol support</strong> — Outdated TLS 1.0 or 1.1 support is flagged because it weakens encryption for all visitors.</li>
    </ul>
    <p>If SSL fails but the site loads in your browser, you may be hitting a CDN edge certificate while the origin is misconfigured, or testing a different hostname than you entered. Re-run the check with the exact URL customers use.</p>
  </div>

  <div class="learn-section">
    <h2>DNS Section</h2>
    <p>The DNS module queries public resolvers for A, AAAA, CNAME, NS, and relevant TXT records. It surfaces mismatches that cause downtime after migrations — for example, an A record still pointing at a decommissioned server IP.</p>
    <p>Key interpretations:</p>
    <ul>
      <li><strong>Resolution success</strong> — If the domain does not resolve at all, nothing else in the stack can work until nameservers and A/AAAA records are corrected.</li>
      <li><strong>Nameserver consistency</strong> — NS records should match the provider whose panel you edit. Changing records at the registrar while nameservers point to Cloudflare (or vice versa) is a frequent source of confusion.</li>
      <li><strong>Multiple A records</strong> — Can indicate load balancing or a mistake, depending on intent. The report notes what we found so you can compare against documentation.</li>
    </ul>
    <p>DNS changes are not instant. If you just updated a record, wait for TTL expiry and run the health check again before assuming the fix failed.</p>
  </div>

  <div class="learn-section">
    <h2>Email Authentication Section</h2>
    <p>This module covers MX records plus SPF, DKIM, and DMARC — the combination that routes inbound mail and authenticates outbound messages. It is often the most valuable part of the report for small businesses who verified SSL but never touched email DNS.</p>
    <p>How to read common results:</p>
    <ul>
      <li><strong>Missing MX</strong> — You may not receive mail at this domain. Confirm whether email is intentional; some domains send only marketing mail from a subdomain.</li>
      <li><strong>SPF failures or gaps</strong> — Too many <code>include:</code> mechanisms, or no SPF at all, hurts deliverability. The report explains whether a record exists and if syntax looks valid.</li>
      <li><strong>DKIM not found</strong> — Common if you have not enabled signing in Google Workspace or Microsoft 365. Follow your provider's setup wizard, then re-check.</li>
      <li><strong>DMARC absent or weak</strong> — Without DMARC, receivers have no policy for handling spoofed messages claiming to be from you.</li>
    </ul>
    <p>Email auth is cumulative. Passing SPF alone is not enough; align SPF, DKIM, and DMARC for strong protection and inbox placement.</p>
  </div>

  <div class="learn-section">
    <h2>Security Headers and robots.txt</h2>
    <p>The security headers module lists HTTP response headers that harden browsers against common attacks: HSTS, Content-Security-Policy, X-Frame-Options, X-Content-Type-Options, Referrer-Policy, and others. Missing headers are flagged with context — some are critical for high-risk applications, others are incremental hardening for marketing sites.</p>
    <p>The robots.txt module fetches your live crawl rules file. It shows whether you block all crawlers (<code>Disallow: /</code>), allow indexing, and reference a sitemap. A leftover staging <code>robots.txt</code> is a silent SEO killer; this section catches it quickly.</p>
    <p>If you use a CDN or managed host, headers may be set at the edge rather than origin. A missing header in the report might mean you need to enable it in Cloudflare, Vercel, or your server config — not that your application code is wrong.</p>
  </div>

  <div class="learn-section">
    <h2>Performance and Full-Check Extras</h2>
    <p>The performance section measures how quickly your homepage responds from our test location — typically time to first byte and total load indicators. Slow results often trace to unoptimized hosting, missing compression, or heavy third-party scripts rather than DNS or SSL problems.</p>
    <p><strong>Full check</strong> adds network routing and a check that the site answers on HTTP and HTTPS. It does not look at other services. A missing answer can mean the site is down, or that a firewall accepts some visitors and not the checker.</p>
    <p>Performance findings help you prioritize hosting and caching. They rarely block launch the way a broken certificate does.</p>
  </div>

  <div class="learn-section">
    <h2>Using the Action Checklist</h2>
    <p>The closing checklist distills findings into tasks: renew a certificate, add a DMARC record, enable HSTS, fix an A record. Use it as a work ticket list — each item maps to a specific layer you or your developer can fix independently.</p>
    <p>After completing changes, re-run the <a href="/website-investigation/">Website Health Check</a> to confirm priority issues cleared. Keep a copy of reports before and after major migrations; they are useful evidence when disputing whether a hosting transfer was completed correctly.</p>
    <p>If a finding persists but you believe it is a false positive, check whether you tested the right hostname, whether a CDN masks origin behavior, and whether your DNS panel matches public resolvers. When in doubt, share the technical evidence block from the relevant module with your host's support team.</p>
  </div>

  <div class="learn-section">
    <h2>Run a Health Check and Follow Along</h2>
    <p>The best way to learn the report format is to generate one for your own domain. Enter a URL below and refer back to this guide section by section.</p>
    <a href="/website-investigation/" class="learn-cta">Run Website Health Check →</a>
  </div>

</div>


<?php include '../../_includes/footer.php'; ?>
