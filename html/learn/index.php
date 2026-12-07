<?php
$current_slug = 'learn';
$page_title = 'Learn — sky-health-check';
$page_desc = 'Guides and tutorials on SSL, DNS, HTTP headers, website reachability, IP geolocation, subdomains, dark web monitoring, and website security. Written by developers, for developers.';
$page_url = 'https://www.example.com/learn/';
$canonical = 'https://www.example.com/learn/';
$jsonld = '{"@context":"https://schema.org","@type":"CollectionPage","name":"Learn — sky-health-check","url":"https://www.example.com/learn/","description":"Guides and tutorials on network security topics.","publisher":{"@type":"Organization","name":"sky-health-check","url":"https://www.example.com"}}';
?>
<?php include '../_includes/head.php'; ?>

<div class="breadcrumb"><a href="/">Home</a><span>›</span> Learn</div>

<div class="learn-page">
  <div class="learn-hero">
    <h1>Learn</h1>
    <p class="learn-subtitle">Practical guides on network security, DNS, SSL, and web infrastructure. Written for developers, sysadmins, and anyone who wants to understand how the internet works.</p>
  </div>

  <div class="learn-grid">
    <a href="/learn/how-we-grade-website-health/" class="learn-card">
      <div class="learn-card-icon">📐</div>
      <h3>How We Grade Website Health</h3>
      <p>Transparent methodology for the Website Health Check — severity model, modules, and what we intentionally skip.</p>
    </a>
    <a href="/learn/fix-email-after-dns-migration/" class="learn-card">
      <div class="learn-card-icon">📬</div>
      <h3>Fix Email After DNS Migration</h3>
      <p>Playbook when a site move breaks mail — MX, SPF, DKIM, DMARC, PTR, and TTL convergence.</p>
    </a>
    <a href="/learn/what-is-ssl/" class="learn-card">
      <div class="learn-card-icon">🔒</div>
      <h3>What Is SSL?</h3>
      <p>How HTTPS encryption works, certificate types, and why every website needs SSL.</p>
    </a>
    <a href="/learn/what-is-dns/" class="learn-card">
      <div class="learn-card-icon">🌐</div>
      <h3>What Is DNS?</h3>
      <p>The Domain Name System explained — record types, resolution, caching, and security.</p>
    </a>
    <a href="/learn/how-to-check-domain-health/" class="learn-card">
      <div class="learn-card-icon">🩺</div>
      <h3>Domain Health Check</h3>
      <p>Step-by-step domain audit guide — or use the free Website Health Check for an automated report.</p>
    </a>
    <a href="/learn/website-audit-before-launch/" class="learn-card">
      <div class="learn-card-icon">🚀</div>
      <h3>Pre-Launch Audit</h3>
      <p>Checklist before going live — SSL, DNS, email, robots.txt, and security headers.</p>
    </a>
    <a href="/learn/how-to-read-website-health-report/" class="learn-card">
      <div class="learn-card-icon">📊</div>
      <h3>Read a Health Report</h3>
      <p>Understand priority issues, findings, and action items from the Website Health Check.</p>
    </a>
    <a href="/learn/dns-email-ssl-checklist/" class="learn-card">
      <div class="learn-card-icon">✅</div>
      <h3>DNS, Email &amp; SSL Checklist</h3>
      <p>Essential DNS, MX, SPF, and certificate checks for small business websites.</p>
    </a>
    <a href="/learn/post-migration-website-checklist/" class="learn-card">
      <div class="learn-card-icon">📦</div>
      <h3>Post-Migration Checklist</h3>
      <p>What to verify after moving to a new host, CDN, or DNS provider.</p>
    </a>
    <a href="/learn/common-security-header-mistakes/" class="learn-card">
      <div class="learn-card-icon">⚠️</div>
      <h3>Security Header Mistakes</h3>
      <p>Common HSTS, CSP, and X-Frame-Options errors — and how to fix them.</p>
    </a>
    <a href="/learn/what-are-subdomains/" class="learn-card">
      <div class="learn-card-icon">🗂️</div>
      <h3>What Are Subdomains?</h3>
      <p>Types, uses, security risks, and how to discover all subdomains for a domain.</p>
    </a>
    <a href="/learn/understanding-http-headers/" class="learn-card">
      <div class="learn-card-icon">📨</div>
      <h3>HTTP Headers Guide</h3>
      <p>Request and response headers explained, including security headers every site needs.</p>
    </a>
    <a href="/learn/port-scanning-basics/" class="learn-card">
      <div class="learn-card-icon">🔌</div>
      <h3>Website Reachability</h3>
      <p>What HTTP and HTTPS ports are, and how to check that a site answers.</p>
    </a>
    <a href="/learn/ip-geolocation-explained/" class="learn-card">
      <div class="learn-card-icon">📍</div>
      <h3>IP Geolocation</h3>
      <p>How IP-to-location mapping works, accuracy limits, and real-world use cases.</p>
    </a>
    <a href="/learn/website-security-checklist/" class="learn-card">
      <div class="learn-card-icon">✅</div>
      <h3>Security Checklist</h3>
      <p>15-point security audit checklist for website owners and developers.</p>
    </a>
    <a href="/learn/what-is-whois/" class="learn-card">
      <div class="learn-card-icon">📋</div>
      <h3>What Is WHOIS?</h3>
      <p>Domain registration records explained — ownership data, privacy, status codes, and security research uses.</p>
    </a>
    <a href="/learn/how-dns-propagation-works/" class="learn-card">
      <div class="learn-card-icon">⏱️</div>
      <h3>DNS Propagation</h3>
      <p>Why DNS changes take time, how TTL works, caching layers, and how to speed up global updates.</p>
    </a>
    <a href="/learn/understanding-http3/" class="learn-card">
      <div class="learn-card-icon">🚀</div>
      <h3>HTTP/3 & QUIC</h3>
      <p>The future of web transport — how QUIC replaces TCP, 0-RTT connections, and what it means for performance.</p>
    </a>
    <a href="/learn/csp-header-guide/" class="learn-card">
      <div class="learn-card-icon">🛡️</div>
      <h3>CSP Header Guide</h3>
      <p>Content Security Policy from basics to nonces and hashes — your strongest defense against XSS.</p>
    </a>
    <a href="/learn/email-authentication-spf-dkim-dmarc/" class="learn-card">
      <div class="learn-card-icon">📧</div>
      <h3>SPF, DKIM & DMARC</h3>
      <p>How DNS-based email authentication prevents spoofing and phishing — with a step-by-step DMARC rollout plan.</p>
    </a>
    <a href="/learn/email-security-guide/" class="learn-card">
      <div class="learn-card-icon">🛡️</div>
      <h3>Email Security Guide</h3>
      <p>SPF, DKIM, DMARC overview, email spoofing prevention, and how to check your email auth.</p>
    </a>
  </div>
</div>

<style>
.learn-page{max-width:960px;margin:0 auto;padding:40px 24px 80px}
.learn-hero h1{font-size:2rem;font-weight:800;margin:0 0 12px}
.learn-subtitle{font-size:1rem;color:var(--text2);line-height:1.7;max-width:640px;margin:0 0 40px}
.learn-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:20px}
.learn-card{display:block;padding:24px;background:var(--surface);border:1px solid var(--border);border-radius:var(--radius);text-decoration:none;color:inherit;transition:border-color .2s,transform .15s}
.learn-card:hover{border-color:var(--cyan);transform:translateY(-2px)}
.learn-card-icon{font-size:1.5rem;margin-bottom:12px}
.learn-card h3{font-size:1rem;font-weight:700;margin:0 0 8px;color:var(--text)}
.learn-card p{font-size:.85rem;color:var(--text2);line-height:1.6;margin:0}
:root.light .learn-card h3{color:var(--text)}
:root.light .learn-card p{color:var(--text2)}
@media(max-width:640px){.learn-grid{grid-template-columns:1fr}.learn-hero h1{font-size:1.5rem}}
</style>

<?php include '../_includes/footer.php'; ?>
