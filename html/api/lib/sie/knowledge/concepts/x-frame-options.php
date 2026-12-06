<?php
/**
 * Knowledge concept: X-Frame-Options
 */

return [
    'id' => 'x_frame_options',
    'name' => 'X-Frame-Options',
    'category' => 'browser_hardening',

    'purpose' =>
        'Tells the browser whether this page is allowed to be displayed inside a frame on another site.',

    'dependencies' => [],

    'benefits' => [
        'Prevents the page from being embedded in an invisible frame on an attacker-controlled site',
    ],

    'threats_prevented' => ['clickjacking', 'ui_redress_attacks'],

    'related_technologies' => ['csp', 'frame_ancestors_directive'],

    'common_misconfigurations' => [
        'Header omitted entirely, leaving no framing protection',
        'Value set to ALLOW-FROM with a URI, which modern browsers ignore in favor of CSP frame-ancestors',
    ],

    'recommendations' => [
        'default'    => 'Set X-Frame-Options to DENY, or SAMEORIGIN if the site legitimately frames itself.',
        'cloudflare' => 'Add the header at the origin server; Cloudflare passes it through unchanged.',
        'nginx'      => 'Add add_header X-Frame-Options "SAMEORIGIN" always; to the server block.',
        'apache'     => 'Add Header always set X-Frame-Options "SAMEORIGIN" via mod_headers.',
        'wordpress'  => 'Most security plugins expose a toggle for this — or set it at server/CDN level.',
    ],

    'action_steps' => [
        'default' => [
            'Choose DENY (never allow framing anywhere) or SAMEORIGIN (allow framing only by pages on your own domain).',
            'Add the X-Frame-Options response header across all HTML responses.',
            'Pair with frame-ancestors \'self\' (or \'none\') in Content-Security-Policy for modern browser enforcement.',
        ],
    ],

    'example_fix' => [
        'nginx'   => 'add_header X-Frame-Options "SAMEORIGIN" always;',
        'apache'  => 'Header always set X-Frame-Options "SAMEORIGIN"',
        'default' => 'X-Frame-Options: SAMEORIGIN',
    ],

    'severity_influence' => 'medium',
    'effort' => 'quick',

    'prerequisites' => [],

    'references' => [
        'https://developer.mozilla.org/en-US/docs/Web/HTTP/Headers/X-Frame-Options',
    ],

    'relationships' => [
        ['type' => 'co_occurs_with', 'to' => 'hsts'],
        ['type' => 'co_occurs_with', 'to' => 'csp'],
    ],
];
