<?php
/**
 * Generic Investigation Engine
 *
 * Type-agnostic orchestrator for sky-health-check investigations.
 * Handlers (sslCheck, dnsLookup, etc.) live in index.php and are called directly.
 * Type definitions live in lib/types/<type>.php.
 * Rule evaluation lives in investigation-rules.php (loaded when present).
 */

if (is_file(__DIR__ . '/investigation-rules.php')) {
    require_once __DIR__ . '/investigation-rules.php';
}

// Security Intelligence Engine (Version 2) — additive, optional. Runs after
// the Rule Engine; never replaces findings[] as the source of truth.
// See docs/14-SECURITY_INTELLIGENCE_ENGINE.md.
if (is_file(__DIR__ . '/sie/sie.php')) {
    require_once __DIR__ . '/sie/sie.php';
}

/**
 * Load an investigation type definition from lib/types/<type>.php.
 */
function loadInvestigationType(string $type): ?array {
    $type = preg_replace('/[^a-z0-9_\-]/', '', strtolower($type));
    if ($type === '') {
        return null;
    }

    $path = __DIR__ . '/types/' . $type . '.php';
    if (!is_file($path)) {
        return null;
    }

    $def = require $path;
    return is_array($def) ? $def : null;
}

/**
 * Parse and validate an investigation target (domain or URL).
 * Returns context array or ['error' => '...'] on failure.
 */
function normalizeInvestigationTarget(string $domainRaw = '', string $urlRaw = ''): array {
    $raw = trim($domainRaw !== '' ? $domainRaw : $urlRaw);
    if ($raw === '') {
        return ['error' => 'Enter a domain or URL.'];
    }

    $host = '';

    if (preg_match('#^https?://#i', $raw)) {
        $parsed = parse_url($raw);
        $host = $parsed['host'] ?? '';
    } elseif ($urlRaw !== '' && filter_var($urlRaw, FILTER_VALIDATE_URL)) {
        $host = parse_url($urlRaw, PHP_URL_HOST) ?: '';
    } else {
        $candidate = 'https://' . ltrim($raw, '/');
        if (filter_var($candidate, FILTER_VALIDATE_URL)) {
            $host = parse_url($candidate, PHP_URL_HOST) ?: '';
        } else {
            $host = preg_replace('/[^a-zA-Z0-9.\-]/', '', $raw);
        }
    }

    $host = strtolower(rtrim($host, '.'));

    if ($host === '' || $host === 'localhost') {
        return ['error' => 'Invalid domain.'];
    }

    if (!filter_var($host, FILTER_VALIDATE_IP)
        && !preg_match('/^[a-z0-9]([a-z0-9\-]*[a-z0-9])?(\.[a-z0-9]([a-z0-9\-]*[a-z0-9])?)+$/i', $host)) {
        return ['error' => 'Invalid domain format.'];
    }

    if (!function_exists('resolveAndBlockPrivate')) {
        return ['error' => 'Investigation engine not initialized.'];
    }

    $resolved = resolveAndBlockPrivate($host);
    if ($resolved === null) {
        return ['error' => 'Could not resolve domain or private/internal IPs are not allowed.'];
    }

    return [
        'domain' => $host,
        'url_https' => 'https://' . $host,
        'url_http' => 'http://' . $host,
        'primary_ip' => null,
    ];
}

function generateInvestigationId(): string {
    return 'inv_' . bin2hex(random_bytes(8));
}

/**
 * First public IPv4 from DNS A records.
 */
function extractPrimaryIpFromDnsData(array $data): ?string {
    $records = $data['records'] ?? [];
    $aRecords = $records['A'] ?? [];
    if (!is_array($aRecords)) {
        return null;
    }

    foreach ($aRecords as $ip) {
        if (!is_string($ip) || $ip === '') {
            continue;
        }
        if (function_exists('isPrivateIp') && isPrivateIp($ip)) {
            continue;
        }
        return $ip;
    }

    return null;
}

/**
 * Enrich DNS module data for downstream phase-2 modules (wrapper only).
 */
