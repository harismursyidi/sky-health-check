<?php
$current_slug = 'learn';
$page_title = 'Website Security Checklist — sky-health-check';
$page_desc = 'A practical security checklist for website owners and developers — SSL, headers, DNS, authentication, backups, and monitoring.';
$page_url = 'https://www.example.com/learn/website-security-checklist/';
$canonical = 'https://www.example.com/learn/website-security-checklist/';
$jsonld = '{"@context":"https://schema.org","@type":"Article","headline":"Website Security Checklist: 15 Things to Audit","url":"https://www.example.com/learn/website-security-checklist/","description":"Practical security checklist for website owners and developers.","publisher":{"@type":"Organization","name":"sky-health-check","url":"https://www.example.com"}}';
?>
<?php include '../../_includes/head.php'; ?>

<style>
.learn-section {
  margin-bottom: 2rem;
  padding-bottom: 1.5rem;
  border-bottom: 1px solid var(--border, #1e1e2a);
}
.learn-section:last-of-type { border-bottom: none; }
.learn-section h2 {
  font-size: 1.35rem;
  font-weight: 700;
  color: var(--text);
  margin-bottom: 0.75rem;
}
.learn-section h3 {
  font-size: 1.1rem;
  font-weight: 600;
  color: var(--text);
  margin: 1.25rem 0 0.5rem;
}
.learn-section p {
  color: var(--text);
  line-height: 1.7;
  margin-bottom: 0.75rem;
}
.learn-section ul, .learn-section ol {
  color: var(--text);
  padding-left: 0.5rem;
  margin-bottom: 0.75rem;
  list-style: none;
}
.learn-section li {
  margin-bottom: 0.5rem;
  line-height: 1.65;
  padding-left: 1.5rem;
  position: relative;
}
.learn-section li::before {
  content: '✓';
  position: absolute;
  left: 0;
  color: #4ade80;
  font-weight: 700;
}
.learn-section code {
  background: var(--code-bg, #14141e);
  padding: 2px 6px;
  border-radius: 4px;
  font-family: 'JetBrains Mono', monospace;
  font-size: 0.88em;
  color: var(--cyan);
}
.learn-section .cta-link {
  display: inline-block;
  margin-top: 1rem;
  padding: 10px 24px;
  background: var(--cyan);
  color: #fff;
  border-radius: 8px;
  text-decoration: none;
  font-weight: 600;
  font-size: 0.95rem;
  transition: opacity 0.2s;
}
.learn-section .cta-link:hover { opacity: 0.85; }
.breadcrumb { margin-bottom: 1.5rem; font-size: 0.88rem; color: var(--text2); }
.breadcrumb a { color: var(--cyan); text-decoration: none; }
.breadcrumb a:hover { text-decoration: underline; }
.breadcrumb span { margin: 0 6px; color: var(--text3); }
</style>

<div class="tool-content" style="max-width:740px;margin:0 auto">

<div class="breadcrumb">
  <a href="/">Home</a><span>›</span>
  <a href="/tools/">Tools</a><span>›</span>
  <a href="/learn/">Learn</a><span>›</span>
  Website Security Checklist
</div>

<h1 style="font-size:1.85rem;font-weight:800;margin-bottom:0.5rem;">Website Security Checklist</h1>
<p style="color:var(--text2,#888);margin-bottom:2rem;">15 practical things every website owner should audit. Run through this list quarterly.</p>

<div class="learn-section">
  <h2>HTTPS and SSL</h2>
  <ul>
    <li>Valid SSL certificate installed and not expired</li>
    <li>HTTP redirects to HTTPS automatically (301 redirect)</li>
    <li><code>Strict-Transport-Security</code> header enabled with a reasonable max-age</li>
    <li>No mixed content warnings (all resources loaded over HTTPS)</li>
    <li>Certificate chain is complete (intermediate certs included)</li>
  </ul>
</div>

<div class="learn-section">
  <h2>Security Headers</h2>
  <ul>
    <li><code>Content-Security-Policy</code> set — restricts script and resource sources to prevent XSS</li>
    <li><code>X-Frame-Options</code> set to DENY or SAMEORIGIN — prevents clickjacking</li>
    <li><code>X-Content-Type-Options: nosniff</code> — stops MIME type sniffing</li>
    <li><code>Referrer-Policy</code> set (recommend <code>strict-origin-when-cross-origin</code>)</li>
    <li><code>Permissions-Policy</code> disables unused browser features</li>
  </ul>
</div>

<div class="learn-section">
  <h2>DNS Configuration</h2>
  <ul>
    <li>DNSSEC enabled on your domain for integrity verification</li>
    <li>A/AAAA records point to the correct servers</li>
    <li>MX records configured correctly for email delivery</li>
    <li>SPF, DKIM, and DMARC records set up for email authentication</li>
    <li>No open DNS resolvers exposed on your infrastructure</li>
  </ul>
</div>

<div class="learn-section">
  <h2>Authentication and Access</h2>
  <ul>
    <li>All accounts use strong, unique passwords (12+ characters)</li>
    <li>Multi-factor authentication (MFA) enabled on all admin accounts</li>
    <li>No default credentials left on any service or device</li>
    <li>Admin panels and sensitive endpoints not publicly exposed if possible</li>
    <li>Session management uses secure, HttpOnly, SameSite cookies</li>
  </ul>
</div>

<div class="learn-section">
  <h2>Software and Code</h2>
  <ul>
    <li>CMS, plugins, themes, and dependencies up to date</li>
    <li>Unused plugins, themes, and extensions removed</li>
    <li>Server and application version numbers hidden from response headers and error pages</li>
    <li>Debug mode disabled in production</li>
    <li>Error pages don't leak stack traces or database information</li>
  </ul>
</div>

<div class="learn-section">
  <h2>Server Configuration</h2>
  <ul>
    <li>Directory listing disabled on web server</li>
    <li>File upload restrictions in place (allowed extensions, size limits)</li>
    <li>Unnecessary ports closed or firewalled</li>
    <li>SSH uses key-based authentication, not passwords</li>
    <li>Database not accessible from the public internet</li>
  </ul>
</div>

<div class="learn-section">
  <h2>Backups</h2>
  <ul>
    <li>Automated backups running on a regular schedule</li>
    <li>Backups stored offsite or in a separate location from the server</li>
    <li>Restore process tested and documented</li>
    <li>Database dumps included in backups</li>
  </ul>
</div>

<div class="learn-section">
  <h2>Monitoring</h2>
  <ul>
    <li>Uptime monitoring active with alerts for downtime</li>
    <li>SSL certificate expiry alerts configured (at least 30 days before)</li>
    <li>Server logs reviewed periodically for suspicious activity</li>
    <li>Failed login attempts monitored and rate-limited</li>
  </ul>
</div>

<div class="learn-section">
  <h2>How to run this checklist in practice</h2>
  <p>Treat the list as a quarterly ops ritual, not a one-time launch chore. Block 60–90 minutes: run an automated pass first, then fix what the report flags, then re-check.</p>
  <ol style="list-style:decimal;padding-left:1.25rem">
    <li style="padding-left:0.25rem"><strong>Baseline.</strong> Run the <a href="/website-investigation/">Website Health Check</a> on production and note SSL expiry, missing headers, and email auth gaps.</li>
    <li style="padding-left:0.25rem"><strong>DNS &amp; mail.</strong> Confirm A/AAAA and MX with <a href="/dns-lookup/">DNS Lookup</a>, then validate SPF/DKIM/DMARC with <a href="/mx-validator/">MX Validator</a>.</li>
    <li style="padding-left:0.25rem"><strong>Transport &amp; headers.</strong> Use <a href="/ssl-checker/">SSL Checker</a> and <a href="/security-headers/">Security Headers</a>; fix mixed content and missing HSTS/CSP before marketing pushes traffic.</li>
    <li style="padding-left:0.25rem"><strong>Reachability.</strong> Check that the site answers with <a href="/port-scanner/">Website Reachability</a> and review <a href="/robots-checker/">robots.txt</a> so staging paths are not accidentally crawlable.</li>
    <li style="padding-left:0.25rem"><strong>Access &amp; recovery.</strong> Verify MFA on admin accounts, confirm offsite backups restore, and test that HTTP→HTTPS redirects still return 301 after CDN changes.</li>
  </ol>
  <p>Document owners for each failing item (hosting, DNS, app). Re-run the health check after fixes so you have a clear before/after for audits or agency handoffs. Pair this page with the <a href="/learn/website-audit-before-launch/">pre-launch audit guide</a> when shipping a new site, and the <a href="/learn/post-migration-website-checklist/">post-migration checklist</a> after moving hosts.</p>
</div>

<div class="learn-section">
  <h2>Priority order when time is limited</h2>
  <p>If you only have fifteen minutes, prioritize controls that stop active abuse and data loss:</p>
  <ul>
    <li>HTTPS working end-to-end with no mixed content</li>
    <li>Admin MFA + no default passwords</li>
    <li>Offsite backup that you have actually restored once</li>
    <li>SPF + DMARC so attackers cannot easily spoof your domain mail</li>
    <li>Close unexpected open ports (databases, Redis, Docker APIs)</li>
  </ul>
  <p>Headers and CSP polish matter, but a publicly reachable database or missing backups will hurt more than a missing <code>Referrer-Policy</code>. Fix catastrophic exposure first, then iterate on hardening.</p>
</div>

<div class="learn-section">
  <h2>Audit Your Site Now</h2>
  <p>Start with a free <a href="/website-investigation/">Website Health Check</a> — one report covering SSL, DNS, email, security headers, and speed in plain English. For deeper dives on specific areas, use individual tools: <a href="/ssl-checker/">SSL check</a>, <a href="/security-headers/">security headers</a>, <a href="/dns-lookup/">DNS lookup</a>, or <a href="/port-scanner/">website reachability</a>.</p>
  <a href="/website-investigation/" class="cta-link">Run Website Health Check →</a>
</div>

</div>


<?php include '../../_includes/footer.php'; ?>
