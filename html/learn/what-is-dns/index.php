<?php
$current_slug = 'learn';
$page_title = 'What Is DNS? — sky-health-check';
$page_desc = 'Understand the Domain Name System — how DNS resolution works, common record types (A, AAAA, MX, CNAME, TXT, NS), and why DNS is critical for the internet.';
$page_url = 'https://www.example.com/learn/what-is-dns/';
$canonical = 'https://www.example.com/learn/what-is-dns/';
$jsonld = '{"@context":"https://schema.org","@type":"Article","headline":"What Is DNS? How Domain Name Resolution Works","url":"https://www.example.com/learn/what-is-dns/","description":"Understand the Domain Name System and how DNS resolution works.","publisher":{"@type":"Organization","name":"sky-health-check","url":"https://www.example.com"}}';
?>
<?php include '../../_includes/head.php'; ?>

<style>
  .learn-section { margin-bottom: 1.6rem; }
  .learn-section h3 { color: var(--text); font-size: 1.15rem; margin: 1.4rem 0 0.5rem; }
  .learn-section h2 { color: var(--text); font-size: 1.35rem; margin: 1.6rem 0 0.6rem; }
  .learn-section p { color: var(--text); line-height: 1.75; margin: 0.5rem 0; font-size: 0.95rem; }
  .learn-section ul, .learn-section ol { color: var(--text); line-height: 1.75; padding-left: 1.4rem; margin: 0.5rem 0; font-size: 0.95rem; }
  .learn-section li { margin-bottom: 0.3rem; }
  .learn-section strong { color: var(--text); }
  .learn-section code { background: var(--surface2); padding: 0.15em 0.4em; border-radius: 4px; font-size: 0.88rem; color: var(--cyan2); }
  .learn-section table { width: 100%; border-collapse: collapse; margin: 0.7rem 0; font-size: 0.92rem; }
  .learn-section th, .learn-section td { padding: 0.45rem 0.7rem; border: 1px solid var(--c-border, #2a2a3a); text-align: left; }
  .learn-section th { background: var(--surface2); color: var(--text); }
  .learn-section td { color: var(--text); }
  .learn-cta { display: inline-block; margin-top: 1.2rem; padding: 0.6rem 1.4rem; background: var(--cyan); color: #fff; border-radius: 6px; text-decoration: none; font-weight: 600; font-size: 0.95rem; }
  .learn-cta:hover { opacity: 0.9; }
  .learn-steps { counter-reset: step; list-style: none; padding-left: 0; }
  .learn-steps li { counter-increment: step; position: relative; padding-left: 2rem; margin-bottom: 0.7rem; }
  .learn-steps li::before { content: counter(step); position: absolute; left: 0; top: 0.1rem; width: 1.5rem; height: 1.5rem; line-height: 1.5rem; text-align: center; border-radius: 50%; background: var(--cyan); color: #fff; font-size: 0.8rem; font-weight: 700; }
  .breadcrumb { margin-bottom: 1rem; font-size: 0.85rem; }
  .breadcrumb a { color: var(--text2); text-decoration: none; }
  .breadcrumb a:hover { color: var(--cyan); }
  .breadcrumb span { margin: 0 0.4rem; color: var(--text3); }
</style>

<div class="breadcrumb"><a href="/">Home</a><span>›</span> <a href="/tools/">Tools</a><span>›</span> <a href="/learn/">Learn</a><span>›</span> What Is DNS?</div>

<div class="tool-content" style="max-width:740px;margin:0 auto">

  <h1 style="color:var(--text);font-size:1.5rem;margin-bottom:0.3rem;">What Is DNS?</h1>
  <p style="color:var(--text);margin-bottom:1.2rem;font-size:0.95rem;">The Domain Name System is the internet's phone book — turning human-readable names into machine-routable addresses.</p>

  <div class="learn-section">
    <h2>What Is DNS?</h2>
    <p>Every device connected to the internet is identified by a numeric <strong>IP address</strong> — something like <code>142.250.80.46</code> (IPv4) or <code>2607:f8b0:4004:800::200e</code> (IPv6). These numbers work perfectly for computers, but they're nearly impossible for people to remember. That's where DNS comes in.</p>
    <p><strong>DNS (Domain Name System)</strong> is a hierarchical, distributed database that translates domain names like <code>google.com</code> into their corresponding IP addresses. It operates as the internet's directory service, enabling your browser to find and connect to the right server without you ever needing to know a single IP address.</p>
    <p>Without DNS, you'd have to type numeric addresses for every website you visit, every email you send, and every API you call. DNS makes the internet usable for humans.</p>
  </div>

  <div class="learn-section">
    <h2>How DNS Resolution Works</h2>
    <p>When you type a domain name into your browser, a process called <strong>DNS resolution</strong> kicks off. It involves multiple servers working together, each responsible for a different piece of the puzzle:</p>
    <ol class="learn-steps">
      <li><strong>Recursive resolver (stub resolver)</strong> — Your browser asks the operating system, which forwards the query to your configured DNS resolver (usually your ISP's resolver or a public one like Cloudflare's <code>1.1.1.1</code> or Google's <code>8.8.8.8</code>). This resolver does the heavy lifting of tracking down the answer.</li>
      <li><strong>Root name server</strong> — If the resolver doesn't have the answer cached, it starts at the top. There are 13 logical root server networks worldwide. The root server responds with the address of the appropriate <strong>TLD name server</strong> based on the domain's extension.</li>
      <li><strong>TLD name server</strong> — The resolver then queries the TLD server (e.g., the <code>.com</code> TLD server). The TLD server knows which <strong>authoritative name server</strong> is responsible for the full domain and returns that address.</li>
      <li><strong>Authoritative name server</strong> — Finally, the resolver asks the authoritative server for the specific domain (e.g., <code>example.com</code>). This server holds the actual DNS records and returns the IP address. The resolver sends the answer back to your browser, which then connects to the web server.</li>
    </ol>
    <p>This entire process typically completes in <strong>under 100 milliseconds</strong>, though it involves multiple round trips across the globe.</p>
  </div>

  <div class="learn-section">
    <h2>DNS Record Types</h2>
    <p>DNS stores different types of records, each serving a specific purpose. The most important ones are:</p>
    <table>
      <thead>
        <tr><th>Record</th><th>Purpose</th><th>Example</th></tr>
      </thead>
      <tbody>
        <tr><td><strong>A</strong></td><td>Maps a name to an IPv4 address</td><td><code>example.com → 93.184.216.34</code></td></tr>
        <tr><td><strong>AAAA</strong></td><td>Maps a name to an IPv6 address</td><td><code>example.com → 2606:2800:220:1:…</code></td></tr>
        <tr><td><strong>CNAME</strong></td><td>Alias — points one domain to another</td><td><code>blog.example.com → example.com</code></td></tr>
        <tr><td><strong>MX</strong></td><td>Mail exchange — directs email traffic</td><td><code>example.com → mail.example.com</code></td></tr>
        <tr><td><strong>TXT</strong></td><td>Arbitrary text (SPF, DKIM, verification)</td><td><code>v=spf1 include:… -all</code></td></tr>
        <tr><td><strong>NS</strong></td><td>Name server — identifies authoritative servers</td><td><code>ns1.example.com</code></td></tr>
        <tr><td><strong>SOA</strong></td><td>Start of Authority — zone admin contact, serial</td><td>Primary NS, admin email, refresh interval</td></tr>
        <tr><td><strong>SRV</strong></td><td>Service location — port and host for a service</td><td><code>_sip._tcp.example.com</code></td></tr>
      </tbody>
    </table>
    <p>Most domains use a combination of these records. <strong>A/AAAA</strong> records are mandatory for web traffic, <strong>MX</strong> records are required for email delivery, and <strong>TXT</strong> records are increasingly important for email authentication (SPF, DKIM, DMARC) and domain ownership verification.</p>
  </div>

  <div class="learn-section">
    <h2>DNS Caching</h2>
    <p>DNS resolution is expensive if every lookup had to travel all the way to the authoritative server. To avoid this, DNS results are <strong>cached</strong> at multiple layers:</p>
    <ul>
      <li><strong>Browser cache</strong> — Modern browsers cache DNS records for their own connections, typically for a few minutes.</li>
      <li><strong>Operating system cache</strong> — Windows, macOS, and Linux all maintain a DNS cache (<code>ipconfig /flushdns</code> on Windows, <code>sudo systemd-resolve --flush-caches</code> on Linux).</li>
      <li><strong>ISP / recursive resolver cache</strong> — The resolver you query caches results and shares them across all its users, dramatically reducing load on authoritative servers.</li>
    </ul>
    <p>Every DNS record has a <strong>TTL (Time to Live)</strong> value, measured in seconds, that tells resolvers how long to cache the answer before requesting a fresh one. A TTL of <code>3600</code> means the record is cached for one hour. Short TTLs are useful during migrations; long TTLs reduce resolver load and improve speed.</p>
  </div>

  <div class="learn-section">
    <h2>DNS Security</h2>
    <p>DNS was designed in the 1980s with little thought for security. Over the decades, several threats and countermeasures have emerged:</p>
    <ul>
      <li><strong>DNSSEC</strong> (DNS Security Extensions) adds cryptographic signatures to DNS responses, allowing resolvers to verify that the answer hasn't been tampered with. It does not encrypt DNS queries, but it ensures <strong>integrity</strong> and <strong>authenticity</strong>.</li>
      <li><strong>DNS poisoning (cache spoofing)</strong> is an attack where a malicious actor injects forged DNS data into a resolver's cache, redirecting users to attacker-controlled servers. DNSSEC protects against this.</li>
      <li><strong>DNS hijacking</strong> involves compromising a domain's registrar or name servers to change records. This is prevented by strong account security, MFA on registrar accounts, and registry locks.</li>
      <li><strong>DoH</strong> (DNS over HTTPS) and <strong>DoT</strong> (DNS over TLS) encrypt DNS queries between your device and the resolver, preventing eavesdropping and manipulation on the network. Modern browsers support DoH natively.</li>
    </ul>
  </div>

  <div class="learn-section">
    <h2>Common DNS Problems &amp; Troubleshooting</h2>
    <p>When things break, DNS is often the culprit. Here are the most common issues and how to diagnose them:</p>
    <ul>
      <li><strong>Propagation delay</strong> — After changing DNS records, it takes time for the new values to propagate. Depending on TTL, this can range from minutes to 48 hours. Use tools like <code>dig</code> or <code>nslookup</code> against multiple resolvers to check.</li>
      <li><strong>Incorrect nameservers</strong> — If your domain's NS records at the registrar don't match your hosting provider's servers, your DNS changes won't take effect. Verify NS records with <code>whois</code> and <code>dig NS</code>.</li>
      <li><strong>Missing or misconfigured records</strong> — Forgetting an MX record means lost email. A missing A record means the website won't load. Audit your records after any change.</li>
      <li><strong>DNSSEC misconfiguration</strong> — Broken DNSSEC chains can make your domain unreachable. Test with tools like <code>dnsviz.net</code>.</li>
    </ul>
  </div>

  <div class="learn-section">
    <p style="margin-top:1.4rem;">Ready to look up DNS records for any domain? Use our free tool to query A, AAAA, MX, TXT, NS, and more in seconds.</p>
    <a class="learn-cta" href="/dns-lookup/">Try the DNS Lookup Tool →</a>
  </div>

</div>


<?php include '../../_includes/footer.php'; ?>
