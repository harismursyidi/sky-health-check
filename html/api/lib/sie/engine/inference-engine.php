<?php
/**
 * Inference Engine
 *
 * Orchestrates: map findings to concepts, evaluate combination patterns,
 * compute severity escalation, and build a traceable reasoning chain for
 * every conclusion. See docs/14-SECURITY_INTELLIGENCE_ENGINE.md §9.
 *
 * Pure function of (findings[], knowledgeBase, patterns) -> inference result.
 * Performs no I/O and never mutates findings[].
 */

/**
 * Map each finding to its Knowledge Base concept id (via the finding's
 * `concept` field, added additively to Rule Engine rules in Phase 0).
 * Findings without a linked concept are simply absent from the map —
 * this is graceful degradation, not an error.
 *
 * @return array<string, string[]>  conceptId => [finding ids]
 */
function sieMapFindingsToConcepts(array $findings): array {
    $map = [];
    foreach ($findings as $finding) {
        $conceptId = $finding['concept'] ?? null;
        if (!$conceptId) {
            continue;
        }
        $map[$conceptId][] = $finding['id'] ?? '';
    }
    return $map;
}

/**
 * Test whether a single combination pattern is satisfied by the concept ids
 * currently implicated by findings.
 */
function sieCombinationPatternMatches(array $pattern, array $implicatedConceptIds): bool {
    $requires = $pattern['requires'] ?? [];
    if (empty($requires)) {
        return false;
    }
    $match = $pattern['match'] ?? 'all';

    if ($match === 'any') {
        foreach ($requires as $conceptId) {
            if (in_array($conceptId, $implicatedConceptIds, true)) {
                return true;
            }
        }
        return false;
    }

    // 'all' (default)
    foreach ($requires as $conceptId) {
        if (!in_array($conceptId, $implicatedConceptIds, true)) {
            return false;
        }
    }
    return true;
}

/**
 * Rank used only to compute escalation — mirrors investigationSeverityRank()
 * in investigation-rules.php so escalation logic stays consistent with the
 * Rule Engine's own severity vocabulary.
 */
function sieSeverityRank(string $severity): int {
    static $ranks = ['none' => 0, 'low' => 1, 'medium' => 2, 'high' => 3, 'critical' => 4];
    return $ranks[$severity] ?? 0;
}

function sieSeverityFromRank(int $rank): string {
    static $names = [0 => 'none', 1 => 'low', 2 => 'medium', 3 => 'high', 4 => 'critical'];
    return $names[$rank] ?? 'none';
}

/**
 * Build the ordered, named reasoning chain for one matched combination
 * pattern — every step names the finding ids, concept ids, or pattern id
 * involved, so the conclusion is fully traceable and reproducible.
 */
function sieBuildReasoningChain(array $pattern, array $conceptToFindings, int $individualWorstRank): array {
    $chain = [];

    foreach ($pattern['requires'] ?? [] as $conceptId) {
        foreach ($conceptToFindings[$conceptId] ?? [] as $findingId) {
            $chain[] = ['step' => 'finding_present', 'finding_id' => $findingId, 'concept' => $conceptId];
        }
    }

    $chain[] = ['step' => 'pattern_matched', 'pattern_id' => $pattern['id'] ?? ''];

    $escalateRank = sieSeverityRank($pattern['escalate_to'] ?? 'none');
    $finalRank = max($escalateRank, $individualWorstRank);
    if ($finalRank > $individualWorstRank) {
        $chain[] = [
            'step' => 'severity_escalated',
            'from' => sieSeverityFromRank($individualWorstRank),
            'to' => sieSeverityFromRank($finalRank),
        ];
    }

    return $chain;
}

/**
 * Run the full inference pass.
 *
 * @param array $findings        The Rule Engine's findings[] (unmodified, read-only).
 * @param array $combinationPatterns  From knowledge/combination-patterns.php.
 * @return array{
 *   matched_concepts: string[],
 *   claimed_finding_ids: string[],
 *   matched_patterns: array
 * }
 */
function sieRunInference(array $findings, array $combinationPatterns): array {
    $conceptToFindings = sieMapFindingsToConcepts($findings);
    $implicatedConceptIds = array_keys($conceptToFindings);

    $findingSeverity = [];
    foreach ($findings as $finding) {
        $findingSeverity[$finding['id'] ?? ''] = $finding['severity'] ?? 'low';
    }

    $matchedPatterns = [];
    $claimedFindingIds = [];

    foreach ($combinationPatterns as $pattern) {
        if (!sieCombinationPatternMatches($pattern, $implicatedConceptIds)) {
            continue;
        }

        $memberFindingIds = [];
        $individualWorstRank = 0;
        foreach ($pattern['requires'] ?? [] as $conceptId) {
            foreach ($conceptToFindings[$conceptId] ?? [] as $findingId) {
                $memberFindingIds[] = $findingId;
                $individualWorstRank = max($individualWorstRank, sieSeverityRank($findingSeverity[$findingId] ?? 'low'));
            }
        }
        $memberFindingIds = array_values(array_unique($memberFindingIds));

        $escalateRank = sieSeverityRank($pattern['escalate_to'] ?? 'none');
        $finalRank = max($escalateRank, $individualWorstRank);

        $matchedPatterns[] = [
            'id' => $pattern['id'] ?? '',
            'infer' => $pattern['infer'] ?? '',
            'group_as' => $pattern['group_as'] ?? ($pattern['id'] ?? ''),
            'severity' => sieSeverityFromRank($finalRank),
            'member_concepts' => $pattern['requires'] ?? [],
            'member_findings' => $memberFindingIds,
            'reasoning_chain' => sieBuildReasoningChain($pattern, $conceptToFindings, $individualWorstRank),
        ];

        $claimedFindingIds = array_merge($claimedFindingIds, $memberFindingIds);
    }

    return [
        'matched_concepts' => $implicatedConceptIds,
        'claimed_finding_ids' => array_values(array_unique($claimedFindingIds)),
        'matched_patterns' => $matchedPatterns,
        'concept_to_findings' => $conceptToFindings,
    ];
}
