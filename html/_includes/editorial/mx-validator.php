<h3>What the MX validator checks</h3>
<p>Mail Exchange (MX) records tell the internet where to deliver email for your domain. This tool looks up MX hosts and priorities, checks that those hosts resolve, and inspects related authentication signals in DNS — especially SPF in TXT records — so you can see whether mail routing and basic anti-spoofing are intact.</p>
<p>Broken MX is one of the most common “website looks fine, business is on fire” failures: the homepage still loads while invoices, password resets, and customer mail bounce. Validating MX after every DNS edit should be muscle memory.</p>

<h3>When to validate MX records</h3>
<ul>
  <li>Before cutting over to Google Workspace, Microsoft 365, or a new transactional ESP</li>
  <li>Immediately after any A/AAAA or nameserver change (migrations often update web only)</li>
  <li>When mail arrives to some providers but not others, or bounces with “cannot find mail server”</li>
  <li>After buying or transferring a domain — leftover MX from the previous owner is a real risk</li>
  <li>As a routine check inside the <a href="/website-investigation/">Website Health Check</a></li>
</ul>

<h3>How to read the results</h3>
<p><strong>MX list and priority</strong> — lower preference numbers are tried first. Multiple MX values are normal for backup MTAs; a single MX is fine for small setups.</p>
<p><strong>Host resolution</strong> — each MX hostname must resolve to usable addresses. An MX pointing at a CNAME or at a host that does not exist will fail delivery unpredictably.</p>
<p><strong>SPF / auth context</strong> — if you send mail as this domain, SPF should authorize your real senders without exceeding the 10-DNS-lookup limit. DMARC and DKIM complete the picture; use <a href="/dns-lookup/">DNS Lookup</a> for TXT deep-dives and our <a href="/learn/email-authentication-spf-dkim-dmarc/">SPF, DKIM &amp; DMARC guide</a>.</p>

<h3>Common problems</h3>
<ul>
  <li>Web DNS updated; MX still on the old shared host</li>
  <li>MX hostname is a CNAME (discouraged / often broken depending on provider)</li>
  <li>SPF <code>include:</code> chains that exceed 10 lookups → <code>permerror</code></li>
  <li>No DMARC while marketing tools send as your domain</li>
  <li>TTL still caching old MX at major providers hours after you “fixed” it — confirm with <a href="/dns-propagation/">DNS Propagation</a></li>
</ul>

<h3>Example scenario</h3>
<p>A retailer moved the website to a new host on Friday. Monday, password-reset mail vanished. MX still pointed at the previous host’s mail exchanger, which had already been decommissioned. Restoring MX to Microsoft 365 and waiting for TTL cleared the backlog. The playbook for this pattern lives in <a href="/learn/fix-email-after-dns-migration/">Fix Email After a DNS Migration</a>.</p>

<h3>Limitations</h3>
<p>We validate public DNS configuration and basic resolvability — we do not send test messages, open SMTP sessions against your servers, or prove inbox placement. Greylisting, reputation, and content filters are out of scope. Always confirm with your mail provider’s admin console after DNS changes.</p>

<h3>Related resources</h3>
<p><a href="/learn/fix-email-after-dns-migration/">Fix Email After DNS Migration</a> · <a href="/learn/email-authentication-spf-dkim-dmarc/">SPF, DKIM &amp; DMARC</a> · <a href="/dns-lookup/">DNS Lookup</a> · <a href="/dns-propagation/">DNS Propagation</a> · <a href="/website-investigation/">Website Health Check</a></p>
