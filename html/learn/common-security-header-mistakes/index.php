<?php
$current_slug = 'learn';
$page_title = 'Common HTTP Security Header Mistakes and Fixes — sky-health-check';
$page_desc = 'The most frequent HTTP security header mistakes — missing HSTS, weak CSP, duplicate headers, and misconfigured frame protection — plus practical fixes for each.';
$page_url = 'https://www.example.com/learn/common-security-header-mistakes/';
$canonical = 'https://www.example.com/learn/common-security-header-mistakes/';
$jsonld = '{"@context":"https://schema.org","@type":"Article","headline":"Common HTTP Security Header Mistakes and Fixes","url":"https://www.example.com/learn/common-security-header-mistakes/","description":"Frequent HTTP security header mistakes and how to fix them — HSTS, CSP, X-Frame-Options, and more.","publisher":{"@type":"Organization","name":"sky-health-check","url":"https://www.example.com"}}';
?>
<?php include '../../_includes/head.php'; ?>
<?php include '../../_includes/learn-article-styles.php'; ?>

<div class="tool-content" style="max-width:740px;margin:0 auto">
  <div class="breadcrumb"><a href="/">Home</a><span>›</span> <a href="/learn/">Learn</a><span>›</span> Common Security Header Mistakes</div>

  <h1>Common HTTP Security Header Mistakes and Fixes</h1>
  <p class="intro">Security headers are one of the cheapest hardening steps you can take — no code rewrite, no new infrastructure. Yet most sites either omit them entirely or configure them in ways that create a false sense of safety. This guide covers the mistakes we see most often in production, why they matter, and exactly how to fix them.</p>

  <div class="learn-section">
    <h2>1. HTTPS Without HSTS</h2>
    <p>You installed a certificate, forced HTTPS in your app, and called it done. The problem: nothing stops a network attacker from downgrading the very first request to HTTP before your redirect fires. Without <code>Strict-Transport-Security</code> (HSTS), browsers have no instruction to always use HTTPS for your domain.</p>
    <p><strong>The fix:</strong> Add HSTS at the edge (CDN, load balancer, or web server), not only in application middleware. A solid starting policy:</p>
    <p><code>Strict-Transport-Security: max-age=31536000; includeSubDomains</code></p>
    <p>Only add <code>preload</code> after you have confirmed every subdomain serves valid HTTPS — preload is difficult to undo. Test on staging first; a typo in HSTS can lock users out until max-age expires.</p>
  </div>

  <div class="learn-section">
    <h2>2. CSP That Allows Everything</h2>
    <p>Many teams add a <code>Content-Security-Policy</code> header because a scanner flagged its absence, then write something like <code>default-src *</code> or <code>script-src * 'unsafe-inline' 'unsafe-eval'</code>. That satisfies the checkbox but blocks almost nothing. An attacker who injects a script tag can still run arbitrary JavaScript.</p>
    <p><strong>The fix:</strong> Start with <code>default-src 'self'</code> and open specific directives only for domains you actually use — ad networks, analytics, CDNs. Remove <code>'unsafe-inline'</code> from <code>script-src</code> by moving inline scripts to files or using nonces. Deploy with <code>Content-Security-Policy-Report-Only</code> first, collect violations for a week, then enforce. Our <a href="/learn/csp-header-guide/">CSP header guide</a> walks through directive syntax, nonces, and reporting in detail.</p>
  </div>

  <div class="learn-section">
    <h2>3. Relying on X-Frame-Options Alone</h2>
    <p><code>X-Frame-Options: SAMEORIGIN</code> prevents other sites from embedding your pages in iframes — good for clickjacking defense. But it only accepts <code>DENY</code> or <code>SAMEORIGIN</code>, cannot allow specific partner domains, and is ignored when <code>Content-Security-Policy: frame-ancestors</code> is present.</p>
    <p><strong>The fix:</strong> Prefer <code>frame-ancestors</code> in your CSP. Use <code>frame-ancestors 'self'</code> for most sites, or list trusted embedders explicitly: <code>frame-ancestors 'self' https://partner.example.com</code>. Keep <code>X-Frame-Options</code> as a fallback for older browsers, but make sure both headers agree — conflicting values confuse auditors and can leave gaps.</p>
  </div>

  <div class="learn-section">
    <h2>4. Missing X-Content-Type-Options</h2>
    <p>Browsers sometimes guess a file's MIME type when the server sends a vague <code>Content-Type</code>. A user-uploaded <code>.txt</code> file served as <code>text/plain</code> might be interpreted as HTML or JavaScript if it contains markup. This is MIME sniffing, and it has been exploited in real attacks.</p>
    <p><strong>The fix:</strong> Add <code>X-Content-Type-Options: nosniff</code> on every HTML response. Pair it with correct <code>Content-Type</code> headers on downloads and static assets. This is a one-line header with no compatibility downside on modern browsers.</p>
  </div>

  <div class="learn-section">
    <h2>5. Duplicate or Conflicting Headers</h2>
    <p>Headers set in nginx <em>and</em> Cloudflare <em>and</em> your framework often produce duplicates. Some browsers merge them; others apply the most permissive value. We regularly see two <code>Content-Security-Policy</code> headers where one is strict and one includes <code>'unsafe-inline'</code> — scanners report a pass, but enforcement is unpredictable.</p>
    <p><strong>The fix:</strong> Audit the full response chain. Use the <a href="/header-inspector/">Header Inspector</a> to see exactly what browsers receive, not what you think your config file says. Remove headers at one layer only — typically the CDN or reverse proxy — and let a single source of truth own each security header.</p>
  </div>

  <div class="learn-section">
    <h2>6. Overly Permissive Referrer-Policy</h2>
    <p><code>Referrer-Policy: unsafe-url</code> sends the full URL — including query strings with tokens, session IDs, or search terms — to every third-party resource your page loads. Analytics pixels, fonts, and ad scripts all receive it.</p>
    <p><strong>The fix:</strong> Use <code>strict-origin-when-cross-origin</code> as a sensible default. It sends the full path to same-origin requests but only the origin (no path) on cross-origin HTTPS requests, and strips the referrer entirely on downgrade to HTTP.</p>
  </div>

  <div class="learn-section">
    <h2>7. Permissions-Policy Left at Defaults</h2>
    <p>Modern browsers expose powerful APIs — camera, microphone, geolocation, payment, USB. If you never set <code>Permissions-Policy</code> (formerly Feature-Policy), any embedded iframe or compromised script can request these unless the user denies the prompt.</p>
    <p><strong>The fix:</strong> Disable features you do not use. A typical site needs nothing beyond maybe payment on a checkout page:</p>
    <p><code>Permissions-Policy: camera=(), microphone=(), geolocation=(), payment=(self)</code></p>
    <p>Adjust per route if needed, but default to deny.</p>
  </div>

  <div class="learn-section">
    <h2>8. Setting Headers Only on the Homepage</h2>
    <p>Some CMS plugins or hosting panels inject security headers only on <code>/</code> or only on <code>index.html</code>. Subpages, API routes, and static assets in <code>/uploads/</code> ship without protection. Attackers target the weakest response, not the homepage.</p>
    <p><strong>The fix:</strong> Apply headers globally via server or CDN config — a <code>location /</code> block, a Cloudflare Transform Rule, or middleware that runs on every response. Verify several URLs: homepage, a blog post, a JSON API endpoint, and a cached static file.</p>
  </div>

  <div class="learn-section">
    <h2>Audit Your Headers Now</h2>
    <p>Run a quick scan with the <a href="/security-headers/">Security Headers</a> tool for a graded report, then drill into individual responses with the <a href="/header-inspector/">Header Inspector</a>. Fix the mistakes above one at a time — HSTS and <code>nosniff</code> first, then tighten CSP over a reporting period. For CSP specifics, continue with our <a href="/learn/csp-header-guide/">Content Security Policy guide</a>.</p>
    <a href="/security-headers/" class="learn-cta">Check your security headers →</a>
  </div>
</div>


<?php include '../../_includes/footer.php'; ?>