function enrichDnsModuleData(array $data): array {
    $records = $data['records'] ?? [];
    $data['primary_ip'] = extractPrimaryIpFromDnsData($data);
    $data['has_aaaa'] = !empty($records['AAAA']);
    $data['has_mx'] = !empty($records['MX']);
    return $data;
}

function moduleMatchesProfile(array $moduleDef, string $profile): bool {
    $moduleProfile = $moduleDef['profile'] ?? 'standard';
    if ($moduleProfile === 'full') {
        return $profile === 'full';
    }
    return true;
}

/**
 * Resolve module args from context keys or pass through literals (e.g. 'A').
 */
function resolveModuleArgs(array $moduleDef, array $ctx): array {
    $args = [];
    foreach ($moduleDef['args'] ?? [] as $arg) {
        if (array_key_exists($arg, $ctx)) {
            $args[] = $ctx[$arg];
        } else {
            $args[] = $arg;
        }
    }
    return $args;
}

function runModuleEnvelope(
    array $moduleDef,
    array $data,
    float $startedAtMicro,
    ?string $error,
    string $status
): array {
    $finished = microtime(true);
    return [
        'module' => $moduleDef['id'] ?? '',
        'tool_slug' => $moduleDef['tool_slug'] ?? '',
        'tool_href' => $moduleDef['tool_href'] ?? '',
        'status' => $status,
        'duration_ms' => (int) round(($finished - $startedAtMicro) * 1000),
        'started_at' => gmdate('c', (int) $startedAtMicro),
        'finished_at' => gmdate('c', (int) $finished),
        'data' => $data,
        'error' => $error,
    ];
}

function runSkippedModule(array $moduleDef, string $reason): array {
    $started = microtime(true);
    return runModuleEnvelope($moduleDef, [], $started, $reason, 'skipped');
}

/**
 * Execute a single module by calling an existing handler from index.php.
 */
function runModule(array $moduleDef, array $ctx): array {
    $started = microtime(true);

    foreach ($moduleDef['args'] ?? [] as $argKey) {
        if ($argKey === 'primary_ip' && empty($ctx['primary_ip'])) {
            return runSkippedModule($moduleDef, 'no_public_a_record');
        }
    }

    try {
        $callable = $moduleDef['callable'] ?? null;
        if (!$callable || !function_exists($callable)) {
            return runModuleEnvelope(
                $moduleDef,
                ['error' => 'Handler not available.'],
                $started,
                'Handler not available.',
                'error'
            );
        }

        $data = $callable(...resolveModuleArgs($moduleDef, $ctx));

        if (!is_array($data)) {
            $data = ['result' => $data];
        }

        if (isset($data['error'])) {
            return runModuleEnvelope($moduleDef, $data, $started, (string) $data['error'], 'error');
        }

        return runModuleEnvelope($moduleDef, $data, $started, null, 'ok');
    } catch (Throwable $e) {
        return runModuleEnvelope(
            $moduleDef,
            ['error' => $e->getMessage()],
            $started,
            $e->getMessage(),
            'error'
        );
    }
}

/**
 * Filter modules by profile and optional ID override list.
 */
function selectInvestigationModules(array $typeDef, string $profile, ?array $moduleIdsOverride): array {
    $modules = $typeDef['modules'] ?? [];
    $selected = [];

    foreach ($modules as $moduleDef) {
        if (!moduleMatchesProfile($moduleDef, $profile)) {
            continue;
        }
        if ($moduleIdsOverride !== null && !in_array($moduleDef['id'] ?? '', $moduleIdsOverride, true)) {
            continue;
        }
        $selected[] = $moduleDef;
    }

    return $selected;
}

/**
 * Group module definitions by phase number, preserving order within each phase.
 */
function groupModulesByPhase(array $modules): array {
    $grouped = [];
    foreach ($modules as $moduleDef) {
        $phase = (int) ($moduleDef['phase'] ?? 1);
        $grouped[$phase][] = $moduleDef;
    }
    ksort($grouped);
    return $grouped;
}

/**
 * Run a full investigation for a given type definition.
 */
