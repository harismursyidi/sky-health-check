<?php
/**
 * Public contact + optional partner links.
 * Paste full affiliate URLs when you have them; empty = official product page (no commission).
 */
if (!defined('SKYAI_CONTACT_EMAIL')) {
    define('SKYAI_CONTACT_EMAIL', getenv('SKYAI_CONTACT_EMAIL') ?: 'hello@example.com');
}
if (!defined('SKYAI_LEGAL_EMAIL')) {
    define('SKYAI_LEGAL_EMAIL', getenv('SKYAI_LEGAL_EMAIL') ?: 'legal@example.com');
}
if (!defined('SKYAI_PRIVACY_EMAIL')) {
    define('SKYAI_PRIVACY_EMAIL', getenv('SKYAI_PRIVACY_EMAIL') ?: 'privacy@example.com');
}

if (!defined('SKYAI_PARTNER_CLOUDFLARE')) {
    define('SKYAI_PARTNER_CLOUDFLARE', '');
}
if (!defined('SKYAI_PARTNER_PORKBUN')) {
    define('SKYAI_PARTNER_PORKBUN', '');
}
if (!defined('SKYAI_PARTNER_WORKSPACE')) {
    define('SKYAI_PARTNER_WORKSPACE', '');
}

function skyai_contact_email(): string
{
    return SKYAI_CONTACT_EMAIL;
}

/**
 * @return array{href:string,sponsored:bool}
 */
function skyai_partner_link(string $key): array
{
    $defaults = [
        'cloudflare' => 'https://www.cloudflare.com/',
        'cloudflare-ssl' => 'https://www.cloudflare.com/ssl/',
        'cloudflare-email' => 'https://developers.cloudflare.com/email-routing/',
        'cloudflare-registrar' => 'https://www.cloudflare.com/products/registrar/',
        'porkbun' => 'https://porkbun.com/',
        'workspace' => 'https://workspace.google.com/',
    ];
    $affiliates = [
        'cloudflare' => SKYAI_PARTNER_CLOUDFLARE,
        'cloudflare-ssl' => SKYAI_PARTNER_CLOUDFLARE,
        'cloudflare-email' => SKYAI_PARTNER_CLOUDFLARE,
        'cloudflare-registrar' => SKYAI_PARTNER_CLOUDFLARE,
        'porkbun' => SKYAI_PARTNER_PORKBUN,
        'workspace' => SKYAI_PARTNER_WORKSPACE,
    ];
    $custom = trim((string) ($affiliates[$key] ?? ''));
    if ($custom !== '') {
        return ['href' => $custom, 'sponsored' => true];
    }
    return ['href' => $defaults[$key] ?? 'https://www.example.com/', 'sponsored' => false];
}

function skyai_has_affiliates(): bool
{
    return SKYAI_PARTNER_CLOUDFLARE !== '' || SKYAI_PARTNER_PORKBUN !== '' || SKYAI_PARTNER_WORKSPACE !== '';
}
