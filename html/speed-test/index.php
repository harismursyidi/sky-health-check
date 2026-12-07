<?php
$is_tool_page = true;
$active_tool = 'speed-test';
$current_slug = 'tools';
$page_title = 'Free Website Speed Test — sky-health-check';
$page_desc = 'Measure TTFB, page load time, and size for any URL. Get a performance rating instantly. Free, no signup.';
$page_url = 'https://www.example.com/speed-test/';
$canonical = 'https://www.example.com/speed-test/';
$jsonld = '{"@context":"https://schema.org","@type":"WebApplication","name":"Free Website Speed Test","url":"https://www.example.com/speed-test/","description":"Measure TTFB, page load time, and size for any URL. Get a performance rating instantly. Free, no signup.","applicationCategory":"UtilitiesApplication","operatingSystem":"Any","offers":{"@type":"Offer","price":"0","priceCurrency":"USD"},"provider":{"@type":"Organization","name":"sky-health-check","url":"https://www.example.com"}}';
?>
<?php
$faq_data = [
  ['q' => 'What does TTFB mean?', 'a' => 'Time to First Byte is how long until the server starts sending the response body. High TTFB often points to slow origin compute, cold caches, or distant servers.'],
  ['q' => 'Is this the same as Core Web Vitals?', 'a' => 'No. We measure server-side fetch timing and size from our probe. Lab tools like Lighthouse estimate browser rendering metrics separately.'],
  ['q' => 'Why do results vary between runs?', 'a' => 'Network congestion, CDN cache state, and origin load change over time. Compare several runs and trends, not a single sample.'],
];
?>
<?php include '../_includes/head.php'; ?>
<?php include '../_includes/faq-schema.php'; ?>

<div class="breadcrumb"><a href="/">Home</a><span>›</span> <a href="/tools/">Tools</a><span>›</span> Speed Test</div>

<div class="tool-content-wrapper"><div class="tool-content">
  <a href="/" class="tool-back"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg> All Tools</a>
  <div class="tool-header"><h2><span class="th-icon tc10"><svg class="ico" aria-hidden="true" focusable="false"><use href="#i-speed"/></svg></span> Speed Test</h2><p class="subtitle">Measure response time and page size for any URL.</p></div>
<div class="tool-desc">
<p><strong>Page speed</strong> directly impacts user experience and search rankings. Google's Core Web Vitals — <strong>LCP</strong> (loading speed), <strong>FID</strong> (interactivity), and <strong>CLS</strong> (visual stability) — are ranking factors. Studies show a 1-second delay can reduce conversions by up to 7%.</p>
<p>Common bottlenecks include unoptimized images, excessive JavaScript blocking the main thread, slow server processing, and missing cache headers that force browsers to re-download static assets on every visit.</p>
<p>This tool measures DNS resolution, Time to First Byte (TTFB), total load time, and page size — helping you identify exactly where to optimize.</p>
</div>
  <div class="error-box" id="speed-error"></div>
  <div class="input-box"><label for="speed-input" class="sr-only">URL to test</label><input type="text" id="speed-input" placeholder="https://example.com" onkeydown="if(event.key==='Enter')runSpeed()" /><button onclick="runSpeed()" id="speed-btn">Test</button></div>
  <div class="tool-examples"><span onclick="pickExample('speed-input','https://example.com',runSpeed)">example.com</span><span onclick="pickExample('speed-input','https://cloudflare.com',runSpeed)">cloudflare.com</span></div>
  <div class="loader" hidden id="speed-loader"><div class="spinner"></div><span>Loading page…</span></div>
  <div class="results" id="speed-results"><div class="results-card" id="speed-card"></div></div>

<script>
const API='/api/';
function showLoader(id){document.getElementById(id+'-loader').removeAttribute('hidden');document.getElementById(id+'-results').classList.remove('active');document.getElementById(id+'-error').classList.remove('active');document.getElementById(id+'-btn').disabled=true}
function hideLoader(id){document.getElementById(id+'-loader').setAttribute('hidden','');document.getElementById(id+'-btn').disabled=false}
function showError(id,msg){const el=document.getElementById(id+'-error');el.textContent=msg;el.classList.add('active')}

async function runSpeed(){let url=document.getElementById('speed-input').value.trim();if(!url)return showError('speed','Enter a URL.');if(!url.startsWith('http'))url='https://'+url;showLoader('speed');try{const r=await fetch(API+'?url='+encodeURIComponent(url)+'&tool=speed');const j=await r.json();if(!r.ok)throw new Error(j.error||'Failed.');const cls=j.rating==='Fast'?'st-ok':j.rating==='Moderate'?'st-warn':'st-err';const toMs=v=>{const n=parseFloat(v);return isNaN(n)?0:n};const dnsMs=toMs(j.dns),ttfbMs=toMs(j.ttfb),totalMs=toMs(j.total);const maxBar=Math.max(1,dnsMs,ttfbMs,totalMs);const pct=v=>Math.max(2,Math.round((v/maxBar)*100));const rate=v=>v<200?'fast':v<800?'moderate':'slow';const chips=`<div class="speed-chip">Size <strong>${j.size||'—'}</strong></div><div class="speed-chip">Status <strong>${j.status||'—'}</strong></div>`;const bars=[['DNS',j.dns,dnsMs],['TTFB',j.ttfb,ttfbMs],['Total',j.total,totalMs]].map(([l,v,ms])=>`<div class="metric-bar"><span class="mb-label">${l}</span><div class="mb-track"><div class="mb-fill ${rate(ms)}" style="width:${pct(ms)}%"></div></div><span class="mb-value">${v||'—'}</span></div>`).join('');document.getElementById('speed-card').innerHTML=`<div class="result-header"><span class="domain">${j.url.replace(/^https?:\/\//,'')}</span><span class="status ${cls}">${j.rating}</span></div>${chips}<div class="metric-list">${bars}</div>`;document.getElementById('speed-results').classList.add('active')}catch(e){showError('speed',e.message||'Network error.')}finally{hideLoader('speed')}}
</script>

<?php $health_check_input_id = 'speed-input'; ?>
<?php include '../_includes/tool-health-check-cta.php'; ?>
<?php $share_tool_name = 'speed-test'; ?>
<?php include "../_includes/share-button.php"; ?>
<?php
$related_learn = "/learn/understanding-http3/";
$related_learn_title = "Understanding HTTP/3";
?>
<?php include '../_includes/tool-learn-link.php'; ?>
<?php include '../_includes/tool-faq.php'; ?>
<?php include '../_includes/tool-editorial.php'; ?>
</div>

<?php include "../_includes/tool-sidebar.php"; ?>
</div><!-- /tool-content-wrapper -->

<?php include "../_includes/footer.php"; ?>