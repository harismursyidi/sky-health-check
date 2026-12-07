<?php
$is_tool_page = true;
$active_tool = 'surface-map';
$current_slug = 'tools';
$page_title = 'Public Name Map — sky-health-check';
$page_desc = 'List the public names under a domain and the addresses they use. Not a health report.';
$page_url = 'https://www.example.com/surface-map/';
$canonical = 'https://www.example.com/surface-map/';
$jsonld = '{"@context":"https://schema.org","@type":"WebApplication","name":"Public Name Map","url":"https://www.example.com/surface-map/","description":"List the public names under a domain and the addresses they use.","applicationCategory":"UtilitiesApplication","operatingSystem":"Any","offers":{"@type":"Offer","price":"0","priceCurrency":"USD"},"provider":{"@type":"Organization","name":"sky-health-check","url":"https://www.example.com"}}';
$faq_data = [
  ['q' => 'How is this different from the health check?', 'a' => 'The health check judges a website and writes a report. This page only lists public names and the addresses they use.'],
  ['q' => 'Where do the names come from?', 'a' => 'From the live certificate and public certificate logs, plus the domain itself. A name can appear in a certificate and still have no address.'],
  ['q' => 'Do you store the list?', 'a' => 'The list is kept for about two hours so this page can finish loading it, then it is deleted.'],
];
?>
<?php include '../_includes/head.php'; ?>
<?php include '../_includes/faq-schema.php'; ?>

<div class="breadcrumb"><a href="/">Home</a><span>›</span> <a href="/tools/">Tools</a><span>›</span> Public name map</div>

<div class="tool-content-wrapper"><div class="tool-content">
  <a href="/tools/" class="tool-back"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg> All Tools</a>
  <div class="tool-header"><h2><span class="th-icon tc5"><svg class="ico" aria-hidden="true" focusable="false"><use href="#i-subdomains"/></svg></span> Public name map</h2><p class="subtitle">A list of names and the addresses they use.</p></div>
  <div class="tool-desc">
    <p>Enter a domain and get a list. Each row is a public name and the address it points to. Mail servers are listed underneath.</p>
    <p>This is not a health check. It does not grade the site, score headers, or look for vulnerabilities. For that report, use the <a href="/website-investigation/">Website Health Check</a>.</p>
  </div>
  <div class="error-box" id="map-error"></div>
  <div class="input-box">
    <label for="map-input" class="sr-only">Domain to list</label>
    <input type="text" id="map-input" placeholder="example.com" onkeydown="if(event.key==='Enter')runMap()">
    <button onclick="runMap()" id="map-btn">List names</button>
  </div>
  <div class="tool-examples"><span onclick="pickExample('map-input','example.com',runMap)">example.com</span><span onclick="pickExample('map-input','cloudflare.com',runMap)">cloudflare.com</span></div>
  <p class="map-status" id="map-status" hidden></p>
  <div class="results" id="map-results"><div class="results-card" id="map-card"></div></div>

<style>
.map-status { color: var(--text2); font-size: 0.9rem; margin: 12px 0; }
.name-map { width: 100%; border-collapse: collapse; font-size: 0.9rem; }
.name-map th, .name-map td { text-align: left; padding: 8px 10px; border-bottom: 1px solid var(--border); }
.name-map th { color: var(--text3); font-size: 0.72rem; letter-spacing: 0.04em; text-transform: uppercase; font-weight: 600; }
.map-mail { margin-top: 16px; color: var(--text2); font-size: 0.88rem; line-height: 1.6; }
.map-mail strong { color: var(--text); font-weight: 600; }
</style>

<script>
const API = '/api/';
let mapTimer = null;

