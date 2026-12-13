<?php
/**
 * Knowledge concept: Website reachability (HTTP/HTTPS)
 *
 * The Full check connects only to ports 80 and 443 to see whether the site
 * answers on the public web. It does not scan databases or admin ports.
 */

return [
    'id' => 'open_ports',
    'name' => 'Website Reachability',
    'category' => 'attack_surface',

    'purpose' =>
        'Visitors reach a site over HTTP (port 80) and HTTPS (port 443). If those ports do not answer from the public internet, the website is effectively offline for most users.',

    'dependencies' => [],

    'benefits' => [
        'Confirming that HTTPS answers prevents false confidence when DNS and certificates look fine but the site is unreachable',
    ],

    'threats_prevented' => ['service_outage', 'failed_https_access'],

    'related_technologies' => ['firewall', 'load_balancer', 'cdn'],

    'common_misconfigurations' => [
        'Firewall or security group blocks port 443 while DNS still points at the server',
        'Origin server listens only on localhost or a private network, so public probes get no answer',
        'HTTPS is terminated at a CDN but the origin health check fails when the CDN is bypassed',
    ],

    'recommendations' => [
        'default'    => 'Confirm the host answers on port 443 from the public internet, then verify DNS points at that host.',
        'cloudflare' => 'In Cloudflare, check that the orange-cloud proxy is on for the hostname and that the origin accepts connections from Cloudflare on 443 (or 80 if you terminate TLS at Cloudflare).',
        'nginx'      => 'Confirm nginx is listening on 443 (and 80 if you redirect HTTP→HTTPS), then open those ports in the host firewall or cloud security group.',
        'apache'     => 'Confirm Apache is listening on 443 (and 80 if you redirect HTTP→HTTPS), then open those ports in the host firewall or cloud security group.',
        'wordpress'  => 'This is a hosting or CDN setting, not a WordPress plugin setting — ask your host to confirm ports 80/443 answer publicly.',
    ],

    'severity_influence' => 'high',
    'effort' => 'moderate',

    'prerequisites' => ['dns_a_record'],

    'action_steps' => [
        'From another network, open https://your-domain/ in a browser and note any connection errors.',
        'Ask your host or CDN whether port 443 is open to the public and whether the origin health check is green.',
        'Re-run this Full check after the change; HTTPS should show as answered.',
    ],

    'references' => [
        'https://developer.mozilla.org/en-US/docs/Web/HTTP/Overview',
    ],

    'relationships' => [
        ['type' => 'related_to', 'to' => 'ssl_certificate'],
        ['type' => 'related_to', 'to' => 'https_redirect'],
    ],
];
