<?php
/**
 * Knowledge concept: www vs root domain HTTPS consistency
 */

return [
    'id' => 'www_consistency',
    'name' => 'www Subdomain HTTPS Consistency',
    'category' => 'transport_security',

    'purpose' =>
        'Ensures visitors who type www.yourdomain.com receive a valid HTTPS certificate and clean redirect just like visitors to yourdomain.com.',

    'dependencies' => ['ssl_certificate'],

    'benefits' => [
        'Eliminates scary browser certificate warnings when visitors or old links include www.',
        'Keeps search engines and bookmarks consolidated on one canonical HTTPS hostname',
    ],

    'threats_prevented' => ['browser_security_warnings', 'broken_visitor_links'],

    'related_technologies' => ['ssl_certificate', 'https_redirect'],

    'common_misconfigurations' => [
        'DNS has an A/CNAME record for www, but the TLS certificate was only issued for the bare apex domain (missing www in Subject Alternative Names)',
        'www points to a different or retired server IP that has no valid certificate',
    ],

    'recommendations' => [
        'default'    => 'Re-issue your TLS certificate to cover both the bare domain and www.<domain> (or cover *.domain), then 301-redirect one to the other.',
        'cloudflare' => 'Proxy (orange-cloud) the www DNS record in Cloudflare so Edge Certificates cover both root and www automatically, then add a Redirect Rule to your canonical host.',
        'nginx'      => 'Run certbot with both -d example.com -d www.example.com and add a server block redirecting www to your canonical HTTPS URL.',
        'apache'     => 'Run certbot with both -d example.com -d www.example.com and configure a 301 redirect in your VirtualHost.',
    ],

    'action_steps' => [
        'default' => [
            'Verify that the www DNS record points to the same server or CDN as your main domain (or delete www if you never want it resolving).',
            'Re-issue your TLS certificate including both yourdomain.com and www.yourdomain.com as Subject Alternative Names (SANs).',
            'Add a permanent 301 redirect from the secondary hostname to your chosen primary HTTPS hostname.',
        ],
        'nginx' => [
            'Request a certificate covering both names: certbot --nginx -d example.com -d www.example.com',
            'Add a 301 redirect block in nginx so www and bare domain consolidate cleanly over HTTPS.',
            'Reload nginx (nginx -t && systemctl reload nginx) and re-run this check.',
        ],
    ],

    'example_fix' => [
        'nginx'   => "certbot --nginx -d example.com -d www.example.com",
        'apache'  => "certbot --apache -d example.com -d www.example.com",
        'default' => "# Include both bare domain and www on your TLS certificate:\nDNS:example.com, DNS:www.example.com",
    ],

    'severity_influence' => 'medium',
    'effort' => 'quick',

    'prerequisites' => ['ssl_certificate'],

    'references' => [
        'https://letsencrypt.org/docs/glossary/#def-SAN',
    ],

    'relationships' => [
        ['type' => 'depends_on',     'to' => 'ssl_certificate'],
        ['type' => 'co_occurs_with', 'to' => 'https_redirect'],
    ],
];
