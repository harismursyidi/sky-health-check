<?php
/**
 * Explanation Engine
 *
 * Fills a fixed narrative structure (What / Why / Who / Worry / Ignore /
 * Next / Difficulty) from concept fields, finding evidence, and the
 * Confidence Engine's evidence-completeness tier. This is template
 * filling, not generation — every sentence fragment is authored ahead of
 * time in a concept file or in the small phrase maps below; only factual
 * values (severity words, header names) are substituted in.
 * See docs/14-SECURITY_INTELLIGENCE_ENGINE.md §12.
 */

function sieAudienceForCategory(string $category): string {
    static $map = [
        'transport_security' => 'anyone visiting over an untrusted network, such as public wifi, or following an old http:// link',
        'browser_hardening' => 'every visitor, since it changes what a malicious script could do if one were ever injected into the page',
        'privacy' => 'visitors who click outbound links from this site',
        'email_security' => 'anyone who receives an email that appears to come from this domain',
        'crawlability' => 'search engines trying to index this site correctly',
        'performance' => 'every visitor, especially on slower connections or mobile devices',
        'attack_surface' => "the site's own operators — this concerns what an attacker could reach, not what a normal visitor sees",
        'foundation' => 'literally everyone — without this, the site cannot be reached at all',
    ];
    return $map[$category] ?? 'anyone interacting with this site';
}

function sieWorrySentence(string $severity, string $confidenceTier): string {
    $base = [
        'critical' => 'Yes — this needs attention soon.',
        'high' => 'Yes — this is worth fixing soon.',
        'medium' => "It's worth addressing, though it isn't an emergency.",
        'low' => 'Not urgently — this is a smaller improvement.',
    ][$severity] ?? "It's worth a look.";

    if ($confidenceTier === 'partial') {
        return $base . ' (Based on the checks that completed — not every related check finished, so treat this as a strong signal rather than certainty.)';
    }

    return $base;
}

function sieIgnoredConsequence(array $concept): string {
    $threats = $concept['threats_prevented'] ?? [];
    if (empty($threats)) {
        return 'The underlying risk this concept addresses remains unmitigated.';
    }
    $readable = array_map(fn($t) => str_replace('_', ' ', $t), $threats);
    return 'The site remains exposed to: ' . implode(', ', $readable) . '.';
}

function sieWhatHappenedSentence(array $finding, array $concept): string {
    $message = $finding['message'] ?? '';
    $name = $concept['name'] ?? ($finding['concept'] ?? '');
    return $message !== '' ? $message : ('An issue was found related to ' . $name . '.');
}

/**
 * Compose the full explanation for a single, unclaimed finding (a finding
 * not absorbed into any combination pattern's grouped issue).
 */
function sieExplainFinding(array $finding, array $concept, string $confidenceTier, array $context): array {
    $severity = $finding['severity'] ?? 'low';
    $category = $concept['category'] ?? 'general';

    return [
        'finding_id' => $finding['id'] ?? '',
        'concept_id' => $concept['id'] ?? ($finding['concept'] ?? ''),
        'confidence' => $confidenceTier,
        'what_happened' => sieWhatHappenedSentence($finding, $concept),
        'why_it_matters' => $concept['purpose'] ?? '',
        'who_is_affected' => sieAudienceForCategory($category),
        'should_i_worry' => sieWorrySentence($severity, $confidenceTier),
        'if_ignored' => sieIgnoredConsequence($concept),
        'what_to_do' => sieRecommendationFor($concept, $context),
        'action_steps' => sieActionStepsFor($concept, $context),
        'example_fix' => sieExampleFixFor($concept, $context),
        'difficulty' => $concept['effort'] ?? 'moderate',
        'references' => $concept['references'] ?? [],
    ];
}

/**
 * Compose the explanation for a matched combination pattern (a grouped,
 * cross-finding insight) — the narrative uses the pattern's own authored
 * `infer` sentence as the "what happened", then aggregates member-concept
 * detail underneath.
 */
function sieExplainPattern(array $matchedPattern, array $knowledgeBase, array $modules, array $context): array {
    $memberConcepts = [];
    foreach ($matchedPattern['member_concepts'] ?? [] as $conceptId) {
        $concept = $knowledgeBase[$conceptId] ?? null;
        if ($concept === null) {
            continue;
        }
        $confidenceTier = sieConfidenceTier($conceptId, $concept, $modules);
        $memberConcepts[] = [
            'concept_id' => $conceptId,
            'name' => $concept['name'] ?? $conceptId,
            'confidence' => $confidenceTier,
            'what_to_do' => sieRecommendationFor($concept, $context),
            'action_steps' => sieActionStepsFor($concept, $context),
            'example_fix' => sieExampleFixFor($concept, $context),
            'difficulty' => $concept['effort'] ?? 'moderate',
        ];
    }

    return [
        'pattern_id' => $matchedPattern['id'] ?? '',
        'group_as' => $matchedPattern['group_as'] ?? '',
        'severity' => $matchedPattern['severity'] ?? 'medium',
        'what_happened' => $matchedPattern['infer'] ?? '',
        'member_findings' => $matchedPattern['member_findings'] ?? [],
        'member_concepts' => $memberConcepts,
        'reasoning_chain' => $matchedPattern['reasoning_chain'] ?? [],
    ];
}
