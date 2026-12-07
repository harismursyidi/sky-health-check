<?php
$current_slug = 'learn';
$page_title = 'Email Authentication: SPF, DKIM, and DMARC Explained — sky-health-check';
$page_desc = 'A complete guide to email authentication — SPF, DKIM, and DMARC. Learn how these DNS records prevent spoofing, phishing, and improve email deliverability.';
$page_url = 'https://www.example.com/learn/email-authentication-spf-dkim-dmarc/';
$canonical = 'https://www.example.com/learn/email-authentication-spf-dkim-dmarc/';
$jsonld = '{"@context":"https://schema.org","@type":"Article","headline":"Email Authentication: SPF, DKIM, and DMARC Explained","url":"https://www.example.com/learn/email-authentication-spf-dkim-dmarc/","description":"Learn how SPF, DKIM, and DMARC DNS records prevent email spoofing and phishing.","publisher":{"@type":"Organization","name":"sky-health-check","url":"https://www.example.com"}}';
?>
<?php include '../../_includes/head.php'; ?>

<style>
  .tool-content { max-width: 740px; margin: 0 auto; }
  .breadcrumb { margin-bottom: 1.5rem; font-size: 0.85rem; color: var(--text2); }
  .breadcrumb a { color: var(--cyan2); text-decoration: none; }
  .breadcrumb a:hover { text-decoration: underline; }
  .breadcrumb span { margin: 0 0.35rem; opacity: 0.5; }
  .learn-section { margin-bottom: 1.8rem; }
  .learn-section h3 { color: var(--text); font-size: 1.2rem; margin-bottom: 0.6rem; }
  .learn-section p { color: var(--text); line-height: 1.7; margin-bottom: 0.8rem; }
  .learn-section ul { color: var(--text); line-height: 1.7; padding-left: 1.4rem; margin-bottom: 0.8rem; }
  .learn-section li { margin-bottom: 0.35rem; }
  .learn-section code { background: rgba(255,255,255,0.08); padding: 0.15rem 0.4rem; border-radius: 4px; font-size: 0.9em; word-break: break-word; }
  :root.light .learn-section code { background: rgba(0,0,0,0.06); }
  .learn-section pre { background: var(--surface2); border: 1px solid var(--border); border-radius: 8px; padding: 16px; overflow-x: auto; margin-bottom: 1rem; font-size: 0.82rem; line-height: 1.6; }
  .learn-section pre code { background: none; padding: 0; }
  .cta-link { display: inline-block; margin-top: 1.2rem; padding: 0.7rem 1.4rem; background: var(--cyan); color: var(--bg); border-radius: 8px; text-decoration: none; font-weight: 600; transition: opacity 0.2s; }
  .cta-link:hover { opacity: 0.85; }
</style>

