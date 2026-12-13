<?php
$current_slug = 'about';
$page_title = 'About — sky-health-check';
$page_desc = 'Passive website health checks for public domains. No signup. Health checks are not stored.';
$page_url = 'http://localhost/about/';
$canonical = 'http://localhost/about/';
$jsonld = '{"@context":"https://schema.org","@type":"AboutPage","name":"About sky-health-check","url":"http://localhost/about/","description":"Open source passive website health checker."}';
?>
<?php include '../_includes/head.php'; ?>

<div class="tool-content" style="max-width:680px;margin:0 auto">
  <a href="/" class="tool-back"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg> Home</a>

  <div class="tool-header">
    <h2 class="section-title">About sky-health-check</h2>
    <p class="tool-desc" style="margin-bottom:0">A free, open source website health checker you can run on your laptop.</p>
  </div>

  <div class="about-section">
    <h3>What it does</h3>
    <p class="tool-desc">Enter a public domain and get one passive report on SSL/TLS, DNS, email authentication, security headers, robots.txt, and speed. Findings come with plain-English explanations and step-by-step fixes. Nothing is written back to the site you check.</p>
  </div>

  <div class="about-section">
    <h3>Who it is for</h3>
    <p class="tool-desc">People who manage one or more public websites and want a quick, local check before or after a hosting move, a DNS change, or a certificate renewal. One copy of the app covers every site you look after, one domain at a time.</p>
  </div>

  <div class="about-section">
    <h3>Privacy</h3>
    <p class="tool-desc">Health checks run in real time and are not stored. A public name map is kept for about two hours so the page can finish, then deleted. There are no user accounts, and this copy sets no advertising or analytics cookies.</p>
  </div>

  <div class="about-section">
    <h3>Technology</h3>
    <p class="tool-desc">The stack is intentionally minimal: PHP for the backend, nginx as the web server, Docker for deployment, and a vanilla JavaScript frontend with no frameworks or build tools.</p>
  </div>

  <div class="about-section">
    <h3>Responsible use</h3>
    <p class="tool-desc">Only check systems you own or have explicit written permission to assess. See the <a href="/terms/">Terms of Service</a>. Abuse reports can be sent to <a href="mailto:<?php echo htmlspecialchars(SKYAI_LEGAL_EMAIL, ENT_QUOTES); ?>"><?php echo htmlspecialchars(SKYAI_LEGAL_EMAIL); ?></a>.</p>
  </div>

  <div class="about-section">
    <h3>Contact</h3>
    <p class="tool-desc">Found a bug or have a question about a fix step?<br>Reach out at <a href="mailto:<?php echo htmlspecialchars(SKYAI_CONTACT_EMAIL, ENT_QUOTES); ?>"><?php echo htmlspecialchars(SKYAI_CONTACT_EMAIL); ?></a>, or open an issue on the project repository.</p>
  </div>
</div>

<style>
.about-section { margin-bottom: 2rem; line-height: 1.8; }
.about-section h3 { font-size: 1.05rem; font-weight: 700; margin-bottom: 0.5rem; color: var(--text); }
.about-section p.tool-desc { color: var(--text2); margin-bottom: 0.75rem; }
.about-section a { color: var(--cyan); text-decoration: underline; text-underline-offset: 2px; }
</style>

<?php include '../_includes/footer.php'; ?>
