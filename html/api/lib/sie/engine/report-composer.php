<?php
/**
 * Report Composer
 *
 * Assembles the final `intelligence` payload in the progressive-disclosure
 * order: Executive Summary -> Security Posture -> Grouped Issues ->
 * Individual Findings -> Recommendations -> Technical Evidence. Performs
 * assembly and ordering only — every value was already computed upstream.
 * See docs/14-SECURITY_INTELLIGENCE_ENGINE.md §14.
 */

function sieExecutiveSummary(string $overallStatus, int $patternCount, int $findingCount): string {
    if ($overallStatus === 'ok' && $findingCount === 0) {
        return 'This site is in good shape. No significant issues were found across the checks that ran.';
    }
    if ($patternCount > 0) {
        return sprintf(
            'This check found %d issue%s, including %d related group%s of issues worth addressing together.',
            $findingCount,
            $findingCount === 1 ? '' : 's',
            $patternCount,
            $patternCount === 1 ? '' : 's'
        );
    }
    if ($findingCount > 0) {
        return sprintf(
            'This check found %d issue%s. None of them compound each other, so each can be addressed independently.',
            $findingCount,
            $findingCount === 1 ? '' : 's'
        );
    }
    return 'This check completed with no findings to report.';
}

/**
 * One short posture line per concept category that has at least one
 * implicated finding — categories with no issues are omitted rather than
 * padded with "everything is fine" filler for every possible category.
 */
function sieSecurityPosture(array $matchedConceptIds, array $knowledgeBase): array {
    $categories = [];
    foreach ($matchedConceptIds as $conceptId) {
        $concept = $knowledgeBase[$conceptId] ?? null;
        if ($concept === null) {
            continue;
        }
        $category = $concept['category'] ?? 'general';
        $categories[$category][] = $concept['name'] ?? $conceptId;
    }

    $posture = [];
    foreach ($categories as $category => $names) {
        $posture[] = [
            'category' => $category,
            'summary' => sprintf(
                '%s: %d area%s to review — %s.',
                str_replace('_', ' ', ucfirst($category)),
                count($names),
                count($names) === 1 ? '' : 's',
                implode(', ', $names)
            ),
        ];
    }
    return $posture;
}

function sieToolHrefForFinding(string $findingId, array $existingRecommendations): ?string {
    foreach ($existingRecommendations as $rec) {
        if (($rec['id'] ?? '') === $findingId) {
            return $rec['tool_href'] ?? null;
        }
    }
    return null;
}

/**
 * @param array $findings        Rule Engine findings[] (read-only).
 * @param array $modules         Investigation modules{} envelopes (read-only).
 * @param array $knowledgeBase   conceptId => concept, from sieLoadKnowledgeBase().
 * @param array $inference       Output of sieRunInference().
 * @param array $context         Output of sieDetectContext().
 * @param string $overallStatus  Rule Engine's overall_status (unchanged).
 * @param array $existingRecommendations  Rule Engine recommendations[] (for tool_href lookup only).
 */
function sieComposeReport(
    array $findings,
    array $modules,
    array $knowledgeBase,
    array $inference,
    array $context,
    string $overallStatus,
    array $existingRecommendations
): array {
    $claimedIds = $inference['claimed_finding_ids'] ?? [];
    $matchedPatterns = $inference['matched_patterns'] ?? [];

    $groupedIssues = [];
    foreach ($matchedPatterns as $pattern) {
        $groupedIssues[] = sieExplainPattern($pattern, $knowledgeBase, $modules, $context);
    }

    $individualFindings = [];
    foreach ($findings as $finding) {
        $conceptId = $finding['concept'] ?? null;
        if ($conceptId === null || in_array($finding['id'] ?? '', $claimedIds, true)) {
            continue;
        }
        $concept = $knowledgeBase[$conceptId] ?? null;
        if ($concept === null) {
            continue;
        }
        $confidenceTier = sieConfidenceTier($conceptId, $concept, $modules);
        $individualFindings[] = sieExplainFinding($finding, $concept, $confidenceTier, $context);
    }

    $recommendations = [];
    foreach ($groupedIssues as $issue) {
        foreach ($issue['member_concepts'] as $memberConcept) {
            $recommendations[] = [
                'group_as' => $issue['group_as'],
                'concept_id' => $memberConcept['concept_id'],
                'message' => $memberConcept['what_to_do'],
            ];
        }
    }
    foreach ($individualFindings as $explained) {
        $recommendations[] = [
            'group_as' => null,
            'concept_id' => $explained['concept_id'],
            'finding_id' => $explained['finding_id'],
            'message' => $explained['what_to_do'],
        ];
    }

    $technicalEvidence = [];
    foreach ($findings as $finding) {
        $findingId = $finding['id'] ?? '';
        $technicalEvidence[] = [
            'finding_id' => $findingId,
            'module' => $finding['module'] ?? '',
            'module_status' => $modules[$finding['module'] ?? '']['status'] ?? 'unknown',
            'tool_href' => sieToolHrefForFinding($findingId, $existingRecommendations),
        ];
    }

    return [
        'executive_summary' => sieExecutiveSummary($overallStatus, count($groupedIssues), count($findings)),
        'security_posture' => sieSecurityPosture($inference['matched_concepts'] ?? [], $knowledgeBase),
        'grouped_issues' => $groupedIssues,
        'individual_findings' => $individualFindings,
        'recommendations' => $recommendations,
        'technical_evidence' => $technicalEvidence,
        'context' => $context,
    ];
}