<div class="tool-content">
  <div class="breadcrumb"><a href="/">Home</a><span>›</span> <a href="/learn/">Learn</a><span>›</span> Email Authentication</div>

  <h1>Email Authentication: SPF, DKIM, and DMARC Explained</h1>

  <div class="learn-section">
    <h3>Why Email Authentication Matters</h3>
    <p>Email was designed in an era of trust. The original SMTP protocol had no built-in mechanism to verify that the sender of a message is who they claim to be. Anyone could set up an SMTP server, claim to be <code>ceo@company.com</code>, and send messages that looked completely legitimate. This design flaw is the foundation of phishing, spoofing, and business email compromise attacks that cost organizations billions annually.</p>
    <p>Email authentication fixes this by adding DNS-based verification layers. Three complementary protocols — SPF, DKIM, and DMARC — work together to let receiving mail servers verify that incoming messages genuinely originated from authorized servers. Together, they form a defense that, when properly configured, eliminates nearly all domain spoofing.</p>
    <p>Beyond security, email authentication directly affects deliverability. Gmail, Outlook, and Yahoo now require SPF, DKIM, and DMARC for bulk senders. Without them, your legitimate emails land in spam folders — or are rejected entirely.</p>
  </div>

  <div class="learn-section">
    <h3>SPF (Sender Policy Framework)</h3>
    <p>SPF is the simplest authentication method. It's a DNS TXT record that lists the IP addresses and servers authorized to send email on behalf of your domain. When a receiving mail server gets a message claiming to be from <code>yourdomain.com</code>, it checks your SPF record. If the sending server's IP is listed, the message passes SPF.</p>
    <p>A basic SPF record looks like this:</p>
    <pre><code>yourdomain.com.  IN  TXT  "v=spf1 include:_spf.google.com include:mailgun.org ~all"</code></pre>
    <p>Breaking down the syntax:</p>
    <ul>
      <li><code>v=spf1</code> — Required version identifier. Must be the first mechanism.</li>
      <li><code>include:_spf.google.com</code> — Include Google's SPF record (if you use Google Workspace). The receiver follows this reference and authorizes Google's IPs.</li>
      <li><code>include:mailgun.org</code> — Include Mailgun's sending servers. Each <code>include</code> can reference another domain's SPF record.</li>
      <li><code>ip4:192.0.2.0/24</code> — Authorize a specific IP range. Use for your own mail servers.</li>
      <li><code>~all</code> — "Soft fail" for everything else. Messages from unauthorized IPs are marked but still delivered. Use during testing.</li>
      <li><code>-all</code> — "Hard fail." Messages from unauthorized IPs should be rejected. This is the production goal.</li>
      <li><code>?all</code> — "Neutral." No policy. Effectively no protection. Don't use this.</li>
    </ul>
    <p><strong>SPF limits:</strong> DNS lookups are limited to 10 per SPF evaluation. If your record chains through too many <code>include</code> statements, receivers stop evaluating and return "permerror." Keep your includes under 10, and flatten if necessary.</p>
    <p><strong>The SPF forwarding problem:</strong> When email is forwarded (e.g., a university alumni address forwarding to Gmail), the forwarding server's IP isn't in your SPF record. SPF breaks on forwarded mail. This is why DKIM exists — it survives forwarding because the signature is in the email headers, not tied to the connecting IP.</p>
  </div>

  <div class="learn-section">
    <h3>DKIM (DomainKeys Identified Mail)</h3>
    <p>DKIM adds a cryptographic signature to outgoing emails. The sending mail server signs specific headers and the email body using a private key. The public key is published in DNS. The receiving server retrieves the public key, verifies the signature, and confirms the email wasn't tampered with in transit.</p>
    <p>A DKIM DNS record looks like this:</p>
    <pre><code>selector._domainkey.yourdomain.com.  IN  TXT  "v=DKIM1; k=rsa; p=MIGfMA0GCSqGSIb3..."</code></pre>
    <p>The <code>selector</code> is a label you choose — it lets you rotate keys without downtime. Multiple selectors can coexist, allowing gradual key transitions. The <code>p=</code> value is the base64-encoded public key.</p>
    <p>Key points about DKIM:</p>
    <ul>
      <li><strong>What gets signed:</strong> The <code>From</code>, <code>Subject</code>, <code>Date</code>, and other headers, plus a hash of the body. If any signed header or the body is modified in transit, the signature fails.</li>
      <li><strong>Not all mail needs signing:</strong> Some mail flows (transactional, marketing) sign everything. Internal-only mail may skip DKIM. But for maximum protection, sign all outgoing mail.</li>
      <li><strong>Key rotation:</strong> Rotate DKIM keys annually or after any suspected compromise. Publish the new key under a new selector, switch your mail server to sign with it, then remove the old selector after a transition period.</li>
      <li><strong>Relaxed vs Strict:</strong> The <code>d=</code> tag in the DKIM signature specifies the signing domain. <code>d=yourdomain.com</code> with a matching <code>From: @yourdomain.com</code> header is "aligned." This alignment is required for DMARC to pass.</li>
    </ul>
  </div>

  <div class="learn-section">
    <h3>DMARC (Domain-based Message Authentication, Reporting & Conformance)</h3>
    <p>DMARC ties SPF and DKIM together and adds a policy enforcement layer. It answers the question: "What should the receiver do if SPF or DKIM fails?" Without DMARC, receivers make their own decisions — some quarantine, some deliver with a warning, some silently drop. DMARC lets you specify the policy.</p>
    <p>A DMARC record looks like this:</p>
    <pre><code>_dmarc.yourdomain.com.  IN  TXT  "v=DMARC1; p=quarantine; rua=mailto:dmarc@yourdomain.com; pct=50; adkim=s; aspf=s"</code></pre>
    <p>Breaking down the tags:</p>
    <ul>
      <li><code>p=quarantine</code> — Policy. <code>none</code> (monitor only), <code>quarantine</code> (send to spam), or <code>reject</code> (block entirely). Always start with <code>none</code>.</li>
      <li><code>rua=mailto:dmarc@yourdomain.com</code> — Aggregate reports emailed to this address. Receivers send daily XML reports showing which messages passed/failed authentication and why. Essential for monitoring.</li>
      <li><code>ruf=mailto:forensics@yourdomain.com</code> — Forensic reports with message samples. Optional, and some receivers don't send them for privacy reasons.</li>
      <li><code>pct=50</code> — Apply the policy to 50% of failing messages. Use for gradual rollout: start at 1%, increase to 5%, 25%, 50%, 100%.</li>
      <li><code>adkim=s</code> — Strict DKIM alignment. The DKIM signing domain must exactly match the From header domain. Use <code>adkim=r</code> for relaxed (subdomain match).</li>
      <li><code>aspf=s</code> — Strict SPF alignment. The envelope-from (MAIL FROM) domain must exactly match the From header domain.</li>
      <li><code>sp=quarantine</code> — Subdomain policy. Apply this policy to subdomains separately from the apex domain.</li>
    </ul>
  </div>

  <div class="learn-section">
    <h3>The DMARC Rollout Process</h3>
    <p>Never deploy DMARC in <code>p=reject</code> mode immediately. You'll block legitimate mail. Follow this phased approach:</p>
    <p><strong>Phase 1 — Monitor (p=none):</strong> Deploy DMARC with <code>p=none</code> and a <code>rua</code> report address. Collect daily aggregate reports for 2-4 weeks. These reports show you every sender using your domain, including third-party services you forgot about (marketing platforms, billing systems, CRM tools).</p>
    <pre><code>v=DMARC1; p=none; rua=mailto:dmarc@yourdomain.com; pct=100</code></pre>
    <p><strong>Phase 2 — Identify and fix:</strong> Analyze the reports. Identify all legitimate senders. Add missing ones to SPF. Ensure all senders sign with DKIM. Fix alignment issues (e.g., a third-party sender using their domain in the envelope-from without proper DKIM alignment).</p>
    <p><strong>Phase 3 — Quarantine (p=quarantine, pct=1):</strong> Switch to quarantine mode at 1%. Monitor for complaints about missing emails. If clean, increase: 5%, 25%, 50%, 100%.</p>
    <pre><code>v=DMARC1; p=quarantine; rua=mailto:dmarc@yourdomain.com; pct=25</code></pre>
    <p><strong>Phase 4 — Reject (p=reject, pct=100):</strong> After 4-8 weeks of clean quarantine at 100%, switch to reject. Spoofed email is now blocked at the receiver level.</p>
    <pre><code>v=DMARC1; p=reject; rua=mailto:dmarc@yourdomain.com; pct=100</code></pre>
  </div>

  <div class="learn-section">
    <h3>Common Configuration Mistakes</h3>
    <ul>
      <li><strong>SPF with too many includes:</strong> Each <code>include</code> is a DNS lookup. If you chain through 15 services, receivers hit the 10-lookup limit and fail closed. Use SPF flattening services (DMARC Digest, EasyDMARC) if you have many providers.</li>
      <li><strong>DMARC reject on day one:</strong> Guaranteed to break legitimate mail flow. Always start with <code>p=none</code>.</li>
      <li><strong>Missing DKIM alignment:</strong> If your ESP signs with <code>d=sendgrid.net</code> but your From is <code>@yourdomain.com</code>, DMARC fails alignment. Configure your ESP to sign with your domain.</li>
      <li><strong>Not handling subdomains:</strong> Set <code>sp=</code> explicitly. Otherwise, subdomains inherit the apex policy, which may quarantine legitimate subdomain senders.</li>
      <li><strong>Ignoring reports:</strong> DMARC reports are gold mines of information. Set up automated parsing (dmarcian, UriPort, EasyDMARC) to visualize sender patterns and catch unauthorized use early.</li>
    </ul>
  </div>

  <div class="learn-section">
    <h3>Verifying Your Setup</h3>
    <p>Once configured, verify with these DNS lookups:</p>
    <ul>
      <li>Check SPF: <code>dig TXT yourdomain.com</code> — Look for <code>v=spf1</code> record</li>
      <li>Check DKIM: <code>dig TXT selector._domainkey.yourdomain.com</code> — Verify the public key is published</li>
      <li>Check DMARC: <code>dig TXT _dmarc.yourdomain.com</code> — Verify the policy is active</li>
    </ul>
    <p>Send a test email to <code>mail-tester.com</code> or <code>check-auth@verifier.port25.com</code> for a comprehensive authentication report. These services show you exactly what a receiving server sees.</p>
    <p>Use our <a href="/dns-lookup/" style="color:var(--cyan)">DNS Lookup</a> tool to verify your SPF, DKIM, and DMARC records are published correctly.</p>
  </div>

  <a href="/dns-lookup/" class="cta-link">Check your DNS records →</a>
</div>


<?php include '../../_includes/footer.php'; ?>
