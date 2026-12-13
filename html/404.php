<?php
http_response_code(404);

$current_slug = '';
$page_title = 'Page Not Found — sky-health-check';
$page_desc = 'The page you requested does not exist on sky-health-check.';
$page_url = 'https://www.example.com/404';
$canonical = 'https://www.example.com/404';
$noindex = true;
?>
<?php include __DIR__ . '/_includes/head.php'; ?>

<div class="tool-content" style="max-width:680px;margin:0 auto">
  <a href="/" class="tool-back"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg> Home</a>

  <div class="tool-header">
    <h2 class="section-title">404 — Page not found</h2>
    <p class="tool-desc" style="margin-bottom:0">That URL does not match any page on this site. Double-check the address, or head back to the homepage.</p>
  </div>

  <div class="hero-actions" style="margin-top:1.5rem">
    <a href="/" class="btn-primary">Go to homepage</a>
    <a href="/website-investigation/" class="btn-secondary">Check a website</a>
  </div>
</div>

<?php include __DIR__ . '/_includes/footer.php'; ?>
