<?php
/**
 * Security Intelligence Engine — entrypoint
 *
 * Runs strictly after the Rule Engine. Consumes findings[] + modules{} that
 * already exist; never re-runs a scanner module and never mutates
 * findings[]. Pure function: (findings[], modules{}, typeDef) -> intelligence{}.
 *
 * This is an internal engineering name. It must never appear in
 * user-facing UI copy — see docs/14-SECURITY_INTELLIGENCE_ENGINE.md §29.
 */

require_once __DIR__ . '/engine/context-engine.php';
require_once __DIR__ . '/engine/confidence-engine.php';
require_once __DIR__ . '/engine/recommendation-engine.php';
require_once __DIR__ . '/engine/explanation-engine.php';
require_once __DIR__ . '/engine/inference-engine.php';
require_once __DIR__ . '/engine/report-composer.php';

/**
 * Load every concept file under knowledge/concepts/ into a conceptId => concept map.
 */
function sieLoadKnowledgeBase(): array {
    static $cache = null;
    if ($cache !== null) {
        return $cache;
    }

    $knowledgeBase = [];
    $dir = __DIR__ . '/knowledge/concepts';
    foreach (glob($dir . '/*.php') ?: [] as $file) {
        $concept = require $file;
        if (is_array($concept) && isset($concept['id'])) {
            $knowledgeBase[$concept['id']] = $concept;
        }
    }

    $cache = $knowledgeBase;
    return $cache;
}

/**
 * Load the combination-pattern list.
 */
function sieLoadCombinationPatterns(): array {
    static $cache = null;
    if ($cache !== null) {
        return $cache;
    }
    $patterns = require __DIR__ . '/knowledge/combination-patterns.php';
    $cache = is_array($patterns) ? $patterns : [];
    return $cache;
}

/**
 * Run the full Security Intelligence Engine pass for one investigation.
 *
 * @param array $ruleResults  Output of evaluateInvestigationRules(): overall_status, findings[], recommendations[].
 * @param array $modules      The investigation's moduleId => envelope map (already-collected raw data).
 * @return array  The `intelligence` block — additive, never replaces findings[]/recommendations[].
 */
function runSecurityIntelligence(array $ruleResults, array $modules): array {
    $findings = $ruleResults['findings'] ?? [];
    $overallStatus = $ruleResults['overall_status'] ?? 'ok';
    $existingRecommendations = $ruleResults['recommendations'] ?? [];

    $knowledgeBase = sieLoadKnowledgeBase();
    $combinationPatterns = sieLoadCombinationPatterns();

    $context = sieDetectContext($modules);
    $inference = sieRunInference($findings, $combinationPatterns);

    return sieComposeReport(
        $findings,
        $modules,
        $knowledgeBase,
        $inference,
        $context,
        $overallStatus,
        $existingRecommendations
    );
}
