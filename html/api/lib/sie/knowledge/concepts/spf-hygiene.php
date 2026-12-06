<?php
/**
 * Knowledge concept: SPF syntax & lookup hygiene (duplicate records, >10 lookups, deprecated ptr)
 */

return [
    'id' => 'spf_hygiene',
    'name' => 'SPF Record Validity & Lookup Limit',
    'category' => 'email_security',

    'purpose' =>
        'Keeps your SPF record compliant with RFC 7208 rules (exactly one v=spf1 record, at most 10 DNS-querying mechanisms, and no deprecated ptr mechanism) so receiving mail servers do not fail SPF with a permanent error.',

    'dependencies' => ['spf'],

    'benefits' => [
        'Prevents legitimate emails from landing in spam or failing DMARC due to an SPF permerror',
        'Keeps mail authentication fast and reliable across Gmail, Outlook, Yahoo, and corporate gateways',
    ],

    'threats_prevented' => ['spf_permerror_mail_rejection', 'broken_email_authentication'],

    'related_technologies' => ['spf', 'dkim', 'dmarc'],

    'common_misconfigurations' => [
        'Publishing two separate v=spf1 TXT records instead of combining all include: statements into one record',
        'Stacking too many third-party marketing/helpdesk include: mechanisms so total nested DNS lookups exceed 10',
        'Using the deprecated ptr mechanism, which is slow and ignored or rejected by major receivers',
    ],

    'recommendations' => [
        'default'    => 'Ensure your root domain has ONLY ONE v=spf1 TXT record, remove any deprecated ptr mechanisms, and prune unused include: providers (or move marketing mail to a dedicated subdomain) so total DNS lookups stay at 10 or fewer.',
        'cloudflare' => 'In Cloudflare Dashboard > DNS > Records, filter by TXT on @: merge any duplicate v=spf1 records into a single TXT record and remove retired email service includes.',
    ],

    'action_steps' => [
        'default' => [
            'Filter your DNS zone\'s root (@) TXT records for "v=spf1". If there is more than one, merge all active senders into ONE record and delete the duplicate.',
            'Audit every include: domain in your SPF record and remove old newsletter, CRM, or helpdesk tools you no longer send from.',
            'If you legitimately use many senders and exceed 10 DNS lookups, send marketing or automated mail from a dedicated subdomain (e.g. mail.yourdomain.com) with its own SPF record.',
        ],
    ],

    'example_fix' => [
        'default' => "# Combine all senders into ONE single TXT record (<= 10 DNS lookups):\n@  IN  TXT  \"v=spf1 include:_spf.google.com include:sendgrid.net -all\"",
    ],

    'severity_influence' => 'high',
    'effort' => 'quick',

    'prerequisites' => [],

    'references' => [
        'https://www.rfc-editor.org/rfc/rfc7208#section-4.6.4',
        'https://www.rfc-editor.org/rfc/rfc7208#section-3.2',
    ],

    'relationships' => [
        ['type' => 'depends_on',     'to' => 'spf'],
        ['type' => 'prerequisite_for', 'to' => 'dmarc'],
    ],
];
