<?php
require_once __DIR__ . '/site-config.php';
require_once __DIR__ . '/seo-config.php';
$page_title = $page_title ?? 'Free Network & Security Tools — sky-health-check';
$page_desc = $page_desc ?? 'Free online network & security tools. SSL checker, DNS lookup, WHOIS, HTTP headers, IP geolocation, speed test, website reachability, reverse IP. No signup, no tracking.';
$page_url = skyai_canonical_url($page_url ?? SKYAI_SITE_URL . '/');
$canonical = skyai_canonical_url($canonical ?? $page_url);
$current_slug = $current_slug ?? '';
if (!headers_sent() && empty($noindex)) {
    header('Link: <' . $canonical . '>; rel="canonical"', false);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <?php if (!empty($noindex)): ?>
  <meta name="robots" content="noindex, nofollow" />
  <?php endif; ?>
  <script>
  (function(){
    var saved=localStorage.getItem('theme');
    var isLight=saved==='light'||(!saved&&window.matchMedia('(prefers-color-scheme:light)').matches);
    if(isLight)document.documentElement.classList.add('light');
  })();
  </script>
  <title><?php echo htmlspecialchars($page_title); ?></title>
  <meta name="description" content="<?php echo htmlspecialchars($page_desc); ?>" />
  <link rel="canonical" href="<?php echo htmlspecialchars($canonical); ?>" />
  <link rel="icon" href="/favicon.ico" sizes="48x48" type="image/x-icon" />
  <link rel="icon" type="image/png" href="/apple-touch-icon.png" sizes="192x192" />
  <link rel="icon" type="image/svg+xml" href="/favicon.svg" />
  <link rel="apple-touch-icon" href="/apple-touch-icon.png" />
  <link rel="manifest" href="/manifest.json" />
  <meta name="theme-color" content="#0a0a0c" id="theme-color-meta" />
  <!-- Open Graph -->
  <meta property="og:title" content="<?php echo htmlspecialchars($page_title); ?>" />
  <meta property="og:description" content="<?php echo htmlspecialchars($page_desc); ?>" />
  <meta property="og:url" content="<?php echo htmlspecialchars($page_url); ?>" />
  <meta property="og:type" content="website" />
  <meta property="og:site_name" content="sky-health-check" />
  <meta property="og:image" content="https://www.example.com/assets/og-image.png" />
  <meta property="og:image:width" content="1200" />
  <meta property="og:image:height" content="630" />
  <meta name="twitter:card" content="summary_large_image" />
  <meta name="twitter:title" content="<?php echo htmlspecialchars($page_title); ?>" />
  <meta name="twitter:description" content="<?php echo htmlspecialchars($page_desc); ?>" />
  <meta name="twitter:image" content="https://www.example.com/assets/og-image.png" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="/assets/style.css?v=<?php echo (int) (@filemtime(__DIR__ . '/../assets/style.css') ?: 1); ?>" />
  <?php if (isset($jsonld)): ?>
  <script type="application/ld+json"><?php echo $jsonld; ?></script>
  <?php endif; ?>
  <?php if (!empty($current_slug) && $current_slug !== ''): ?>
  <?php
  $crumb_slug = (!empty($active_tool)) ? $active_tool : $current_slug;
  $breadcrumb_name = str_replace('-', ' ', $crumb_slug);
  $breadcrumb_name = ucwords($breadcrumb_name);
  $breadcrumb_items = array(
    array('@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => 'https://www.example.com'),
  );
  if ($crumb_slug === 'tools') {
    $breadcrumb_items[] = array('@type' => 'ListItem', 'position' => 2, 'name' => 'Tools', 'item' => 'https://www.example.com/tools/');
  } elseif ($crumb_slug === 'learn') {
    $breadcrumb_items[] = array('@type' => 'ListItem', 'position' => 2, 'name' => 'Learn', 'item' => 'https://www.example.com/learn/');
  } elseif (strpos($crumb_slug, 'privacy') !== false || strpos($crumb_slug, 'terms') !== false || $crumb_slug === 'about' || $crumb_slug === 'api') {
    $breadcrumb_items[] = array('@type' => 'ListItem', 'position' => 2, 'name' => $breadcrumb_name, 'item' => $page_url);
  } else {
    $breadcrumb_items[] = array('@type' => 'ListItem', 'position' => 2, 'name' => 'Tools', 'item' => 'https://www.example.com/tools/');
    $breadcrumb_items[] = array('@type' => 'ListItem', 'position' => 3, 'name' => $breadcrumb_name, 'item' => $page_url);
  }
  $breadcrumb_jsonld = json_encode(array('@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => $breadcrumb_items), JSON_UNESCAPED_SLASHES);
  ?>
  <script type="application/ld+json"><?php echo $breadcrumb_jsonld; ?></script>
  <?php endif; ?>
</head>
<body>
<div class="amb"></div><div class="amb2"></div>

<?php
/**
 * Global icon sprite. Hidden, referenced via <svg class="ico"><use href="#i-key"/></svg>.
 * All icons are 24x24, stroke=currentColor, matching the existing house style.
 * tool_icon($key) renders an icon reference; $cls adds size/color classes.
 */
if (!function_exists('tool_icon')) {
  function tool_icon($key, $cls = 'ico') {
    return '<svg class="' . htmlspecialchars($cls) . '" aria-hidden="true" focusable="false"><use href="#i-' . htmlspecialchars($key) . '"/></svg>';
  }
}
?>
<svg xmlns="http://www.w3.org/2000/svg" style="display:none" aria-hidden="true">
  <symbol id="i-logo" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M12 2 4 5v6c0 5 3.4 8.6 8 11 4.6-2.4 8-6 8-11V5l-8-3z"/><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="m9 12 2 2 4-4"/></symbol>
  <symbol id="i-ssl" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M12 2 4 5v6c0 5 3.4 8.6 8 11 4.6-2.4 8-6 8-11V5l-8-3z"/><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="m9 12 2 2 4-4"/></symbol>
  <symbol id="i-dns" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10" fill="none" stroke="currentColor" stroke-width="2"/><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" d="M2 12h20M12 2c2.5 2.7 4 6.5 4 10s-1.5 7.3-4 10c-2.5-2.7-4-6.5-4-10s1.5-7.3 4-10z"/></symbol>
  <symbol id="i-headers" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/></symbol>
  <symbol id="i-whois" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M19 2H8a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h11a1 1 0 0 0 1-1V3a1 1 0 0 0-1-1z"/><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M5 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h12"/><circle cx="13.5" cy="11.5" r="2.5" fill="none" stroke="currentColor" stroke-width="2"/></symbol>
  <symbol id="i-geo" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0z"/><circle cx="12" cy="10" r="3" fill="none" stroke="currentColor" stroke-width="2"/></symbol>
  <symbol id="i-ports" viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2" fill="none" stroke="currentColor" stroke-width="2"/><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" d="M7 11V7a5 5 0 0 1 10 0v4"/></symbol>
  <symbol id="i-reverse" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M17 2l4 4-4 4"/><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M3 11V9a4 4 0 0 1 4-4h14"/><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M7 22l-4-4 4-4"/><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M21 13v2a4 4 0 0 1-4 4H3"/></symbol>
  <symbol id="i-subdomains" viewBox="0 0 24 24"><circle cx="6" cy="6" r="3" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="6" cy="18" r="3" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="18" cy="12" r="3" fill="none" stroke="currentColor" stroke-width="2"/><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M9 6h4a2 2 0 0 1 2 2v1M9 18h4a2 2 0 0 0 2-2v-1"/></symbol>
  <symbol id="i-speed" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M12 22a10 10 0 1 0-10-10"/><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="m12 12 5-3"/></symbol>
  <symbol id="i-screenshot" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4" fill="none" stroke="currentColor" stroke-width="2"/></symbol>
  <symbol id="i-password" viewBox="0 0 24 24"><circle cx="7.5" cy="15.5" r="4.5" fill="none" stroke="currentColor" stroke-width="2"/><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="m10.5 12.5 9-9M16 7l3 3"/></symbol>
  <symbol id="i-status" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M4 9h16M4 15h16M10 3 8 21M16 3l-2 18"/></symbol>
  <symbol id="i-copy" viewBox="0 0 24 24"><rect x="9" y="9" width="13" height="13" rx="2" fill="none" stroke="currentColor" stroke-width="2"/><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></symbol>
  <symbol id="i-check" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="m20 6-11 11-5-5"/></symbol>
  <symbol id="i-search" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8" fill="none" stroke="currentColor" stroke-width="2"/><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" d="m21 21-4.3-4.3"/></symbol>
  <symbol id="i-arrow-right" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M12 5l7 7-7 7"/></symbol>
  <symbol id="i-arrow-left" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M19 12H5M12 19l-7-7 7-7"/></symbol>
  <symbol id="i-chevron-down" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/></symbol>
  <symbol id="i-grid" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1" fill="none" stroke="currentColor" stroke-width="2"/><rect x="14" y="3" width="7" height="7" rx="1" fill="none" stroke="currentColor" stroke-width="2"/><rect x="14" y="14" width="7" height="7" rx="1" fill="none" stroke="currentColor" stroke-width="2"/><rect x="3" y="14" width="7" height="7" rx="1" fill="none" stroke="currentColor" stroke-width="2"/></symbol>
  <symbol id="i-share" viewBox="0 0 24 24"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="m8.59 13.51 6.83 3.98M15.41 6.51 8.59 10.49"/></symbol>
  <symbol id="i-lock-closed" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10" fill="none" stroke="currentColor" stroke-width="2"/><rect x="9" y="11" width="6" height="5" rx="1" fill="none" stroke="currentColor" stroke-width="2"/><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" d="M10 11V9a2 2 0 0 1 4 0v2"/></symbol>
</svg>

<nav class="nav"><div class="nav-inner">
  <a href="/" class="nav-logo"><svg class="ico ico-logo" aria-hidden="true" focusable="false"><use href="#i-logo"/></svg> sky-health-check</a>
  <div class="nav-right">
    <div class="nav-links">
    <?php
    $nav_items = [
      ['slug' => 'website-investigation', 'label' => 'Check a domain', 'href' => '/website-investigation/'],
      ['slug' => 'tools', 'label' => 'Tools', 'href' => '/tools/'],
      ['slug' => 'learn', 'label' => 'Learn', 'href' => '/learn/'],
      ['slug' => 'about', 'label' => 'About', 'href' => '/about/'],
    ];
    foreach ($nav_items as $ni):
      $is_active = ($ni['slug'] === $current_slug);
    ?>
      <a href="<?php echo $ni['href']; ?>"<?php if ($is_active) echo ' class="active"'; ?>><?php echo $ni['label']; ?></a>
    <?php endforeach; ?>
    </div>
    <button class="theme-toggle" id="themeToggle" onclick="toggleTheme()" title="Toggle theme" aria-label="Toggle theme">
      <svg class="icon-sun" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/></svg>
      <svg class="icon-moon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
    </button>
    <button class="hamburger" id="hamburger" onclick="toggleMobileMenu()" aria-label="Menu">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
    </button>
  </div>
</div>

<!-- Mobile menu -->
<div class="mobile-menu" id="mobileMenu">
  <div class="mobile-menu-inner">
    <?php foreach ($nav_items as $ni): ?>
    <a href="<?php echo $ni['href']; ?>"<?php if ($ni['slug']===$current_slug) echo ' class="active"'; ?> onclick="closeMobileMenu()"><?php echo $ni['label']; ?></a>
    <?php endforeach; ?>
  </div>
</div>
</nav>
