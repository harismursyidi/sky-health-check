<?php
/**
 * Knowledge concept: Referrer-Policy
 */

return [
    'id' => 'referrer_policy',
    'name' => 'Referrer-Policy',
    'category' => 'privacy',

    'purpose' =>
        'Controls how much of this site\'s URL is shared with other sites when a visitor clicks a link away from it.',

    'dependencies' => [],

    'benefits' => [
        'Prevents sensitive path or query-string data from leaking to third-party sites via the Referer header',
    ],

    'threats_prevented' => ['referrer_leakage', 'sensitive_url_disclosure'],

    'related_technologies' => ['csp'],

    'common_misconfigurations' => [
        'Header omitted, defaulting to browser behavior that can leak full URLs cross-origin',
        'Policy set to unsafe-url, which always sends the full URL including query strings',
    ],

    'recommendations' => [
        'default'    => 'Set Referrer-Policy to strict-origin-when-cross-origin.',
        'cloudflare' => 'Add the header at the origin server; Cloudflare passes it through unchanged.',
        'nginx'      => 'Add add_header Referrer-Policy "strict-origin-when-cross-origin" always; to the server block.',
        'apache'     => 'Add Header always set Referrer-Policy "strict-origin-when-cross-origin" via mod_headers.',
        'wordpress'  => 'Most security plugins expose a toggle for this — or set it at server/CDN level.',
    ],

    'action_steps' => [
        'default' => [
            'Set Referrer-Policy to strict-origin-when-cross-origin (shares full URL on same-origin navigation, only origin domain to external sites, and nothing on HTTPS-to-HTTP downgrades).',
            'Reload your web server or save your CDN response header rule.',
        ],
    ],

    'example_fix' => [
        'nginx'   => 'add_header Referrer-Policy "strict-origin-when-cross-origin" always;',
        'apache'  => 'Header always set Referrer-Policy "strict-origin-when-cross-origin"',
        'default' => 'Referrer-Policy: strict-origin-when-cross-origin',
    ],

    'severity_influence' => 'low',
    'effort' => 'quick',

    'prerequisites' => [],

    'references' => [
        'https://developer.mozilla.org/en-US/docs/Web/HTTP/Headers/Referrer-Policy',
    ],

    'relationships' => [
        ['type' => 'co_occurs_with', 'to' => 'csp'],
    ],
];
