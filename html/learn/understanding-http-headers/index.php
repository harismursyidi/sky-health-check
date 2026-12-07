<?php
$current_slug = 'learn';
$page_title = 'Understanding HTTP Headers — sky-health-check';
$page_desc = 'A complete guide to HTTP headers — what they are, common request and response headers, security headers, and how to inspect headers for any website.';
$page_url = 'https://www.example.com/learn/understanding-http-headers/';
$canonical = 'https://www.example.com/learn/understanding-http-headers/';
$jsonld = '{"@context":"https://schema.org","@type":"Article","headline":"Understanding HTTP Headers: A Complete Guide","url":"https://www.example.com/learn/understanding-http-headers/","description":"A complete guide to HTTP headers for web developers and security professionals.","publisher":{"@type":"Organization","name":"sky-health-check","url":"https://www.example.com"}}';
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
  Understanding HTTP Headers
</div>

<h1 style="font-size:1.85rem;font-weight:800;margin-bottom:0.5rem;">Understanding HTTP Headers</h1>
<p style="color:var(--text2,#888);margin-bottom:2rem;">What HTTP headers are, why they matter, and how to use them to improve security and performance.</p>

<div class="learn-section">
  <h2>What Are HTTP Headers?</h2>
  <p>HTTP headers are name-value pairs sent between a client (browser) and a server with every HTTP request and response. They appear before the body of the message, separated from it by a blank line. While the body carries the actual content (HTML, JSON, images), headers carry metadata — instructions, context, and status information that both sides use to handle the communication correctly.</p>
  <p>Every time you load a webpage, your browser sends a request with headers, and the server replies with its own set. Most of this happens invisibly, but understanding these headers gives you control over caching, security, content types, and how browsers render your pages.</p>
</div>

<div class="learn-section">
  <h2>Common Request Headers</h2>
  <p>Request headers are sent by the browser to the server. They tell the server who's asking and what they want:</p>
  <table>
    <thead><tr><th>Header</th><th>Purpose</th></tr></thead>
    <tbody>
      <tr><td><code>Host</code></td><td>The domain name being requested — required in HTTP/1.1</td></tr>
      <tr><td><code>User-Agent</code></td><td>Identifies the browser and OS (e.g., Chrome on Windows)</td></tr>
      <tr><td><code>Accept</code></td><td>Tells the server what content types the client can handle</td></tr>
      <tr><td><code>Accept-Language</code></td><td>Preferred language (e.g., <code>en-US</code>)</td></tr>
      <tr><td><code>Authorization</code></td><td>Carries credentials for authenticated requests</td></tr>
      <tr><td><code>Referer</code></td><td>The URL of the page that linked to the current request</td></tr>
    </tbody>
  </table>
</div>

<div class="learn-section">
  <h2>Common Response Headers</h2>
  <p>Response headers come back from the server and tell the browser how to handle the content:</p>
  <table>
    <thead><tr><th>Header</th><th>Purpose</th></tr></thead>
    <tbody>
      <tr><td><code>Content-Type</code></td><td>MIME type of the response body (e.g., <code>text/html; charset=UTF-8</code>)</td></tr>
      <tr><td><code>Content-Length</code></td><td>Size of the response body in bytes</td></tr>
      <tr><td><code>Cache-Control</code></td><td>Directives for caching (e.g., <code>max-age=3600</code>)</td></tr>
      <tr><td><code>Set-Cookie</code></td><td>Sends a cookie to the browser for storage</td></tr>
      <tr><td><code>Location</code></td><td>URL for redirects (used with 301/302 responses)</td></tr>
      <tr><td><code>Server</code></td><td>Software running on the server (e.g., nginx, Apache)</td></tr>
    </tbody>
  </table>
</div>

<div class="learn-section">
  <h2>Security Headers Every Site Should Have</h2>
  <p>Security headers instruct browsers to enable built-in protections. These are the essentials:</p>
  <ul>
    <li><strong><code>Strict-Transport-Security (HSTS)</code>:</strong> Forces browsers to only use HTTPS. Set with <code>max-age</code> to specify how long. Prevents protocol downgrade attacks and cookie hijacking.</li>
    <li><strong><code>Content-Security-Policy (CSP)</code>:</strong> Controls which sources can load scripts, styles, images, and other resources. The most powerful header against XSS attacks. A basic policy might only allow scripts from your own domain.</li>
    <li><strong><code>X-Frame-Options</code>:</strong> Prevents your page from being embedded in iframes on other sites — stops clickjacking attacks. Set to <code>DENY</code> or <code>SAMEORIGIN</code>.</li>
    <li><strong><code>X-Content-Type-Options</code>:</strong> Set to <code>nosniff</code> to prevent browsers from guessing MIME types. Forces the browser to respect your <code>Content-Type</code> header.</li>
    <li><strong><code>Referrer-Policy</code>:</strong> Controls how much referrer information is sent when users click links to other sites. <code>strict-origin-when-cross-origin</code> is a good balance of privacy and functionality.</li>
    <li><strong><code>Permissions-Policy</code>:</strong> Controls which browser features (camera, microphone, geolocation) your site can use. Disable features you don't need.</li>
  </ul>
</div>

<div class="learn-section">
  <h2>How to Inspect Headers</h2>
  <p>You can check headers in several ways:</p>
  <ul>
    <li><strong>Browser DevTools:</strong> Open Network tab, click any request, and view the Headers section. This shows both request and response headers in real-time.</li>
    <li><strong>Command line:</strong> Use <code>curl -I https://example.com</code> to fetch only the response headers without downloading the body.</li>
    <li><strong>Our tool:</strong> Enter any URL in our free <a href="/tools/header-inspector/">Header Inspector</a> to see all response headers in a clean, formatted view.</li>
  </ul>
</div>

<div class="learn-section">
  <h2>Try the Header Inspector</h2>
  <p>Want to see what headers your website sends? Use our <a href="/tools/header-inspector/">HTTP Header Inspector</a> to check any URL and get a detailed breakdown including security header analysis.</p>
  <a href="/tools/header-inspector/" class="cta-link">Inspect Headers Now →</a>
</div>

</div>


<?php include '../../_includes/footer.php'; ?>
