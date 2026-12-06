<h3>What the SSL checker verifies</h3>
<p>This tool opens a live TLS connection to the hostname you enter and reads the certificate the server presents on port 443. You see the subject, Subject Alternative Names (where exposed), issuing Certificate Authority, validity window, days remaining, serial, signature algorithm, and negotiated protocol version. The status badge reflects whether the leaf certificate looks currently usable for browsers and how urgently renewal is needed.</p>
<p>SSL problems are one of the fastest ways to lose trust: visitors see interstitial warnings, APIs reject connections, and payment flows abort. Checking the live edge — not only the file on disk — matters because CDNs, load balancers, and origin servers can each present different certificates.</p>

<h3>When to check SSL certificates</h3>
<ul>
  <li>After installing or renewing a certificate on origin, CDN, or load balancer</li>
  <li>On a calendar before Let’s Encrypt’s 90-day cycle (or your CA’s window) ends</li>
  <li>When users report “Your connection is not private” or app TLS errors</li>
  <li>After flipping Cloudflare/SSL modes (Flexible vs Full vs Full Strict)</li>
  <li>As part of a pre-launch or post-migration audit alongside the <a href="/website-investigation/">Website Health Check</a></li>
</ul>

<h3>How to read the results</h3>
<p><strong>Valid with comfortable days remaining</strong> — healthy; keep automated renewal monitored. <strong>Expiring soon</strong> (under ~30 days) — treat as urgent; silent renewal failures are common. <strong>Invalid, expired, or hostname mismatch</strong> — browsers will warn or block; fix before campaigns or launches.</p>
<p>Confirm the name you typed matches what customers use (<code>www</code> vs apex). A certificate for <code>www.example.com</code> alone will fail on bare <code>example.com</code> unless a SAN or separate cert covers it. Issuer should be a publicly trusted CA for public sites — self-signed certs are fine for lab use only.</p>
<p>If the checker disagrees with your browser, you may be hitting a different PoP, an IPv6 vs IPv4 path, or a cached HSTS/pinning state. Compare apex and www separately.</p>

<h3>Common problems</h3>
<ul>
  <li>Expired leaf after auto-renew cron or ACME DNS challenge failed</li>
  <li>SAN mismatch after a rebrand or extra hostname launch</li>
  <li>Cloudflare Full (Strict) pointing at an expired origin certificate</li>
  <li>Legacy TLS 1.0/1.1 still offered on old stacks</li>
  <li>Mixed content — page on HTTPS still loading active HTTP scripts</li>
</ul>

<h3>Example scenario</h3>
<p>An e-commerce store lost weekend sales when Let’s Encrypt expired Saturday night. On Friday the SSL checker already showed single-digit days remaining. Staging a renewal alert at 14 days — and verifying both www and apex — prevents that class of outage. Pair this tool with <a href="/security-headers/">Security Headers</a> so HSTS is not enabled until HTTPS is solid on every hostname you serve.</p>

<h3>Limitations</h3>
<p>We inspect the certificate presented on port 443 for the hostname you enter from our network vantage point. We do not replace a full PKI audit, client-certificate testing, or continuous multi-region monitoring. Chain trust, OCSP stapling quirks, and every subdomain are out of scope here — use the Health Check for a broader snapshot and your CA/CDN dashboards for automation.</p>

<h3>Related resources</h3>
<p><a href="/learn/what-is-ssl/">What Is SSL?</a> · <a href="/learn/dns-email-ssl-checklist/">DNS, Email &amp; SSL Checklist</a> · <a href="/learn/how-we-grade-website-health/">How We Grade Website Health</a> · <a href="/header-inspector/">Header Inspector</a> · <a href="/security-headers/">Security Headers Analyzer</a></p>
