<?php
/**
 * Context Engine
 *
 * Derives environment signals (CDN, web server, CMS) purely from data the
 * investigation already collected — no new network requests, no new
 * scanner modules. Detection is best-effort; "unknown" is a normal,
 * expected outcome that simply causes the Recommendation Engine to fall
 * back to its `default` text. See docs/14-SECURITY_INTELLIGENCE_ENGINE.md §10.
 */

/**
 * Case-insensitive lookup into a raw headers map (keys preserve original
 * response casing, e.g. "Server", "CF-RAY").
 */
function sieHeaderLookup(array $rawHeaders, string $name): ?string {
    foreach ($rawHeaders as $key => $value) {
        if (strcasecmp((string) $key, $name) === 0) {
            return (string) $value;
        }
    }
    return null;
}

function sieDetectCdn(array $rawHeaders, array $nameservers): string {
    $server = sieHeaderLookup($rawHeaders, 'Server') ?? '';
    $cfRay = sieHeaderLookup($rawHeaders, 'CF-RAY');
    $cfCacheStatus = sieHeaderLookup($rawHeaders, 'CF-Cache-Status');

    if ($cfRay !== null || $cfCacheStatus !== null || stripos($server, 'cloudflare') !== false) {
        return 'cloudflare';
    }
    foreach ($nameservers as $ns) {
        if (stripos((string) $ns, 'cloudflare') !== false) {
            return 'cloudflare';
        }
    }
    if (sieHeaderLookup($rawHeaders, 'X-Fastly-Request-ID') !== null || stripos($server, 'fastly') !== false) {
        return 'fastly';
    }
    if (stripos($server, 'cloudfront') !== false || sieHeaderLookup($rawHeaders, 'X-Amz-Cf-Id') !== null) {
        return 'cloudfront';
    }
    return 'unknown';
}

function sieDetectServer(array $rawHeaders): string {
    $server = strtolower(sieHeaderLookup($rawHeaders, 'Server') ?? '');
    if ($server === '') {
        return 'unknown';
    }
    if (str_contains($server, 'nginx')) {
        return 'nginx';
    }
    if (str_contains($server, 'apache')) {
        return 'apache';
    }
    if (str_contains($server, 'litespeed')) {
        return 'litespeed';
    }
    if (str_contains($server, 'iis') || str_contains($server, 'microsoft')) {
        return 'iis';
    }
    return 'unknown';
}

function sieDetectCms(array $rawHeaders, array $robotsData): string {
    $poweredBy = strtolower(sieHeaderLookup($rawHeaders, 'X-Powered-By') ?? '');
    if (str_contains($poweredBy, 'wordpress')) {
        return 'wordpress';
    }

    $robotsRaw = strtolower((string) ($robotsData['raw'] ?? ''));
    if (str_contains($robotsRaw, '/wp-admin') || str_contains($robotsRaw, '/wp-content')) {
        return 'wordpress';
    }

    return 'unknown';
}

/**
 * Detect environment context from already-collected module envelopes.
 *
 * @param array $modules  The investigation's moduleId => envelope map.
 * @return array{cdn: string, server: string, cms: string}
 */
function sieDetectContext(array $modules): array {
    $headersData = $modules['security_headers']['data'] ?? [];
    $rawHeaders = is_array($headersData['raw_headers'] ?? null) ? $headersData['raw_headers'] : [];

    $dnsData = $modules['dns']['data'] ?? [];
    $nameservers = $dnsData['records']['NS'] ?? [];
    if (!is_array($nameservers)) {
        $nameservers = [];
    }

    $robotsData = $modules['robots']['data'] ?? [];

    return [
        'cdn' => sieDetectCdn($rawHeaders, $nameservers),
        'server' => sieDetectServer($rawHeaders),
        'cms' => sieDetectCms($rawHeaders, is_array($robotsData) ? $robotsData : []),
    ];
}
