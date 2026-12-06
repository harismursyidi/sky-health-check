<?php
/**
 * Knowledge concept: SPF (Sender Policy Framework)
 */

return [
    'id' => 'spf',
    'name' => 'SPF Record',
    'category' => 'email_security',

    'purpose' =>
        'Publishes which mail servers are allowed to send email on behalf of this domain, so receiving servers can reject forged senders.',

    'dependencies' => ['dns_a_record'],

    'benefits' => [
        'Makes it harder for attackers to send convincing phishing email that appears to come from this domain',
        'Improves legitimate mail deliverability with major providers',
    ],

    'threats_prevented' => ['email_spoofing', 'phishing_using_own_domain'],

    'related_technologies' => ['dkim', 'dmarc', 'mx_records'],

    'common_misconfigurations' => [
        'Record present but missing a real sending provider (e.g. forgetting to include a marketing platform)',
        'Multiple SPF records published, which is invalid and can cause mail to fail',
        'Policy ends in ?all (neutral) instead of ~all or -all, weakening enforcement',
    ],

    'recommendations' => [
        'default'    => 'Publish a single SPF TXT record listing every legitimate mail sender for this domain, ending in ~all or -all.',
        'cloudflare' => 'Add the SPF TXT record under DNS in the Cloudflare dashboard — Cloudflare does not send mail on your behalf.',
        'nginx'      => 'SPF is a DNS record, not a web server setting — add it via your DNS provider.',
        'apache'     => 'SPF is a DNS record, not a web server setting — add it via your DNS provider.',
        'wordpress'  => 'Add the SPF TXT record via your DNS provider, matching whichever service actually sends your WordPress mail (SMTP plugin, transactional email provider, etc.).',
    ],

    'action_steps' => [
        'default' => [
            'List every service that legitimately sends email using your @domain address (e.g. Google Workspace, Microsoft 365, transactional SMTP, helpdesk).',
            'Publish ONE TXT record at @ starting with v=spf1 that includes those providers and ends with ~all (testing) or -all (strict).',
            'If this domain never sends email at all, publish v=spf1 -all so nobody can forge mail from it.',
        ],
    ],

    'example_fix' => [
        'default' => "# Example for a domain using Google Workspace (adjust to your mail provider):\n@  IN  TXT  \"v=spf1 include:_spf.google.com -all\"\n\n# Example for a domain that NEVER sends email:\n@  IN  TXT  \"v=spf1 -all\"",
    ],

    'severity_influence' => 'medium',
    'effort' => 'quick',

    'prerequisites' => ['mx_records'],

    'references' => [
        'https://www.rfc-editor.org/rfc/rfc7208',
    ],

    'relationships' => [
        ['type' => 'co_occurs_with',   'to' => 'dkim'],
        ['type' => 'co_occurs_with',   'to' => 'dmarc'],
        ['type' => 'prerequisite_for', 'to' => 'dmarc'],
        ['type' => 'depends_on',       'to' => 'mx_records'],
    ],
];
