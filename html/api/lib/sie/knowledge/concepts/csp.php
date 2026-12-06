<?php
/**
 * Knowledge concept: Content-Security-Policy (CSP)
 */

return [
    'id' => 'csp',
    'name' => 'Content-Security-Policy',
    'category' => 'browser_hardening',

    'purpose' =>
        'Tells the browser which sources of scripts, styles, and other content are allowed to run on the page, sharply limiting what an injected script can do.',

    'dependencies' => [],

    'benefits' => [
        'Blocks most cross-site scripting (XSS) payloads from executing even if injected',
        'Limits damage from third-party script compromise (ad networks, widgets, trackers)',
    ],

    'threats_prevented' => ['cross_site_scripting', 'data_exfiltration_via_script', 'clickjacking_via_frame_ancestors'],

    'related_technologies' => ['x_frame_options', 'subresource_integrity', 'trusted_types'],

    'common_misconfigurations' => [
        "Policy relies on 'unsafe-inline' or 'unsafe-eval', which defeats most of CSP's protection",
        'Policy set to Report-Only indefinitely and never enforced',
        'Policy omitted entirely because it is perceived as hard to write',
    ],

    'recommendations' => [
        'default'    => 'Add a Content-Security-Policy header, starting with a conservative default-src \'self\' and widening only as needed.',
        'cloudflare' => 'CSP is set by your origin server, not Cloudflare — Cloudflare can only pass it through; configure it at the server or application layer.',
        'nginx'      => 'Add add_header Content-Security-Policy "default-src \'self\';" always; to the server block, then refine per asset source.',
        'apache'     => 'Add Header always set Content-Security-Policy "default-src \'self\';" via mod_headers, then refine per asset source.',
        'wordpress'  => 'Use a security plugin (or your host\'s security layer) to set CSP — hand-writing one is risky with plugin-injected scripts.',
    ],

    'action_steps' => [
        'default' => [
            'Inventory external domains your pages load scripts, fonts, images, or frames from (e.g. Google Fonts, Stripe, analytics).',
            'Test a policy using Content-Security-Policy-Report-Only first on complex sites so nothing breaks unexpectedly.',
            'Promote the tested policy to Content-Security-Policy once all legitimate page assets load cleanly.',
        ],
    ],

    'example_fix' => [
        'nginx'   => "add_header Content-Security-Policy \"default-src 'self'; img-src 'self' data: https:; style-src 'self' 'unsafe-inline'; frame-ancestors 'self'\" always;",
        'apache'  => "Header always set Content-Security-Policy \"default-src 'self'; img-src 'self' data: https:; style-src 'self' 'unsafe-inline'; frame-ancestors 'self'\"",
        'default' => "Content-Security-Policy: default-src 'self'; img-src 'self' data: https:; frame-ancestors 'self'",
    ],

    'severity_influence' => 'medium',
    'effort' => 'moderate',

    'prerequisites' => [],

    'references' => [
        'https://developer.mozilla.org/en-US/docs/Web/HTTP/CSP',
        'https://content-security-policy.com/',
    ],

    'relationships' => [
        ['type' => 'co_occurs_with', 'to' => 'hsts'],
        ['type' => 'co_occurs_with', 'to' => 'x_frame_options'],
        ['type' => 'strengthens',    'to' => 'x_frame_options'],
    ],
];
