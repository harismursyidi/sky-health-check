<?php
/**
 * Generic Investigation Rule Engine
 *
 * Data-driven: contains NO business logic itself. Every rule (what to check,
 * severity, messages) is declared in a type definition's `rules` array and
 * passed in here. This same runner serves every investigation type.
 *
 * Output is intentionally minimal (Phase 1):
 *   - overall_status   ('ok' | 'warn' | 'critical')
 *   - findings[]       (id, module, severity, message)
 *   - recommendations[] (id, module, message, tool_href)
 *
 * No numeric scoring, no grades.
 */

/**
 * Severity ranking used only to compute overall_status. Higher = worse.
 */
function investigationSeverityRank(string $severity): int {
    static $ranks = [
        'none' => 0,
        'low' => 1,
        'medium' => 2,
        'high' => 3,
        'critical' => 4,
    ];
    return $ranks[$severity] ?? 0;
}

/**
 * Map the worst severity encountered to an overall status.
 */
function investigationStatusFromSeverity(int $rank): string {
    if ($rank >= 3) {
        return 'critical'; // high or critical
    }
    if ($rank === 2) {
        return 'warn';     // medium
    }
    return 'ok';           // none or low
}

/**
 * Safely invoke a rule's `check` against module data.
 * Any error in a rule is swallowed so one bad rule cannot break the report.
 */
function investigationRuleMatches(array $rule, array $moduleData): bool {
    $check = $rule['check'] ?? null;
    if (!is_callable($check)) {
        return false;
    }
    try {
        return (bool) $check($moduleData);
    } catch (Throwable $e) {
        return false;
    }
}

/**
 * Resolve a rule message string or Closure(array $moduleData): string.
 */
function investigationRuleText(mixed $template, array $moduleData): string {
    if ($template instanceof Closure) {
        try {
            return (string) $template($moduleData);
        } catch (Throwable $e) {
            return '';
        }
    }
    return is_string($template) ? $template : '';
}

/**
 * Evaluate a type's ruleset against collected module results.
 *
 * @param array $ruleset  List of declarative rule definitions (from the type).
 * @param array $modules  Map of moduleId => envelope (from the engine).
 * @param array $typeDef  Full type definition (for tool_href lookup, etc.).
 * @return array{overall_status:string,findings:array,recommendations:array}
 */
function evaluateInvestigationRules(array $ruleset, array $modules, array $typeDef = []): array {
    $findings = [];
    $recommendations = [];
    $worstRank = 0;

    $toolHrefByModule = investigationToolHrefMap($typeDef);

    foreach ($ruleset as $rule) {
        $moduleId = $rule['module'] ?? '';
        $envelope = $modules[$moduleId] ?? null;

        // Only evaluate rules whose module actually ran successfully.
        if ($envelope === null || ($envelope['status'] ?? '') !== 'ok') {
            continue;
        }

        $moduleData = is_array($envelope['data'] ?? null) ? $envelope['data'] : [];
        if (!investigationRuleMatches($rule, $moduleData)) {
            continue;
        }

        $severity = $rule['severity'] ?? 'low';
        $worstRank = max($worstRank, investigationSeverityRank($severity));
        $ruleId = $rule['id'] ?? '';

        $findingText = investigationRuleText($rule['finding'] ?? '', $moduleData);
        if ($findingText !== '') {
            $finding = [
                'id' => $ruleId,
                'module' => $moduleId,
                'severity' => $severity,
                'message' => $findingText,
            ];
            if (!empty($rule['concept'])) {
                $finding['concept'] = $rule['concept'];
            }
            $findings[] = $finding;
        }

        $recommendText = investigationRuleText($rule['recommend'] ?? '', $moduleData);
        if ($recommendText !== '') {
            $recommendations[] = [
                'id' => $ruleId,
                'module' => $moduleId,
                'message' => $recommendText,
                'tool_href' => $envelope['tool_href'] ?? ($toolHrefByModule[$moduleId] ?? ''),
            ];
        }
    }

    return [
        'overall_status' => investigationStatusFromSeverity($worstRank),
        'findings' => $findings,
        'recommendations' => $recommendations,
    ];
}

/**
 * Build a moduleId => tool_href map from a type definition (fallback for
 * recommendations when an envelope lacks its own tool_href).
 */
function investigationToolHrefMap(array $typeDef): array {
    $map = [];
    foreach ($typeDef['modules'] ?? [] as $moduleDef) {
        $id = $moduleDef['id'] ?? '';
        if ($id !== '') {
            $map[$id] = $moduleDef['tool_href'] ?? '';
        }
    }
    return $map;
}
