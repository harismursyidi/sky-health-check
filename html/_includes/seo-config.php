<?php
/** Canonical site URL — apex redirects to www at nginx/Cloudflare. */
if (!defined('SKYAI_SITE_HOST')) {
    define('SKYAI_SITE_HOST', getenv('SKYAI_SITE_HOST') ?: 'www.example.com');
}
if (!defined('SKYAI_SITE_URL')) {
    define('SKYAI_SITE_URL', rtrim(getenv('SKYAI_SITE_URL') ?: 'https://www.example.com', '/'));
}

/**
 * Normalize any page URL to canonical www form (trailing slash on paths).
 */
function skyai_canonical_url(?string $url): string
{
    $url = trim((string) $url);
    if ($url === '' || $url === SKYAI_SITE_URL || $url === SKYAI_SITE_URL . '/') {
        return SKYAI_SITE_URL . '/';
    }
    $url = preg_replace('#^https://sky-health-check#', SKYAI_SITE_URL, $url) ?? $url;
    if (!str_starts_with($url, SKYAI_SITE_URL)) {
        return $url;
    }
    $path = substr($url, strlen(SKYAI_SITE_URL));
    if ($path === '' || $path === '/') {
        return SKYAI_SITE_URL . '/';
    }
    return SKYAI_SITE_URL . (str_ends_with($path, '/') ? $path : $path . '/');
}
