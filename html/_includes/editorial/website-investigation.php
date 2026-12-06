<h3>What the Website Health Check covers</h3>
<p>Unlike a single-purpose tool, the Website Health Check runs a coordinated audit across multiple layers of your site: HTTPS certificate validity, DNS configuration, email authentication (SPF, DKIM, DMARC), security response headers, robots.txt presence, ads.txt if applicable, and page load performance. A <strong>full check</strong> adds network routing and a check that the site answers on HTTP and HTTPS.</p>
<p>Each finding is explained in plain English — not just raw technical output — so business owners, freelancers, and IT teams can act on the report without decoding jargon first. We built this because real outages rarely sit in one silo: DNS can look fine while MX is broken; SSL can be valid while HSTS is missing; the homepage can load while email is silently failing SPF.</p>

<h3>How we grade findings (our methodology)</h3>
<p>Every module returns evidence from a live probe — not a scraped third-party scoreboard. Severity is assigned by impact on visitors or mail flow:</p>
<ul>
  <li><strong>Priority / critical</strong> — visitors cannot trust the site (expired or mismatched SSL), or mail cannot route (missing/broken MX), or authentication is absent where the domain sends mail (no SPF when MX exists).</li>
  <li><strong>Warning</strong> — configuration drifts that raise risk soon: certificates under ~30 days, incomplete DMARC, weak TLS versions still offered, contradictory DNS across common resolvers.</li>
  <li><strong>Info / recommendation</strong> — hardening and polish (extra security headers, robots clarity, performance headroom) that do not take the site offline today.</li>
</ul>
<p>We deliberately avoid a single vanity “score out of 100” that hides what broke. A brochure site and a payment portal have different risk profiles; the report lists what failed, why it matters for your use case, and what to change. For the full grading rationale, read <a href="/learn/how-we-grade-website-health/">How We Grade Website Health</a>.</p>

<h3>When to run a health check</h3>
<ul>
  <li><strong>Before launch</strong> — confirm SSL, DNS, and email are configured before you announce the site publicly.</li>
  <li><strong>After a migration</strong> — hosting or CDN changes often break MX records, redirects, or certificate chains while the HTML still looks fine.</li>
  <li><strong>After buying a domain</strong> — verify the seller transferred clean DNS and no stale records remain.</li>
  <li><strong>After agency handoff</strong> — get an independent snapshot before you pay the final invoice.</li>
  <li><strong>Quarterly maintenance</strong> — certificates expire, headers drift, and email auth policies change over time.</li>
</ul>

<h3>How to read your report</h3>
<p>The report opens with an overall assessment and priority issues ranked by severity. <strong>Priority issues</strong> affect security, email deliverability, or availability now. <strong>Other findings</strong> are improvements worth scheduling but not emergencies. The action checklist at the end summarizes concrete next steps you can assign to a developer or handle yourself if you manage DNS.</p>
<p>Technical evidence is available for each module if you need to share raw data with a hosting provider or registrar. Re-run after changes — DNS TTL and CDN cache mean the public view can lag your edits by minutes to hours. See <a href="/learn/how-to-read-website-health-report/">How to Read a Website Health Report</a> for a section-by-section walkthrough.</p>

<h3>Common problems we see</h3>
<ul>
  <li>Expired or mis-matched SSL certificates after a CDN switch (edge valid, origin expired — or the reverse)</li>
  <li>Missing DMARC record leaving the domain open to spoofing</li>
  <li>SPF records that include too many senders and fail the 10-lookup limit</li>
  <li>No HSTS header, leaving users vulnerable to protocol downgrade on first visit</li>
  <li>A records updated to the new host while MX still points at the old mailbox server</li>
  <li>Slow TTFB from an unoptimized origin that looks “fine” on Wi‑Fi near the data center</li>
</ul>

<h3>Example scenario</h3>
<p>A small business moved from shared hosting to Cloudflare. Their site loaded fine in a browser, but email stopped working. A health check revealed the MX records still pointed to the old host while A records already pointed to Cloudflare. Fixing MX in the DNS panel restored mail within an hour — something a single SSL check would never have caught. Similar “split brain” failures show up after registrar transfers and after agencies flip only the web records.</p>
<p>For a step-by-step recovery playbook when mail breaks after DNS changes, see <a href="/learn/fix-email-after-dns-migration/">Fix Email After a DNS Migration</a>.</p>

<h3>Quick vs Full check</h3>
<p><strong>Quick</strong> covers the layers most site owners need day to day: TLS, DNS, email auth signals, security headers, robots/ads.txt, and basic performance. <strong>Full</strong> adds the network route and a check that the site answers on HTTP and HTTPS. It does not probe other services.</p>

<h3>Limitations</h3>
<p>Results reflect a point-in-time snapshot from our servers. Some checks depend on public DNS and remote endpoints responding normally. A health check is not stored. The full check follows the network route and asks whether HTTP and HTTPS answer. It is not a penetration test. Always verify critical changes with your hosting provider and re-check after TTL expiry.</p>

<h3>Related resources</h3>
<p>Read <a href="/learn/how-we-grade-website-health/">How We Grade Website Health</a>, <a href="/learn/how-to-read-website-health-report/">How to Read a Website Health Report</a>, <a href="/learn/website-audit-before-launch/">How to Audit a Website Before Launch</a>, or run individual checks: <a href="/ssl-checker/">SSL Checker</a>, <a href="/dns-lookup/">DNS Lookup</a>, <a href="/mx-validator/">MX Validator</a>, <a href="/security-headers/">Security Headers</a>.</p>
