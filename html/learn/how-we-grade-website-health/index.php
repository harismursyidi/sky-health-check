<?php
$current_slug = 'learn';
$page_title = 'How We Grade Website Health — sky-health-check';
$page_desc = 'Transparent methodology for the sky-health-check Website Health Check: how we probe SSL, DNS, email, headers, and performance — and how severity is assigned without vanity scores.';
$page_url = 'https://www.example.com/learn/how-we-grade-website-health/';
$canonical = 'https://www.example.com/learn/how-we-grade-website-health/';
$jsonld = '{"@context":"https://schema.org","@type":"Article","headline":"How We Grade Website Health","url":"https://www.example.com/learn/how-we-grade-website-health/","description":"Methodology behind the sky-health-check Website Health Check severity levels and modules.","publisher":{"@type":"Organization","name":"sky-health-check","url":"https://www.example.com"}}';
?>
<?php include '../../_includes/head.php'; ?>
<?php include '../../_includes/learn-article-styles.php'; ?>

<div class="tool-content" style="max-width:740px;margin:0 auto">

  <div class="breadcrumb">
    <a href="/">Home</a><span>›</span>
    <a href="/learn/">Learn</a><span>›</span>
    How We Grade Website Health
  </div>

  <h1>How We Grade Website Health</h1>
  <p class="intro">Most “site graders” hide a black-box score. The <a href="/website-investigation/">Website Health Check</a> on sky-health-check is different on purpose: we run live probes, explain evidence in plain English, and rank issues by real-world impact — not by whether your stack matches someone else’s marketing checklist.</p>

  <div class="learn-section">
    <h2>Design goals</h2>
    <p>We built the check for three audiences that usually talk past each other: developers who need evidence, small-business owners who need priorities, and agencies who need a shareable handoff. That means:</p>
    <ul>
      <li><strong>Live data</strong> — results come from probes at check time (DNS, TLS handshake, HTTP headers, public mail-related records), not a stale crawl archive.</li>
      <li><strong>No vanity score as the product</strong> — a single number encourages gaming and hides whether the failure is “expired cert” or “missing Permissions-Policy.”</li>
      <li><strong>Actionable language</strong> — each finding should answer: what broke, who feels it (visitors, mail, SEO bots), and what to change first.</li>
      <li><strong>Honest limits</strong> — we are not a pentest, not a WAF, and not continuous monitoring from every continent.</li>
    </ul>
  </div>

  <div class="learn-section">
    <h2>Severity model</h2>
    <p>Findings are grouped into three practical buckets:</p>
    <ol>
      <li><strong>Priority / critical</strong> — something that breaks trust or delivery <em>now</em>: expired or hostname-mismatched TLS; MX missing or non-resolving when the domain is expected to receive mail; core DNS pointing at a dead end for the hostname users type.</li>
      <li><strong>Warning</strong> — elevated risk or impending failure: certificate nearing expiry, incomplete email authentication (e.g. SPF present but DMARC absent on a sending domain), contradictory answers across major resolvers, outdated TLS versions still offered.</li>
      <li><strong>Info / recommendation</strong> — hardening and clarity: additional security headers, robots.txt hygiene, performance headroom. These matter, but they should not drown out a dead certificate.</li>
    </ol>
    <p>Context matters. A static brochure site with no outbound mail is not graded the same way as a store that sends order receipts. The report text calls out when a gap is catastrophic versus optional hardening — read the explanation, not only the color.</p>
  </div>

  <div class="learn-section">
    <h2>What each module is responsible for</h2>
    <p><strong>TLS / SSL</strong> — We complete a handshake to the hostname on 443 and inspect the presented leaf certificate (validity window, name coverage, issuer, protocol). We care about what browsers will see on that name, including common apex vs www mismatches. Details: <a href="/ssl-checker/">SSL Checker</a>.</p>
    <p><strong>DNS</strong> — We query public DNS for the records that make a site and its mail reachable. Inconsistencies and missing essentials surface here; deep record browsing lives in <a href="/dns-lookup/">DNS Lookup</a> and <a href="/dns-propagation/">DNS Propagation</a>.</p>
    <p><strong>Email authentication</strong> — MX resolvability plus SPF (and related TXT signals) so “site moved, mail died” is visible in the same report as HTTPS. Deeper rollouts: <a href="/mx-validator/">MX Validator</a> and <a href="/learn/email-authentication-spf-dkim-dmarc/">SPF, DKIM &amp; DMARC</a>.</p>
    <p><strong>Security headers</strong> — Response headers that reduce clickjacking, mixed content fallout, and XSS blast radius (HSTS, CSP, frame options, and related). Absence is often a warning or info depending on platform constraints — many managed hosts set these at the edge. Use <a href="/security-headers/">Security Headers</a> / <a href="/header-inspector/">Header Inspector</a> for raw evidence.</p>
    <p><strong>Crawl / ads signals</strong> — robots.txt (and ads.txt when relevant) so you do not accidentally block indexing or leave publisher files inconsistent after a redesign.</p>
    <p><strong>Performance snapshot</strong> — Time-to-first-byte and related timing from our vantage point. It is a signal, not a lab Lighthouse substitute from every city.</p>
    <p><strong>Full check extras</strong> — The network route, plus whether the site answers on HTTP and HTTPS. Other services are not probed. Only check systems you own or may assess.</p>
  </div>

  <div class="learn-section">
    <h2>What we intentionally do not do</h2>
    <ul>
      <li>Store your queried domains or report history in a user profile</li>
      <li>Claim malware / phishing “safety” scores from third-party blacklists as the core product</li>
      <li>Replace authenticated security testing, dependency scanning, or SOC monitoring</li>
      <li>Guarantee identical results from every network path (CDN anycast and DNS TTL make that impossible)</li>
    </ul>
  </div>

  <div class="learn-section">
    <h2>How to use the grade in practice</h2>
    <p>Fix priority items first, re-run after DNS TTL, then schedule warnings. Share the priority list with contractors as the acceptance criteria for a migration. For section-by-section reading tips, continue with <a href="/learn/how-to-read-website-health-report/">How to Read a Website Health Report</a>. For launch timing, use <a href="/learn/website-audit-before-launch/">Pre-Launch Audit</a>.</p>
    <a class="learn-cta" href="/website-investigation/">Run a Website Health Check</a>
  </div>

</div>

<?php include '../../_includes/footer.php'; ?>
