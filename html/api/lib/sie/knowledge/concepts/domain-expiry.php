<?php
/**
 * Knowledge concept: Domain registration expiry
 */

return [
    'id' => 'domain_expiry',
    'name' => 'Domain Registration Expiry',
    'category' => 'foundation',

    'purpose' =>
        'Keeps legal ownership and public DNS delegation of this domain active with its registrar so the website and email continue working.',

    'dependencies' => [],

    'benefits' => [
        'Prevents sudden total outage of both website traffic and incoming/outgoing email',
        'Stops squatters or attackers from registering the expired domain to impersonate the organization',
    ],

    'threats_prevented' => ['domain_expiration_outage', 'domain_hijacking_after_expiry', 'email_interception_on_lapsed_domain'],

    'related_technologies' => ['whois', 'rdap', 'domain_transfer_lock'],

    'common_misconfigurations' => [
        'Auto-renew turned off or backed by an expired credit card at the registrar',
        'Renewal reminders going to an old email inbox nobody checks (or an @yourdomain.com address that stops working once expired)',
    ],

    'recommendations' => [
        'default'    => 'Log in to your domain registrar immediately, renew the domain for at least 1–2 years, enable Auto-Renew, and use an external recovery email address for billing alerts.',
        'cloudflare' => 'Open Cloudflare Dashboard > Domain Registration > Manage Domains, renew the registration, and verify your payment method on file.',
    ],

    'action_steps' => [
        'default' => [
            'Sign in to the domain registrar shown in your WHOIS/RDAP record and renew the domain immediately.',
            'Turn on Auto-Renew and confirm the payment card on file is not expiring soon.',
            'Set the registrar account email to an address outside this domain (so you can still receive alerts if the domain ever has an outage).',
        ],
    ],

    'severity_influence' => 'critical',
    'effort' => 'quick',

    'prerequisites' => [],

    'references' => [
        'https://www.icann.org/resources/pages/expired-2013-05-03-en',
    ],

    'relationships' => [
        ['type' => 'co_occurs_with', 'to' => 'domain_transfer_lock'],
    ],
];
