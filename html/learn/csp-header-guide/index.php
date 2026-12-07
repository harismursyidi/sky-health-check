<?php
$current_slug = 'learn';
$page_title = 'CSP Header Guide: Content Security Policy Explained — sky-health-check';
$page_desc = 'A complete guide to Content-Security-Policy headers — how CSP works, directive syntax, common policies, nonce/hash approaches, and CSP reporting.';
$page_url = 'https://www.example.com/learn/csp-header-guide/';
$canonical = 'https://www.example.com/learn/csp-header-guide/';
$jsonld = '{"@context":"https://schema.org","@type":"Article","headline":"Content Security Policy (CSP) Header Guide","url":"https://www.example.com/learn/csp-header-guide/","description":"A complete guide to Content-Security-Policy headers, directives, nonces, hashes, and reporting.","publisher":{"@type":"Organization","name":"sky-health-check","url":"https://www.example.com"}}';
?>
<?php include '../../_includes/head.php'; ?>

<style>
  .tool-content { max-width: 740px; margin: 0 auto; }
  .breadcrumb { margin-bottom: 1.5rem; font-size: 0.85rem; color: var(--text2); }
  .breadcrumb a { color: var(--cyan2); text-decoration: none; }
  .breadcrumb a:hover { text-decoration: underline; }
  .breadcrumb span { margin: 0 0.35rem; opacity: 0.5; }
  .learn-section { margin-bottom: 1.8rem; }
  .learn-section h3 { color: var(--text); font-size: 1.2rem; margin-bottom: 0.6rem; }
  .learn-section p { color: var(--text); line-height: 1.7; margin-bottom: 0.8rem; }
  .learn-section ul { color: var(--text); line-height: 1.7; padding-left: 1.4rem; margin-bottom: 0.8rem; }
  .learn-section li { margin-bottom: 0.35rem; }
  .learn-section code { background: rgba(255,255,255,0.08); padding: 0.15rem 0.4rem; border-radius: 4px; font-size: 0.9em; word-break: break-word; }
  :root.light .learn-section code { background: rgba(0,0,0,0.06); }
  .learn-section pre { background: var(--surface2); border: 1px solid var(--border); border-radius: 8px; padding: 16px; overflow-x: auto; margin-bottom: 1rem; font-size: 0.82rem; line-height: 1.6; }
  .learn-section pre code { background: none; padding: 0; }
  .cta-link { display: inline-block; margin-top: 1.2rem; padding: 0.7rem 1.4rem; background: var(--cyan); color: var(--bg); border-radius: 8px; text-decoration: none; font-weight: 600; transition: opacity 0.2s; }
  .cta-link:hover { opacity: 0.85; }
</style>

