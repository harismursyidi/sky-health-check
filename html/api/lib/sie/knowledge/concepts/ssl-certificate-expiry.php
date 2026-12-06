<?php
/**
 * Knowledge concept: SSL/TLS certificate expiry
 *
 * Deliberately a separate concept from `ssl_certificate` (validity) because
 * an expiring-soon certificate and an already-invalid certificate carry
 * different urgency and different combined-severity implications.
 */

return [
    'id' => 'ssl_certificate_expiry',
    'name' => 'SSL/TLS Certificate Expiry',
    'category' => 'transport_security',

    'purpose' =>
        'Every TLS certificate has a fixed validity window; once it passes, browsers stop trusting the connection entirely.',

    'dependencies' => ['ssl_certificate'],

    'benefits' => [
        'Timely renewal avoids an unplanned outage where the entire site shows a security warning',
    ],

    'threats_prevented' => ['unplanned_https_outage', 'browser_security_warnings'],

    'related_technologies' => ['ssl_certificate', 'lets_encrypt', 'certificate_auto_renewal'],

    'common_misconfigurations' => [
        'No automated renewal configured, relying on someone remembering manually',
        'Renewal automation configured but silently failing (e.g. blocked ACME challenge)',
    ],

    'recommendations' => [
        'default'    => 'Renew the certificate now and set up automated renewal so this does not recur.',
        'cloudflare' => 'If using Cloudflare\'s edge certificate, renewal is automatic — check origin certificate expiry separately if using Full (Strict) mode.',
        'nginx'      => 'Confirm certbot renew is scheduled via cron or systemd timer, and test with certbot renew --dry-run.',
        'apache'     => 'Confirm certbot renew is scheduled via cron or systemd timer, and test with certbot renew --dry-run.',
        'wordpress'  => 'Check your hosting control panel — most hosts auto-renew, but domains pointed elsewhere (e.g. a separate DNS host) can fall out of sync.',
    ],

    'severity_influence' => 'high',
    'effort' => 'quick',

    'prerequisites' => ['ssl_certificate'],

    'references' => [
        'https://letsencrypt.org/docs/faq/#what-is-the-lifetime-for-let-s-encrypt-certificates-for-how-long-are-they-valid',
    ],

    'relationships' => [
        ['type' => 'depends_on', 'to' => 'ssl_certificate'],
    ],
];
