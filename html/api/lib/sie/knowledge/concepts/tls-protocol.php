<?php
/**
 * Knowledge concept: Modern TLS protocol & certificate signature strength
 */

return [
    'id' => 'tls_protocol',
    'name' => 'Modern TLS Protocol & Cryptography',
    'category' => 'transport_security',

    'purpose' =>
        'Ensures encrypted connections negotiate modern TLS 1.2 or TLS 1.3 with SHA-256+ certificate signatures rather than deprecated TLS 1.0/1.1 or SHA-1.',

    'dependencies' => ['ssl_certificate'],

    'benefits' => [
        'Prevents downgrade and cryptographic attacks against obsolete TLS 1.0/1.1 handshakes',
        'Avoids modern browser blocks (Chrome, Firefox, and Safari reject TLS 1.0/1.1 and SHA-1 certificates)',
    ],

    'threats_prevented' => ['protocol_downgrade', 'weak_encryption_interception', 'browser_connection_refusal'],

    'related_technologies' => ['ssl_certificate', 'hsts'],

    'common_misconfigurations' => [
        'Legacy server configuration still allowing TLSv1 or TLSv1.1 as the preferred or only protocol',
        'Old internal/custom certificate signed with SHA-1 instead of SHA-256 or ECDSA',
    ],

    'recommendations' => [
        'default'    => 'Disable SSLv3, TLS 1.0, and TLS 1.1 on your server or load balancer so only TLS 1.2 and TLS 1.3 are accepted, and use SHA-256 or ECDSA certificates.',
        'cloudflare' => 'In Cloudflare Dashboard > SSL/TLS > Edge Certificates, set Minimum TLS Version to TLS 1.2 and enable TLS 1.3.',
        'nginx'      => 'Set ssl_protocols TLSv1.2 TLSv1.3; in your nginx http or server configuration and reload nginx.',
        'apache'     => 'Set SSLProtocol -all +TLSv1.2 +TLSv1.3 in your Apache SSL configuration and reload Apache.',
    ],

    'action_steps' => [
        'default' => [
            'Update your web server, CDN, or load balancer TLS configuration to allow only TLS 1.2 and TLS 1.3.',
            'If the certificate signature uses SHA-1, re-issue the certificate with a modern CA (SHA-256 or ECDSA).',
            'Reload the web server and confirm TLS 1.2+ negotiation.',
        ],
    ],

    'example_fix' => [
        'nginx'   => "ssl_protocols TLSv1.2 TLSv1.3;\nssl_prefer_server_ciphers off;",
        'apache'  => "SSLProtocol -all +TLSv1.2 +TLSv1.3",
        'default' => "# Allow only modern TLS versions:\nMinimum TLS Version: TLS 1.2 (with TLS 1.3 enabled)",
    ],

    'severity_influence' => 'high',
    'effort' => 'quick',

    'prerequisites' => ['ssl_certificate'],

    'references' => [
        'https://ssl-config.mozilla.org/',
        'https://www.rfc-editor.org/rfc/rfc8996',
    ],

    'relationships' => [
        ['type' => 'depends_on', 'to' => 'ssl_certificate'],
    ],
];
