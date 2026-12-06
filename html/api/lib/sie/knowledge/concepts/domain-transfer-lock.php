<?php
/**
 * Knowledge concept: Domain registrar transfer lock
 */

return [
    'id' => 'domain_transfer_lock',
    'name' => 'Domain Transfer Lock',
    'category' => 'foundation',

    'purpose' =>
        'Blocks unauthorized domain transfers at the registry/registrar level (clientTransferProhibited) unless the owner explicitly unlocks the domain first.',

    'dependencies' => [],

    'benefits' => [
        'Prevents an attacker from transferring your domain to another registrar without your explicit approval',
        'Adds a simple, zero-cost safety lock against domain hijacking',
    ],

    'threats_prevented' => ['unauthorized_domain_transfer', 'domain_hijacking'],

    'related_technologies' => ['whois', 'rdap', 'domain_expiry'],

    'common_misconfigurations' => [
        'Domain unlocked during a past migration and never re-locked afterward',
        'Registrar account lacking two-factor authentication alongside an unlocked domain',
    ],

    'recommendations' => [
        'default'    => 'Enable Registrar Lock (Transfer Lock / clientTransferProhibited) in your domain registrar settings and turn on 2FA on your registrar login.',
        'cloudflare' => 'Cloudflare Registrar locks domains by default — check Domain Registration > Manage Domains > Configuration to confirm Registrar Lock is enabled.',
    ],

    'action_steps' => [
        'default' => [
            'Open your domain registrar control panel and locate Transfer Lock / Registrar Lock.',
            'Switch the lock ON so public WHOIS/RDAP shows clientTransferProhibited.',
            'Enable hardware-key or authenticator-app 2FA on your registrar account while you are there.',
        ],
    ],

    'severity_influence' => 'medium',
    'effort' => 'quick',

    'prerequisites' => [],

    'references' => [
        'https://www.icann.org/resources/pages/epp-status-codes-2014-06-16-en#clientTransferProhibited',
    ],

    'relationships' => [
        ['type' => 'co_occurs_with', 'to' => 'domain_expiry'],
    ],
];
