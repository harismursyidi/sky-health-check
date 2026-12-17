<h3>What the Website Health Check covers</h3>
<p>The check looks at several layers of a site at once: the HTTPS certificate, DNS records, email authentication (SPF, DKIM and DMARC), security response headers, robots.txt and response time. A <strong>full check</strong> also traces the network route, compares answers from public DNS resolvers and confirms the site answers on ports 80 and 443.</p>
<p>Each finding is explained in plain English so business owners, freelancers and IT teams can act on it without decoding raw output. Real problems rarely sit in one place: DNS can look fine while MX is broken, SSL can be valid while HSTS is missing, and the home page can load while email quietly fails SPF.</p>

<h3>How findings are graded</h3>
<p>Every finding comes from a live, passive probe of public data. Severity reflects the impact on visitors or mail flow:</p>
<ul>
  <li><strong>Critical</strong>: the site, certificate or domain is broken or about to break, for example an invalid certificate, an expired domain or a site that does not answer at all.</li>
  <li><strong>High</strong>: likely to cause visible problems or be abused soon, such as a certificate close to expiry, weak TLS or a mail host that does not resolve.</li>
  <li><strong>Medium</strong>: weakens security or reliability, such as missing HSTS, no HTTPS redirect or an unenforced DMARC policy.</li>
  <li><strong>Low</strong>: hardening and hygiene, such as extra security headers, CAA records or robots.txt.</li>
</ul>
<p>Some observations are marked informational because they are worth recording but too indirect to act on alone. There is no single score out of 100. The report lists what was found, why it matters and how to confirm each fix.</p>

<h3>When to run a health check</h3>
<ul>
  <li><strong>Before launch</strong>: confirm SSL, DNS and email are configured before you announce the site.</li>
  <li><strong>After a migration</strong>: hosting or CDN changes often break MX records, redirects or certificate chains while the page still looks fine.</li>
  <li><strong>After buying a domain</strong>: check that the seller left clean DNS and no stale records.</li>
  <li><strong>After an agency handoff</strong>: get an independent snapshot before the final invoice.</li>
  <li><strong>Every quarter</strong>: certificates expire, headers drift and email policies change.</li>
</ul>

<h3>How to read your report</h3>
<p>Open findings lists the highest confirmed issues to fix before anything else. The PDF report adds a cover page, a one-page summary with charts, an index of findings, a short card for each finding with fix steps and a command to verify the fix, and a table of every check. Re-run the check after changes. DNS TTLs and CDN caches can delay what the public sees by minutes or hours.</p>

<h3>Common problems</h3>
<ul>
  <li>Certificates that expire or stop matching after a CDN switch</li>
  <li>No DMARC record, leaving the domain open to spoofing</li>
  <li>SPF records that exceed the 10-lookup limit</li>
  <li>No HSTS header, so the first visit can be downgraded to HTTP</li>
  <li>A records moved to a new host while MX still points at the old mail server</li>
</ul>

<h3>Quick vs Full check</h3>
<p><strong>Quick</strong> covers what most site owners need day to day: TLS, DNS, email authentication, security headers, robots.txt and response time. <strong>Full</strong> adds the network route, DNS consistency across public resolvers and a check that ports 80 and 443 answer. It does not probe any other ports or services.</p>

<h3>Limitations</h3>
<p>Results are a point-in-time snapshot taken from the checker's own network. Some checks depend on public DNS and remote servers responding normally. Nothing is stored. This is not a penetration test. Verify critical changes with your hosting provider and re-check after the DNS TTL expires.</p>
