<?php
/**
 * Knowledge concept: Network path (traceroute)
 *
 * Full check only. Traceroute is often inconclusive because many networks
 * rate-limit or block ICMP. Treat high loss as a signal to verify, not as
 * proof the site is down.
 */

return [
    'id' => 'network_path',
    'name' => 'Network Path',
    'category' => 'foundation',

    'purpose' =>
        'A traceroute shows the public route toward the host. Many hops intentionally hide ICMP replies, so missing hops are common and do not by themselves mean the website is offline.',

    'dependencies' => [],

    'benefits' => [
        'Useful context when reachability fails: you can see whether the path dies before the edge network',
    ],

    'threats_prevented' => ['routing_misconfiguration'],

    'related_technologies' => ['network', 'cdn', 'firewall'],

    'common_misconfigurations' => [
        'ICMP time-exceeded replies filtered on intermediate routers, producing many * hops even when HTTPS works',
        'Asymmetric routing or a blackhole after a hosting move',
    ],

    'recommendations' => [
        'default'    => 'If HTTPS still answers, treat traceroute loss as inconclusive. If HTTPS also fails, ask your host to check routing and upstream connectivity.',
        'cloudflare' => 'Traceroutes often stop at Cloudflare’s edge even when the site is healthy — confirm https://your-domain/ loads before chasing hop timeouts.',
        'nginx'      => 'Traceroute does not change nginx configuration. Use it only as supporting evidence when the site itself is unreachable.',
        'apache'     => 'Traceroute does not change Apache configuration. Use it only as supporting evidence when the site itself is unreachable.',
        'wordpress'  => 'No WordPress change fixes traceroute results. Verify the site loads over HTTPS; contact your host if it does not.',
    ],

    'severity_influence' => 'low',
    'effort' => 'moderate',

    'prerequisites' => [],

    'action_steps' => [
        'Try opening the site over HTTPS from another network.',
        'If the site loads, you can ignore traceroute timeouts caused by ICMP filtering.',
        'If the site does not load, share the traceroute summary with your host and ask them to check upstream routing.',
    ],

    'references' => [
        'https://www.rfc-editor.org/rfc/rfc792',
    ],

    'relationships' => [
        ['type' => 'related_to', 'to' => 'open_ports'],
    ],
];
