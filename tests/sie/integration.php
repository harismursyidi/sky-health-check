<?php
/**
 * Integration regression test: Rule Engine -> Security Intelligence Engine.
 *
 * Unlike tests/sie/run.php (which feeds the SIE hand-crafted findings[]
 * arrays), this test drives the REAL Rule Engine —
 * evaluateInvestigationRules() against the real rule definitions in
 * html/api/lib/types/website.php — and only then hands its output to
 * runSecurityIntelligence(). This is the only test that would have caught
 * the "concept field silently dropped" integration bug found during
 * backend validation on 2026-07-03, because that bug lived entirely in the
 * Rule Engine's finding-assembly step, which hand-crafted fixtures bypass.
 *
 * Usage: php tests/sie/integration.php
 */

require_once __DIR__ . '/../../html/api/lib/investigation-rules.php';
require_once __DIR__ . '/../../html/api/lib/sie/sie.php';

$websiteType = require __DIR__ . '/../../html/api/lib/types/website.php';

/**
 * Synthetic module envelopes, shaped exactly like real scanner output, that
 * are designed to trip several concept-linked rules at once — including
 * all three members of the `browser_hardening_incomplete` combination
 * pattern — so the test exercises rule matching, concept propagation, and
 * SIE pattern inference in a single real pass.
 */
$modules = [
    'security_headers' => [
        'status' => 'ok',
        'data' => [
            'grade' => 'D',
            'headers' => [
                ['name' => 'Strict-Transport-Security', 'status' => 'fail'],
                ['name' => 'Content-Security-Policy', 'status' => 'fail'],
                ['name' => 'X-Frame-Options', 'status' => 'fail'],
                ['name' => 'X-Content-Type-Options', 'status' => 'pass'],
                ['name' => 'Referrer-Policy', 'status' => 'pass'],
            ],
            'raw_headers' => ['Server' => 'nginx'],
        ],
    ],
    'ssl' => ['status' => 'ok', 'data' => ['valid' => true, 'days_remaining' => 200]],
    'dns' => ['status' => 'ok', 'data' => ['records' => ['A' => ['203.0.113.10'], 'NS' => ['ns1.example.com']]]],
];

$totalAssertions = 0;
$failedAssertions = 0;

function integrationAssert(bool $condition, string $label, &$total, &$failed): void {
    $total++;
    echo '  [' . ($condition ? 'PASS' : 'FAIL') . "] $label\n";
    if (!$condition) {
        $failed++;
    }
}

echo "Integration: real evaluateInvestigationRules() output feeds runSecurityIntelligence()\n";

// Step 1 — run the REAL Rule Engine against the REAL rule definitions.
$ruleResults = evaluateInvestigationRules($websiteType['rules'], $modules, $websiteType);

$findingsById = [];
foreach ($ruleResults['findings'] as $finding) {
    $findingsById[$finding['id']] = $finding;
}

// Step 2 — the regression assertion: the Rule Engine must attach the
// `concept` field declared on each rule definition onto the finding it
// emits. This is exactly the propagation that silently broke before.
integrationAssert(
    isset($findingsById['hsts_missing']['concept']) && $findingsById['hsts_missing']['concept'] === 'hsts',
    "real finding 'hsts_missing' carries concept = 'hsts'",
    $totalAssertions,
    $failedAssertions
);
integrationAssert(
    isset($findingsById['csp_missing']['concept']) && $findingsById['csp_missing']['concept'] === 'csp',
    "real finding 'csp_missing' carries concept = 'csp'",
    $totalAssertions,
    $failedAssertions
);
integrationAssert(
    isset($findingsById['x_frame_options_missing']['concept']) && $findingsById['x_frame_options_missing']['concept'] === 'x_frame_options',
    "real finding 'x_frame_options_missing' carries concept = 'x_frame_options'",
    $totalAssertions,
    $failedAssertions
);

// A rule with no `concept` field (legacy, coarse rule) must NOT gain one —
// propagation must be additive/optional, not fabricated.
integrationAssert(
    array_key_exists('security_grade_low', $findingsById) && !isset($findingsById['security_grade_low']['concept']),
    "real finding 'security_grade_low' (no concept declared on its rule) has no concept key",
    $totalAssertions,
    $failedAssertions
);

