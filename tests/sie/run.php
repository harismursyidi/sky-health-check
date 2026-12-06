<?php
/**
 * Plain PHP assertion runner for the Security Intelligence Engine.
 * No PHPUnit/Composer — consistent with the zero-build project philosophy.
 *
 * Usage: php tests/sie/run.php
 * See docs/14-SECURITY_INTELLIGENCE_ENGINE.md §23.
 */

require_once __DIR__ . '/../../html/api/lib/sie/sie.php';

$fixtures = require __DIR__ . '/fixtures.php';

$totalAssertions = 0;
$failedAssertions = 0;

foreach ($fixtures as $name => $fixture) {
    echo "Fixture: $name — {$fixture['description']}\n";

    $ruleResults = [
        'findings' => $fixture['findings'],
        'recommendations' => $fixture['recommendations'],
        'overall_status' => $fixture['overall_status'],
    ];

    $intelligence = runSecurityIntelligence($ruleResults, $fixture['modules']);
    $expect = $fixture['expect'];

    if (isset($expect['matched_pattern_ids'])) {
        $actualIds = array_map(fn($p) => $p['pattern_id'], $intelligence['grouped_issues']);
        sort($actualIds);
        $expectedIds = $expect['matched_pattern_ids'];
        sort($expectedIds);
        $ok = $actualIds === $expectedIds;
        $totalAssertions++;
        echo '  [' . ($ok ? 'PASS' : 'FAIL') . '] matched pattern ids = [' . implode(', ', $expectedIds) . "]\n";
        if (!$ok) {
            $failedAssertions++;
            echo '         actual: [' . implode(', ', $actualIds) . "]\n";
        }
    }

    if (isset($expect['matched_pattern_severity'])) {
        foreach ($expect['matched_pattern_severity'] as $patternId => $expectedSeverity) {
            $match = null;
            foreach ($intelligence['grouped_issues'] as $issue) {
                if ($issue['pattern_id'] === $patternId) {
                    $match = $issue;
                    break;
                }
            }
            $ok = $match !== null && $match['severity'] === $expectedSeverity;
            $totalAssertions++;
            echo '  [' . ($ok ? 'PASS' : 'FAIL') . "] $patternId severity = $expectedSeverity\n";
            if (!$ok) {
                $failedAssertions++;
            }
        }
    }

    if (isset($expect['individual_finding_count'])) {
        $ok = count($intelligence['individual_findings']) === $expect['individual_finding_count'];
        $totalAssertions++;
        echo '  [' . ($ok ? 'PASS' : 'FAIL') . '] individual finding count = ' . $expect['individual_finding_count'] . "\n";
        if (!$ok) {
            $failedAssertions++;
            echo '         actual: ' . count($intelligence['individual_findings']) . "\n";
        }
    }

    if (isset($expect['individual_finding_confidence'])) {
        foreach ($expect['individual_finding_confidence'] as $findingId => $expectedTier) {
            $match = null;
            foreach ($intelligence['individual_findings'] as $explained) {
                if ($explained['finding_id'] === $findingId) {
                    $match = $explained;
                    break;
                }
            }
            $ok = $match !== null && $match['confidence'] === $expectedTier;
            $totalAssertions++;
            echo '  [' . ($ok ? 'PASS' : 'FAIL') . "] $findingId confidence = $expectedTier\n";
            if (!$ok) {
                $failedAssertions++;
            }
        }
    }

    if (isset($expect['context_cdn'])) {
        $ok = ($intelligence['context']['cdn'] ?? null) === $expect['context_cdn'];
        $totalAssertions++;
        echo '  [' . ($ok ? 'PASS' : 'FAIL') . '] context.cdn = ' . $expect['context_cdn'] . "\n";
        if (!$ok) {
            $failedAssertions++;
        }
    }

    if (isset($expect['executive_summary_contains'])) {
        $ok = str_contains($intelligence['executive_summary'], $expect['executive_summary_contains']);
        $totalAssertions++;
        echo '  [' . ($ok ? 'PASS' : 'FAIL') . '] executive_summary contains "' . $expect['executive_summary_contains'] . "\"\n";
        if (!$ok) {
            $failedAssertions++;
        }
    }

    echo "\n";
}

echo "----------------------------------------\n";
echo "Total assertions: $totalAssertions, Failed: $failedAssertions\n";

exit($failedAssertions > 0 ? 1 : 0);
