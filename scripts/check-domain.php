#!/usr/bin/env php
<?php
/**
 * CLI Passive Domain Health & Security Check
 *
 * Usage:
 *   php scripts/check-domain.php example.com
 *   php scripts/check-domain.php example.com --full
 *   php scripts/check-domain.php example.com --json
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit("CLI only.\n");
}

define('SKYAI_SURFACE_WORKER', true);
require_once __DIR__ . '/../html/api/index.php';

$args = array_slice($argv, 1);
$domainArg = '';
$profile = 'standard';
$asJson = false;

foreach ($args as $arg) {
    if ($arg === '--full') {
        $profile = 'full';
    } elseif ($arg === '--json') {
        $asJson = true;
    } elseif ($arg === '-h' || $arg === '--help') {
        fwrite(STDOUT, "Usage: php scripts/check-domain.php <domain> [--full] [--json]\n");
        exit(0);
    } elseif ($arg !== '' && $arg[0] !== '-' && $domainArg === '') {
        $domainArg = $arg;
    }
}

if ($domainArg === '') {
    fwrite(STDERR, "Usage: php scripts/check-domain.php <domain> [--full] [--json]\n");
    exit(1);
}

$typeDef = loadInvestigationType('website');
$ctx = normalizeInvestigationTarget($domainArg, '');
if (isset($ctx['error'])) {
    if ($asJson) {
        echo json_encode($ctx, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n";
    } else {
        fwrite(STDERR, "Error: " . $ctx['error'] . "\n");
    }
    exit(1);
}

$report = runInvestigation($typeDef, $ctx, $profile, null, true);

if ($asJson) {
    echo json_encode($report, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n";
    exit(($report['overall_status'] ?? 'ok') === 'critical' ? 2 : 0);
}

$domain = $report['input']['domain'] ?? $domainArg;
$status = strtoupper((string) ($report['overall_status'] ?? 'ok'));
$dur = number_format(((int) ($report['meta']['duration_ms'] ?? 0)) / 1000, 1);
$intel = $report['intelligence'] ?? [];

echo "============================================================\n";
echo " Passive Website Health Check: {$domain}\n";
echo " Status: {$status}   |   Profile: {$profile}   |   Time: {$dur}s\n";
echo "============================================================\n\n";

if (!empty($intel['executive_summary'])) {
    echo $intel['executive_summary'] . "\n\n";
}

$groups = $intel['grouped_issues'] ?? [];
if (!empty($groups)) {
    echo "COMBINED ISSUES:\n";
    foreach ($groups as $g) {
        $sev = strtoupper((string) ($g['severity'] ?? 'medium'));
        echo "  [{$sev}] " . ($g['group_as'] ?? 'Group') . "\n";
        echo "    " . ($g['what_happened'] ?? '') . "\n";
        foreach ($g['member_concepts'] ?? [] as $mc) {
            echo "    -> " . ($mc['name'] ?? $mc['concept_id']) . ": " . ($mc['what_to_do'] ?? '') . "\n";
        }
        echo "\n";
    }
}

$individuals = $intel['individual_findings'] ?? [];
if (!empty($individuals)) {
    echo "INDIVIDUAL FINDINGS & ACTIONS:\n";
    $byId = [];
    foreach ($report['findings'] ?? [] as $f) {
        $byId[$f['id'] ?? ''] = $f;
    }
    foreach ($individuals as $ind) {
        $sev = strtoupper((string) ($byId[$ind['finding_id'] ?? '']['severity'] ?? 'low'));
        echo "  [{$sev}] " . ($ind['what_happened'] ?? '') . "\n";
        echo "    Action: " . ($ind['what_to_do'] ?? '') . "\n";
        foreach ($ind['action_steps'] ?? [] as $i => $step) {
            echo "      " . ($i + 1) . ". {$step}\n";
        }
        echo "\n";
    }
}

if (empty($groups) && empty($individuals)) {
    echo "No security or configuration issues flagged.\n\n";
}

exit(($report['overall_status'] ?? 'ok') === 'critical' ? 2 : 0);
