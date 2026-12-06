<?php
/**
 * Upsell to Website Health Check from standalone domain tools.
 * Optional: set $health_check_input_id to the page's domain/URL input element id for ?domain= pre-fill.
 */
$health_check_input_id = $health_check_input_id ?? '';
$hc_input_id = htmlspecialchars($health_check_input_id, ENT_QUOTES, 'UTF-8');
?>
<div class="health-check-cta" id="healthCheckCta" style="margin:1.5rem 0;padding:1.2rem 1.4rem;background:var(--surface2);border:1px solid var(--border);border-radius:10px;border-left:4px solid var(--green);">
  <div style="font-size:0.8rem;text-transform:uppercase;letter-spacing:0.05em;color:var(--text2);margin-bottom:0.4rem;">Want the full picture?</div>
  <a href="/website-investigation/" id="healthCheckCtaLink" style="color:var(--cyan2);font-weight:600;font-size:1rem;text-decoration:none;display:block;">Run a free Website Health Check →</a>
</div>
<?php if ($health_check_input_id !== ''): ?>
<script>
(function(){
  var inputId = <?= json_encode($health_check_input_id) ?>;
  var link = document.getElementById('healthCheckCtaLink');
  if (!link) return;

  function cleanDomain(v) {
    var d = (v || '').trim().replace(/^https?:\/\//i, '').replace(/\/.*$/, '');
    if (d.indexOf('@') !== -1) d = d.split('@').pop();
    if (d.indexOf('/') !== -1) d = d.split('/')[0];
    return d.replace(/^www\./, '');
  }

  function updateHref() {
    var el = document.getElementById(inputId);
    var d = el ? cleanDomain(el.value) : '';
    link.href = d ? '/website-investigation/?domain=' + encodeURIComponent(d) : '/website-investigation/';
  }

  updateHref();
  var el = document.getElementById(inputId);
  if (el) {
    el.addEventListener('input', updateHref);
    el.addEventListener('change', updateHref);
  }
  document.addEventListener('click', function(e) {
    var btn = e.target.closest('button');
    if (btn && btn.id && btn.id.indexOf('-btn') !== -1) {
      setTimeout(updateHref, 100);
    }
  });
})();
</script>
<?php endif; ?>
