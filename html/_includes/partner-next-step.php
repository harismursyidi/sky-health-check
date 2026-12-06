<?php
/**
 * Contextual next step after a diagnostic (not a banner ad, not a service offer).
 * Set $partner_slot to ssl | mx | whois.
 */
require_once __DIR__ . '/site-config.php';

$partner_slot = $partner_slot ?? '';

$catalog = [
    'ssl' => [
        'kicker' => 'Next step',
        'title' => 'Stop chasing 90-day certificate expiry',
        'body' => 'If this check showed an expiring or missing cert, put HTTPS at the edge so renewal is automatic. The SSL checker stays free either way.',
        'cta_label' => 'Cloudflare SSL',
        'cta_key' => 'cloudflare-ssl',
    ],
    'mx' => [
        'kicker' => 'Next step',
        'title' => 'Mail broken after a DNS change?',
        'body' => 'Missing MX, SPF, DKIM, or DMARC is why messages bounce after a host move. You can fix the records in your DNS panel, or route mail through Cloudflare Email Routing.',
        'cta_label' => 'Cloudflare Email Routing',
        'cta_key' => 'cloudflare-email',
    ],
    'whois' => [
        'kicker' => 'Next step',
        'title' => 'Need a registrar that is not a maze?',
        'body' => 'WHOIS tells you who holds the name and when it expires. If you are transferring or registering, Cloudflare Registrar and Porkbun are straightforward options.',
        'cta_label' => 'Cloudflare Registrar',
        'cta_key' => 'cloudflare-registrar',
        'cta2_label' => 'Porkbun',
        'cta2_key' => 'porkbun',
    ],
];

$slot = $catalog[$partner_slot] ?? null;
if ($slot === null) {
    return;
}

$primary = skyai_partner_link($slot['cta_key']);
$rel = $primary['sponsored'] ? 'noopener noreferrer sponsored' : 'noopener noreferrer';
$secondary = null;
if (!empty($slot['cta2_key'])) {
    $secondary = skyai_partner_link($slot['cta2_key']);
    $rel2 = $secondary['sponsored'] ? 'noopener noreferrer sponsored' : 'noopener noreferrer';
}
?>
<div class="partner-next" id="partnerNext">
  <div class="partner-next-kicker"><?php echo htmlspecialchars($slot['kicker']); ?></div>
  <h3 class="partner-next-title"><?php echo htmlspecialchars($slot['title']); ?></h3>
  <p class="partner-next-body"><?php echo htmlspecialchars($slot['body']); ?></p>
  <div class="partner-next-actions">
    <a class="partner-next-btn" href="<?php echo htmlspecialchars($primary['href']); ?>" target="_blank" rel="<?php echo htmlspecialchars($rel); ?>"><?php echo htmlspecialchars($slot['cta_label']); ?> →</a>
    <?php if ($secondary): ?>
    <a class="partner-next-btn partner-next-btn-ghost" href="<?php echo htmlspecialchars($secondary['href']); ?>" target="_blank" rel="<?php echo htmlspecialchars($rel2); ?>"><?php echo htmlspecialchars($slot['cta2_label']); ?></a>
    <?php endif; ?>
  </div>
  <?php if (skyai_has_affiliates()): ?>
  <p class="partner-next-note">Some links are partner links. We may earn a commission at no extra cost to you.</p>
  <?php endif; ?>
</div>