function runInvestigation(
    array $typeDef,
    array $ctx,
    string $profile = 'standard',
    ?array $moduleIdsOverride = null,
    bool $includeIntelligence = false
): array {
    $investigationId = generateInvestigationId();
    $startedAt = microtime(true);
    $startedAtIso = gmdate('c', (int) $startedAt);

    $selectedModules = selectInvestigationModules($typeDef, $profile, $moduleIdsOverride);
    $requestedIds = array_map(fn($m) => $m['id'] ?? '', $selectedModules);

    $results = [];
    $grouped = groupModulesByPhase($selectedModules);

    foreach ($grouped as $phaseModules) {
        foreach ($phaseModules as $moduleDef) {
            $moduleId = $moduleDef['id'] ?? '';
            $envelope = runModule($moduleDef, $ctx);

            if ($moduleId === 'dns' && ($envelope['status'] ?? '') === 'ok') {
                $envelope['data'] = enrichDnsModuleData($envelope['data'] ?? []);
                $ctx['primary_ip'] = $envelope['data']['primary_ip'] ?? null;
            }

            $results[$moduleId] = $envelope;
        }
    }

    $finishedAt = microtime(true);
    $finishedAtIso = gmdate('c', (int) $finishedAt);

    $meta = [
        'investigation_id' => $investigationId,
        'started_at' => $startedAtIso,
        'finished_at' => $finishedAtIso,
        'duration_ms' => (int) round(($finishedAt - $startedAt) * 1000),
        'modules_requested' => $requestedIds,
        'modules_completed' => count(array_filter($results, fn($m) => ($m['status'] ?? '') === 'ok')),
        'modules_failed' => count(array_filter($results, fn($m) => ($m['status'] ?? '') === 'error')),
        'modules_skipped' => count(array_filter($results, fn($m) => ($m['status'] ?? '') === 'skipped')),
    ];

    $ruleResults = function_exists('evaluateInvestigationRules')
        ? evaluateInvestigationRules($typeDef['rules'] ?? [], $results, $typeDef)
        : ['overall_status' => 'ok', 'findings' => [], 'recommendations' => []];

    $intelligence = null;
    if ($includeIntelligence && function_exists('runSecurityIntelligence')) {
        try {
            $intelligence = runSecurityIntelligence($ruleResults, $results);
        } catch (Throwable $e) {
            // The SIE must never break the underlying investigation report.
            $intelligence = null;
        }
    }

    return buildInvestigationReport($typeDef, $ctx, $profile, $results, $ruleResults, $meta, $intelligence);
}

/**
 * Assemble the top-level investigation report JSON.
 */
function buildInvestigationReport(
    array $typeDef,
    array $ctx,
    string $profile,
    array $modules,
    array $ruleResults,
    array $meta,
    ?array $intelligence = null
): array {
    $report = [
        'investigation_id' => $meta['investigation_id'] ?? generateInvestigationId(),
        'type' => $typeDef['type'] ?? 'unknown',
        'input' => [
            'domain' => $ctx['domain'] ?? '',
            'url_https' => $ctx['url_https'] ?? '',
            'profile' => $profile,
        ],
        'meta' => [
            'started_at' => $meta['started_at'] ?? null,
            'finished_at' => $meta['finished_at'] ?? null,
            'duration_ms' => $meta['duration_ms'] ?? 0,
            'modules_requested' => $meta['modules_requested'] ?? [],
            'modules_completed' => $meta['modules_completed'] ?? 0,
            'modules_failed' => $meta['modules_failed'] ?? 0,
            'modules_skipped' => $meta['modules_skipped'] ?? 0,
        ],
        'overall_status' => $ruleResults['overall_status'] ?? 'ok',
        'findings' => $ruleResults['findings'] ?? [],
        'recommendations' => $ruleResults['recommendations'] ?? [],
        'modules' => $modules,
    ];

    // Additive only — Version 1 API contract (overall_status, findings,
    // recommendations, modules, meta) is unchanged whether or not this key
    // is present. See docs/14-SECURITY_INTELLIGENCE_ENGINE.md §17.
    if ($intelligence !== null) {
        $report['intelligence'] = $intelligence;
    }

    return $report;
}
