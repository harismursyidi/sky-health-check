<?php
/**
 * Knowledge concept: DNS propagation consistency
 *
 * Full check only. Compares A-record answers across public resolvers.
 */

return [
    'id' => 'dns_propagation',
    'name' => 'DNS Propagation',
    'category' => 'foundation',

    'purpose' =>
        'After a DNS change, public resolvers should eventually return the same records. Split answers mean some visitors still see the old target while others see the new one.',

    'dependencies' => [],

    'benefits' => [
        'Catching split DNS early explains why some users reach the site and others do not after a migration',
    ],

    'threats_prevented' => ['partial_outage', 'stale_dns_cache'],

    'related_technologies' => ['dns', 'cdn'],

    'common_misconfigurations' => [
        'TTL still high while the A record was changed, so some resolvers keep the old address',
        'Authoritative nameservers were switched but not every registrar glue record was updated',
        'CDN and origin A records temporarily disagree during a cutover',
    ],

    'recommendations' => [
        'default'    => 'Wait for TTL expiry, confirm the authoritative nameservers publish one consistent A record, then re-check public resolvers.',
        'cloudflare' => 'In Cloudflare DNS, confirm the proxied/unproxied A or CNAME record matches the intended origin, then purge any stale browser or ISP cache by waiting out the previous TTL.',
        'nginx'      => 'This is a DNS change, not an nginx setting — fix the record at your DNS host, then reload only if the origin IP itself changed.',
        'apache'     => 'This is a DNS change, not an Apache setting — fix the record at your DNS host, then reload only if the origin IP itself changed.',
        'wordpress'  => 'Update the A/CNAME record where the domain’s DNS is managed (registrar, Cloudflare, or host panel), not inside WordPress.',
    ],

    'severity_influence' => 'medium',
    'effort' => 'easy',

    'prerequisites' => ['dns_a_record'],

    'action_steps' => [
        'Check the A record at your DNS host and note the intended IP or CDN target.',
        'Compare that value with what public resolvers return; wait at least one previous TTL if they still disagree.',
        'Re-run a Full check; propagation should show all resolvers in agreement.',
    ],

    'references' => [
        'https://www.rfc-editor.org/rfc/rfc1034',
    ],

    'relationships' => [
        ['type' => 'related_to', 'to' => 'dns_a_record'],
    ],
];
