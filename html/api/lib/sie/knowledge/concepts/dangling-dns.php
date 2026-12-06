<?php
/**
 * Knowledge concept: Dangling subdomain CNAME (subdomain takeover risk)
 */

return [
    'id' => 'dangling_dns',
    'name' => 'Dangling DNS Record (Subdomain Takeover Risk)',
    'category' => 'attack_surface',

    'purpose' =>
        'Ensures every public subdomain CNAME points to an active, owned host rather than a deleted or expired external cloud service.',

    'dependencies' => ['dns_a_record'],

    'benefits' => [
        'Prevents attackers from claiming an abandoned cloud hostname (GitHub Pages, Shopify, Azure, S3, Heroku, etc.) and serving phishing content under your real domain',
        'Keeps your public DNS zone clean, accurate, and easy to audit',
    ],

    'threats_prevented' => ['subdomain_takeover', 'phishing_on_trusted_subdomain', 'cookie_scoping_abuse'],

    'related_technologies' => ['subdomain_exposure', 'dns_a_record'],

    'common_misconfigurations' => [
        'Canceling a SaaS store, status page, or staging app while leaving the subdomain CNAME record in DNS',
        'Pointing a subdomain at a temporary campaign hostname whose target domain later expired',
    ],

    'recommendations' => [
        'default'    => 'Open your DNS provider immediately and delete any CNAME record whose target service has been retired — or re-claim the target hostname if the subdomain is still needed.',
        'cloudflare' => 'Go to Cloudflare Dashboard > DNS > Records, find the dangling CNAME listed in this report, and delete it (do not just toggle proxy status — remove the stale record).',
    ],

    'action_steps' => [
        'default' => [
            'Check the dangling subdomain and target hostname listed in the "What is public" section of this report.',
            'Confirm with your team whether that external service or campaign was shut down.',
            'If it is no longer used, delete the CNAME record from your DNS zone immediately. Always delete DNS records BEFORE deprovisioning cloud resources in the future.',
        ],
    ],

    'severity_influence' => 'high',
    'effort' => 'quick',

    'prerequisites' => [],

    'references' => [
        'https://developer.mozilla.org/en-US/docs/Web/Security/Subdomain_takeovers',
    ],

    'relationships' => [
        ['type' => 'co_occurs_with', 'to' => 'subdomain_exposure'],
    ],
];
