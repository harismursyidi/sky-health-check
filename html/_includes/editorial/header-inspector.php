<h3>What the Header Inspector shows</h3>
<p>Every HTTP response includes metadata headers that control caching, security, cookies, redirects, and content type. The Header Inspector performs a live request to your URL and lists every response header in a readable table — useful when debugging CDN behavior, API responses, redirect chains, and cookie attributes without opening browser DevTools.</p>

<h3>When to inspect headers</h3>
<ul>
  <li>Debugging why a page is not caching (or caching too aggressively)</li>
  <li>Verifying redirect chains return 301 vs 302 as expected</li>
  <li>Checking <code>Set-Cookie</code> flags: Secure, HttpOnly, SameSite</li>
  <li>Confirming a CDN adds <code>CF-Cache-Status</code>, <code>X-Cache</code>, or custom headers</li>
  <li>Comparing response headers across environments</li>
</ul>

<h3>How to interpret key headers</h3>
<p><strong>Status code</strong> — 200 OK, 301/302 redirects, 404 not found, 5xx server errors. <strong>Content-Type</strong> — should match actual content; mismatches trigger MIME sniffing risks. <strong>Cache-Control</strong> — <code>max-age</code>, <code>no-store</code>, and <code>public/private</code> control browser and CDN caching. <strong>Location</strong> — present on redirects; verify apex-to-www and HTTP-to-HTTPS chains. <strong>Server / X-Powered-By</strong> — information disclosure; consider removing in production.</p>

<h3>Common issues discovered</h3>
<ul>
  <li>Redirect loops between www and non-www versions</li>
  <li>Missing <code>Cache-Control</code> on static assets causing slow repeat visits</li>
  <li>Session cookies without <code>Secure</code> flag on HTTPS sites</li>
  <li>API returning <code>text/html</code> error pages instead of JSON</li>
  <li>Compression headers absent — large responses over slow connections</li>
</ul>

<h3>Example scenario</h3>
<p>A marketing team reported "the site feels slow." Header inspection showed HTML pages had <code>Cache-Control: no-cache</code> applied globally by a misconfigured nginx rule, while static assets were fine. Scoping the no-cache directive to dynamic routes only cut TTFB perception dramatically.</p>

<h3>Limitations</h3>
<p>We request a single URL once from our server. Geo-distributed CDNs may return different headers by region. We follow redirects up to a limited depth. For security grading, use <a href="/security-headers/">Security Headers Analyzer</a>.</p>

<h3>Related resources</h3>
<p><a href="/learn/understanding-http-headers/">Understanding HTTP Headers</a> · <a href="/security-headers/">Security Headers</a> · <a href="/speed-test/">Speed Test</a> · <a href="/learn/post-migration-website-checklist/">Post-Migration Checklist</a></p>
