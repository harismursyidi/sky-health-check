<?php
$noindex = true;
$is_tool_page = true;
$active_tool = 'website-screenshot';
$current_slug = 'tools';
$page_title = 'Website Screenshot Tool — sky-health-check';
$page_desc = 'Take a screenshot of any website instantly. See how sites look on different devices. Free, no signup, no tracking.';
$page_url = 'https://www.example.com/website-screenshot/';
$canonical = 'https://www.example.com/website-screenshot/';
$jsonld = '{"@context":"https://schema.org","@type":"WebApplication","name":"Website Screenshot Tool","url":"https://www.example.com/website-screenshot/","description":"Take a screenshot of any website instantly. Free, no signup.","applicationCategory":"UtilitiesApplication","operatingSystem":"Any","offers":{"@type":"Offer","price":"0","priceCurrency":"USD"},"provider":{"@type":"Organization","name":"sky-health-check","url":"https://www.example.com"}}';
?>
<?php
$faq_data = [
  ['q' => 'Do you store screenshots of my site?', 'a' => 'Captures are generated on demand for your session. Do not submit private URLs you are not authorized to view.'],
  ['q' => 'Why is my screenshot blank?', 'a' => 'The origin may block automated browsers, require login, or load too slowly. Try a public URL and check the site in a normal browser.'],
  ['q' => 'Can I capture mobile layouts?', 'a' => 'Yes — choose a mobile viewport when available to spot responsive issues that desktop widths hide.'],
];
?>
<?php include '../_includes/head.php'; ?>
<?php include '../_includes/faq-schema.php'; ?>

<div class="breadcrumb"><a href="/">Home</a><span>›</span> <a href="/tools/">Tools</a><span>›</span> Website Screenshot</div>

<div class="tool-content-wrapper"><div class="tool-content">
  <a href="/" class="tool-back"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg> All Tools</a>
  <div class="tool-header"><h2><span class="th-icon tc4"><svg class="ico" aria-hidden="true" focusable="false"><use href="#i-screenshot"/></svg></span> Website Screenshot</h2><p class="subtitle">Take a screenshot of any website. Instant preview, no signup.</p></div>
<div class="tool-desc">
<p>Full-page screenshots capture an entire web page from header to footer in one continuous image — beyond what a standard screen grab can show.</p>
<p>Useful for designers comparing layout iterations, QA teams documenting visual bugs, marketers archiving landing page variations for A/B testing, and SEO professionals tracking competitor design changes over time.</p>
<p>This tool generates a complete page capture for any URL instantly, with consistent rendering regardless of viewport size.</p>
</div>
  <div class="error-box" id="ss-error"></div>
  <div class="input-box">
    <input type="text" id="ss-input" placeholder="https://example.com" onkeydown="if(event.key==='Enter')takeShot()" />
    <select id="ss-width" style="padding:0 8px;background:var(--surface2);color:var(--text);border:1px solid var(--border);border-radius:6px;font-size:.85rem">
      <option value="1280">Desktop (1280px)</option>
      <option value="768">Tablet (768px)</option>
      <option value="375" selected>Mobile (375px)</option>
    </select>
    <button onclick="takeShot()" id="ss-btn">Capture</button>
  </div>
  <div class="loader" hidden id="ss-loader"><div class="spinner"></div><span>Rendering…</span></div>
  <div class="results" id="ss-results">
    <div class="ss-frame" id="ss-frame">
      <div class="ss-toolbar">
        <span class="ss-url" id="ss-url-display">—</span>
        <a class="ss-full" id="ss-full-link" href="#" target="_blank" rel="noopener">Open Full Size ↗</a>
      </div>
      <img id="ss-img" alt="Website screenshot" style="width:100%;display:block;border-radius:0 0 6px 6px" />
    </div>
  </div>

<style>
.ss-frame{background:var(--surface2);border:1px solid var(--border);border-radius:8px;overflow:hidden}
.ss-toolbar{display:flex;align-items:center;justify-content:space-between;padding:8px 12px;background:rgba(255,255,255,.03)}
.ss-url{font-family:'JetBrains Mono',monospace;font-size:.75rem;color:var(--text2);overflow:hidden;text-overflow:ellipsis;white-space:nowrap;flex:1;margin-right:8px}
.ss-full{font-size:.75rem;color:var(--cyan);text-decoration:none;white-space:nowrap}
.ss-full:hover{text-decoration:underline}
</style>

<script>
function showError(id,msg){const el=document.getElementById(id+'-error');el.textContent=msg;el.classList.add('active')}

async function takeShot(){
  let url=document.getElementById('ss-input').value.trim();
  if(!url)return showError('ss','Enter a URL.');
  if(!/^https?:\/\//i.test(url))url='https://'+url;
  const w=document.getElementById('ss-width').value;
  document.getElementById('ss-error').classList.remove('active');
  document.getElementById('ss-results').classList.remove('active');
  document.getElementById('ss-loader').removeAttribute('hidden');
  document.getElementById('ss-btn').disabled=true;

  const imgUrl='https://image.thum.io/get/width/'+w+'/crop/900/noanimate/'+encodeURIComponent(url);
  try{
    const img=document.getElementById('ss-img');
    await new Promise((res,rej)=>{img.onload=res;img.onerror=()=>rej(new Error('Failed to capture.'));img.src=imgUrl});
    document.getElementById('ss-url-display').textContent=url;
    document.getElementById('ss-full-link').href=imgUrl;
    document.getElementById('ss-results').classList.add('active');
  }catch(e){showError('ss','Could not capture screenshot. The site may be blocking external requests.')}
  document.getElementById('ss-loader').setAttribute('hidden','');
  document.getElementById('ss-btn').disabled=false;
}
</script>

<?php $health_check_input_id = 'ss-input'; ?>
<?php include '../_includes/tool-health-check-cta.php'; ?>
<?php $share_tool_name = 'website-screenshot'; ?>
<?php include "../_includes/share-button.php"; ?>
<?php
$related_learn = "/learn/understanding-website-screenshot-tools/";
$related_learn_title = "Understanding Website Screenshot Tools";
?>
<?php include '../_includes/tool-learn-link.php'; ?>
<?php include '../_includes/tool-faq.php'; ?>
<?php include '../_includes/tool-editorial.php'; ?>
</div>

<?php include "../_includes/tool-sidebar.php"; ?>
</div><!-- /tool-content-wrapper -->

<?php include "../_includes/footer.php"; ?>