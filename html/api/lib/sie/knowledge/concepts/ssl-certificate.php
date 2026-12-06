<?php
/**
 * Knowledge concept: SSL/TLS certificate validity
 */

return [
    'id' => 'ssl_certificate',
    'name' => 'SSL/TLS Certificate',
    'category' => 'transport_security',

    'purpose' =>
        'Proves this site\'s identity to visiting browsers and enables encrypted HTTPS connections.',

    'dependencies' => [],

    'benefits' => [
        'Encrypts data in transit between the visitor and the server',
        'Lets browsers show the site as secure rather than warning visitors away',
    ],

    'threats_prevented' => ['man_in_the_middle', 'eavesdropping', 'browser_security_warnings'],

    'related_technologies' => ['https', 'hsts', 'certificate_authority', 'lets_encrypt'],

    'common_misconfigurations' => [
        'Certificate issued for the wrong hostname (missing www or a specific subdomain)',
        'Incomplete certificate chain, valid in some browsers but not others',
        'Self-signed certificate used in production',
    ],

    'recommendations' => [
        'default'    => 'Install a valid TLS certificate from a trusted certificate authority and verify the full chain.',
        'cloudflare' => 'Set SSL/TLS mode to Full (Strict) and ensure an active edge certificate is issued under SSL/TLS > Edge Certificates.',
        'nginx'      => 'Verify certbot or your certificate provider has installed a full chain file, and reload nginx after renewal.',
        'apache'     => 'Verify certbot or your certificate provider has installed a full chain file, and reload Apache after renewal.',
        'wordpress'  => 'Most hosts issue and renew certificates automatically — check your hosting control panel if HTTPS shows invalid.',
    ],

    'action_steps' => [
        'default' => [
            'Check the exact failure reason shown above (expired date, wrong hostname/SAN, self-signed certificate, or missing intermediate CA chain).',
            'Issue or renew a certificate from a trusted CA (such as Let\'s Encrypt) covering both your bare domain and www.<domain>, using the fullchain file.',
            'Reload your web server or proxy and verify automatic renewal is scheduled.',
        ],
        'cloudflare' => [
            'In Cloudflare Dashboard > SSL/TLS > Overview, set encryption mode to Full (Strict).',
            'Ensure an active Universal or Origin Certificate is installed on both Cloudflare Edge and your origin web server.',
        ],
    ],

    'example_fix' => [
        'nginx'   => "# Ensure nginx uses fullchain.pem (leaf + intermediate CA), not cert.pem alone:\nssl_certificate /etc/letsencrypt/live/example.com/fullchain.pem;\nssl_certificate_key /etc/letsencrypt/live/example.com/privkey.pem;",
        'default' => "certbot certonly --webroot -w /var/www/html -d example.com -d www.example.com",
    ],

    'severity_influence' => 'critical',
    'effort' => 'moderate',

    'prerequisites' => [],

    'references' => [
        'https://developer.mozilla.org/en-US/docs/Web/Security/Transport_Layer_Security',
        'https://letsencrypt.org/',
    ],

    'relationships' => [
        ['type' => 'prerequisite_for', 'to' => 'hsts'],
        ['type' => 'prerequisite_for', 'to' => 'https_redirect'],
        ['type' => 'co_occurs_with',   'to' => 'ssl_certificate_expiry'],
    ],
];
