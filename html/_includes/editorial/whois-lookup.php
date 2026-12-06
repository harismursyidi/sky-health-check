<h3>What WHOIS lookup reveals</h3>
<p>WHOIS is the registration database for domain names. A lookup returns registrar name, creation and expiry dates, nameserver assignments, domain status codes (clientTransferProhibited, etc.), DNSSEC flags, and abuse contact information when published. This data helps verify ownership timelines, investigate suspicious domains, and plan renewals before expiry.</p>

<h3>When to use WHOIS</h3>
<ul>
  <li>Check if a domain is available or already registered</li>
  <li>Verify registration expiry before purchasing an expired domain</li>
  <li>Identify the registrar for transfer or DNS support requests</li>
  <li>Investigate phishing sites — creation date often reveals newly registered abuse domains</li>
  <li>Confirm nameservers match your expected DNS provider after a transfer</li>
</ul>

<h3>How to interpret WHOIS data</h3>
<p><strong>Creation Date</strong> — domains registered days ago carrying financial or login branding are high-risk for phishing. <strong>Registry Expiry Date</strong> — missing renewal causes the domain to enter redemption; set calendar reminders 60 days ahead. <strong>Name Server</strong> — should match your DNS host (Cloudflare, Route53, etc.); unexpected NS entries may indicate hijacking. <strong>Domain Status</strong> — <code>clientHold</code> or <code>serverHold</code> means the domain will not resolve. <strong>DNSSEC</strong> — unsigned is normal for small sites; signed adds integrity protection when configured correctly.</p>

<h3>Common issues</h3>
<ul>
  <li>Redacted registrant data due to GDPR — dates and registrar still visible</li>
  <li>Domain in redemption period after expiry — expensive to recover</li>
  <li>Nameservers pointing to parking page after expired hosting</li>
  <li>Recently transferred domain with 60-day transfer lock</li>
</ul>

<h3>Example scenario</h3>
<p>A finance team received an invoice from <code>acme-paymerts.com</code> (typo domain). WHOIS showed the domain was registered three days prior with privacy protection and nameservers at a bulletproof host — strong indicators of invoice fraud rather than a legitimate vendor.</p>

<h3>Limitations</h3>
<p>WHOIS accuracy depends on registrant updates. Some TLDs use different WHOIS servers with varying field formats. We return publicly available data only — not legal ownership proof. For trademark disputes, use official registrar dispute processes.</p>

<h3>Related resources</h3>
<p><a href="/learn/what-is-whois/">What Is WHOIS?</a> · <a href="/dns-lookup/">DNS Lookup</a> · <a href="/website-investigation/">Website Health Check</a> · <a href="/learn/website-audit-before-launch/">Pre-Launch Audit Guide</a></p>
