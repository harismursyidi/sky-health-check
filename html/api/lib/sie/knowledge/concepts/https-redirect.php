<?php
/**
 * Knowledge concept: HTTPS redirect
 */

return [
    'id' => 'https_redirect',
    'name' => 'HTTPS Redirect',
    'category' => 'transport_security',

    'purpose' =>
        'Ensures that visitors who arrive over plain http:// are automatically sent to the encrypted https:// version of the site.',

    'dependencies' => ['ssl_certificate'],

    'benefits' => [
        'Guarantees every visitor ends up on an encrypted connection regardless of how they arrived',
    ],

    'threats_prevented' => ['ssl_stripping', 'accidental_plaintext_browsing'],

    'related_technologies' => ['hsts', 'ssl_certificate'],

    'common_misconfigurations' => [
        'Redirect implemented only on the homepage, not site-wide',
        'Redirect missing entirely, leaving http:// serving real content',
    ],

    'recommendations' => [
        'default'    => 'Redirect all http:// requests to https:// with a 301 redirect, site-wide.',
        'cloudflare' => 'Enable "Always Use HTTPS" under SSL/TLS > Edge Certificates.',
        'nginx'      => 'Add a server block on port 80 that returns 301 https://$host$request_uri;.',
        'apache'     => 'Enable mod_rewrite and redirect http to https in .htaccess or the virtual host config.',
        'wordpress'  => 'Most hosts or CDNs handle this — enable "force HTTPS" in your hosting control panel or Cloudflare.',
    ],

    'action_steps' => [
        'default' => [
            'Configure your web server or CDN on port 80 to respond with a permanent 301 redirect to https://<host><path>.',
            'Avoid multi-hop redirect chains (redirect http:// directly to your canonical https:// hostname in one step).',
        ],
        'cloudflare' => [
            'In Cloudflare Dashboard, go to SSL/TLS > Edge Certificates.',
            'Enable "Always Use HTTPS" so every http:// request is redirected at the edge.',
        ],
    ],

    'example_fix' => [
        'nginx'   => "server {\n    listen 80;\n    server_name example.com www.example.com;\n    return 301 https://\$host\$request_uri;\n}",
        'apache'  => "RewriteEngine On\nRewriteCond %{HTTPS} !=on\nRewriteRule ^ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]",
        'default' => "HTTP/1.1 301 Moved Permanently\nLocation: https://example.com/",
    ],

    'severity_influence' => 'high',
    'effort' => 'quick',

    'prerequisites' => ['ssl_certificate'],

    'references' => [
        'https://developer.mozilla.org/en-US/docs/Web/Security/Transport_Layer_Security',
    ],

    'relationships' => [
        ['type' => 'depends_on', 'to' => 'ssl_certificate'],
        ['type' => 'depends_on', 'to' => 'hsts'],
    ],
];
