<?php
/**
 * Knowledge concept: DNSSEC
 */

return [
    'id' => 'dnssec',
    'name' => 'DNSSEC (Signed DNS)',
    'category' => 'foundation',

    'purpose' =>
        'Cryptographically signs DNS records so recursive resolvers can verify that IP and mail answers genuinely came from your DNS zone and were not tampered with in transit.',

    'dependencies' => ['dns_a_record'],

    'benefits' => [
        'Protects visitors and mail servers against DNS cache poisoning and forged DNS replies',
        'Completes a verifiable chain of trust from the TLD registry down to your nameservers',
    ],

    'threats_prevented' => ['dns_cache_poisoning', 'forged_dns_responses'],

    'related_technologies' => ['dns_a_record', 'caa'],

    'common_misconfigurations' => [
        'DNSSEC enabled at the DNS host (DNSKEY published) without adding the matching DS record at the domain registrar',
        'Changing nameservers during a migration without removing the old DS record first, causing total DNS resolution failure',
    ],

    'recommendations' => [
        'default'    => 'Enable DNSSEC at your DNS provider and copy the generated DS record into your domain registrar\'s DNSSEC settings.',
        'cloudflare' => 'In Cloudflare go to DNS > Settings > Enable DNSSEC, then copy the displayed DS record parameters into your domain registrar (automatic if using Cloudflare Registrar).',
    ],

    'action_steps' => [
        'default' => [
            'Enable DNSSEC signing in your authoritative DNS provider dashboard.',
            'Copy the Key Tag, Algorithm, Digest Type, and Digest (DS record) shown by your DNS provider.',
            'Paste those DS values into the DNSSEC section at your domain registrar and wait 15–60 minutes for propagation.',
        ],
        'cloudflare' => [
            'In Cloudflare Dashboard, open your domain and go to DNS > Settings.',
            'Click Enable DNSSEC.',
            'If your domain is registered outside Cloudflare, copy the Key Tag, Algorithm, Digest Type, and Digest into your registrar\'s DNSSEC panel.',
        ],
    ],

    'severity_influence' => 'low',
    'effort' => 'moderate',

    'prerequisites' => ['dns_a_record'],

    'references' => [
        'https://www.cloudflare.com/dns/dnssec/how-dnssec-works/',
        'https://www.icann.org/resources/pages/dnssec-what-is-it-why-important-2019-03-05-en',
    ],

    'relationships' => [
        ['type' => 'depends_on',     'to' => 'dns_a_record'],
        ['type' => 'co_occurs_with', 'to' => 'caa'],
    ],
];
