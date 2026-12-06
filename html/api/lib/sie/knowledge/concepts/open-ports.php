<?php
/**
 * Knowledge concept: Open ports
 *
 * No current rule emits this. The health check only connects to ports 80 and 443.
 */

return [
    'id' => 'open_ports',
    'name' => 'Open Ports',
    'category' => 'attack_surface',

    'purpose' =>
        'Any network port beyond the standard web ports (80/443) that responds publicly is a potential entry point — databases, remote-access, and admin services should almost never face the public internet.',

    'dependencies' => [],

    'benefits' => [
        'Closing unnecessary ports removes entire categories of attack (credential stuffing, unpatched service exploits) before they can start',
    ],

    'threats_prevented' => ['unauthorized_remote_access', 'database_exposure', 'service_exploitation'],

    'related_technologies' => ['firewall', 'security_groups'],

    'common_misconfigurations' => [
        'Database port (e.g. MySQL, PostgreSQL, Redis) reachable from the public internet instead of only from the application server',
        'Remote access ports (SSH, RDP, VNC) open to all IPs instead of a restricted allowlist',
    ],

    'recommendations' => [
        'default'    => 'Close or firewall any open port that is not required for the site to function; restrict remaining administrative ports to known IPs.',
        'cloudflare' => 'Cloudflare only proxies HTTP(S) traffic — non-web ports bypass it entirely, so this must be fixed at your server or cloud firewall.',
        'nginx'      => 'Use ufw, iptables, or your cloud provider\'s security group to close unused ports at the network layer.',
        'apache'     => 'Use ufw, iptables, or your cloud provider\'s security group to close unused ports at the network layer.',
        'wordpress'  => 'This is a server/infrastructure setting, not a WordPress setting — contact your host if you do not manage the server directly.',
    ],

    'severity_influence' => 'high',
    'effort' => 'moderate',

    'prerequisites' => [],

    'references' => [
        'https://owasp.org/www-project-top-ten/',
    ],

    'relationships' => [],
];
