<h3>What DNS propagation checking shows</h3>
<p>After you change an A, AAAA, MX, CNAME, or TXT record, resolvers worldwide do not update instantly. Each recursive resolver caches answers until the record’s <strong>TTL</strong> expires. This tool queries multiple public resolvers and compares what they return for the same name and record type, so you can see whether a change has reached major networks yet.</p>

<h3>When to check propagation</h3>
<ul>
  <li>After pointing a domain to a new host or CDN</li>
  <li>After switching email providers (MX / SPF / DKIM TXT)</li>
  <li>When some users see the new site and others still see the old one</li>
  <li>Before declaring a migration “done” and shutting down the old server</li>
</ul>

<h3>How to read the results</h3>
<p>Consistent answers across resolvers mean the change has largely propagated. Mixed IPs or MX targets usually mean some caches still hold the previous value. Empty or SERVFAIL responses can mean the zone is mis-delegated, the TTL has not cleared, or the nameserver is unreachable from that resolver’s network. Always compare against the value your DNS panel shows as authoritative.</p>

<h3>Common mistakes</h3>
<ul>
  <li>Expecting global updates in minutes when TTL is still 24 hours</li>
  <li>Changing records at the registrar while NS still point elsewhere</li>
  <li>Testing only from your laptop (one recursive cache) and assuming the world matches</li>
  <li>Lowering TTL <em>after</em> the cutover instead of 24–48 hours before</li>
</ul>

<h3>Example scenario</h3>
<p>A storefront cut over to a new VPS but half of customers still hit the old IP. Propagation checks showed Cloudflare and Google resolvers already returned the new A record, while a regional ISP still served the previous address. Waiting out the remaining TTL — then flushing the ISP cache — resolved the split view without rolling back DNS.</p>

<h3>Limitations</h3>
<p>We sample a set of public resolvers; we cannot query every ISP cache on Earth. Local browser or OS DNS caches can still show stale data after public resolvers agree. For a single authoritative answer, use <a href="/dns-lookup/">DNS Lookup</a>.</p>

<h3>Related resources</h3>
<p><a href="/learn/how-dns-propagation-works/">How DNS Propagation Works</a> · <a href="/dns-lookup/">DNS Lookup</a> · <a href="/learn/dns-email-ssl-checklist/">DNS, Email &amp; SSL Checklist</a> · <a href="/website-investigation/">Website Health Check</a></p>
