<h3>What the subdomain finder does</h3>
<p>This tool checks a short list of ordinary names under a domain — www, mail, api, and similar — and reports which ones exist in public DNS. It does not search for admin panels or hidden servers, and it does not test anything it finds.</p>

<h3>When to enumerate subdomains</h3>
<ul>
  <li>Before a security review or penetration test scope</li>
  <li>When retiring a brand or merging products onto one domain</li>
  <li>After leaving an agency or hosting provider that may have created hosts for you</li>
  <li>To find staging systems accidentally exposed to the public internet</li>
</ul>

<h3>How to interpret findings</h3>
<p>Each discovered name should resolve somewhere useful — or be removed. CNAME targets pointing at third-party vendors (SaaS, CDN, email) are normal; dangling CNAMEs that point at deleted cloud resources are high risk (subdomain takeover). Wildcard certificates can make many names appear “valid” even when little content is served.</p>

<h3>Common issues</h3>
<ul>
  <li>Staging or <code>dev.</code> hosts left indexable and unauthenticated</li>
  <li>Old <code>blog.</code> or <code>shop.</code> records after a platform migration</li>
  <li>Dangling CNAMEs after cancelling Heroku, Azure, or GitHub Pages</li>
  <li>Internal tool hostnames that leak naming conventions</li>
</ul>

<h3>Example scenario</h3>
<p>A company thought only <code>www</code> and <code>mail</code> existed. The finder revealed <code>jenkins.</code> and <code>grafana.</code> still answering on the public internet with default logins. Closing those DNS records and firewall rules removed an avoidable breach path before a customer audit.</p>

<h3>Limitations</h3>
<p>No enumerator finds every private or unlisted hostname. Results depend on public DNS and CT data — not on scanning your internal network. Always verify ownership before probing hosts aggressively; this tool is for domains you control or have permission to assess.</p>

<h3>Related resources</h3>
<p><a href="/learn/what-are-subdomains/">What Are Subdomains?</a> · <a href="/ssl-checker/">SSL Checker</a> · <a href="/dns-lookup/">DNS Lookup</a> · <a href="/website-investigation/">Website Health Check</a></p>
