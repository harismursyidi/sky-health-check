<?php
/**
 * Knowledge Base integrity checker.
 *
 * Verifies, before deploy:
 *   1. Every concept file has the required schema fields.
 *   2. Every `relationships[].to` resolves to an existing concept.
 *   3. Every combination pattern `requires[]` id resolves to an existing concept.
 *   4. Every `concept` field on a website.php rule resolves to an existing concept.
 *
 * Usage: php tests/sie/check-integrity.php
 * See docs/14-SECURITY_INTELLIGENCE_ENGINE.md §20.
 */

require_once __DIR__ . '/../../html/api/lib/sie/sie.php';

$errors = [];

$requiredFields = [
    'id', 'name', 'category', 'purpose', 'dependencies', 'benefits',
    'threats_prevented', 'related_technologies', 'common_misconfigurations',
    'recommendations', 'severity_influence', 'effort', 'prerequisites',
    'references', 'relationships',
];

$knowledgeBase = sieLoadKnowledgeBase();

if (empty($knowledgeBase)) {
    $errors[] = 'Knowledge Base loaded zero concepts — check the concepts/ directory path.';
}

foreach ($knowledgeBase as $conceptId => $concept) {
    foreach ($requiredFields as $field) {
        if (!array_key_exists($field, $concept)) {
            $errors[] = "Concept '$conceptId' is missing required field '$field'.";
        }
    }
    if (empty($concept['recommendations']['default'] ?? null)) {
        $errors[] = "Concept '$conceptId' has no 'default' recommendation.";
    }
    foreach ($concept['relationships'] ?? [] as $rel) {
        $to = $rel['to'] ?? null;
        if ($to !== null && !isset($knowledgeBase[$to])) {
            $errors[] = "Concept '$conceptId' has a relationship to unknown concept '$to'.";
        }
    }
    foreach ($concept['dependencies'] ?? [] as $depId) {
        if (!isset($knowledgeBase[$depId])) {
            $errors[] = "Concept '$conceptId' declares dependency on unknown concept '$depId'.";
        }
    }
    foreach ($concept['prerequisites'] ?? [] as $prereqId) {
        if (!isset($knowledgeBase[$prereqId])) {
            $errors[] = "Concept '$conceptId' declares prerequisite on unknown concept '$prereqId'.";
        }
    }
}

$patterns = sieLoadCombinationPatterns();
$seenPatternIds = [];
foreach ($patterns as $pattern) {
    $patternId = $pattern['id'] ?? '(missing id)';
    if (isset($seenPatternIds[$patternId])) {
        $errors[] = "Duplicate combination pattern id '$patternId'.";
    }
    $seenPatternIds[$patternId] = true;

    foreach ($pattern['requires'] ?? [] as $conceptId) {
        if (!isset($knowledgeBase[$conceptId])) {
            $errors[] = "Combination pattern '$patternId' requires unknown concept '$conceptId'.";
        }
    }
}

$websiteTypePath = __DIR__ . '/../../html/api/lib/types/website.php';
if (is_file($websiteTypePath)) {
    $websiteType = require $websiteTypePath;
    foreach ($websiteType['rules'] ?? [] as $rule) {
        $conceptId = $rule['concept'] ?? null;
        if ($conceptId !== null && !isset($knowledgeBase[$conceptId])) {
            $ruleId = $rule['id'] ?? '(missing id)';
            $errors[] = "Rule '$ruleId' in types/website.php links to unknown concept '$conceptId'.";
        }
    }
} else {
    $errors[] = 'Could not find html/api/lib/types/website.php to check rule -> concept links.';
}

if (empty($errors)) {
    echo 'Knowledge Base integrity check passed — ' . count($knowledgeBase) . " concepts, " . count($patterns) . " combination patterns.\n";
    exit(0);
}

echo "Knowledge Base integrity check FAILED:\n";
foreach ($errors as $error) {
    echo "  - $error\n";
}
exit(1);