function showError(msg) {
  const el = document.getElementById('map-error');
  el.textContent = msg;
  el.classList.add('active');
}
function clearError() {
  const el = document.getElementById('map-error');
  el.textContent = '';
  el.classList.remove('active');
}
function cleanDomain(v) {
  return v.trim().replace(/^https?:\/\//i, '').replace(/\/.*$/, '').split('/')[0].toLowerCase();
}
function esc(s) {
  return String(s == null ? '' : s).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
}
function setBusy(on) {
  document.getElementById('map-btn').disabled = on;
  document.getElementById('map-btn').textContent = on ? 'Listing…' : 'List names';
}
function setStatus(text) {
  const el = document.getElementById('map-status');
  if (!text) { el.hidden = true; el.textContent = ''; return; }
  el.hidden = false;
  el.textContent = text;
}

function renderList(job) {
  const data = job.result || {};
  const names = data.names || [];
  let rows = names.map(function(row) {
    const addr = (row.addresses || []).join(', ') || '—';
    return '<tr><td>' + esc(row.name) + '</td><td>' + esc(addr) + '</td></tr>';
  }).join('');
  if (!rows) rows = '<tr><td colspan="2">No public names were found.</td></tr>';
  let mail = '';
  if ((data.mail || []).length) {
    mail = '<p class="map-mail"><strong>Mail servers.</strong> ' + data.mail.map(function(m) { return esc(m.host); }).join(', ') + '</p>';
  }
  document.getElementById('map-card').innerHTML =
    '<div class="result-header"><span class="domain">' + esc(job.domain) + '</span><span class="status st-ok">' + names.length + ' names</span></div>' +
    '<table class="name-map"><thead><tr><th>Name</th><th>Address</th></tr></thead><tbody>' + rows + '</tbody></table>' +
    mail;
  document.getElementById('map-results').classList.add('active');
  setStatus('');
}

function poll(id, tries) {
  fetch(API + '?tool=surface-status&id=' + encodeURIComponent(id))
    .then(function(r) { return r.json().then(function(j) { return { ok: r.ok, status: r.status, body: j }; }); })
    .then(function(res) {
      const body = res.body || {};
      if (res.status === 429) { setBusy(false); setStatus(''); showError(body.error || 'Please wait a moment and try again.'); return; }
      if (!res.ok) { setBusy(false); setStatus(''); showError(body.error || 'The list could not be loaded.'); return; }
      if (body.status === 'done' && body.result) { renderList(body); setBusy(false); return; }
      if (body.status === 'error') { setBusy(false); setStatus(''); showError(body.error || 'The list did not finish.'); return; }
      setStatus(body.message || 'Collecting public names…');
      if (tries > 90) { setBusy(false); setStatus(''); showError('This is taking too long. Try again in a minute.'); return; }
      mapTimer = setTimeout(function() { poll(id, tries + 1); }, 2000);
    })
    .catch(function() { setBusy(false); setStatus(''); showError('The list could not be loaded.'); });
}

function runMap() {
  clearError();
  if (mapTimer) { clearTimeout(mapTimer); mapTimer = null; }
  document.getElementById('map-results').classList.remove('active');
  const domain = cleanDomain(document.getElementById('map-input').value);
  if (!domain || domain === 'localhost') return showError('Enter a public domain.');
  setBusy(true);
  setStatus('Collecting public names…');
  fetch(API + '?tool=surface&domain=' + encodeURIComponent(domain))
    .then(function(r) { return r.json().then(function(j) { return { ok: r.ok, status: r.status, body: j }; }); })
    .then(function(res) {
      const body = res.body || {};
      if (res.status === 429) { setBusy(false); setStatus(''); showError(body.error || 'Please wait a moment and try again.'); return; }
      if (!res.ok || !body.job_id) { setBusy(false); setStatus(''); showError(body.error || 'The list could not be started.'); return; }
      if (body.status === 'done' && body.result) { renderList(body); setBusy(false); return; }
      if (body.status === 'error') { setBusy(false); setStatus(''); showError(body.error || 'The list did not finish.'); return; }
      setStatus(body.message || 'Collecting public names…');
      poll(body.job_id, 0);
    })
    .catch(function() { setBusy(false); setStatus(''); showError('The list could not be started.'); });
}
(function(){
  const preset = new URLSearchParams(location.search).get('domain') || '';
  if (!preset) return;
  document.getElementById('map-input').value = preset;
  runMap();
})();
</script>

<?php $health_check_input_id = 'map-input'; ?>
<?php include '../_includes/tool-health-check-cta.php'; ?>
<?php $share_tool_name = 'surface-map'; ?>
<?php include '../_includes/share-button.php'; ?>
<?php include '../_includes/tool-faq.php'; ?>
</div>

<?php include '../_includes/tool-sidebar.php'; ?>
</div>

<?php include '../_includes/footer.php'; ?>
