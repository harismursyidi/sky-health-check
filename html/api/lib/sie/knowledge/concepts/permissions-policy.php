<?php
/**
 * Knowledge concept: Permissions-Policy header
 */

return [
    'id' => 'permissions_policy',
    'name' => 'Permissions-Policy',
    'category' => 'browser_hardening',

    'purpose' =>
        'Tells the browser which device features and sensitive APIs (camera, microphone, geolocation, payment) this page and any embedded third-party frames are allowed to request.',

    'dependencies' => [],

    'benefits' => [
        'Stops embedded iframes or third-party scripts from prompting visitors for camera, microphone, or location access',
        'Reduces browser API surface to only the capabilities your website actually uses',
    ],

    'threats_prevented' => ['unauthorized_browser_api_access', 'malicious_iframe_feature_abuse'],

    'related_technologies' => ['csp', 'x_frame_options'],

    'common_misconfigurations' => [
        'Using the deprecated Feature-Policy header name instead of Permissions-Policy',
        'Omitting Permissions-Policy completely even though the site never uses camera, microphone, or geolocation',
    ],

    'recommendations' => [
        'default'    => 'Add a Permissions-Policy header disabling sensitive browser features your site does not use (such as camera=(), microphone=(), geolocation=()).',
        'cloudflare' => 'Add a Permissions-Policy response header at your origin server or via Cloudflare Rules > Transform Rules > Modify Response Header.',
        'nginx'      => 'Add add_header Permissions-Policy "camera=(), microphone=(), geolocation=()" always; inside your nginx server block.',
        'apache'     => 'Add Header always set Permissions-Policy "camera=(), microphone=(), geolocation=()" via mod_headers.',
        'wordpress'  => 'Add Permissions-Policy at your web server, Cloudflare Transform Rules, or via your WordPress security headers plugin.',
    ],

    'action_steps' => [
        'default' => [
            'List any browser hardware APIs your site genuinely uses (most websites need none of camera, microphone, or geolocation).',
            'Add the Permissions-Policy response header disabling unused features with empty allowlists ().',
            'Reload your web server or save your CDN response header rule.',
        ],
    ],

    'example_fix' => [
        'nginx'   => 'add_header Permissions-Policy "camera=(), microphone=(), geolocation=()" always;',
        'apache'  => 'Header always set Permissions-Policy "camera=(), microphone=(), geolocation=()"',
        'default' => 'Permissions-Policy: camera=(), microphone=(), geolocation=()',
    ],

    'severity_influence' => 'low',
    'effort' => 'quick',

    'prerequisites' => [],

    'references' => [
        'https://developer.mozilla.org/en-US/docs/Web/HTTP/Headers/Permissions-Policy',
    ],

    'relationships' => [
        ['type' => 'co_occurs_with', 'to' => 'csp'],
        ['type' => 'co_occurs_with', 'to' => 'referrer_policy'],
    ],
];
