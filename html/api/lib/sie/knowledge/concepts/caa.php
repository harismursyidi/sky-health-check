<?php
/**
 * Knowledge concept: CAA (Certificate Authority Authorization)
 */

return [
    'id' => 'caa',
    'name' => 'CAA Record (Certificate Authority Control)',
    'category' => 'transport_security',

    'purpose' =>
        'Publishes in DNS which Certificate Authorities (such as Let\'s Encrypt, DigiCert, or Google Trust Services) are allowed to issue TLS certificates for this domain.',

    'dependencies' => ['dns_a_record'],

    'benefits' => [
        'Prevents any unauthorized or compromised Certificate Authority from issuing a valid certificate for your domain',
        'Documents which CA your infrastructure relies on so renewals stay predictable',
    ],

    'threats_prevented' => ['unauthorized_certificate_issuance', 'rogue_ca_impersonation'],

    'related_technologies' => ['ssl_certificate', 'dnssec'],

    'common_misconfigurations' => [
        'Publishing a restrictive CAA record that omits the CA used by your CDN or automated renewal bot (causing certificate renewals to fail)',
        'Forgetting to add an issuewild tag if wildcard certificates (*.yourdomain.com) use a different CA',
    ],

    'recommendations' => [
        'default'    => 'Add a CAA DNS record naming every Certificate Authority that legitimately issues certificates for your domain or CDN.',
        'cloudflare' => 'When Cloudflare Universal SSL is enabled, Cloudflare manages edge CAA records automatically — or add a CAA record under DNS > Records for any custom origin CA you also use.',
    ],

    'action_steps' => [
        'default' => [
            'Check which Certificate Authority currently issues your TLS certificate (shown in the Certificate section of this report, e.g. Let\'s Encrypt).',
            'Add a CAA record at the root (@) of your DNS zone for each CA you use.',
            'Optionally add an iodef mailto: record so CAs notify you if an unauthorized certificate request is blocked.',
        ],
    ],

    'example_fix' => [
        'default' => "@  IN  CAA  0 issue \"letsencrypt.org\"\n@  IN  CAA  0 iodef \"mailto:security@example.com\"",
    ],

    'severity_influence' => 'low',
    'effort' => 'quick',

    'prerequisites' => ['dns_a_record'],

    'references' => [
        'https://www.rfc-editor.org/rfc/rfc8659',
        'https://letsencrypt.org/docs/caa/',
    ],

    'relationships' => [
        ['type' => 'co_occurs_with', 'to' => 'ssl_certificate'],
        ['type' => 'co_occurs_with', 'to' => 'dnssec'],
    ],
];
