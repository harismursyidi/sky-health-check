<?php
$current_slug = 'privacy-policy';
$page_title = 'Privacy Policy';
$page_desc = 'Privacy policy for this website. Learn how we handle your data — spoiler: we don\'t.';
$page_url = 'https://www.This website/privacy-policy/';
$canonical = 'https://www.This website/privacy-policy/';
$jsonld = '{"@context":"https://schema.org","@type":"WebPage","name":"Privacy Policy","url":"https://www.This website/privacy-policy/","description":"Privacy policy for this website.","isPartOf":{"@type":"WebSite","name":"this website","url":"https://www.This website"}}';
?>
<?php include '../_includes/head.php'; ?>

<div class="breadcrumb"><a href="/">Home</a><span>›</span> Privacy Policy</div>

<div class="tool-content" style="max-width:680px;margin:0 auto">
  <a href="/" class="tool-back"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg> All Tools</a>

  <div class="tool-header">
    <h2 class="section-title">Privacy Policy</h2>
    <p class="tool-desc" style="margin-bottom:0">Last updated: November 30, 2026</p>
  </div>

  <div class="pp-section">
    <h3>Overview</h3>
    <p class="tool-desc">This website provides free online network and security tools. This policy explains what data we collect, how we use it, and your rights. The short version: we collect almost nothing. No accounts and no sign-ups. Health checks are not kept. A public name map is kept for about two hours, then deleted.</p>
  </div>

  <div class="pp-section">
    <h3>Information We Collect</h3>
    <p class="tool-desc"><strong>Tool queries:</strong> Lookups — SSL checks, DNS lookups, WHOIS queries, HTTP header inspections, IP geolocation, website reachability, speed tests, reverse IP lookups, subdomain finds, and website screenshots — run in real time. Results are generated on the fly and sent to your browser. We do not keep those results. The public name map is the exception: the domain, the result, and a hash of the network address are kept for about two hours so the page can finish loading the list, then deleted.</p>
    <p class="tool-desc"><strong>Server logs:</strong> Our web server (nginx) generates standard access logs including IP addresses, requested URLs, timestamps, and user agents. These logs are temporary, retained only for operational purposes such as debugging, security monitoring, and mitigating abuse. They are never sold, shared, or used for user profiling.</p>
  </div>

  <div class="pp-section">
    <h3>Cookies and Local Storage</h3>
    <p class="tool-desc"><strong>Theme preference:</strong> One localStorage entry saves your light/dark mode choice. This stays in your browser and is never sent to our server.</p>
  </div>

  <div class="pp-section">
    <h3>Third-Party Services</h3>
    <ul class="pp-list">
      <li><strong>Public lookup services:</strong> DNS resolvers, WHOIS/RDAP registries, and ip-api.com receive the domain or IP address you ask to check, because that is how the lookup works.</li>
      <li><strong>Google Fonts:</strong> Font delivery via CDN. Google may log the requesting IP during font requests.</li>
    </ul>
  </div>


  <div class="pp-section">
    <h3>Partner links</h3>
    <p class="tool-desc">Some tool pages may include links to third-party products (for example Cloudflare or a domain registrar). If those links are affiliate links, we may earn a commission at no extra cost to you. Clicking them is optional and is not required to use any tool.</p>
  </div>

  <div class="pp-section">
    <h3>Data Sharing</h3>
    <p class="tool-desc">We do not sell, rent, trade, or share your data with third parties. Health checks and the other tools are not kept. A public name map is kept for about two hours and then deleted. Lookups you ask for are sent to the public services named above.</p>
  </div>

  <div class="pp-section">
    <h3>Data Retention</h3>
    <p class="tool-desc">Health checks and the other tools are not kept. Public name map results are deleted after about two hours. Server access logs are rotated and purged, typically within 7–30 days. No long-term database of tool results exists.</p>
  </div>

  <div class="pp-section">
    <h3>Your Rights</h3>
    <p class="tool-desc">Since we don't collect personal data or maintain user accounts, there is no data to access, modify, export, or delete on our end. If you believe something needs attention, contact us at the address below.</p>
  </div>

  <div class="pp-section">
    <h3>Children's Privacy</h3>
    <p class="tool-desc">Our tools are general-purpose network utilities and are not directed at children under 13. We do not knowingly collect information from children.</p>
  </div>

  <div class="pp-section">
    <h3>Changes to This Policy</h3>
    <p class="tool-desc">We may update this policy from time to time. Material changes will be reflected by updating the "Last updated" date at the top of this page. Continued use of this website after changes constitutes acceptance of the revised policy.</p>
  </div>

  <div class="pp-section">
    <h3>Contact</h3>
    <p class="tool-desc">Questions or concerns about privacy? Reach out at <a href="mailto:<?php echo htmlspecialchars(SKYAI_PRIVACY_EMAIL, ENT_QUOTES); ?>"><?php echo htmlspecialchars(SKYAI_PRIVACY_EMAIL); ?></a>.</p>
  </div>
</div>

<style>
.pp-section { margin-bottom: 2rem; line-height: 1.8; }
.pp-section h3 { font-size: 1.05rem; font-weight: 700; margin-bottom: 0.5rem; color: var(--text); }
.pp-section p.tool-desc { color: var(--text2); margin-bottom: 0.75rem; }
.pp-section a { color: var(--cyan); text-decoration: underline; text-underline-offset: 2px; }
.pp-list { list-style: none; padding: 0; margin: 0; }
.pp-list li { padding-left: 1.25rem; margin-bottom: 0.6rem; color: var(--text2); position: relative; }
.pp-list li::before { content: '•'; position: absolute; left: 0; color: var(--text3); }
</style>

<?php include '../_includes/footer.php'; ?>
