<?php
/**
 * Knowledge concept: X-Content-Type-Options
 */

return [
    'id' => 'x_content_type_options',
    'name' => 'X-Content-Type-Options',
    'category' => 'browser_hardening',

    'purpose' =>
        'Tells the browser not to guess ("sniff") a file\'s content type from its contents, and to trust the declared Content-Type header instead.',

    'dependencies' => [],

    'benefits' => [
        'Stops the browser from executing a file uploaded as an image or text file as if it were a script',
    ],

    'threats_prevented' => ['mime_sniffing_attack', 'content_type_confusion_xss'],

    'related_technologies' => ['csp', 'file_upload_validation'],

    'common_misconfigurations' => [
        'Header omitted, leaving legacy MIME-sniffing behavior enabled in older browsers',
    ],

    'recommendations' => [
        'default'    => 'Set X-Content-Type-Options to nosniff.',
        'cloudflare' => 'Add the header at the origin server; Cloudflare passes it through unchanged.',
        'nginx'      => 'Add add_header X-Content-Type-Options "nosniff" always; to the server block.',
        'apache'     => 'Add Header always set X-Content-Type-Options "nosniff" via mod_headers.',
        'wordpress'  => 'Most security plugins expose a toggle for this — or set it at server/CDN level.',
    ],

    'action_steps' => [
        'default' => [
            'Add the X-Content-Type-Options: nosniff response header to all server responses.',
            'Ensure static and uploaded files send accurate Content-Type MIME headers.',
        ],
    ],

    'example_fix' => [
        'nginx'   => 'add_header X-Content-Type-Options "nosniff" always;',
        'apache'  => 'Header always set X-Content-Type-Options "nosniff"',
        'default' => 'X-Content-Type-Options: nosniff',
    ],

    'severity_influence' => 'low',
    'effort' => 'quick',

    'prerequisites' => [],

    'references' => [
        'https://developer.mozilla.org/en-US/docs/Web/HTTP/Headers/X-Content-Type-Options',
    ],

    'relationships' => [
        ['type' => 'co_occurs_with', 'to' => 'csp'],
    ],
];
