<?php
/**
 * Knowledge concept: DMARC
 */

return [
    'id' => 'dmarc',
    'name' => 'DMARC Policy',
    'category' => 'email_security',

    'purpose' =>
        'Tells receiving mail servers what to do with messages that fail SPF or DKIM checks, and asks them to report abuse back to the domain owner.',

    'dependencies' => ['spf', 'dkim'],

    'benefits' => [
        'Closes the gap SPF and DKIM leave open on their own — without DMARC, failing messages are often delivered anyway',
        'Provides visibility into spoofing attempts via aggregate reports',
    ],

    'threats_prevented' => ['email_spoofing', 'business_email_compromise', 'brand_impersonation'],

    'related_technologies' => ['spf', 'dkim'],

    'common_misconfigurations' => [
        'Policy published with p=none indefinitely, which only monitors and never blocks',
        'No rua= reporting address, so spoofing attempts go unnoticed',
    ],

    'recommendations' => [
        'default'    => 'Publish a DMARC record at _dmarc.<domain> if there is none. If one exists with p=none or pct=0, change it to p=quarantine or p=reject so receivers apply it.',
        'cloudflare' => 'Add the DMARC TXT record under DNS in the Cloudflare dashboard.',
        'nginx'      => 'DMARC is a DNS record, not a web server setting — add it via your DNS provider.',
        'apache'     => 'DMARC is a DNS record, not a web server setting — add it via your DNS provider.',
        'wordpress'  => 'Add the DMARC TXT record via your DNS provider — it applies to the whole domain, not just WordPress mail.',
    ],

    'action_steps' => [
        'default' => [
            'Ensure SPF and DKIM are configured for your active email senders first.',
            'Publish a TXT record at _dmarc.<yourdomain> with v=DMARC1; p=quarantine; rua=mailto:dmarc@<yourdomain>.',
            'Once aggregate reports confirm legitimate senders pass alignment, tighten the policy to p=reject (or publish v=DMARC1; p=reject; immediately if this domain never sends email).',
        ],
    ],

    'example_fix' => [
        'default' => "_dmarc  IN  TXT  \"v=DMARC1; p=quarantine; rua=mailto:dmarc@example.com\"",
    ],

    'severity_influence' => 'medium',
    'effort' => 'moderate',

    'prerequisites' => ['spf', 'dkim'],

    'references' => [
        'https://www.rfc-editor.org/rfc/rfc7489',
        'https://dmarc.org/',
    ],

    'relationships' => [
        ['type' => 'depends_on', 'to' => 'spf'],
        ['type' => 'depends_on', 'to' => 'dkim'],
    ],
];
