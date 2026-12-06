<?php
/**
 * Knowledge concept: Server & runtime version disclosure
 */

return [
    'id' => 'version_disclosure',
    'name' => 'Software Version Disclosure',
    'category' => 'browser_hardening',

    'purpose' =>
        'Avoids advertising exact backend web server and language version numbers (such as PHP/8.1.x or Apache/2.4.x) in every HTTP response header.',

    'dependencies' => [],

    'benefits' => [
        'Stops automated scanners from immediately matching your exact software version against known CVE lists',
        'Reduces unnecessary fingerprinting noise (while keeping regular patching as your real defense)',
    ],

    'threats_prevented' => ['automated_version_fingerprinting'],

    'related_technologies' => ['security_headers'],

    'common_misconfigurations' => [
        'PHP leaving expose_php = On in php.ini, sending X-Powered-By: PHP/x.y.z on every page',
        'Nginx or Apache running with default server tokens enabled, broadcasting exact patch levels',
    ],

    'recommendations' => [
        'default'    => 'Keep your server software patched first, then remove X-Powered-By and turn off version numbers in the Server header.',
        'nginx'      => 'Set server_tokens off; in nginx.conf and expose_php = Off in php.ini (if running PHP).',
        'apache'     => 'Set ServerTokens Prod and ServerSignature Off in Apache config, and expose_php = Off in php.ini.',
        'wordpress'  => 'Set expose_php = Off in your hosting PHP settings and disable server version tokens at your web host.',
    ],

    'action_steps' => [
        'default' => [
            'First ensure the underlying web server and runtime (PHP, Node, .NET) are on a currently supported, patched version.',
            'Disable X-Powered-By in your application runtime (e.g. expose_php = Off in php.ini or app.disable("x-powered-by") in Express).',
            'Disable version tokens in your web server (server_tokens off; in Nginx or ServerTokens Prod in Apache).',
        ],
    ],

    'example_fix' => [
        'nginx'   => "# nginx.conf:\nserver_tokens off;\n\n# php.ini (if using PHP):\nexpose_php = Off",
        'apache'  => "# apache2.conf / httpd.conf:\nServerTokens Prod\nServerSignature Off",
        'default' => "# Hide runtime version headers:\nexpose_php = Off        # PHP\napp.disable('x-powered-by')  # Express",
    ],

    'severity_influence' => 'low',
    'effort' => 'quick',

    'prerequisites' => [],

    'references' => [
        'https://owasp.org/www-project-web-security-testing-guide/latest/4-Web_Application_Security_Testing/01-Information_Gathering/02-Fingerprint_Web_Server',
    ],

    'relationships' => [],
];
