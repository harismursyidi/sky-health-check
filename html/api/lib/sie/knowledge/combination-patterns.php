<?php
/**
 * Combination patterns — declarative cross-finding insights.
 *
 * Same shape/spirit as Rule Engine rules (html/api/lib/investigation-rules.php):
 * plain data, no business logic here. Each pattern names the concept ids that
 * must be present (as findings) in the current investigation for a combined
 * insight to fire. Evaluation is a simple set-intersection — no graph search.
 *
 * See docs/14-SECURITY_INTELLIGENCE_ENGINE.md §8.
 */

return [
    [
        'id' => 'browser_hardening_incomplete',
        'requires' => ['hsts', 'csp', 'x_frame_options'],
        'match' => 'all',
        'infer' => 'Browser security hardening appears incomplete. Several independent protections that work together are all missing at once.',
        'escalate_to' => 'high',
        'group_as' => 'Browser hardening',
    ],
    [
        'id' => 'transport_security_critical',
        'requires' => ['ssl_certificate', 'https_redirect'],
        'match' => 'all',
        'infer' => 'Transport security is critically degraded — the certificate is invalid or unreachable, and HTTP visitors are not redirected to a working HTTPS connection.',
        'escalate_to' => 'critical',
        'group_as' => 'Transport security',
    ],
    [
        'id' => 'email_authentication_incomplete',
        'requires' => ['spf', 'dmarc'],
        'match' => 'all',
        'infer' => 'Email authentication is incomplete. Without valid SPF and an enforced DMARC policy working together, attackers can spoof emails that appear to come from this domain.',
        'escalate_to' => 'medium',
        'group_as' => 'Email authentication',
    ],
    [
        'id' => 'domain_hijack_exposure',
        'requires' => ['domain_transfer_lock', 'dnssec'],
        'match' => 'all',
        'infer' => 'Domain registration and DNS lack tamper locks — neither registrar transfer lock nor DNSSEC signing is enabled, leaving DNS delegation easier to hijack or spoof.',
        'escalate_to' => 'medium',
        'group_as' => 'Domain & DNS protection',
    ],
];
