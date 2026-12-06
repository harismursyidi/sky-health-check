<?php
/**
 * Knowledge concept: Cookie security flags (Secure, HttpOnly, SameSite)
 */

return [
    'id' => 'cookie_security',
    'name' => 'Cookie Security Flags',
    'category' => 'browser_hardening',

    'purpose' =>
        'Marks cookies with Secure, HttpOnly, and SameSite so browsers never send session cookies over plain HTTP or expose them to injected JavaScript.',

    'dependencies' => [],

    'benefits' => [
        'Prevents session cookies from leaking if a visitor ever makes an unencrypted HTTP request (Secure)',
        'Blocks cross-site scripting payloads from reading session tokens via document.cookie (HttpOnly)',
        'Reduces cross-site request forgery risks on state-changing requests (SameSite)',
    ],

    'threats_prevented' => ['session_hijacking_over_http', 'cookie_theft_via_xss', 'cross_site_request_forgery'],

    'related_technologies' => ['hsts', 'csp'],

    'common_misconfigurations' => [
        'Framework or PHP session cookies set without Secure or HttpOnly in production',
        'Load balancer or analytics cookies missing Secure on an HTTPS-only site',
    ],

    'recommendations' => [
        'default'    => 'Set Secure, HttpOnly, and SameSite=Lax (or Strict) on all session and authentication cookies unless client-side JavaScript genuinely needs to read a non-sensitive UI preference cookie.',
        'wordpress'  => 'Ensure WordPress site URLs start with https:// and add session/cookie hardening in wp-config.php or your security plugin.',
    ],

    'action_steps' => [
        'default' => [
            'Inspect which cookies your application sets on the homepage (session IDs, CSRF tokens, preferences).',
            'Add Secure and SameSite=Lax to every cookie served on an HTTPS site.',
            'Add HttpOnly to every session or login cookie that JavaScript does not need to read.',
        ],
    ],

    'example_fix' => [
        'default' => "Set-Cookie: session_id=...; Path=/; Secure; HttpOnly; SameSite=Lax",
    ],

    'severity_influence' => 'low',
    'effort' => 'quick',

    'prerequisites' => [],

    'references' => [
        'https://developer.mozilla.org/en-US/docs/Web/HTTP/Cookies#security',
    ],

    'relationships' => [
        ['type' => 'co_occurs_with', 'to' => 'hsts'],
        ['type' => 'co_occurs_with', 'to' => 'csp'],
    ],
];
