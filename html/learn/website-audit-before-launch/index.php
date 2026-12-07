<?php
$current_slug = 'learn';
$page_title = 'How to Audit a Website Before Launch — sky-health-check';
$page_desc = 'A practical pre-launch website audit guide covering SSL, DNS, email, robots.txt, and security basics — so you go live without surprises.';
$page_url = 'https://www.example.com/learn/website-audit-before-launch/';
$canonical = 'https://www.example.com/learn/website-audit-before-launch/';
$jsonld = '{"@context":"https://schema.org","@type":"Article","headline":"How to Audit a Website Before Launch","url":"https://www.example.com/learn/website-audit-before-launch/","description":"Practical pre-launch website audit guide for SSL, DNS, email, and security.","publisher":{"@type":"Organization","name":"sky-health-check","url":"https://www.example.com"}}';
?>
<?php include '../../_includes/head.php'; ?>
<?php include '../../_includes/learn-article-styles.php'; ?>

<div class="tool-content" style="max-width:740px;margin:0 auto">

  <div class="breadcrumb">
    <a href="/">Home</a><span>›</span>
    <a href="/learn/">Learn</a><span>›</span>
    Website Audit Before Launch
  </div>

  <h1>How to Audit a Website Before Launch</h1>
  <p class="intro">Launch day is not the time to discover that HTTPS is broken, email bounces, or Google is indexing your staging pages. A focused pre-launch audit catches configuration mistakes while they are still cheap to fix. This guide walks through the checks that matter most for a typical business site — and points you to free tools on sky-health-check for each step.</p>

  <div class="learn-section">
    <h2>Why a Pre-Launch Audit Matters</h2>
    <p>Most launch failures are not code bugs. They are infrastructure gaps: a certificate that covers only the bare domain but not <code>www</code>, MX records still pointing at the old host after a migration, or a <code>robots.txt</code> file left over from development that blocks search engines entirely.</p>
    <p>Visitors judge trust in seconds. A browser warning about an invalid certificate sends people away before they read a single headline. Customers who email you on day one and get no reply because mail routing was never updated will not come back quietly.</p>
    <p>You do not need a full penetration test before every launch. You do need a structured pass over the layers that connect your domain to the public internet: TLS, DNS, email, crawl rules, and basic security headers. Run the checks from production — the same hostname and DNS your audience will use — not from a local dev server.</p>
  </div>

  <div class="learn-section">
    <h2>Step 1 — Run a Full Health Check First</h2>
    <p>Start with the <a href="/website-investigation/">Website Health Check</a>. It coordinates SSL, DNS, email authentication, security headers, robots.txt, and page speed in one plain-English report. That gives you a prioritized list before you drill into individual tools.</p>
    <p>Treat the health check as your map, not your only stop. Some issues need context only you have — for example, whether a subdomain should be public or whether a specific email provider is intentional. Use the report to spot red flags, then verify each finding against your launch checklist.</p>
    <p>Run the check twice: once with the apex domain (<code>example.com</code>) and once with <code>www</code> if you serve both. Certificate and redirect mismatches between the two are one of the most common pre-launch surprises.</p>
  </div>

  <div class="learn-section">
    <h2>Step 2 — Verify SSL and HTTPS Redirects</h2>
    <p>Every public page should load over HTTPS without warnings. Open the <a href="/ssl-checker/">SSL Checker</a> and confirm the certificate is valid, not expired, and issued for every hostname you plan to use.</p>
    <p>Check these specifics:</p>
    <ul>
      <li><strong>Hostname coverage</strong> — The certificate must include your apex domain, <code>www</code>, and any other hostnames visitors will type.</li>
      <li><strong>Expiry window</strong> — Certificates expiring within 30 days should be renewed before launch, not after.</li>
      <li><strong>HTTP to HTTPS redirect</strong> — Visiting <code>http://</code> should 301-redirect to <code>https://</code>. Test both apex and <code>www</code> variants.</li>
      <li><strong>Mixed content</strong> — Open the browser console on key pages. Images, scripts, or styles loaded over plain HTTP will trigger warnings or broken layouts.</li>
    </ul>
    <p>If you terminate TLS at a CDN, confirm the origin certificate is also valid. A healthy edge certificate can hide a broken origin until someone bypasses the CDN.</p>
  </div>

  <div class="learn-section">
    <h2>Step 3 — Confirm DNS Points to the Right Place</h2>
    <p>DNS is the control plane for your domain. Use the <a href="/dns-lookup/">DNS Lookup</a> tool to inspect live records and compare them to what your hosting provider documented.</p>
    <ul>
      <li><strong>A and AAAA records</strong> — Should resolve to your production server or CDN, not a staging IP from three migrations ago.</li>
      <li><strong>CNAME chains</strong> — <code>www</code> often CNAMEs to a CDN hostname. Make sure the chain resolves and TTL values are reasonable (300–3600 seconds is typical before launch).</li>
      <li><strong>Nameservers</strong> — Must match the DNS panel you actually manage. Editing records at the wrong provider is a silent failure mode.</li>
      <li><strong>TXT records</strong> — Domain verification for Google Search Console, Microsoft 365, or your CDN should be present if you need them on day one.</li>
    </ul>
    <p>After any DNS change, wait for propagation before declaring success. Low TTLs help during migration; you can raise them once everything is stable.</p>
  </div>

  <div class="learn-section">
    <h2>Step 4 — Validate Email Before You Announce the Domain</h2>
    <p>Business email is easy to break during a hosting move. The <a href="/mx-validator/">MX Validator</a> shows whether mail exchanger records exist, resolve, and point to reachable hosts.</p>
    <p>Go beyond MX alone. Your health check report also covers SPF, DKIM, and DMARC — the trio that keeps legitimate mail out of spam folders and stops others from spoofing your domain. At minimum before launch:</p>
    <ul>
      <li>MX records match your mail provider (Google Workspace, Microsoft 365, Zoho, or your host).</li>
      <li>SPF authorizes only the servers you actually send from.</li>
      <li>DKIM signing is enabled if your provider supports it.</li>
      <li>DMARC exists, even if it starts in monitoring mode (<code>p=none</code>).</li>
    </ul>
    <p>Send test messages to and from your new addresses before the press release goes out. Inbound and outbound paths are configured separately; both can fail independently.</p>
  </div>

  <div class="learn-section">
    <h2>Step 5 — Review robots.txt and Indexing Intent</h2>
    <p>A staging site often uses <code>Disallow: /</code> to stay out of Google. Forgetting to remove that rule on launch is a classic SEO self-inflicted wound. Use the <a href="/robots-checker/">Robots Checker</a> to fetch and parse your live <code>robots.txt</code>.</p>
    <p>Confirm that production rules match your intent:</p>
    <ul>
      <li>Public marketing pages are not blocked.</li>
      <li>Admin paths, cart/checkout, or internal tools <em>are</em> blocked if they should not appear in search results.</li>
      <li>The <code>Sitemap:</code> directive points to a valid sitemap URL if you publish one.</li>
    </ul>
    <p>Also verify you removed <code>noindex</code> meta tags or <code>X-Robots-Tag</code> headers that developers add during QA. The robots file is only one layer of crawl control.</p>
  </div>

  <div class="learn-section">
    <h2>Step 6 — Final Launch-Day Checklist</h2>
    <p>On the morning of launch, walk through this short list:</p>
    <ol>
      <li>Health check shows no priority SSL or DNS failures.</li>
      <li>Contact forms and transactional email deliver to real inboxes.</li>
      <li>404 page exists and matches your brand.</li>
      <li>Analytics and consent banners work without blocking core content.</li>
      <li>Backups and admin access are documented for whoever supports the site.</li>
    </ol>
    <p>Schedule a follow-up audit one week after launch. DNS caches settle, certificate auto-renewal proves itself, and real traffic exposes edge cases no checklist anticipates.</p>
  </div>

  <div class="learn-section">
    <h2>Run Your Pre-Launch Audit Now</h2>
    <p>Enter your production domain into the Website Health Check for a consolidated report, then use individual tools for anything that needs a closer look.</p>
    <a href="/website-investigation/" class="learn-cta">Run Website Health Check →</a>
    <p style="margin-top:1.25rem;font-size:0.92rem;color:var(--text2);">Individual checks: <a href="/ssl-checker/">SSL Checker</a> · <a href="/dns-lookup/">DNS Lookup</a> · <a href="/mx-validator/">MX Validator</a> · <a href="/robots-checker/">Robots Checker</a></p>
  </div>

</div>


<?php include '../../_includes/footer.php'; ?>
