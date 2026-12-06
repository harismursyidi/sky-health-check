<h3>What the speed test measures</h3>
<p>This tool loads your URL from our server and reports <strong>DNS resolution time</strong>, <strong>Time to First Byte (TTFB)</strong>, <strong>total load time</strong>, response <strong>status code</strong>, and downloaded <strong>page size</strong>. The rating (Fast, Moderate, Slow) gives a quick benchmark — useful for comparing before/after optimization or checking a site from an external network outside your office.</p>

<h3>When to run a speed test</h3>
<ul>
  <li>After deploying performance optimizations (image compression, caching, CDN)</li>
  <li>When users in other regions report slowness</li>
  <li>Before and after migrating hosting providers</li>
  <li>Validating that a staging environment matches production performance</li>
  <li>Establishing a baseline for Core Web Vitals improvement work</li>
</ul>

<h3>How to read the metrics</h3>
<p><strong>DNS</strong> — high values suggest slow or distant nameservers; consider a faster DNS provider. <strong>TTFB</strong> — time until the server starts sending the response; high TTFB usually means slow backend, database queries, or missing caching. <strong>Total</strong> — full download time including HTML; large pages or slow third-party scripts inflate this. <strong>Size</strong> — uncompressed or poorly optimized pages exceed 1–2 MB quickly on mobile networks.</p>
<p>Google uses Core Web Vitals (LCP, INP, CLS) for ranking — TTFB correlates with LCP on many sites. Aim for TTFB under 200ms on cached pages and under 800ms on dynamic content.</p>

<h3>Common bottlenecks</h3>
<ul>
  <li>Unoptimized hero images served at full resolution</li>
  <li>Render-blocking JavaScript in the document head</li>
  <li>No CDN for static assets</li>
  <li>Database queries on every page view without object caching</li>
  <li>Shared hosting oversubscription during peak hours</li>
</ul>

<h3>Example scenario</h3>
<p>A WordPress blog showed 4.2s TTFB. Investigation revealed a misconfigured plugin running remote API calls on every page load. Disabling the plugin dropped TTFB to 180ms — the speed test made the regression obvious immediately after a plugin update.</p>

<h3>Limitations</h3>
<p>Tests run from our infrastructure location, not from every country. Results vary by time of day and network conditions. This is not a full Lighthouse audit — it measures server/network timing, not client-side JavaScript execution or layout shifts.</p>

<h3>Related resources</h3>
<p><a href="/learn/understanding-http3/">Understanding HTTP/3</a> · <a href="/header-inspector/">Header Inspector</a> · <a href="/website-investigation/">Website Health Check</a> · <a href="/learn/post-migration-website-checklist/">Post-Migration Checklist</a></p>
