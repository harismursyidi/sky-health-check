<?php
/**
 * Knowledge concept: Subdomain exposure
 */

return [
    'id' => 'subdomain_exposure',
    'name' => 'Subdomain Exposure',
    'category' => 'attack_surface',

    'purpose' =>
        'Every publicly discoverable subdomain is a separate surface an attacker can probe — forgotten staging, admin, or test subdomains are common entry points.',

    'dependencies' => ['dns_a_record'],

    'benefits' => [
        'Knowing your full public subdomain footprint lets you retire or lock down anything that should not be exposed',
    ],

    'threats_prevented' => ['forgotten_asset_exploitation', 'subdomain_takeover'],

    'related_technologies' => ['dns', 'certificate_transparency_logs'],

    'common_misconfigurations' => [
        'Old staging or test subdomains left publicly resolvable after a project ends',
        'Subdomain DNS record pointing at a decommissioned third-party service (subdomain takeover risk)',
    ],

    'recommendations' => [
        'default'    => 'Review the discovered subdomains, remove DNS records for anything no longer in use, and restrict access to internal tools.',
        'cloudflare' => 'Remove unused DNS records under DNS in the Cloudflare dashboard, and use Cloudflare Access to gate internal subdomains.',
        'nginx'      => 'Remove the DNS record and the corresponding server block for anything decommissioned.',
        'apache'     => 'Remove the DNS record and the corresponding virtual host for anything decommissioned.',
        'wordpress'  => 'Check with your host for any staging subdomains they may have created automatically, and ask them to remove unused ones.',
    ],

    'severity_influence' => 'low',
    'effort' => 'moderate',

    'prerequisites' => ['dns_a_record'],

    'references' => [
        'https://owasp.org/www-community/attacks/Subdomain_takeover',
    ],

    'relationships' => [],
];
