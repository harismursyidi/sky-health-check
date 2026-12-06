<h3>What a ping test measures</h3>
<p>Ping sends small ICMP (or equivalent probe) packets to a host and measures round-trip time. It answers a basic question: is the host reachable from our server’s network path, and how long does an echo take? High latency or packet loss often appears before a full outage is obvious in the browser.</p>

<h3>When to run ping</h3>
<ul>
  <li>Confirming a server is up after a deploy or reboot</li>
  <li>Comparing latency to a CDN origin vs an apex host</li>
  <li>Separating “DNS wrong” from “host unreachable”</li>
  <li>Documenting baseline RTT before and after a network change</li>
</ul>

<h3>How to interpret latency and loss</h3>
<p>Stable low RTT with zero loss is healthy for that path. Spiky latency can mean congestion or overloaded middleboxes. 100% loss may mean the host is down — or that ICMP is firewalled while HTTPS still works. Always confirm with an HTTP check if the site serves web traffic but blocks ping.</p>

<h3>Common mistakes</h3>
<ul>
  <li>Assuming ping failure equals website down (ICMP often filtered)</li>
  <li>Comparing RTT from different geographic probes as if they were identical</li>
  <li>Ignoring that mobile and corporate networks may rate-limit echo requests</li>
</ul>

<h3>Example scenario</h3>
<p>Users in one region reported a “slow site.” Ping to the origin showed 40&nbsp;ms locally but 280&nbsp;ms with intermittent loss toward the region. The traceroute companion tool showed the delay starting at a transit hop — evidence for the ISP ticket, not a false alarm about application code.</p>

<h3>Limitations</h3>
<p>Probes originate from our infrastructure, not from your laptop. ICMP may be disabled on the target. For hop-by-hop path detail, use <a href="/traceroute/">Traceroute</a>; for page-level timing, use <a href="/speed-test/">Speed Test</a>.</p>

<h3>Related resources</h3>
<p><a href="/traceroute/">Traceroute</a> · <a href="/speed-test/">Speed Test</a> · <a href="/ip-geolocation/">IP Geolocation</a> · <a href="/website-investigation/">Website Health Check</a></p>
