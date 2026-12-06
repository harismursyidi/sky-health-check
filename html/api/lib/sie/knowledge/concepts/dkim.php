<?php
/**
 * Knowledge concept: DKIM (DomainKeys Identified Mail)
 */

return [
    'id' => 'dkim',
    'name' => 'DKIM Record',
    'category' => 'email_security',

    'purpose' =>
        'Cryptographically signs outgoing mail so receiving servers can verify it was not altered in transit and genuinely came from an authorized sender.',

    'dependencies' => ['mx_records'],

    'benefits' => [
        'Confirms message integrity and sender authenticity even when mail passes through intermediate servers',
        'Required by most providers to reach full DMARC alignment',
    ],

    'threats_prevented' => ['email_tampering', 'email_spoofing'],

    'related_technologies' => ['spf', 'dmarc'],

    'common_misconfigurations' => [
        'Signing enabled on the mail provider but the DNS record never published',
        'Selector mismatch between the mail provider and the published DNS record',
    ],

    'recommendations' => [
        'default'    => 'Enable DKIM signing with your mail provider and publish the resulting selector TXT record in DNS.',
        'cloudflare' => 'Add the DKIM selector TXT record under DNS in the Cloudflare dashboard, using the exact selector your mail provider issued.',
        'nginx'      => 'DKIM is configured at the mail provider and DNS layer, not the web server.',
        'apache'     => 'DKIM is configured at the mail provider and DNS layer, not the web server.',
        'wordpress'  => 'Configure DKIM in whichever SMTP/transactional email plugin or provider actually sends your mail, then publish its selector record in DNS.',
    ],

    'action_steps' => [
        'default' => [
            'Open your email provider\'s admin console (Google Workspace, Microsoft 365, Zoho, Fastmail, SendGrid, etc.) and generate a DKIM signing key for this domain.',
            'Add the resulting TXT or CNAME record at <selector>._domainkey.<yourdomain> in your DNS provider.',
            'Click "Start authenticating" / "Verify DKIM" in your email provider console.',
        ],
    ],

    'example_fix' => [
        'default' => "selector1._domainkey  IN  TXT  \"v=DKIM1; k=rsa; p=<public-key-from-your-mail-provider>\"",
    ],

    'severity_influence' => 'low',
    'effort' => 'moderate',

    'prerequisites' => ['mx_records'],

    'references' => [
        'https://www.rfc-editor.org/rfc/rfc6376',
    ],

    'relationships' => [
        ['type' => 'co_occurs_with',   'to' => 'spf'],
        ['type' => 'co_occurs_with',   'to' => 'dmarc'],
        ['type' => 'prerequisite_for', 'to' => 'dmarc'],
        ['type' => 'depends_on',       'to' => 'mx_records'],
    ],
];
