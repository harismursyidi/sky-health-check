<?php
$noindex = true;
$is_tool_page = true;
$active_tool = 'http-status-codes';
$current_slug = 'tools';
$page_title = 'HTTP Status Code Reference — sky-health-check';
$page_desc = 'Quick reference for commonly used HTTP status codes. 1xx informational, 2xx success, 3xx redirection, 4xx client error, 5xx server error. Free lookup tool.';
$page_url = 'https://www.example.com/http-status-codes/';
$canonical = 'https://www.example.com/http-status-codes/';
$jsonld = '{"@context":"https://schema.org","@type":"WebApplication","name":"HTTP Status Code Reference","url":"https://www.example.com/http-status-codes/","description":"Quick reference for all HTTP status codes. Free, instant lookup.","applicationCategory":"UtilitiesApplication","operatingSystem":"Any","offers":{"@type":"Offer","price":"0","priceCurrency":"USD"},"provider":{"@type":"Organization","name":"sky-health-check","url":"https://www.example.com"}}';
?>
<?php include '../_includes/head.php'; ?>

<div class="breadcrumb"><a href="/">Home</a><span>›</span> <a href="/tools/">Tools</a><span>›</span> HTTP Status Codes</div>

<div class="tool-content-wrapper"><div class="tool-content">
  <a href="/" class="tool-back"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg> All Tools</a>
  <div class="tool-header"><h2><span class="th-icon tc9"><svg class="ico" aria-hidden="true" focusable="false"><use href="#i-status"/></svg></span> HTTP Status Codes</h2><p class="subtitle">Quick reference for commonly used HTTP status codes. Click any code for details.</p></div>
<div class="tool-desc">
<p><strong>HTTP status codes</strong> are three-digit responses servers send with every request. The first digit defines the category:</p>
<p><strong>1xx</strong> — Informational (request received, processing continues) · <strong>2xx</strong> — Success (200 OK, 201 Created) · <strong>3xx</strong> — Redirection (301 Permanent, 302 Temporary) · <strong>4xx</strong> — Client errors (404 Not Found, 403 Forbidden, 401 Unauthorized) · <strong>5xx</strong> — Server errors (500 Internal Error, 502 Bad Gateway)</p>
<p>Understanding these codes is essential for debugging web apps, configuring servers, diagnosing SEO crawl issues, and setting up proper redirects. This reference covers the most commonly used standard codes with clear descriptions.</p>
</div>

  <div class="input-box" style="margin-bottom:1.5rem">
    <input type="text" id="sc-input" placeholder="Search (e.g. 404, 502, redirect)" oninput="filterCodes()" />
  </div>

  <div id="sc-list">
<?php
$codes = [
  100=>'Continue — Server received headers, client should proceed.',
  101=>'Switching Protocols — Server is switching protocols per Upgrade header.',
  200=>'OK — Request succeeded. Standard success response.',
  201=>'Created — Resource successfully created (POST).',
  204=>'No Content — Success, no body returned (DELETE).',
  206=>'Partial Content — Partial resource returned (range request).',
  301=>'Moved Permanently — Resource permanently moved to new URL.',
  302=>'Found — Resource temporarily moved (temp redirect).',
  304=>'Not Modified — Cached version is still valid.',
  307=>'Temporary Redirect — Temporary redirect preserving method.',
  308=>'Permanent Redirect — Permanent redirect preserving method.',
  400=>'Bad Request — Malformed request syntax or invalid data.',
  401=>'Unauthorized — Authentication required.',
  403=>'Forbidden — Server understood request but refuses it.',
  404=>'Not Found — Resource does not exist.',
  405=>'Method Not Allowed — HTTP method not supported for this endpoint.',
  408=>'Request Timeout — Server timed out waiting for request.',
  409=>'Conflict — Request conflicts with current state.',
  410=>'Gone — Resource permanently removed.',
  413=>'Payload Too Large — Request body exceeds server limit.',
  429=>'Too Many Requests — Rate limit exceeded.',
  500=>'Internal Server Error — Generic server failure.',
  502=>'Bad Gateway — Upstream server returned invalid response.',
  503=>'Service Unavailable — Server temporarily overloaded or in maintenance.',
  504=>'Gateway Timeout — Upstream server did not respond in time.',
];

$groups = [
  '1xx Informational' => array_filter($codes, fn($k) => $k >= 100 && $k < 200, ARRAY_FILTER_USE_KEY),
  '2xx Success' => array_filter($codes, fn($k) => $k >= 200 && $k < 300, ARRAY_FILTER_USE_KEY),
  '3xx Redirection' => array_filter($codes, fn($k) => $k >= 300 && $k < 400, ARRAY_FILTER_USE_KEY),
  '4xx Client Error' => array_filter($codes, fn($k) => $k >= 400 && $k < 500, ARRAY_FILTER_USE_KEY),
  '5xx Server Error' => array_filter($codes, fn($k) => $k >= 500 && $k < 600, ARRAY_FILTER_USE_KEY),
];

foreach ($groups as $group => $items):
  $gcode = substr($group, 0, 3);
  $cls = $gcode[0] === '1' ? 'sc-info' : ($gcode[0] === '2' ? 'sc-ok' : ($gcode[0] === '3' ? 'sc-redirect' : ($gcode[0] === '4' ? 'sc-client' : 'sc-server')));
?>
    <div class="sc-group" data-group="<?php echo $group; ?>">
      <h3 class="sc-group-title <?php echo $cls; ?>"><?php echo $group; ?></h3>
<?php foreach ($items as $code => $desc): ?>
      <div class="sc-item" data-search="<?php echo $code . ' ' . $desc . ' ' . $group; ?>">
        <span class="sc-code <?php echo $cls; ?>"><?php echo $code; ?></span>
        <span class="sc-desc"><?php echo $desc; ?></span>
      </div>
<?php endforeach; ?>
    </div>
<?php endforeach; ?>
  </div>

<style>
.sc-group{margin-bottom:2rem}
.sc-group-title{font-size:1rem;font-weight:700;margin-bottom:.75rem;padding-bottom:.5rem;border-bottom:1px solid var(--border)}
.sc-info{color:#60a5fa}.sc-ok{color:#4ade80}.sc-redirect{color:#fbbf24}.sc-client{color:#f87171}.sc-server{color:#c084fc}
.sc-item{display:flex;align-items:flex-start;gap:.75rem;padding:.5rem .75rem;border-radius:6px;margin-bottom:2px;transition:.15s}
.sc-item:hover{background:var(--surface2)}
.sc-code{font-family:'JetBrains Mono',monospace;font-weight:600;font-size:.95rem;min-width:50px;text-align:center;flex-shrink:0}
.sc-desc{color:var(--text2);font-size:.88rem;line-height:1.5}
</style>

<script>
function filterCodes(){
  const q=document.getElementById('sc-input').value.toLowerCase();
  document.querySelectorAll('.sc-item').forEach(el=>{
    el.style.display=!q||el.dataset.search.toLowerCase().includes(q)?'flex':'none';
  });
  document.querySelectorAll('.sc-group').forEach(g=>{
    const vis=g.querySelectorAll('.sc-item[style*="flex"]').length;
    g.style.display=vis||!q?'':'none';
  });
}
</script>

<?php $share_tool_name = 'http-status-codes'; ?>
<?php include "../_includes/share-button.php"; ?>
</div>

<?php include "../_includes/tool-sidebar.php"; ?>
</div><!-- /tool-content-wrapper -->

<?php include "../_includes/footer.php"; ?>