<div class="tool-content">
  <div class="breadcrumb"><a href="/">Home</a><span>›</span> <a href="/learn/">Learn</a><span>›</span> CSP Header Guide</div>

  <h1>Content Security Policy (CSP) Header Guide</h1>

  <div class="learn-section">
    <h3>What Is Content Security Policy?</h3>
    <p>Content Security Policy (CSP) is a browser security mechanism that lets website operators declare which sources of content are allowed to load and execute. Think of it as an allowlist that the browser enforces — if a script tries to load from a domain not in your CSP, the browser blocks it, regardless of whether the page's HTML referenced it.</p>
    <p>CSP is your strongest defense against cross-site scripting (XSS). Even if an attacker injects a <code>&lt;script&gt;</code> tag into your page, a properly configured CSP prevents that script from executing because its source isn't in the allowlist. This is defense in depth — it doesn't replace input validation, but it dramatically reduces the impact of injection vulnerabilities.</p>
    <p>CSP is delivered via the <code>Content-Security-Policy</code> HTTP response header. It can also be set via a <code>&lt;meta&gt;</code> tag, but the header is preferred because it covers all resources including those loaded before HTML parsing begins.</p>
  </div>

  <div class="learn-section">
    <h3>Core Directives</h3>
    <p>CSP policies are composed of directives, each controlling a specific resource type. Here are the directives you'll use most:</p>
    <ul>
      <li><code>default-src</code> — The fallback. If a specific resource type doesn't have its own directive, the browser uses this. Most policies start with <code>default-src 'self'</code> and then open up specific types as needed.</li>
      <li><code>script-src</code> — Controls JavaScript sources. The most critical directive for XSS prevention. Includes inline scripts, external files, eval, and Web Workers.</li>
      <li><code>style-src</code> — Controls CSS sources. Inline styles, external stylesheets, and <code>&lt;style&gt;</code> blocks.</li>
      <li><code>img-src</code> — Controls image sources. Include CDN domains, data: URIs, and any third-party image hosts.</li>
      <li><code>font-src</code> — Web fonts. Usually your domain plus Google Fonts or similar.</li>
      <li><code>connect-src</code> — Controls where JavaScript can make network requests (fetch, XMLHttpRequest, WebSocket, EventSource). Critical for API endpoints.</li>
      <li><code>frame-src</code> — Controls which pages can be embedded in iframes on your site.</li>
      <li><code>frame-ancestors</code> — The reverse: controls who can embed YOUR site in an iframe. Replaces X-Frame-Options with more granularity.</li>
      <li><code>object-src</code> — Controls Flash, Java, and other plugins. Set to <code>'none'</code> unless you have a specific need.</li>
      <li><code>base-uri</code> — Restricts the <code>&lt;base&gt;</code> tag, preventing injection of a malicious base URL that redirects relative URLs.</li>
      <li><code>form-action</code> — Restricts where forms can submit. Prevents attackers from redirecting form submissions to their server.</li>
    </ul>
  </div>

  <div class="learn-section">
    <h3>Source Values</h3>
    <p>Each directive takes a space-separated list of source values:</p>
    <ul>
      <li><code>'self'</code> — Same origin (same scheme, host, port). This is your primary source.</li>
      <li><code>'none'</code> — Block everything for this directive. Use for <code>object-src</code> when you have no plugins.</li>
      <li><code>'unsafe-inline'</code> — Allow inline <code>&lt;script&gt;</code> and <code>onclick=</code> handlers. Defeats much of CSP's XSS protection. Avoid if possible.</li>
      <li><code>'unsafe-eval'</code> — Allow <code>eval()</code>, <code>new Function()</code>, etc. Required by some older frameworks. Avoid in modern apps.</li>
      <li><code>https://cdn.example.com</code> — Allow a specific origin. Can include paths (<code>https://cdn.example.com/js/</code>) but not wildcards in the path.</li>
      <li><code>*.example.com</code> — Allow any subdomain. Note: <code>*</code> matches any subdomain but does NOT match the apex domain.</li>
      <li><code>data:</code> — Allow data: URIs. Useful for inline images, risky for scripts.</li>
      <li><code>'nonce-<random>'</code> — Allow scripts/styles that carry a matching <code>nonce</code> attribute. Preferred approach for allowing specific inline scripts.</li>
      <li><code>'sha256-<hash>'</code> — Allow a specific inline script whose content matches the hash. Useful for stable inline scripts.</li>
    </ul>
  </div>

  <div class="learn-section">
    <h3>Building a CSP: Step by Step</h3>
    <p>Start restrictive and open up as needed. Here's a progressive approach:</p>
    <p><strong>Step 1 — Observe:</strong> Deploy CSP in report-only mode first. The header <code>Content-Security-Policy-Report-Only</code> doesn't enforce anything — it just sends reports to a specified endpoint. This lets you see what would be blocked without breaking anything.</p>
    <pre><code>Content-Security-Policy-Report-Only:
  default-src 'self';
  report-to /csp-report</code></pre>
    <p><strong>Step 2 — Baseline:</strong> Once you've collected reports for a few days, build your policy:</p>
    <pre><code>Content-Security-Policy:
  default-src 'self';
  script-src 'self' https://pagead2.googlesyndication.com;
  style-src 'self' 'unsafe-inline' https://fonts.googleapis.com;
  font-src 'self' https://fonts.gstatic.com;
  img-src 'self' data: https:;
  connect-src 'self';
  frame-ancestors 'self';
  object-src 'none';
  base-uri 'self';
  form-action 'self'</code></pre>
    <p><strong>Step 3 — Tighten:</strong> Replace <code>'unsafe-inline'</code> with nonces. Generate a random nonce per request and add it to allowed script/style tags:</p>
    <pre><code>// Server generates: nonce="r4nd0mstr1ng123"
