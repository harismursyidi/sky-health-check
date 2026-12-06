<?php
/**
 * Knowledge concept: DMARC aggregate reporting (rua=)
 */

return [
    'id' => 'dmarc_reporting',
    'name' => 'DMARC Aggregate Reporting (rua)',
    'category' => 'email_security',

    'purpose' =>
        'Tells receiving mail providers (Gmail, Microsoft, Yahoo) where to send daily summary reports showing who sent email claiming to be your domain and whether SPF/DKIM passed.',

    'dependencies' => ['dmarc'],

    'benefits' => [
        'Alerts you when attackers attempt to spoof your domain in phishing campaigns',
        'Reveals legitimate services (invoices, CRM, forms) that are failing SPF/DKIM before strict p=reject blocks them',
    ],

    'threats_prevented' => ['blind_spot_to_domain_spoofing', 'silent_legitimate_mail_drops'],

    'related_technologies' => ['dmarc', 'spf', 'dkim'],

    'common_misconfigurations' => [
        'Publishing v=DMARC1; p=none; without a rua= tag — since p=none neither blocks mail nor sends reports without rua=, the record does nothing useful',
        'Pointing rua= to an external domain that has not published the required _report._dmarc authorization TXT record',
    ],

    'recommendations' => [
        'default'    => 'Add rua=mailto:dmarc-reports@<yourdomain> (or a DMARC reporting service address) to your _dmarc TXT record so you receive aggregate spoofing and alignment reports.',
        'cloudflare' => 'Enable free Cloudflare DMARC Management under Email > DMARC Management in the Cloudflare dashboard, which adds and parses rua= reports for you automatically.',
    ],

    'action_steps' => [
        'default' => [
            'Create a dedicated mailbox or alias on your domain (e.g. dmarc-reports@yourdomain.com) or sign up for a DMARC report viewer.',
            'Edit your _dmarc.<yourdomain> TXT record to append ; rua=mailto:dmarc-reports@yourdomain.com.',
            'Review incoming reports for a week before tightening p=none to p=quarantine or p=reject.',
        ],
    ],

    'example_fix' => [
        'default' => '_dmarc  IN  TXT  "v=DMARC1; p=quarantine; rua=mailto:dmarc-reports@example.com"',
    ],

    'severity_influence' => 'low',
    'effort' => 'quick',

    'prerequisites' => [],

    'references' => [
        'https://www.rfc-editor.org/rfc/rfc7489#section-6.3',
    ],

    'relationships' => [
        ['type' => 'depends_on', 'to' => 'dmarc'],
    ],
];
