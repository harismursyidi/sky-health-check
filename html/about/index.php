<?php
$current_slug = 'about';
$page_title = 'About';
$page_desc = 'Free network and security tools. No signup. Health checks are not stored. A name map is kept for about two hours.';
$page_url = 'https://www.This website/about/';
$canonical = 'https://www.This website/about/';
$jsonld = '{"@context":"https://schema.org","@type":"AboutPage","name":"About this website","url":"https://www.This website/about/","description":"Free, fast, privacy-first network and security tools.","mainEntity":{"@type":"Organization","name":"this website","url":"https://www.This website"}}';
?>
<?php include '../_includes/head.php'; ?>

<div class="tool-content" style="max-width:680px;margin:0 auto">
  <a href="/" class="tool-back"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg> All Tools</a>

  <div class="tool-header">
    <h2 class="section-title">About this website</h2>
    <p class="tool-desc" style="margin-bottom:0">A free collection of network and security tools, built for people who just need answers.</p>
  </div>

  <div class="about-section">
    <h3>Website Health Check</h3>
    <p class="tool-desc">If you want one answer — <em>is my website okay?</em> — start with the <a href="/website-investigation/">Website Health Check</a>. Enter any domain and get a free report covering SSL, DNS, email, security headers, and speed, explained in plain English. Individual tools below remain available for deeper investigation.</p>
    <p class="tool-desc">We publish how severity is assigned — live probes, impact-based priorities, no vanity score as the product — in <a href="/learn/how-we-grade-website-health/">How We Grade Website Health</a>. That methodology is the product difference: evidence you can hand to a host or agency, not a opaque letter grade.</p>
  </div>

  <div class="about-section">
    <h3>What is this website?</h3>
    <p class="tool-desc">This website is a free, browser-based toolkit for network diagnostics and security research. It provides tools like SSL certificate checking, DNS lookups, WHOIS queries, HTTP header inspection, IP geolocation, website reachability, speed testing, reverse IP lookup, subdomain discovery, and website screenshot capture — all in one place, with no account required.</p>
  </div>

  <div class="about-section">
    <h3>Built for developers, sysadmins, and security researchers</h3>
    <p class="tool-desc">Every tool on this website is designed for speed and simplicity. No popups, no email capture walls, no fake rate limits pushing you toward a paid tier. Enter a domain or IP, get results instantly. The interface is clean, the output is structured, and everything works on mobile.</p>
  </div>

  <div class="about-section">
    <h3>Privacy by design</h3>
    <p class="tool-desc">Health checks run in real time and are not stored. A public name map is kept for about two hours so the page can finish, then deleted. There are no user accounts, and this copy sets no advertising or analytics cookies.</p>
  </div>

  <div class="about-section">
    <h3>Open and free to use</h3>
    <p class="tool-desc">This website is and will remain free. No sign-ups, no subscriptions, no paywalls. The goal is to provide genuinely useful tools that respect your time and your privacy.</p>
  </div>

  <div class="about-section">
    <h3>Technology</h3>
    <p class="tool-desc">The stack is intentionally minimal: PHP for the backend, nginx as the web server, Docker for deployment, and a vanilla JavaScript frontend with no frameworks or build tools. Less complexity means faster responses and fewer things to break.</p>
  </div>

  <div class="about-section">
    <h3>Who maintains this website?</h3>
    <p class="tool-desc">This website is built and maintained by an independent developer, focused on practical infrastructure tooling without the bloat of enterprise SaaS dashboards. The site is actively updated — tools are patched when DNS providers change behavior, new TLS requirements emerge, or users report edge cases through <a href="mailto:<?php echo htmlspecialchars(SKYAI_CONTACT_EMAIL, ENT_QUOTES); ?>"><?php echo htmlspecialchars(SKYAI_CONTACT_EMAIL); ?></a>.</p>
  </div>

  <div class="about-section">
    <h3>Editorial content &amp; learn guides</h3>
    <p class="tool-desc">Beyond interactive tools, we publish original guides in the <a href="/learn/">Learn</a> section — step-by-step articles on SSL, DNS propagation, email authentication, security headers, and website launch checklists. These articles are written for humans, not search engines: they explain concepts, show real failure scenarios, and link to the relevant free tools on this site.</p>
    <p class="tool-desc">Recent playbooks include <a href="/learn/fix-email-after-dns-migration/">Fix Email After a DNS Migration</a> and the Health Check grading methodology above — content that only makes sense in the context of how this site actually probes the public internet.</p>
  </div>

  <div class="about-section">
    <h3>Responsible use</h3>
    <p class="tool-desc">Port scanning, subdomain discovery, and similar tools can be misused. We enforce rate limits and expect users to follow our <a href="/terms/">Terms of Service</a> — only test systems you own or have explicit written permission to assess. Abuse reports can be sent to <a href="mailto:<?php echo htmlspecialchars(SKYAI_LEGAL_EMAIL, ENT_QUOTES); ?>"><?php echo htmlspecialchars(SKYAI_LEGAL_EMAIL); ?></a>.</p>
  </div>

  <div class="about-section">
    <h3>Contact</h3>
    <p class="tool-desc">Found a bug? Have a feature request? Just want to say hello?<br>Reach out at <a href="mailto:<?php echo htmlspecialchars(SKYAI_CONTACT_EMAIL, ENT_QUOTES); ?>"><?php echo htmlspecialchars(SKYAI_CONTACT_EMAIL); ?></a>.</p>
  </div>
</div>

<style>
.about-section { margin-bottom: 2rem; line-height: 1.8; }
.about-section h3 { font-size: 1.05rem; font-weight: 700; margin-bottom: 0.5rem; color: var(--text); }
.about-section p.tool-desc { color: var(--text2); margin-bottom: 0.75rem; }
.about-section a { color: var(--cyan); text-decoration: underline; text-underline-offset: 2px; }
</style>

<?php include '../_includes/footer.php'; ?>
