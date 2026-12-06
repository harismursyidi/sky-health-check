<?php
/**
 * Knowledge concept: MX records
 */

return [
    'id' => 'mx_records',
    'name' => 'MX Records',
    'category' => 'email_security',

    'purpose' =>
        'Declares which mail servers are responsible for receiving email addressed to this domain.',

    'dependencies' => ['dns_a_record'],

    'benefits' => [
        'Without this, the domain cannot receive email at all — it is the foundation every other email-security concept builds on',
    ],

    'threats_prevented' => ['undeliverable_mail'],

    'related_technologies' => ['spf', 'dkim', 'dmarc'],

    'common_misconfigurations' => [
        'Records left pointing at a decommissioned mail provider after migration',
        'Missing a secondary/backup MX for redundancy',
    ],

    'recommendations' => [
        'default'    => 'Add MX records pointing at your mail provider if this domain should receive email.',
        'cloudflare' => 'Add MX records under DNS in the Cloudflare dashboard, using the priority values your mail provider specifies.',
        'nginx'      => 'MX is a DNS record, not a web server setting — add it via your DNS provider.',
        'apache'     => 'MX is a DNS record, not a web server setting — add it via your DNS provider.',
        'wordpress'  => 'MX records apply to the whole domain, independent of WordPress — configure them via your DNS provider.',
    ],

    'severity_influence' => 'medium',
    'effort' => 'quick',

    'prerequisites' => ['dns_a_record'],

    'references' => [
        'https://www.rfc-editor.org/rfc/rfc5321',
    ],

    'relationships' => [
        ['type' => 'prerequisite_for', 'to' => 'spf'],
        ['type' => 'prerequisite_for', 'to' => 'dkim'],
    ],
];