// Step 3 — feed the REAL Rule Engine output into the SIE, end to end.
$intelligence = runSecurityIntelligence($ruleResults, $modules);

integrationAssert(
    count($intelligence['grouped_issues']) === 1 && $intelligence['grouped_issues'][0]['pattern_id'] === 'browser_hardening_incomplete',
    'SIE groups the 3 real findings into the browser_hardening_incomplete pattern',
    $totalAssertions,
    $failedAssertions
);

integrationAssert(
    count($intelligence['individual_findings']) === 0,
    'SIE claims all 3 concept-linked findings into the group (0 left over as individual)',
    $totalAssertions,
    $failedAssertions
);

integrationAssert(
    count($intelligence['recommendations']) === 3,
    'SIE emits 3 recommendations (one per member concept of the matched group)',
    $totalAssertions,
    $failedAssertions
);

// Step 4 — passive domain hygiene rules + dynamic finding text + action_steps/example_fix
$passiveModules = [
    'whois' => [
        'status' => 'ok',
        'data' => [
            'expiry_date' => '2026-12-20',
            'days_remaining' => 14,
            'transfer_lock' => ['known' => true, 'locked' => false, 'statuses' => ['ok']],
        ],
    ],
    'dns' => [
        'status' => 'ok',
        'data' => [
            'records' => ['A' => ['203.0.113.10']],
            'caa' => [],
            'dnssec' => 'off',
        ],
    ],
    'mx' => [
        'status' => 'ok',
        'data' => [
            'mx' => ['pass' => true, 'records' => [['pri' => 10, 'target' => 'mx.example.com']]],
            'mail_hosts' => [['host' => 'mx.example.com', 'pri' => 10, 'resolves' => true, 'null_mx' => false]],
            'mail_hosts_checked' => true,
            'spf' => ['pass' => true, 'record' => 'v=spf1 ~all', 'count' => 2, 'strength' => 'soft', 'dns_lookups' => 12, 'uses_ptr' => false],
            'dkim' => ['found' => true, 'selector' => 'default'],
            'dmarc' => ['found' => true, 'policy' => 'reject', 'pct' => 100, 'enforced' => true, 'rua' => null],
        ],
    ],
    'subdomains' => [
        'status' => 'ok',
        'data' => [
            'subdomains' => [['subdomain' => 'shop.example.com', 'ip' => '203.0.113.20']],
            'total' => 1,
            'dangling' => [['name' => 'old.example.com', 'target' => 'retired.cloud.example.net']],
        ],
    ],
];

$passiveRules = evaluateInvestigationRules($websiteType['rules'], $passiveModules, $websiteType);
$passiveIntel = runSecurityIntelligence($passiveRules, $passiveModules);

$passiveMap = [];
foreach ($passiveRules['findings'] as $f) {
    $passiveMap[$f['id']] = $f;
}

integrationAssert(
    isset($passiveMap['dangling_cname']) && str_contains($passiveMap['dangling_cname']['message'], 'old.example.com'),
    'dynamic closure finding message includes real dangling hostname',
    $totalAssertions,
    $failedAssertions
);
integrationAssert(
    isset($passiveMap['spf_multiple']) && ($passiveMap['spf_multiple']['concept'] ?? '') === 'spf_hygiene',
    'duplicate SPF rule links to spf_hygiene concept',
    $totalAssertions,
    $failedAssertions
);
integrationAssert(
    count($passiveIntel['grouped_issues']) === 1 && $passiveIntel['grouped_issues'][0]['pattern_id'] === 'domain_hijack_exposure',
    'domain_unlocked + dnssec_off combine into domain_hijack_exposure group',
    $totalAssertions,
    $failedAssertions
);
$hasActionSteps = false;
foreach ($passiveIntel['individual_findings'] as $item) {
    if (!empty($item['action_steps'])) {
        $hasActionSteps = true;
        break;
    }
}
integrationAssert(
    $hasActionSteps,
    'explained findings carry step-by-step action_steps for remediation UI',
    $totalAssertions,
    $failedAssertions
);

echo "----------------------------------------\n";
echo "Total assertions: $totalAssertions, Failed: $failedAssertions\n";

exit($failedAssertions > 0 ? 1 : 0);
