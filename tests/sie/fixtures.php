<?php
/**
 * Fixture findings[] + modules{} pairs for Security Intelligence Engine tests.
 * Each fixture mimics the shape runInvestigation() would have produced,
 * without requiring a live scan. See docs/14-SECURITY_INTELLIGENCE_ENGINE.md §23.
 */

function sieModuleOk(array $data): array {
    return ['status' => 'ok', 'data' => $data, 'error' => null];
}

function sieModuleError(): array {
    return ['status' => 'error', 'data' => [], 'error' => 'simulated failure'];
}

return [

    'browser_hardening_incomplete' => [
        'description' => 'HSTS, CSP, and X-Frame-Options all missing should trigger the combined pattern.',
        'findings' => [
            ['id' => 'hsts_missing', 'module' => 'security_headers', 'severity' => 'medium', 'message' => 'No Strict-Transport-Security (HSTS) header found.', 'concept' => 'hsts'],
            ['id' => 'csp_missing', 'module' => 'security_headers', 'severity' => 'medium', 'message' => 'No Content-Security-Policy (CSP) header found.', 'concept' => 'csp'],
            ['id' => 'x_frame_options_missing', 'module' => 'security_headers', 'severity' => 'medium', 'message' => 'No X-Frame-Options header found.', 'concept' => 'x_frame_options'],
        ],
        'recommendations' => [],
        'overall_status' => 'warn',
        'modules' => [
            'security_headers' => sieModuleOk(['grade' => 'D', 'raw_headers' => ['Server' => 'nginx']]),
            'ssl' => sieModuleOk(['valid' => true, 'days_remaining' => 200]),
            'dns' => sieModuleOk(['records' => ['A' => ['203.0.113.10'], 'NS' => ['ns1.example.com']]]),
        ],
        'expect' => [
            'matched_pattern_ids' => ['browser_hardening_incomplete'],
            'matched_pattern_severity' => ['browser_hardening_incomplete' => 'high'],
            'individual_finding_count' => 0,
        ],
    ],

    'email_authentication_incomplete' => [
        'description' => 'SPF and DMARC both missing should trigger the combined email-authentication pattern.',
        'findings' => [
            ['id' => 'spf_missing', 'module' => 'mx', 'severity' => 'medium', 'message' => 'No SPF record found.', 'concept' => 'spf'],
            ['id' => 'dmarc_missing', 'module' => 'mx', 'severity' => 'medium', 'message' => 'No DMARC record found.', 'concept' => 'dmarc'],
        ],
        'recommendations' => [],
        'overall_status' => 'warn',
        'modules' => [
            'mx' => sieModuleOk(['mx' => ['pass' => true], 'spf' => ['pass' => false], 'dkim' => ['found' => true], 'dmarc' => ['found' => false]]),
        ],
        'expect' => [
            'matched_pattern_ids' => ['email_authentication_incomplete'],
            'matched_pattern_severity' => ['email_authentication_incomplete' => 'medium'],
            'individual_finding_count' => 0,
        ],
    ],

    'single_unrelated_finding' => [
        'description' => 'A single finding with no pattern partners should surface as an individual finding, not a group.',
        'findings' => [
            ['id' => 'robots_missing', 'module' => 'robots', 'severity' => 'low', 'message' => 'No robots.txt file found.', 'concept' => 'robots_txt'],
        ],
        'recommendations' => [],
        'overall_status' => 'ok',
        'modules' => [
            'robots' => sieModuleOk(['found' => false, 'raw' => '']),
        ],
        'expect' => [
            'matched_pattern_ids' => [],
            'matched_pattern_severity' => [],
            'individual_finding_count' => 1,
        ],
    ],

    'partial_evidence_confidence' => [
        'description' => 'HSTS finding present, but its ssl prerequisite module errored — confidence should be "partial", not "confirmed".',
        'findings' => [
            ['id' => 'hsts_missing', 'module' => 'security_headers', 'severity' => 'medium', 'message' => 'No Strict-Transport-Security (HSTS) header found.', 'concept' => 'hsts'],
        ],
        'recommendations' => [],
        'overall_status' => 'warn',
        'modules' => [
            'security_headers' => sieModuleOk(['grade' => 'C', 'raw_headers' => ['Server' => 'Apache']]),
            'ssl' => sieModuleError(),
        ],
        'expect' => [
            'matched_pattern_ids' => [],
            'matched_pattern_severity' => [],
            'individual_finding_count' => 1,
            'individual_finding_confidence' => ['hsts_missing' => 'partial'],
        ],
    ],

    'context_detection_cloudflare' => [
        'description' => 'Cloudflare-specific signals in raw headers should select the Cloudflare recommendation variant.',
        'findings' => [
            ['id' => 'hsts_missing', 'module' => 'security_headers', 'severity' => 'medium', 'message' => 'No Strict-Transport-Security (HSTS) header found.', 'concept' => 'hsts'],
        ],
        'recommendations' => [],
        'overall_status' => 'warn',
        'modules' => [
            'security_headers' => sieModuleOk(['grade' => 'C', 'raw_headers' => ['Server' => 'cloudflare', 'CF-RAY' => 'abc123-SJC']]),
            'ssl' => sieModuleOk(['valid' => true, 'days_remaining' => 100]),
            'dns' => sieModuleOk(['records' => ['NS' => ['aida.ns.cloudflare.com']]]),
        ],
        'expect' => [
            'matched_pattern_ids' => [],
            'individual_finding_count' => 1,
            'context_cdn' => 'cloudflare',
        ],
    ],

    'no_findings_healthy_site' => [
        'description' => 'A clean investigation with no findings should produce a positive executive summary and empty sections.',
        'findings' => [],
        'recommendations' => [],
        'overall_status' => 'ok',
        'modules' => [
            'security_headers' => sieModuleOk(['grade' => 'A']),
        ],
        'expect' => [
            'matched_pattern_ids' => [],
            'individual_finding_count' => 0,
            'executive_summary_contains' => 'good shape',
        ],
    ],

];
