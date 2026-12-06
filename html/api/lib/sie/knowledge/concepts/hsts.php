<?php
/**
 * Knowledge concept: HTTP Strict Transport Security (HSTS)
 * See docs/14-SECURITY_INTELLIGENCE_ENGINE.md §7 for the schema this follows.
 */

return [
    'id' => 'hsts',
    'name' => 'HTTP Strict Transport Security',
    'category' => 'transport_security',

    'purpose' =>
        'Tells browsers to only ever connect to this site over HTTPS, even if a visitor types http:// or clicks an http:// link.',

    'dependencies' => ['ssl_certificate'],

    'benefits' => [
        'Prevents SSL-stripping attacks on the very first request',
        'Removes the insecure http:// window entirely for repeat visitors',
    ],

    'threats_prevented' => ['ssl_stripping', 'protocol_downgrade', 'session_hijacking_over_http'],

    'related_technologies' => ['https', 'ssl_certificate', 'hsts_preload_lists'],

    'common_misconfigurations' => [
        'Header present but max-age is too short to be meaningful',
        'Header missing includeSubDomains, leaving subdomains exposed',
        'Header set on some routes but not site-wide',
    ],

    'recommendations' => [
        'default'    => 'Add a Strict-Transport-Security header with a max-age of at least 31536000 seconds (one year).',
        'cloudflare' => 'Enable "Always Use HTTPS" and the HSTS toggle under SSL/TLS > Edge Certificates in the Cloudflare dashboard.',
        'nginx'      => 'Add add_header Strict-Transport-Security "max-age=31536000; includeSubDomains" always; to the server block.',
        'apache'     => 'Add Header always set Strict-Transport-Security "max-age=31536000; includeSubDomains" via mod_headers.',
        'wordpress'  => 'This is usually set at the server or CDN level — check with your host, or enable it via Cloudflare if it sits in front of WordPress.',
    ],

    'action_steps' => [
        'default' => [
            'First confirm HTTPS works cleanly across your main domain and every public subdomain you operate.',
            'Add the Strict-Transport-Security response header with max-age=31536000 (1 year).',
            'Add ; includeSubDomains only after verifying every subdomain supports HTTPS.',
        ],
        'cloudflare' => [
            'In Cloudflare Dashboard, go to SSL/TLS > Edge Certificates.',
            'Turn ON "Always Use HTTPS".',
            'Click "Enable HSTS", set Max Age Header to 12 months (31536000), and save.',
        ],
    ],

    'example_fix' => [
        'nginx'   => 'add_header Strict-Transport-Security "max-age=31536000; includeSubDomains" always;',
        'apache'  => 'Header always set Strict-Transport-Security "max-age=31536000; includeSubDomains"',
        'default' => 'Strict-Transport-Security: max-age=31536000; includeSubDomains',
    ],

    'severity_influence' => 'medium',
    'effort' => 'quick',

    'prerequisites' => ['ssl_certificate'],

    'references' => [
        'https://developer.mozilla.org/en-US/docs/Web/HTTP/Headers/Strict-Transport-Security',
        'https://hstspreload.org/',
    ],

    'relationships' => [
        ['type' => 'co_occurs_with',   'to' => 'csp'],
        ['type' => 'co_occurs_with',   'to' => 'x_frame_options'],
        ['type' => 'depends_on',       'to' => 'ssl_certificate'],
        ['type' => 'prerequisite_for', 'to' => 'https_redirect'],
    ],
];
