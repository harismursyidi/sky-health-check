<?php
$current_slug = 'learn';
$page_title = 'What Are Subdomains? — sky-health-check';
$page_desc = 'Learn what subdomains are, how they work, common types, security risks of forgotten subdomains, and how to discover all subdomains for any domain.';
$page_url = 'https://www.example.com/learn/what-are-subdomains/';
$canonical = 'https://www.example.com/learn/what-are-subdomains/';
$jsonld = '{"@context":"https://schema.org","@type":"Article","headline":"What Are Subdomains? Types, Uses, and Security Risks","url":"https://www.example.com/learn/what-are-subdomains/","description":"Learn about subdomains, their types, uses, and security implications.","publisher":{"@type":"Organization","name":"sky-health-check","url":"https://www.example.com"}}';
?>
<?php include '../../_includes/head.php'; ?>

<style>
.subdomain-learn p { color: var(--text); margin-bottom: 1rem; line-height: 1.75; font-size: 1.05rem; }
.subdomain-learn h2 { color: var(--text); margin: 2.2rem 0 0.8rem; font-size: 1.45rem; }
.subdomain-learn h3 { color: var(--text); margin: 1.8rem 0 0.6rem; font-size: 1.2rem; }
.subdomain-learn strong { color: var(--text); }
.subdomain-learn code { background: var(--bg-tertiary, rgba(255,255,255,0.06)); padding: 0.15em 0.45em; border-radius: 4px; font-size: 0.92em; color: #8be9fd; }
.subdomain-learn ul, .subdomain-learn ol { color: var(--text); margin: 0.5rem 0 1.2rem 1.4rem; line-height: 1.85; }
.subdomain-learn li { margin-bottom: 0.35rem; }
.learn-section { margin-bottom: 1.5rem; padding: 1.4rem 1.6rem; background: var(--bg-secondary, rgba(255,255,255,0.03)); border-radius: 10px; border: 1px solid var(--border-color, rgba(255,255,255,0.07)); }
.cta-box { text-align: center; padding: 2rem 1.5rem; background: linear-gradient(135deg, rgba(139,233,253,0.08), rgba(80,250,123,0.06)); border: 1px solid rgba(139,233,253,0.15); border-radius: 12px; margin-top: 2rem; }
.cta-box a { display: inline-block; margin-top: 0.8rem; padding: 0.65rem 1.8rem; background: var(--cyan); color: #111; font-weight: 600; border-radius: 8px; text-decoration: none; font-size: 1rem; transition: opacity 0.2s; }
.cta-box a:hover { opacity: 0.88; }
</style>

<div class="breadcrumb"><a href="/">Home</a><span>›</span> <a href="/learn/">Learn</a><span>›</span> What Are Subdomains?</div>

<div class="tool-content" style="max-width:740px;margin:0 auto">
  <div class="subdomain-learn">

    <h1 style="color:var(--text);margin-bottom:0.4rem">What Are Subdomains?</h1>
    <p style="margin-top:0">A <strong>subdomain</strong> is a prefix added to a domain name that separates a section of a website or points traffic to a different service entirely. In <code>blog.example.com</code>, the subdomain is <code>blog</code>, the domain is <code>example</code>, and the top-level domain (TLD) is <code>.com</code>. Subdomains are free to create — you don't need to register a new domain — and they resolve through the same DNS hierarchy as the parent domain.</p>

    <div class="learn-section">
      <h2>How DNS Resolves Subdomains</h2>
      <p>When a browser requests <code>api.shopify.com</code>, the resolver first queries the <code>.com</code> nameservers, then the authoritative nameservers for <code>shopify.com</code>. Those nameservers hold a special resource record — an <strong>A record</strong> (for IPv4) or <strong>CNAME</strong> (for an alias) — that maps <code>api.shopify.com</code> to a specific IP address. If no record exists, the DNS query returns <code>NXDOMAIN</code> and the browser shows an error. Crucially, subdomains can point to <em>completely different servers</em> than the main domain, or even to third-party services like CDNs and SaaS platforms.</p>
    </div>

    <div class="learn-section">
      <h2>Common Subdomain Types</h2>
      <ul>
        <li><strong>www</strong> — The traditional web-facing subdomain. Most sites now redirect <code>www</code> to the apex domain or vice versa, but the record still exists in DNS.</li>
        <li><strong>mail</strong> / <strong>smtp</strong> — Handles incoming and outgoing email. MX records reference <code>mail.example.com</code> for mail delivery routing.</li>
        <li><strong>api</strong> — Backend APIs that serve mobile apps, SPAs, or third-party integrations. Usually not user-facing directly.</li>
        <li><strong>cdn</strong> / <strong>static</strong> — Content delivery networks or static asset servers that offload images, CSS, and JS from the origin server.</li>
        <li><strong>staging</strong> / <strong>dev</strong> / <strong>test</strong> — Pre-production environments where changes are tested before going live. These are often meant to be private.</li>
        <li><strong>admin</strong> / <strong>dashboard</strong> / <strong>panel</strong> — Administrative interfaces, CMS backends, or control panels for managing the site.</li>
      </ul>
    </div>

    <div class="learn-section">
      <h2>Wildcard Subdomains</h2>
      <p>A <strong>wildcard DNS record</strong> (<code>*.example.com</code>) matches any subdomain that doesn't have its own explicit record. This is useful for multi-tenant SaaS apps where every customer gets <code>customer.app.com</code>, or for vanity URL systems. However, wildcards can mask orphaned services — if a developer spins up <code>debug-example.example.com</code>, the wildcard catches it even if the team forgets it exists. Wildcards also make brute-force subdomain enumeration impractical, since every guessed name resolves successfully.</p>
    </div>

    <div class="learn-section">
      <h2>Why Subdomains Matter for Security</h2>
      <p>Forgotten subdomains are one of the most common — and most dangerous — security blind spots in any organization's infrastructure.</p>

      <h3>Orphaned and Abandoned Subdomains</h3>
      <p>Teams create subdomains for projects, experiments, and temporary services. When the project ends, the DNS record often survives. An orphaned subdomain might still point to a decommissioned server, an outdated CMS with known vulnerabilities, or an internal tool that was never meant to be public. Bug bounty hunters and attackers specifically hunt for these because they're soft targets.</p>

      <h3>Subdomain Takeover</h3>
      <p>When a subdomain points to a third-party service (via CNAME) and that service is deactivated or the account is closed, the DNS record remains. An attacker registers the abandoned resource on the third-party platform, gaining full control of the subdomain. This is called a <strong>subdomain takeover</strong> and can lead to cookie theft, phishing pages hosted on a legitimate domain, and complete reputation damage. Famous examples include takeover of Heroku, GitHub Pages, and Shopify-hosted subdomains.</p>

      <h3>Information Leakage</h3>
      <p>Subdomain names themselves reveal information: <code>staging-crm.example.com</code> tells an attacker what CRM you use, <code>jenkins-prod.example.com</code> exposes your CI/CD tool, and <code>vpn.example.com</code> pinpoints your remote access gateway. Even without accessing the service, knowing it exists narrows the attack surface.</p>
    </div>

    <div class="learn-section">
      <h2>How Attackers Discover Subdomains</h2>
      <p>Enumeration is the first step in most reconnaissance workflows. Here are the main techniques:</p>
      <ul>
        <li><strong>Certificate Transparency (CT) logs</strong> — Every publicly issued SSL certificate is logged in CT databases. Parsing these logs reveals subdomains that have valid certificates, even if the DNS records are gone. This is passive, extremely effective, and leaves no trace on the target's infrastructure.</li>
        <li><strong>DNS brute force</strong> — Automated tools (Subfinder, Amass, Gobuster) iterate through massive wordlists of common subdomain names, querying DNS for each one. With the right wordlist, this uncovers dozens of forgotten services in minutes.</li>
        <li><strong>DNS zone transfer</strong> — If an authoritative nameserver is misconfigured to allow zone transfers (<code>AXFR</code>), an attacker can download the entire DNS record set for the domain in a single request. This reveals every subdomain instantly.</li>
        <li><strong>Search engines and web archives</strong> — Google dorking with <code>site:example.com -www</code>, Wayback Machine snapshots, and Shodan all index subdomains over time, building a historical record even after records are removed.</li>
      </ul>
    </div>

    <div class="learn-section">
      <h2>How to Audit Your Own Subdomains</h2>
      <ol>
        <li><strong>Run a subdomain discovery scan</strong> — Use a tool like our <a href="/subdomain-finder/">Subdomain Finder</a> to enumerate all known subdomains for your domain via CT logs and DNS resolution.</li>
        <li><strong>Review every result</strong> — For each subdomain, check: Does it resolve? Does it serve a live page? Is the service still needed? Who owns the underlying infrastructure?</li>
        <li><strong>Delete stale records</strong> — Remove DNS records for decommissioned services immediately. There's no reason to keep a dead subdomain active.</li>
        <li><strong>Avoid CNAMEs to third parties without monitoring</strong> — If a subdomain uses a CNAME to an external service, set a calendar reminder to verify the service is still active and the account is in good standing.</li>
        <li><strong>Restrict nameserver access</strong> — Disable zone transfers on your authoritative DNS servers and use role-based access for anyone who can create or modify DNS records.</li>
      </ol>
    </div>

    <div class="cta-box">
      <h3 style="margin:0 0 0.4rem;color:var(--text)">Find All Subdomains for Any Domain</h3>
      <p style="margin:0;font-size:0.95rem">Discover forgotten, leaked, and orphaned subdomains in seconds — using certificate transparency logs and live DNS checks.</p>
      <a href="/subdomain-finder/">Launch Subdomain Finder →</a>
    </div>

  </div>
</div>


<?php include '../../_includes/footer.php'; ?>
