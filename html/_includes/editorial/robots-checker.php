<h3>What the robots.txt checker does</h3>
<p>The <code>robots.txt</code> file at your domain root tells search engine crawlers which paths they may fetch. This tool retrieves and parses your live robots.txt, highlights syntax issues, lists allow/disallow rules, and shows whether a sitemap URL is declared. Misconfigured robots.txt can accidentally block your entire site from Google indexing.</p>

<h3>When to check robots.txt</h3>
<ul>
  <li>After launching a new website or migrating platforms</li>
  <li>When Google Search Console shows "Blocked by robots.txt" warnings</li>
  <li>Before and after SEO agency changes</li>
  <li>Verifying staging environments are disallowed but production is open</li>
  <li>Auditing whether admin paths are appropriately blocked</li>
</ul>

<h3>How to interpret the output</h3>
<p><strong>User-agent: *</strong> rules apply to all crawlers unless a more specific agent block exists. <strong>Disallow: /</strong> blocks everything — catastrophic if unintentional on production. <strong>Allow</strong> rules can override disallow for specific paths (Google supports this). <strong>Sitemap:</strong> directive helps search engines discover your sitemap URL — should point to <code>https://www.yourdomain.com/sitemap.xml</code>.</p>
<p>Remember: robots.txt is a polite request, not access control. Sensitive directories need authentication, not just disallow rules.</p>

<h3>Common robots.txt mistakes</h3>
<ul>
  <li>Blocking <code>/</code> on production after copying staging robots.txt</li>
  <li>Blocking CSS/JS paths that Google needs to render pages</li>
  <li>Missing sitemap declaration</li>
  <li>Typo in path (<code>Disallow: /blog</code> vs intended <code>/blogs</code>)</li>
  <li>Assuming disallow hides pages from search — they may still be indexed if linked externally</li>
</ul>

<h3>Example scenario</h3>
<p>A Shopify migration left <code>Disallow: /</code> in robots.txt from the pre-launch password page. Organic traffic dropped 90% over two weeks. The robots checker would have flagged the blanket disallow on day one.</p>

<h3>Limitations</h3>
<p>We fetch robots.txt from the live domain once. CDN-cached or geo-variant responses may differ. We parse standard directives — not proprietary crawler extensions. For indexability beyond robots.txt, use Google Search Console.</p>

<h3>Related resources</h3>
<p><a href="/learn/website-audit-before-launch/">Pre-Launch Audit Guide</a> · <a href="/subdomain-finder/">Subdomain Finder</a> · <a href="/website-investigation/">Website Health Check</a> · <a href="/sitemap.xml">View our sitemap</a></p>
