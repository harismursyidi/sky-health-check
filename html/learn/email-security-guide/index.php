<?php
$current_slug = 'learn';
$page_title = 'Email Security Guide — sky-health-check';
$page_desc = 'Learn about email security fundamentals: SPF, DKIM, DMARC, email spoofing, how to check your email authentication, and protect against phishing.';
$page_url = 'https://www.example.com/learn/email-security-guide/';
$canonical = 'https://www.example.com/learn/email-security-guide/';
$jsonld = '{"@context":"https://schema.org","@type":"Article","headline":"Email Security Guide: SPF, DKIM, DMARC, and Spoofing Protection","url":"https://www.example.com/learn/email-security-guide/","description":"A practical email security guide covering SPF, DKIM, DMARC, spoofing, and how to check email authentication.","publisher":{"@type":"Organization","name":"sky-health-check","url":"https://www.example.com"}}';
?>
<?php include '../../_includes/head.php'; ?>

<style>
  .tool-content { max-width: 740px; margin: 0 auto; }
  .breadcrumb { margin-bottom: 1.5rem; font-size: 0.85rem; color: var(--text2); }
  .breadcrumb a { color: var(--cyan); text-decoration: none; }
  .breadcrumb a:hover { text-decoration: underline; }
  .breadcrumb span { margin: 0 0.35rem; opacity: 0.5; }
  .learn-section { margin-bottom: 1.8rem; }
  .learn-section h3 { color: var(--text); font-size: 1.2rem; margin-bottom: 0.6rem; }
  .learn-section p { color: var(--text); line-height: 1.7; margin-bottom: 0.8rem; }
  .learn-section ul { color: var(--text); line-height: 1.7; padding-left: 1.4rem; margin-bottom: 0.8rem; }
  .learn-section li { margin-bottom: 0.35rem; }
  .learn-section code { background: rgba(255,255,255,0.08); padding: 0.15rem 0.4rem; border-radius: 4px; font-size: 0.9em; }
  .cta-link { display: inline-block; margin-top: 1.2rem; padding: 0.7rem 1.4rem; background: var(--cyan); color: #fff; border-radius: 8px; text-decoration: none; font-weight: 600; transition: opacity 0.2s; }
  .cta-link:hover { opacity: 0.85; }
</style>

<div class="tool-content">
  <div class="breadcrumb"><a href="/">Home</a><span>›</span> <a href="/learn/">Learn</a><span>›</span> Email Security Guide</div>

  <h1>Email Security Guide: SPF, DKIM, DMARC, and Spoofing Protection</h1>

  <div class="learn-section">
    <h3>The Email Spoofing Problem</h3>
    <p>Email was designed in the 1970s with a trust model that assumed everyone on the network was trustworthy. The SMTP protocol allows anyone to put any email address in the <code>From:</code> header — there's no built-in verification that the sender actually controls that address. This makes email spoofing trivially easy and is the foundation of most phishing attacks.</p>
    <p>Every day, billions of spoofed emails are sent worldwide. Attackers impersonate banks, payment processors, colleagues, and well-known brands to trick recipients into revealing credentials, transferring money, or installing malware. The consequences range from individual account compromise to massive data breaches and financial fraud.</p>
    <p>To combat this, the email industry developed DNS-based authentication standards that let domain owners declare which mail servers are authorized to send email on their behalf. The three core standards — SPF, DKIM, and DMARC — work together to verify sender identity and give receiving servers a framework for deciding what to do with unauthenticated mail.</p>
  </div>

  <div class="learn-section">
    <h3>SPF: Sender Policy Framework</h3>
    <p>SPF is a DNS TXT record that lists the IP addresses and mail servers authorized to send email from your domain. When a receiving mail server gets a message, it checks the SPF record of the domain in the envelope sender address (<code>MAIL FROM</code>) and verifies that the message originated from an authorized server.</p>
    <p>A basic SPF record looks like this:</p>
    <p><code>v=spf1 include:_spf.google.com ~all</code></p>
    <p>This record says: authorized senders include all IPs listed in Google's SPF record, and other servers should be treated with suspicion (<code>~all</code>). SPF mechanisms include:</p>
    <ul>
      <li><code>ip4:</code> and <code>ip6:</code> — authorize specific IP addresses or ranges.</li>
      <li><code>include:</code> — reference another domain's SPF record (for third-party senders like Google Workspace, Mailchimp, or SendGrid).</li>
      <li><code>a:</code> and <code>mx:</code> — authorize the domain's own A record IPs or MX server IPs.</li>
      <li><code>+all</code> (pass), <code>~all</code> (softfail), <code>-all</code> (fail), <code>?all</code> (neutral) — the all mechanism determines what happens for unauthorized senders.</li>
    </ul>
    <p>SPF's main limitation is that it only checks the envelope sender, not the visible <code>From:</code> header that users see. An attacker can pass SPF while spoofing the display name and <code>From:</code> address. This is where DMARC comes in.</p>
  </div>

  <div class="learn-section">
    <h3>DKIM: DomainKeys Identified Mail</h3>
    <p>DKIM adds a cryptographic signature to outgoing emails. When your mail server sends a message, it generates a hash of selected headers and the body, signs it with a private key, and adds the signature as a <code>DKIM-Signature</code> header. The corresponding public key is published in a DNS TXT record under <code>default._domainkey.yourdomain.com</code>.</p>
    <p>When a receiving server gets the message, it retrieves the public key from DNS, recomputes the hash, and verifies the signature. If it matches, the message hasn't been tampered with in transit and was indeed sent by a server that holds the private key.</p>
    <p>Key aspects of DKIM:</p>
    <ul>
      <li><strong>Signed headers:</strong> The selector specifies which headers are included in the signature. Typically <code>From:</code>, <code>To:</code>, <code>Subject:</code>, and <code>Date:</code> are signed. If any signed header is modified, the signature breaks.</li>
      <li><strong>Body hash:</strong> The message body is also hashed, so any content modification invalidates the signature.</li>
      <li><strong>Selectors:</strong> You can have multiple DKIM keys using different selectors, allowing key rotation without downtime.</li>
      <li><strong>Key rotation:</strong> DKIM keys should be rotated periodically (at least annually) to limit the impact of any key compromise.</li>
    </ul>
  </div>

  <div class="learn-section">
    <h3>DMARC: Putting It All Together</h3>
    <p>DMARC ties SPF and DKIM together with a policy that tells receiving servers what to do when authentication fails. It's published as a DNS TXT record at <code>_dmarc.yourdomain.com</code> and includes:</p>
    <ul>
      <li><strong>Policy (<code>p</code>):</strong> <code>none</code> (monitor only, don't block), <code>quarantine</code> (send to spam/junk), or <code>reject</code> (don't deliver). Most domains should start at <code>p=none</code> to monitor, then move to <code>quarantine</code> and eventually <code>reject</code>.</li>
      <li><strong>Alignment:</strong> DMARC checks that the domain in the <code>From:</code> header aligns with either the SPF-checked domain (strict alignment) or the DKIM signing domain (relaxed alignment, same domain or subdomain).</li>
      <li><strong>Reporting (<code>rua</code> and <code>ruf</code>):</strong> Aggregate reports (<code>rua</code>) are daily XML summaries of authentication results. Forensic reports (<code>ruf</code>) are sent immediately for individual failures (sensitive — rarely used).</li>
    </ul>
    <p>A recommended DMARC record: <code>v=DMARC1; p=quarantine; rua=mailto:dmarc@yourdomain.com; pct=100</code></p>
    <p>For a deeper walkthrough of setup and configuration, see our <a href="/learn/email-authentication-spf-dkim-dmarc/" style="color: var(--cyan)">full SPF, DKIM &amp; DMARC guide</a>.</p>
  </div>

  <div class="learn-section">
    <h3>How to Check Your Email Security</h3>
    <p>To verify your domain's email authentication is properly configured, you can check several things:</p>
    <ul>
      <li><strong>SPF Record:</strong> Run <code>dig TXT yourdomain.com</code> and look for a record starting with <code>v=spf1</code>. Ensure it has an <code>-all</code> or <code>~all</code> mechanism. Avoid <code>+all</code> (allows anyone).</li>
      <li><strong>DKIM Record:</strong> Run <code>dig TXT default._domainkey.yourdomain.com</code> and verify a public key is published. Send a test email to an address that returns authentication results (like Gmail's <code>gmail-smtp-in.l.google.com</code>).</li>
      <li><strong>DMARC Record:</strong> Run <code>dig TXT _dmarc.yourdomain.com</code> and verify the policy. Check aggregate reports at the <code>rua</code> address for authentication data.</li>
      <li><strong>MX Records:</strong> Verify your MX records point to the correct mail servers with <code>dig MX yourdomain.com</code>. Invalid MX records cause delivery failures.</li>
    </ul>
    <p>Use our <a href="/mx-validator/" style="color: var(--cyan)">MX Validator</a> to check your mail exchange records and our <a href="/learn/email-authentication-spf-dkim-dmarc/" style="color: var(--cyan)">detailed email authentication guide</a> for step-by-step DMARC deployment instructions.</p>
  </div>

  <a href="/mx-validator/" class="cta-link">Validate your MX records →</a>
</div>


<?php include '../../_includes/footer.php'; ?>
