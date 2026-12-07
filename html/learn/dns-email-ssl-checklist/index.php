<?php
$current_slug = 'learn';
$page_title = 'DNS, Email, and SSL Checklist for Small Business Sites — sky-health-check';
$page_desc = 'A practical checklist for small business websites — DNS records, email authentication, and SSL setup explained with free verification tools.';
$page_url = 'https://www.example.com/learn/dns-email-ssl-checklist/';
$canonical = 'https://www.example.com/learn/dns-email-ssl-checklist/';
$jsonld = '{"@context":"https://schema.org","@type":"Article","headline":"DNS, Email, and SSL Checklist for Small Business Sites","url":"https://www.example.com/learn/dns-email-ssl-checklist/","description":"Checklist covering DNS, email auth, and SSL for small business websites.","publisher":{"@type":"Organization","name":"sky-health-check","url":"https://www.example.com"}}';
?>
<?php include '../../_includes/head.php'; ?>
<?php include '../../_includes/learn-article-styles.php'; ?>

<div class="tool-content" style="max-width:740px;margin:0 auto">

  <div class="breadcrumb">
    <a href="/">Home</a><span>›</span>
    <a href="/learn/">Learn</a><span>›</span>
    DNS, Email &amp; SSL Checklist
  </div>

  <h1>DNS, Email, and SSL Checklist for Small Business Sites</h1>
  <p class="intro">Small business owners rarely have a dedicated sysadmin — yet customers expect your site to load securely, your email to arrive reliably, and your domain to Just Work. This checklist distills the DNS, email, and SSL tasks that matter most, with free tools to verify each item in minutes.</p>

  <div class="learn-section">
    <h2>What This Checklist Covers (and What It Does Not)</h2>
    <p>Three layers keep most small business sites online: DNS tells the internet where to find you, SSL encrypts traffic between visitors and your server, and email records route and authenticate messages sent from your domain.</p>
    <p>This guide focuses on configuration you control at your registrar or DNS host. It does not replace legal privacy policies, PCI compliance for e-commerce, or advanced security testing. Think of it as the foundation — get these right and you eliminate the majority of "my site broke" support tickets.</p>
    <p>Print the checklist section at the end, or run through it quarterly. Certificates expire, marketing tools add new SPF includes, and hosting migrations silently orphan old records.</p>
  </div>

  <div class="learn-section">
    <h2>DNS Essentials</h2>
    <p>DNS records are the address book for your domain. One wrong entry and your website, email, or both stop working. Use the <a href="/dns-lookup/">DNS Lookup</a> tool to inspect what the world actually sees — not just what your DNS panel claims.</p>
    <h3 style="font-size:1.1rem;margin:1rem 0 0.5rem;">Records every business site needs</h3>
    <ul>
      <li><strong>A record (apex)</strong> — Points <code>yourbusiness.com</code> to your web server or CDN IP. After switching hosts, this is the first record to verify.</li>
      <li><strong>CNAME or A for www</strong> — Decide whether visitors use <code>www</code> or bare domain, then redirect the other variant consistently.</li>
      <li><strong>MX records</strong> — Tell the internet which servers accept mail for <code>@yourbusiness.com</code>. Priority numbers matter: lower values are tried first.</li>
      <li><strong>TXT records</strong> — Hold SPF, DKIM, DMARC, and domain verification strings for Google, Microsoft, and other services.</li>
    </ul>
    <p>Common mistakes: editing DNS at the registrar while nameservers point elsewhere (changes never take effect), leaving stale A records after migration, and duplicating conflicting TXT records for the same purpose.</p>
    <p>If you use a website builder (Squarespace, Wix, Shopify), follow their documented nameserver or CNAME setup exactly. Hybrid setups — shop on one platform, email on another — are where MX and web records most often diverge.</p>
  </div>

  <div class="learn-section">
    <h2>Email Setup and Authentication</h2>
    <p>Email is half of your domain's reputation. Broken MX records mean lost inquiries. Missing authentication means your newsletters land in spam — or worse, attackers spoof your domain credibly.</p>
    <p>Start with the <a href="/mx-validator/">MX Validator</a> to confirm mail exchangers resolve and respond. Then work through authentication:</p>
    <ul>
      <li><strong>SPF</strong> — A TXT record listing which servers may send mail for your domain. Keep it under 10 DNS lookups; consolidate <code>include:</code> mechanisms where possible.</li>
      <li><strong>DKIM</strong> — Cryptographic signatures proving messages were not altered in transit. Your mail provider generates the keys; you publish the public half in DNS.</li>
      <li><strong>DMARC</strong> — Tells receivers what to do when SPF or DKIM fail, and sends you aggregate reports about abuse attempts.</li>
    </ul>
    <p>For a deeper walkthrough of SPF, DKIM, and DMARC — including example records and deployment order — read our <a href="/learn/email-authentication-spf-dkim-dmarc/">Email Authentication Guide</a>.</p>
    <p>Practical tip for small teams: enable DMARC in monitoring mode (<code>p=none</code>) first, review reports for two to four weeks, then move to <code>quarantine</code> or <code>reject</code> once legitimate senders pass authentication.</p>
  </div>

  <div class="learn-section">
    <h2>SSL and HTTPS Basics</h2>
    <p>SSL (TLS) certificates encrypt data in transit and signal trust to browsers. Google treats HTTPS as a baseline ranking signal, and modern browsers flag HTTP sites as "Not Secure" — a poor first impression for any business.</p>
    <p>Run the <a href="/ssl-checker/">SSL Checker</a> against your live domain and verify:</p>
    <ul>
      <li>The certificate is valid and not expired.</li>
      <li>It covers every hostname you use publicly (apex, <code>www</code>, and any subdomains served to customers).</li>
      <li>HTTP requests redirect to HTTPS with a permanent (301) redirect.</li>
      <li>The certificate chain is complete — missing intermediates cause errors on some devices but not others.</li>
    </ul>
    <p>Most hosts and CDNs offer free certificates through Let's Encrypt with automatic renewal. Set a calendar reminder anyway, or subscribe to expiry alerts. Auto-renewal fails silently when DNS validation records are removed or domain ownership changes.</p>
    <p>If you accept payments, HTTPS is non-negotiable — but even brochure sites benefit. Contact forms, login pages, and booking widgets all transmit data that deserves encryption.</p>
  </div>

  <div class="learn-section">
    <h2>How the Three Layers Interact</h2>
    <p>DNS, email, and SSL are not independent. A typical failure chain: you move the website to a new host (A record updated), switch email to Google Workspace (MX updated), but forget to add Google's SPF include. Mail sends, but receivers mark it as suspicious.</p>
    <p>Another common pattern: you put Cloudflare in front of the site (DNS changes), while MX still points at the old cPanel server that was decommissioned. The website loads fine; email vanishes.</p>
    <p>When changing any one layer, document the before state, update all related records in one maintenance window, and verify each service after propagation. The <a href="/dns-lookup/">DNS Lookup</a> and <a href="/mx-validator/">MX Validator</a> tools help confirm the public view matches your intent.</p>
  </div>

  <div class="learn-section">
    <h2>Printable Checklist</h2>
    <p>Work through these items for each domain you operate:</p>
    <ul>
      <li>A / AAAA records point to production hosting or CDN</li>
      <li><code>www</code> resolves and redirects consistently with apex</li>
      <li>MX records match active mail provider; priorities are correct</li>
      <li>SPF record authorizes all legitimate senders (and no more)</li>
      <li>DKIM enabled and DNS selector published</li>
      <li>DMARC record present with reporting address</li>
      <li>SSL certificate valid for all public hostnames</li>
      <li>HTTP redirects to HTTPS on every entry point</li>
      <li>Test email sent and received from business addresses</li>
      <li>DNS TTL and registrar auto-renewal confirmed</li>
    </ul>
    <p>Tick every box before a marketing push, domain purchase, or host migration. Re-run the list quarterly — configuration drift is normal, not a sign of negligence.</p>
  </div>

  <div class="learn-section">
    <h2>Verify Your Configuration</h2>
    <p>Use the free tools below to check each layer, or run a combined <a href="/website-investigation/">Website Health Check</a> for SSL, DNS, and email authentication in one report.</p>
    <a href="/dns-lookup/" class="learn-cta">Check DNS Records →</a>
    <p style="margin-top:1.25rem;font-size:0.92rem;color:var(--text2);">Also try: <a href="/mx-validator/">MX Validator</a> · <a href="/ssl-checker/">SSL Checker</a> · <a href="/learn/email-authentication-spf-dkim-dmarc/">Email Authentication Guide</a></p>
  </div>

</div>


<?php include '../../_includes/footer.php'; ?>
