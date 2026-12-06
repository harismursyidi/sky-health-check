<h3>What this DNS lookup checks</h3>
<p>This tool queries live authoritative and recursive DNS infrastructure for <strong>A</strong> (IPv4), <strong>AAAA</strong> (IPv6), <strong>MX</strong> (mail routing), <strong>TXT</strong> (SPF, DKIM, verification strings), <strong>CNAME</strong> (aliases), and <strong>NS</strong> (nameserver delegation) records. Results come directly from DNS — not a cached third-party database — so you see what resolvers would return right now.</p>

<h3>When to use DNS lookup</h3>
<ul>
  <li>Verify a new A record points to the correct server IP after deployment</li>
  <li>Confirm MX records before switching email providers</li>
  <li>Inspect TXT records for SPF, DKIM, or domain verification tokens</li>
  <li>Troubleshoot "site works for me but not others" propagation issues</li>
  <li>Audit nameserver delegation after transferring a domain</li>
</ul>

<h3>How to interpret results</h3>
<p><strong>A / AAAA</strong> records tell browsers where to connect. Multiple A records may indicate load balancing. <strong>MX</strong> records include priority numbers — lower numbers are tried first. If email bounces, compare MX here with what your mail provider documents. <strong>TXT</strong> records often hold SPF (<code>v=spf1</code>), DKIM public keys, or Google/Microsoft verification strings. <strong>CNAME</strong> chains can add latency; apex domains usually use A records instead. <strong>NS</strong> records show who controls your DNS — if these are wrong, every other record is suspect.</p>

<h3>Common failure cases</h3>
<ul>
  <li><strong>No records returned</strong> — domain may be unregistered, expired, or the record type simply does not exist</li>
  <li><strong>Unexpected IP</strong> — stale A record after migration; purge CDN cache and check TTL</li>
  <li><strong>Missing MX</strong> — email cannot be delivered to the domain</li>
  <li><strong>SPF permerror</strong> — too many <code>include:</code> mechanisms in TXT; combine or flatten SPF</li>
  <li><strong>CNAME at apex</strong> — many DNS providers disallow this; use ALIAS/ANAME or A record instead</li>
</ul>

<h3>Example scenario</h3>
<p>A developer deployed a staging subdomain but visitors saw the production site. DNS lookup showed <code>staging.example.com</code> had a CNAME to <code>example.com</code> instead of the staging host. Updating the CNAME target fixed routing without touching application code.</p>

<h3>Limitations</h3>
<p>DNS results can vary by resolver location and cache TTL. For global propagation status, use our <a href="/dns-propagation/">DNS Propagation Checker</a>. We query standard record types only — not DNSSEC chain validation or zone transfers.</p>

<h3>Related resources</h3>
<p><a href="/learn/what-is-dns/">What Is DNS?</a> · <a href="/learn/how-dns-propagation-works/">How DNS Propagation Works</a> · <a href="/learn/dns-email-ssl-checklist/">DNS, Email &amp; SSL Checklist</a> · <a href="/website-investigation/">Website Health Check</a></p>
