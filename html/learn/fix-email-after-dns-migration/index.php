<?php
$current_slug = 'learn';
$page_title = 'Fix Email After a DNS Migration — sky-health-check';
$page_desc = 'Practical playbook when a site move breaks email: verify MX, SPF, DKIM, DMARC, and PTR, clear TTL lag, and confirm with live DNS tools — without guessing.';
$page_url = 'https://www.example.com/learn/fix-email-after-dns-migration/';
$canonical = 'https://www.example.com/learn/fix-email-after-dns-migration/';
$jsonld = '{"@context":"https://schema.org","@type":"Article","headline":"Fix Email After a DNS Migration","url":"https://www.example.com/learn/fix-email-after-dns-migration/","description":"Step-by-step recovery when DNS or hosting changes break email delivery.","publisher":{"@type":"Organization","name":"sky-health-check","url":"https://www.example.com"}}';
?>
<?php include '../../_includes/head.php'; ?>
<?php include '../../_includes/learn-article-styles.php'; ?>

<div class="tool-content" style="max-width:740px;margin:0 auto">

  <div class="breadcrumb">
    <a href="/">Home</a><span>›</span>
    <a href="/learn/">Learn</a><span>›</span>
    Fix Email After DNS Migration
  </div>

  <h1>Fix Email After a DNS Migration</h1>
  <p class="intro">The homepage loads. Certificates are green. Customers still say “we emailed you yesterday.” That pattern almost always means the migration updated <em>web</em> DNS (A/AAAA/CNAME) and left <em>mail</em> DNS (MX, SPF, DKIM, DMARC) or reverse DNS behind. This playbook is the order we use when diagnosing that failure with sky-health-check tools.</p>

  <div class="learn-section">
    <h2>1. Confirm the symptom class</h2>
    <ul>
      <li><strong>Immediate bounce</strong> (“cannot find mail server”, NXDOMAIN on MX) → routing/MX problem.</li>
      <li><strong>Accept then junk / silent drop</strong> → authentication or reputation (SPF/DKIM/DMARC/PTR) more than basic MX.</li>
      <li><strong>Works for some networks only</strong> → classic TTL / propagation split; different resolvers still serve old MX.</li>
    </ul>
    <p>Run a <a href="/website-investigation/">Website Health Check</a> on the exact domain customers use (apex vs www usually share MX at the apex). Note priority findings related to mail before changing anything else.</p>
  </div>

  <div class="learn-section">
    <h2>2. Verify MX points at the live mail system</h2>
    <p>Open <a href="/mx-validator/">MX Validator</a> (or DNS Lookup → MX). You want:</p>
    <ul>
      <li>MX hostnames that match what Google Workspace, Microsoft 365, or your ESP documents <em>today</em></li>
      <li>Those hostnames resolving to addresses (no dangling names)</li>
      <li>Priorities that match the provider’s expected primary/backup pattern</li>
    </ul>
    <p>If MX still names the old shared host, restore provider MX first — do not “fix” SPF yet. Mail cannot authenticate its way around a dead exchanger.</p>
  </div>

  <div class="learn-section">
    <h2>3. Align SPF with every real sender</h2>
    <p>List everything that sends as <code>@yourdomain</code>: mailbox provider, transactional app (Shopify, billing, helpdesk), marketing ESP, and any legacy server. Encode them in a single SPF TXT at the apex (or the exact name your provider requires).</p>
    <p>Watch the <strong>10 DNS-lookup limit</strong>. Long <code>include:</code> chains produce <code>permerror</code>, which receivers treat as failure. Prefer flattening only when you understand the trade-offs, or drop unused includes.</p>
    <p>Check the published record with <a href="/dns-lookup/">DNS Lookup</a> (TXT). Compare to what you edited in the DNS panel — registrar UI typos are common.</p>
  </div>

  <div class="learn-section">
    <h2>4. Confirm DKIM and turn on DMARC gradually</h2>
    <p>Each sender should publish its DKIM CNAMEs/TXT as documented. Send a test to an external inbox and inspect headers for <code>dkim=pass</code>.</p>
    <p>Publish DMARC at <code>_dmarc.yourdomain</code> starting with <code>p=none</code> and a rua mailbox you monitor, then move to quarantine/reject once pass rates look healthy. Deep dive: <a href="/learn/email-authentication-spf-dkim-dmarc/">SPF, DKIM &amp; DMARC</a>.</p>
  </div>

  <div class="learn-section">
    <h2>5. Check reverse DNS on the sending IP</h2>
    <p>If you send from a VPS or dedicated IP (not only Workspace/M365), PTR must exist and should align with the hostname you present in SMTP. Use <a href="/reverse-ip/">Reverse IP Lookup</a> on the outbound address. Generic PTR values from the host are a frequent spam-folder cause after IP reassignment.</p>
  </div>

  <div class="learn-section">
    <h2>6. Wait on TTL — then prove convergence</h2>
    <p>Changing MX in the panel is not the same as the world seeing it. Note the old TTL before you edit. Use <a href="/dns-propagation/">DNS Propagation</a> to compare major resolvers. If one network still has old MX, that network will keep bouncing until cache expires — telling the customer to “try again” without checking propagation wastes everyone’s afternoon.</p>
  </div>

  <div class="learn-section">
    <h2>7. Re-run the health check and send real tests</h2>
    <p>After propagation looks consistent:</p>
    <ol>
      <li>Re-run <a href="/website-investigation/">Website Health Check</a></li>
      <li>Send tests from each sender (mailbox UI, app, ESP) to Gmail and at least one other provider</li>
      <li>Confirm SPF/DKIM/DMARC pass in message headers</li>
    </ol>
    <p>Keep a short written record of the final MX and SPF values. The next migration will try to drop them again.</p>
  </div>

  <div class="learn-section">
    <h2>Prevention checklist for the next move</h2>
    <ul>
      <li>Export current MX + TXT (SPF/DKIM/DMARC) <em>before</em> touching nameservers</li>
      <li>Lower TTL 24 hours ahead when you control it</li>
      <li>Cut over mail records deliberately — or leave mail at the old provider until web is stable</li>
      <li>Never delete old MX until the new provider’s admin console shows the domain verified</li>
    </ul>
    <p>Related: <a href="/learn/post-migration-website-checklist/">Post-Migration Checklist</a>, <a href="/learn/how-we-grade-website-health/">How We Grade Website Health</a>, <a href="/learn/dns-email-ssl-checklist/">DNS, Email &amp; SSL Checklist</a>.</p>
    <a class="learn-cta" href="/mx-validator/">Validate MX now</a>
  </div>

</div>

<?php include '../../_includes/footer.php'; ?>
