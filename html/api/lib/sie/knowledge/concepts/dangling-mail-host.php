<?php
/**
 * Knowledge concept: Dangling MX mail host
 */

return [
    'id' => 'dangling_mail_host',
    'name' => 'Unresolvable Mail Host (MX)',
    'category' => 'email_security',

    'purpose' =>
        'Ensures every mail server hostname listed in your domain\'s MX records actually resolves to an active IPv4 or IPv6 address.',

    'dependencies' => ['mx_records'],

    'benefits' => [
        'Prevents delayed, bounced, or lost incoming emails caused by dead MX entries',
        'Stops an attacker from registering an expired external MX target domain to intercept mail',
    ],

    'threats_prevented' => ['inbound_email_delivery_failure', 'mail_interception_via_expired_mx_domain'],

    'related_technologies' => ['mx_records', 'spf', 'dmarc'],

    'common_misconfigurations' => [
        'Old backup MX hostname left in DNS after migrating to Google Workspace, Microsoft 365, or another provider',
        'Typo in the MX target hostname (e.g. missing TLD or wrong subdomain)',
    ],

    'recommendations' => [
        'default'    => 'Remove any MX record whose target hostname no longer resolves, or update it to the exact MX hostnames provided by your current email provider.',
        'cloudflare' => 'Open Cloudflare Dashboard > DNS > Records, filter by type MX, and delete or fix the MX entry that has no IP address.',
    ],

    'action_steps' => [
        'default' => [
            'Review the Mail hosts row in the "What is public" table to see which MX hostname failed to resolve.',
            'Compare your MX records against your current email provider\'s official setup documentation.',
            'Delete leftover MX records from previous mail hosts, or publish a Null MX record (0 .) if this domain never receives email.',
        ],
    ],

    'severity_influence' => 'high',
    'effort' => 'quick',

    'prerequisites' => [],

    'references' => [
        'https://www.rfc-editor.org/rfc/rfc5321#section-5',
        'https://www.rfc-editor.org/rfc/rfc7505',
    ],

    'relationships' => [
        ['type' => 'depends_on', 'to' => 'mx_records'],
    ],
];
