<h3>What traceroute reveals</h3>
<p>Traceroute maps the network path from our probe host toward a destination by recording intermediate routers (hops) and their response times. When a site is slow or unreachable for some networks, the path often shows where delay or blackholing begins — useful evidence for hosts and ISPs.</p>

<h3>When to use traceroute</h3>
<ul>
  <li>Diagnosing regional slowness that ping alone cannot explain</li>
  <li>Checking whether traffic leaves your ASN as expected after a BGP or CDN change</li>
  <li>Finding the hop where timeouts start during an outage</li>
  <li>Comparing paths before and after switching upstream providers</li>
</ul>

<h3>How to read hop output</h3>
<p>Early hops are usually your probe’s local network and transit. Stars (*) often mean a hop rate-limits ICMP; they are not always a failure. A sudden RTT jump that persists on later hops usually marks the congested or distant segment. The final hop should match the destination; if it never appears, filtering or an unreachable host is likely.</p>

<h3>Common mistakes</h3>
<ul>
  <li>Treating every starred hop as “broken”</li>
  <li>Comparing absolute RTT across different probe locations without context</li>
  <li>Stopping at the first timeout instead of checking whether HTTPS still works</li>
</ul>

<h3>Example scenario</h3>
<p>After a DNS cutover to an anycast CDN, some users still hit a distant POP. Traceroute from our region showed an unexpected detour through a congested peer. Updating CDN steering rules shortened the path and brought TTFB back in line with the speed test baseline.</p>

<h3>Limitations</h3>
<p>Paths are from our server’s vantage point. Load balancers and firewalls may hide or rewrite hops. Combine with <a href="/ping-test/">Ping Test</a> and <a href="/dns-lookup/">DNS Lookup</a> for a fuller picture.</p>

<h3>Related resources</h3>
<p><a href="/ping-test/">Ping Test</a> · <a href="/speed-test/">Speed Test</a> · <a href="/ip-geolocation/">IP Geolocation</a> · <a href="/website-investigation/">Website Health Check</a></p>
