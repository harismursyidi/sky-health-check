<?php
$current_slug = 'terms';
$page_title = 'Terms of Service';
$page_desc = 'Terms of service for this website. Free network and security tools — simple terms for a simple site.';
$page_url = 'https://www.This website/terms/';
$canonical = 'https://www.This website/terms/';
$jsonld = '{"@context":"https://schema.org","@type":"WebPage","name":"Terms of Service","url":"https://www.This website/terms/","description":"Terms of service for this website.","isPartOf":{"@type":"WebSite","name":"this website","url":"https://www.This website"}}';
?>
<?php include '../_includes/head.php'; ?>

<div class="breadcrumb"><a href="/">Home</a><span>›</span> Terms of Service</div>

<div class="tool-content" style="max-width:680px;margin:0 auto">
  <a href="/" class="tool-back"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg> All Tools</a>

  <div class="tool-header">
    <h2 class="section-title">Terms of Service</h2>
    <p class="tool-desc" style="margin-bottom:0">Last updated: July 6, 2026</p>
  </div>

  <div class="pp-section">
    <h3>Acceptance of Terms</h3>
    <p class="tool-desc">By accessing or using this website, you agree to be bound by these Terms of Service. If you do not agree with any part of these terms, you should not use the site. These terms apply to all visitors, users, and others who access or use the service.</p>
  </div>

  <div class="pp-section">
    <h3>Description of Service</h3>
    <p class="tool-desc">This website provides a free collection of online network and security tools, including but not limited to: SSL certificate checking, DNS lookup, WHOIS lookup, HTTP header inspection, IP geolocation, speed testing, website reachability, reverse IP lookup, subdomain discovery, and website screenshot capture. All tools are provided free of charge and do not require account creation, sign-up, or any form of registration.</p>
  </div>

  <div class="pp-section">
    <h3>Acceptable Use</h3>
    <p class="tool-desc">You agree to use this website only for lawful purposes and in accordance with these terms. The following activities are strictly prohibited:</p>
    <ul class="pp-list">
      <li>Using the tools to scan, probe, or target systems, networks, or domains you do not own or have explicit written authorization to test.</li>
      <li>Automating queries through scripts, bots, or any programmatic method without prior approval.</li>
      <li>Attempting to overwhelm, disrupt, or degrade the service through bulk requests, scraping, or denial-of-service techniques.</li>
      <li>Using the service for any purpose that violates applicable local, national, or international law.</li>
      <li>Circumventing rate limits, security measures, or access controls.</li>
      <li>Using results to harass, harm, or threaten any individual or organization.</li>
    </ul>
  </div>

  <div class="pp-section">
    <h3>Rate Limits</h3>
    <p class="tool-desc">To ensure fair and stable access for all users, this website enforces rate limits on tool queries. Excessive or abusive request patterns may result in temporary or permanent IP-level blocking. Rate limits are not published to prevent abuse, but normal interactive use will never be affected. If you need higher throughput for a legitimate project, contact us to discuss options.</p>
  </div>

  <div class="pp-section">
    <h3>No Warranties</h3>
    <p class="tool-desc">The service is provided on an "as-is" and "as-available" basis without warranties of any kind, whether express or implied, including but not limited to implied warranties of merchantability, fitness for a particular purpose, and non-infringement. We do not warrant that the service will be uninterrupted, error-free, or free of viruses or other harmful components.</p>
  </div>

  <div class="pp-section">
    <h3>Accuracy of Results</h3>
    <p class="tool-desc">Tool results are fetched in real-time from public sources, APIs, and DNS infrastructure. We do not guarantee the accuracy, completeness, currency, or reliability of any results returned by our tools. Users should independently verify critical data through authoritative sources before relying on it for production systems, security decisions, or compliance purposes.</p>
  </div>

  <div class="pp-section">
    <h3>Intellectual Property</h3>
    <p class="tool-desc">This website — including its design, layout, code, graphics, logos, and original content — is the intellectual property of this website. You may not reproduce, distribute, modify, create derivative works from, or commercially exploit any part of the site without written permission. Output from individual tool queries (e.g., a DNS result or WHOIS record) belongs to its respective data source and may be used freely.</p>
  </div>

  <div class="pp-section">
    <h3>Limitation of Liability</h3>
    <p class="tool-desc">To the maximum extent permitted by applicable law, this website and its operators shall not be liable for any direct, indirect, incidental, special, consequential, or punitive damages arising from or related to your use of, or inability to use, the service. This includes, without limitation, damages for loss of data, revenue, profits, or business opportunities, even if this website has been advised of the possibility of such damages.</p>
  </div>

  <div class="pp-section">
    <h3>Availability</h3>
    <p class="tool-desc">We strive to maintain continuous availability but do not guarantee uninterrupted access. Scheduled maintenance, unexpected technical issues, or security incidents may cause temporary downtime. No compensation or recourse will be provided for service interruptions.</p>
  </div>

  <div class="pp-section">
    <h3>Third-Party Services</h3>
    <p class="tool-desc">The site may link to or integrate with third-party services (Cloudflare, Google, public DNS resolvers, WHOIS registries). This website is not responsible for the content, availability, privacy practices, or terms of service of any third-party service. Interactions with third parties are governed solely by their own policies.</p>
  </div>


  <div class="pp-section">
    <h3>Changes to Terms</h3>
    <p class="tool-desc">This website reserves the right to modify or replace these terms at any time. When changes are made, the updated date at the top of this page will be revised. Your continued use of the service after changes are posted constitutes your acceptance of the revised terms. We encourage periodic review of this page.</p>
  </div>

  <div class="pp-section">
    <h3>Governing Law</h3>
    <p class="tool-desc">These terms shall be governed by and construed in accordance with applicable law, without regard to conflict of law principles. Any disputes arising from these terms or the service shall be resolved through good-faith negotiation or, if necessary, in the appropriate courts of competent jurisdiction.</p>
  </div>

  <div class="pp-section">
    <h3>Contact</h3>
    <p class="tool-desc">Questions about these terms? Reach out at <a href="mailto:<?php echo htmlspecialchars(SKYAI_LEGAL_EMAIL, ENT_QUOTES); ?>"><?php echo htmlspecialchars(SKYAI_LEGAL_EMAIL); ?></a>.</p>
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