Content-Security-Policy:
  script-src 'self' 'nonce-r4nd0mstr1ng123';

&lt;script nonce="r4nd0mstr1ng123"&gt;
  // Your inline script — now allowed by CSP
&lt;/script&gt;</code></pre>
  </div>

  <div class="learn-section">
    <h3>Nonces vs Hashes vs Unsafe-Inline</h3>
    <p>The single biggest CSP weakness is <code>'unsafe-inline'</code> in <code>script-src</code>. It allows any inline script to execute, which means an injected <code>&lt;script&gt;alert(1)&lt;/script&gt;</code> still works. To get real XSS protection, you need to eliminate <code>'unsafe-inline'</code>. Two approaches:</p>
    <ul>
      <li><strong>Nonces:</strong> Generate a unique random string per page load. Add <code>nonce="..."</code> to every legitimate inline script. CSP allows only scripts with the matching nonce. Attackers can't predict the nonce, so injected scripts without it get blocked. This is the recommended approach for dynamic applications.</li>
      <li><strong>Hashes:</strong> Compute a SHA-256 hash of the script content. CSP allows scripts whose content matches. Works well for stable inline scripts (analytics snippets, configuration objects) that don't change between deployments. Doesn't work if the script content is dynamic.</li>
      <li><strong>Move inline scripts to files:</strong> The simplest approach. External scripts loaded from <code>'self'</code> don't need nonces or hashes. Move as much inline JavaScript as possible to .js files.</li>
    </ul>
    <p>For <code>style-src</code>, <code>'unsafe-inline'</code> is more commonly accepted because CSS injection is less dangerous than JavaScript injection (though not harmless). Many production sites keep <code>style-src 'unsafe-inline'</code> while tightening <code>script-src</code>.</p>
  </div>

  <div class="learn-section">
    <h3>CSP Reporting</h3>
    <p>CSP violations can be reported to your server for monitoring. Use the <code>report-to</code> or legacy <code>report-uri</code> directive:</p>
    <pre><code>Content-Security-Policy:
  default-src 'self';
  report-to csp-endpoint;

Report-To: {"group":"csp-endpoint","max_age":86400,
  "endpoints":[{"url":"https://your-site.com/api/csp"}]}</code></pre>
    <p>The browser sends JSON reports containing the violated directive, the blocked URI, the line number, and the document URI. Aggregate these in a log or dashboard to catch policy gaps and detect injection attempts.</p>
    <p>Free services like Report URI and Sentry can collect CSP reports without building your own endpoint. For small sites, this is the easiest path.</p>
  </div>

  <div class="learn-section">
    <h3>Common CSP Mistakes</h3>
    <ul>
      <li><strong>Using <code>*</code> in script-src:</strong> This effectively disables CSP for scripts. Any external script can load. Always list specific domains.</li>
      <li><strong>Forgetting <code>base-uri</code>:</strong> Without it, an attacker can inject a <code>&lt;base&gt;</code> tag that redirects all relative URLs (including script sources) to their server. Set <code>base-uri 'self'</code>.</li>
      <li><strong>Not testing with Report-Only:</strong> Deploying enforcement directly will break your site if the policy is too strict. Always run in Report-Only mode first.</li>
      <li><strong>Allowing <code>data:</code> in script-src:</strong> Data URIs can encode arbitrary JavaScript. Keep <code>data:</code> restricted to <code>img-src</code> and <code>font-src</code>.</li>
      <li><strong>Not setting <code>frame-ancestors</code>:</strong> Without it, any site can iframe yours, enabling clickjacking attacks. Set <code>frame-ancestors 'self'</code> unless you need specific embedders.</li>
    </ul>
  </div>

  <a href="/header-inspector/" class="cta-link">Inspect your security headers →</a>
</div>


<?php include '../../_includes/footer.php'; ?>
