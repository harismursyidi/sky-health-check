<?php
$current_slug = 'learn';
$page_title = 'Website Reachability — sky-health-check';
$page_desc = 'What HTTP and HTTPS ports are, and how to check that a website answers without probing other services.';
$page_url = 'https://www.example.com/learn/port-scanning-basics/';
$canonical = 'https://www.example.com/learn/port-scanning-basics/';
$jsonld = '{"@context":"https://schema.org","@type":"Article","headline":"Website Reachability","url":"https://www.example.com/learn/port-scanning-basics/","description":"What HTTP and HTTPS ports are, and how to check that a website answers.","publisher":{"@type":"Organization","name":"sky-health-check","url":"https://www.example.com"}}';
?>
<?php include '../../_includes/head.php'; ?>

<style>
.learn-section {
  margin-bottom: 2rem;
  padding-bottom: 1.5rem;
  border-bottom: 1px solid var(--border, #1e1e2a);
}
.learn-section:last-of-type { border-bottom: none; }
.learn-section h2 {
  font-size: 1.35rem;
  font-weight: 700;
  color: var(--text);
  margin-bottom: 0.75rem;
}
.learn-section h3 {
  font-size: 1.1rem;
  font-weight: 600;
  color: var(--text);
  margin: 1.25rem 0 0.5rem;
}
.learn-section p {
  color: var(--text);
  line-height: 1.7;
  margin-bottom: 0.75rem;
}
.learn-section ul, .learn-section ol {
  color: var(--text);
  padding-left: 1.5rem;
  margin-bottom: 0.75rem;
}
.learn-section li { margin-bottom: 0.35rem; line-height: 1.65; }
.learn-section code {
  background: var(--code-bg, #14141e);
  padding: 2px 6px;
  border-radius: 4px;
  font-family: 'JetBrains Mono', monospace;
  font-size: 0.88em;
  color: var(--cyan);
}
.learn-section table {
  width: 100%;
  border-collapse: collapse;
  margin: 1rem 0;
  font-size: 0.92rem;
}
.learn-section th, .learn-section td {
  padding: 8px 12px;
  text-align: left;
  border-bottom: 1px solid var(--border, #1e1e2a);
  color: var(--text);
}
.learn-section th {
  font-weight: 600;
  color: var(--text);
  background: var(--code-bg, #14141e);
}
.learn-section .cta-link {
  display: inline-block;
  margin-top: 1rem;
  padding: 10px 24px;
  background: var(--cyan);
  color: #fff;
  border-radius: 8px;
  text-decoration: none;
  font-weight: 600;
  font-size: 0.95rem;
  transition: opacity 0.2s;
}
.learn-section .cta-link:hover { opacity: 0.85; }
.breadcrumb { margin-bottom: 1.5rem; font-size: 0.88rem; color: var(--text2); }
.breadcrumb a { color: var(--cyan); text-decoration: none; }
.breadcrumb a:hover { text-decoration: underline; }
.breadcrumb span { margin: 0 6px; color: var(--text3); }
</style>

<div class="tool-content" style="max-width:740px;margin:0 auto">

<div class="breadcrumb">
  <a href="/">Home</a><span>›</span>
  <a href="/tools/">Tools</a><span>›</span>
  <a href="/learn/">Learn</a><span>›</span>
  Website reachability
</div>

<h1 style="font-size:1.85rem;font-weight:800;margin-bottom:0.5rem;">Website Reachability</h1>
<p style="color:var(--text2,#888);margin-bottom:2rem;">What the web ports are, and how to tell whether a site answers.</p>

<div class="learn-section">
  <h2>What Are Network Ports?</h2>
  <p>A network port is a numbered endpoint that identifies a specific process or service on a computer. When two machines communicate over a network, the IP address identifies the machine, and the port number identifies which application should handle the traffic. Ports range from <code>0</code> to <code>65535</code>, giving over 65,000 possible endpoints per IP address.</p>
  <p>Ports use two main transport protocols. <strong>TCP (Transmission Control Protocol)</strong> is connection-oriented — it establishes a reliable link with handshakes before data flows. Most services like web servers, email, and SSH use TCP. <strong>UDP (User Datagram Protocol)</strong> is connectionless — it fires packets without setup, making it faster but unreliable. DNS queries, streaming, and gaming often use UDP.</p>
</div>

<div class="learn-section">
  <h2>Common Ports You Should Know</h2>
  <p>Some port numbers are universally recognized. Knowing the number is enough. This site only connects to 80 and 443.</p>
  <table>
    <thead><tr><th>Port</th><th>Protocol</th><th>Service</th><th>What It Does</th></tr></thead>
    <tbody>
      <tr><td><code>21</code></td><td>TCP</td><td>FTP</td><td>File transfer (legacy)</td></tr>
      <tr><td><code>22</code></td><td>TCP</td><td>SSH</td><td>Secure remote shell access</td></tr>
      <tr><td><code>25</code></td><td>TCP</td><td>SMTP</td><td>Email sending</td></tr>
      <tr><td><code>53</code></td><td>TCP/UDP</td><td>DNS</td><td>Domain name resolution</td></tr>
      <tr><td><code>80</code></td><td>TCP</td><td>HTTP</td><td>Unencrypted web traffic</td></tr>
      <tr><td><code>443</code></td><td>TCP</td><td>HTTPS</td><td>Encrypted web traffic</td></tr>
      <tr><td><code>3306</code></td><td>TCP</td><td>MySQL</td><td>Database server</td></tr>
      <tr><td><code>3389</code></td><td>TCP</td><td>RDP</td><td>Windows Remote Desktop</td></tr>
      <tr><td><code>8080</code></td><td>TCP</td><td>Proxy/Dev</td><td>Common proxy or dev server port</td></tr>
    </tbody>
  </table>
</div>

<div class="learn-section">
  <h2>Port Ranges</h2>
  <p>Ports are divided into three categories:</p>
  <ul>
    <li><strong>Well-known ports (0–1023):</strong> Reserved for system services. Only privileged processes can bind to these — SSH on 22, HTTP on 80, HTTPS on 443.</li>
    <li><strong>Registered ports (1024–49151):</strong> Assigned by IANA for known applications. MySQL uses 3306, PostgreSQL uses 5432, Redis uses 6379.</li>
    <li><strong>Dynamic/ephemeral ports (49152–65535):</strong> Temporary ports assigned by the OS for outbound connections. When your browser connects to a website, the return traffic comes back to one of these.</li>
  </ul>
</div>

<div class="learn-section">
  <h2>What this site checks</h2>
  <p>The <a href="/port-scanner/">website reachability check</a> connects to port 80 (HTTP) and port 443 (HTTPS) and reports whether the site accepted the connection. That answers one question: can people reach the website from the public internet?</p>
  <p>It does not connect to SSH, databases, email submission, or remote desktop. A missing answer means our server got no reply on those two ports. A firewall can allow some visitors and not others, so a working site can still show no answer here.</p>
</div>

<div class="learn-section">
  <h2>Check a site you are allowed to check</h2>
  <p>Run the check on a site you operate, or one you have permission to look at. The result is whether the website answered. It is not a map of every service on the machine.</p>
</div>

<div class="learn-section">
  <h2>Check whether your site answers</h2>
  <p>Our <a href="/port-scanner/">website reachability check</a> looks only at HTTP and HTTPS. It does not scan other services.</p>
  <a href="/port-scanner/" class="cta-link">Check reachability →</a>
</div>

</div>


<?php include '../../_includes/footer.php'; ?>
