<?php
/**
 * Recommendation Engine
 *
 * Given a concept and the Context Engine's detected environment, selects
 * the most relevant authored recommendation string. This is a keyed
 * lookup, never a generation — every possible string already exists inside
 * the concept's `recommendations` map.
 * See docs/14-SECURITY_INTELLIGENCE_ENGINE.md §11.
 */

/**
 * Priority order for context specificity: a CMS-specific match (e.g.
 * WordPress) wins over a CDN-specific match, which wins over a web-server
 * match, which falls back to `default`. This mirrors the brief's examples
 * (Cloudflare detected -> Cloudflare guidance; Apache -> Apache guidance).
 */
function sieRecommendationFor(array $concept, array $context): string {
    $recommendations = $concept['recommendations'] ?? [];
    $defaultText = $recommendations['default'] ?? '';

    $candidates = [
        $context['cms'] ?? 'unknown',
        $context['cdn'] ?? 'unknown',
        $context['server'] ?? 'unknown',
    ];

    foreach ($candidates as $contextKey) {
        if ($contextKey !== 'unknown' && isset($recommendations[$contextKey])) {
            return $recommendations[$contextKey];
        }
    }

    return $defaultText;
}

/**
 * Select context-aware step-by-step actions when a concept provides `action_steps`.
 *
 * @return list<string>
 */
function sieActionStepsFor(array $concept, array $context): array {
    $stepsMap = $concept['action_steps'] ?? [];
    if (empty($stepsMap)) {
        return [];
    }
    if (array_is_list($stepsMap)) {
        return $stepsMap;
    }
    $candidates = [
        $context['cms'] ?? 'unknown',
        $context['cdn'] ?? 'unknown',
        $context['server'] ?? 'unknown',
    ];
    foreach ($candidates as $contextKey) {
        if ($contextKey !== 'unknown' && !empty($stepsMap[$contextKey]) && is_array($stepsMap[$contextKey])) {
            return array_values($stepsMap[$contextKey]);
        }
    }
    return is_array($stepsMap['default'] ?? null) ? array_values($stepsMap['default']) : [];
}

/**
 * Select context-aware copyable config/DNS snippet when a concept provides `example_fix`.
 */
function sieExampleFixFor(array $concept, array $context): ?string {
    $fixMap = $concept['example_fix'] ?? null;
    if ($fixMap === null) {
        return null;
    }
    if (is_string($fixMap)) {
        return $fixMap !== '' ? $fixMap : null;
    }
    if (!is_array($fixMap)) {
        return null;
    }
    $candidates = [
        $context['cms'] ?? 'unknown',
        $context['cdn'] ?? 'unknown',
        $context['server'] ?? 'unknown',
    ];
    foreach ($candidates as $contextKey) {
        if ($contextKey !== 'unknown' && !empty($fixMap[$contextKey]) && is_string($fixMap[$contextKey])) {
            return $fixMap[$contextKey];
        }
    }
    $def = $fixMap['default'] ?? null;
    return (is_string($def) && $def !== '') ? $def : null;
}
