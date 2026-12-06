#!/usr/bin/env php
<?php
/**
 * Regenerate html/sitemap.xml from tool registry + learn articles.
 * Usage: php html/scripts/generate-sitemap.php
 */
$base = dirname(__DIR__);
require_once $base . '/_includes/tool-registry.php';
require_once $base . '/_includes/seo-config.php';

function sitemap_lastmod(string $path): string
{
    return date('Y-m-d', filemtime($path));
}

$site = SKYAI_SITE_URL;

$urls = [
  ['loc' => $site . '/', 'priority' => '1.0', 'lastmod' => sitemap_lastmod($base . '/index.php')],
  ['loc' => $site . '/tools/', 'priority' => '0.8', 'lastmod' => sitemap_lastmod($base . '/tools/index.php')],
  ['loc' => $site . '/learn/', 'priority' => '0.8', 'lastmod' => sitemap_lastmod($base . '/learn/index.php')],
];

foreach ($tool_categories as $cat) {
  foreach ($cat['tools'] as $t) {
    if (!empty($t['noindex'])) {
      continue;
    }
    $priority = !empty($t['flagship']) ? '0.95' : '0.9';
    $toolPath = $base . rtrim($t['href'], '/') . '/index.php';
    $urls[] = [
      'loc' => $site . $t['href'],
      'priority' => $priority,
      'lastmod' => is_readable($toolPath) ? sitemap_lastmod($toolPath) : date('Y-m-d'),
    ];
  }
}

$learnDir = $base . '/learn';
foreach (glob($learnDir . '/*/index.php') as $file) {
  $src = file_get_contents($file);
  // Skip learn articles marked noindex (commodity / off-topic recovery)
  if (preg_match('/\$noindex\s*=\s*true/', $src)) {
    continue;
  }
  $slug = basename(dirname($file));
  $urls[] = [
    'loc' => $site . '/learn/' . $slug . '/',
    'priority' => '0.7',
    'lastmod' => sitemap_lastmod($file),
  ];
}

foreach (['about', 'privacy-policy', 'terms', 'verify'] as $page) {
  $pagePath = $base . '/' . $page . '/index.php';
  $urls[] = [
    'loc' => $site . '/' . $page . '/',
    'priority' => $page === 'about' ? '0.6' : '0.4',
    'lastmod' => is_readable($pagePath) ? sitemap_lastmod($pagePath) : date('Y-m-d'),
  ];
}

$xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
$xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($urls as $u) {
  $xml .= '  <url><loc>' . htmlspecialchars($u['loc'], ENT_XML1) . '</loc><lastmod>' . $u['lastmod'] . '</lastmod><priority>' . $u['priority'] . '</priority></url>' . "\n";
}
$xml .= '</urlset>' . "\n";

file_put_contents($base . '/sitemap.xml', $xml);
fwrite(STDERR, 'Wrote ' . count($urls) . " URLs to html/sitemap.xml\n");
