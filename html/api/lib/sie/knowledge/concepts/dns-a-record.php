<?php
/**
 * Knowledge concept: DNS A record
 */

return [
    'id' => 'dns_a_record',
    'name' => 'DNS A Record',
    'category' => 'foundation',

    'purpose' =>
        'Maps the domain name to a public IPv4 address so browsers can actually reach the site.',

    'dependencies' => [],

    'benefits' => [
        'Every other check in this investigation assumes the domain resolves — this is the foundation everything else depends on',
    ],

    'threats_prevented' => ['site_unreachable'],

    'related_technologies' => ['dns', 'aaaa_record'],

    'common_misconfigurations' => [
        'Record removed or left unset after a hosting migration',
        'Record pointing at a decommissioned IP address',
    ],

    'recommendations' => [
        'default'    => 'Configure a public A record pointing at your hosting provider so the site is reachable over IPv4.',
        'cloudflare' => 'Add or fix the A record under DNS in the Cloudflare dashboard, proxied (orange cloud) if using Cloudflare\'s CDN.',
        'nginx'      => 'This is a DNS setting, not a web server setting — fix it via your DNS provider.',
        'apache'     => 'This is a DNS setting, not a web server setting — fix it via your DNS provider.',
        'wordpress'  => 'This is a DNS setting, independent of WordPress — fix it via your DNS or hosting provider.',
    ],

    'severity_influence' => 'medium',
    'effort' => 'quick',

    'prerequisites' => [],

    'references' => [
        'https://www.rfc-editor.org/rfc/rfc1035',
    ],

    'relationships' => [
        ['type' => 'prerequisite_for', 'to' => 'mx_records'],
        ['type' => 'prerequisite_for', 'to' => 'subdomain_exposure'],
    ],
];
