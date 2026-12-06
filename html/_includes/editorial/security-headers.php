<h3>What the Security Headers analyzer checks</h3>
<p>HTTP security headers tell browsers how to handle your site: whether to force HTTPS, block clickjacking, restrict script sources, and prevent MIME sniffing. This tool fetches response headers from a live URL and grades your configuration against common best practices — including HSTS, Content-Security-Policy, X-Frame-Options, X-Content-Type-Options, Referrer-Policy, and Permissions-Policy.</p>

<h3>When to analyze security headers</h3>
<ul>
  <li>After launching a new site or web application</li>
  <li>Following a penetration test or security audit remediation</li>
  <li>When migrating behind a CDN or reverse proxy (headers may change)</li>
  <li>Before compliance reviews (PCI, SOC2 questionnaires often ask about HSTS/CSP)</li>
  <li>Comparing staging vs production configuration</li>
</ul>

<h3>How to read the grade</h3>
<p>The letter grade summarizes header presence and quality. <strong>A</strong> means critical headers are present with sensible values. Lower grades indicate missing or weak headers that leave users exposed to XSS, clickjacking, or protocol downgrade attacks. Each header in the breakdown explains what it does and what value was detected (or that it was absent).</p>
<p><strong>HSTS</strong> with <code>max-age</code> of at least one year and <code>includeSubDomains</code> is ideal for public sites. <strong>CSP</strong> is the strongest XSS defense but requires careful tuning — start with report-only mode in production if unsure.</p>

<h3>Common mistakes</h3>
<ul>
  <li>HSTS missing on HTTPS sites — users can be downgraded to HTTP on first visit</li>
  <li><code>X-Frame-Options: ALLOWALL</code> or missing — enables clickjacking</li>
  <li>CSP with <code>unsafe-inline</code> and <code>unsafe-eval</code> — weakens XSS protection</li>
  <li>Headers set only on HTML pages but not API responses</li>
  <li>CDN stripping or overriding origin security headers</li>
</ul>

<h3>Example scenario</h3>
<p>A SaaS dashboard was embeddable in iframes on any domain because X-Frame-Options and CSP frame-ancestors were absent. Adding <code>Content-Security-Policy: frame-ancestors 'self'</code> blocked unauthorized embeds without breaking their own help documentation site.</p>

<h3>Limitations</h3>
<p>We analyze headers returned for a single URL request. Different paths may return different headers. We do not test whether CSP policies actually block real attacks — only whether headers are present. See <a href="/learn/common-security-header-mistakes/">Common Security Header Mistakes</a> for remediation patterns.</p>

<h3>Related resources</h3>
<p><a href="/learn/csp-header-guide/">CSP Header Guide</a> · <a href="/header-inspector/">Header Inspector</a> · <a href="/learn/understanding-http-headers/">HTTP Headers Guide</a> · <a href="/website-investigation/">Website Health Check</a></p>
