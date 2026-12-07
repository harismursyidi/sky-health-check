<?php
$is_tool_page = true;
$active_tool = 'header-inspector';
$current_slug = 'tools';
$page_title = 'Free HTTP Header Inspector — sky-health-check';
$page_desc = 'See every HTTP response header and a letter grade for the security ones. Free, instant, no signup.';
$page_url = 'https://www.example.com/header-inspector/';
$canonical = 'https://www.example.com/header-inspector/';
$jsonld = '{"@context":"https://schema.org","@type":"WebApplication","name":"Free HTTP Header Inspector","url":"https://www.example.com/header-inspector/","description":"Analyze HTTP response headers and security posture. Get a security header score based on CSP, HSTS, and more. Free, instant.","applicationCategory":"UtilitiesApplication","operatingSystem":"Any","offers":{"@type":"Offer","price":"0","priceCurrency":"USD"},"provider":{"@type":"Organization","name":"sky-health-check","url":"https://www.example.com"}}';
$faq_data = [
  ['q' => 'What HTTP headers should I check?', 'a' => 'Start with Content-Security-Policy, Strict-Transport-Security, X-Frame-Options, X-Content-Type-Options, and Referrer-Policy. These protect against XSS, clickjacking, and protocol downgrade attacks.'],
  ['q' => 'Where did the Security Headers grade go?', 'a' => 'It is on this page. You get the letter grade and the fix for each header, then the full raw response underneath. Old links to the separate grader open here.'],
  ['q' => 'Do you store the URLs I inspect?', 'a' => 'No. Requests run in real time and results are not saved on our servers.'],
];
?>
<?php include '../_includes/head.php'; ?>
<?php include '../_includes/faq-schema.php'; ?>

<div class="breadcrumb"><a href="/">Home</a><span>›</span> <a href="/tools/">Tools</a><span>›</span> Header Inspector</div>

<div class="tool-content-wrapper"><div class="tool-content">
  <a href="/" class="tool-back"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg> All Tools</a>
  <div class="tool-header"><h2><span class="th-icon tc3"><svg class="ico" aria-hidden="true" focusable="false"><use href="#i-headers"/></svg></span> Header Inspector</h2><p class="subtitle">Every response header, and a letter grade for the security ones.</p></div>
<div class="tool-desc">
<p><strong>HTTP headers</strong> are metadata exchanged between browsers and servers on every request. They control security, caching, content handling, and SEO — all invisible to visitors but critical to how a website functions.</p>
<p>Key security headers include <strong>Content-Security-Policy</strong> (prevents XSS attacks), <strong>Strict-Transport-Security</strong> (forces HTTPS), <strong>X-Frame-Options</strong> (blocks clickjacking), and <strong>X-Content-Type-Options</strong> (stops MIME sniffing). Missing any of these can leave a site vulnerable.</p>
<p>Performance headers like <strong>Cache-Control</strong> and <strong>ETag</strong> determine how long browsers cache resources, directly affecting load times. This tool fetches all response headers for any URL and scores the security configuration.</p>
</div>
  <div class="error-box" id="headers-error"></div>
  <div class="input-box"><label for="headers-input" class="sr-only">URL to inspect</label><input type="text" id="headers-input" placeholder="https://example.com" onkeydown="if(event.key==='Enter')runHeaders()" /><button onclick="runHeaders()" id="headers-btn">Inspect</button></div>
  <div class="tool-examples"><span onclick="pickExample('headers-input','https://example.com',runHeaders)">example.com</span><span onclick="pickExample('headers-input','https://github.com',runHeaders)">github.com</span></div>
  <div class="loader" hidden id="headers-loader"><div class="spinner"></div><span>Fetching headers…</span></div>
  <div class="results" id="headers-results"><div class="results-card" id="headers-card"></div></div>

<script>
const API='/api/';
function showLoader(id){document.getElementById(id+'-loader').removeAttribute('hidden');document.getElementById(id+'-results').classList.remove('active');document.getElementById(id+'-error').classList.remove('active');document.getElementById(id+'-btn').disabled=true}
function hideLoader(id){document.getElementById(id+'-loader').setAttribute('hidden','');document.getElementById(id+'-btn').disabled=false}
function showError(id,msg){const el=document.getElementById(id+'-error');el.textContent=msg;el.classList.add('active')}

function esc(s){return String(s==null?'':s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;')}
function gradeBlock(j){
  if(!j||!j.grade)return '';
  const cards=(j.headers||[]).map(function(h){
    const cls=h.status==='pass'?'st-ok':h.status==='weak'?'st-warn':'st-err';
    const label=h.status==='pass'?'Pass':h.status==='weak'?'Weak':'Missing';
    const rec=h.recommendation?'<p class="hdr-rec">'+esc(h.recommendation)+'</p>':'';
    const val=h.value?'<code class="hdr-val">'+esc(h.value)+'</code>':'';
    return '<div class="hdr-grade-row"><div class="hdr-grade-top"><span>'+esc(h.name)+'</span><span class="status '+cls+'">'+label+'</span></div>'+val+rec+'</div>';
  }).join('');
  return '<div class="hdr-grade-wrap"><div class="hdr-letter">'+esc(j.grade)+'</div><div><strong>'+(j.score||0)+'/'+(j.total||8)+' security headers</strong><div class="hdr-domain">'+esc(j.domain||'')+'</div></div></div><div class="hdr-grade-list">'+cards+'</div>';
}
async function runHeaders(){
  let url=document.getElementById('headers-input').value.trim();
  if(!url)return showError('headers','Enter a URL.');
  if(!url.startsWith('http'))url='https://'+url;
  let host='';
  try{host=new URL(url).hostname}catch(e){return showError('headers','Enter a valid URL.')}
  showLoader('headers');
  try{
    const hr=await fetch(API+'?url='+encodeURIComponent(url)+'&tool=headers');
    const j=await hr.json();
    if(!hr.ok)throw new Error(j.error||'Failed.');
    let grade=null;
    try{
      const sr=await fetch(API+'?domain='+encodeURIComponent(host)+'&tool=security-headers');
      if(sr.ok)grade=await sr.json();
    }catch(e){}
    const secH=['content-security-policy','strict-transport-security','x-frame-options','x-content-type-options','referrer-policy','permissions-policy','x-xss-protection'];
    let rows='';
    Object.entries(j.headers||{}).forEach(function(pair){
      const isSec=secH.indexOf(pair[0].toLowerCase())!==-1;
      rows+='<div class="result-row"><span class="rl '+(isSec?'sec':'')+'">'+(isSec?'● ':'')+esc(pair[0])+'</span><span class="rv '+(isSec?'sec':'')+'">'+esc(pair[1])+'</span></div>';
    });
    const mark=grade&&grade.grade?esc(grade.grade):'';
    document.getElementById('headers-card').innerHTML=gradeBlock(grade)+'<div class="result-header"><span class="domain">'+esc(url.replace(/^https?:\/\//,''))+'</span>'+(mark?'<span class="status st-ok">Grade '+mark+'</span>':'')+'</div>'+rows;
    document.getElementById('headers-results').classList.add('active');
  }catch(e){showError('headers',e.message||'Network error.')}finally{hideLoader('headers')}
}
(function(){
  const preset=new URLSearchParams(location.search).get('url')||new URLSearchParams(location.search).get('domain')||'';
  if(!preset)return;
  document.getElementById('headers-input').value=preset;
  runHeaders();
})();
</script>
<style>
.hdr-grade-wrap{display:flex;align-items:center;gap:16px;padding:18px 20px;border-bottom:1px solid var(--border)}
.hdr-letter{width:64px;height:64px;border-radius:50%;display:grid;place-items:center;font-size:1.6rem;font-weight:800;border:3px solid var(--cyan);color:var(--cyan2);flex-shrink:0}
.hdr-domain{color:var(--text3);font-size:0.82rem;margin-top:2px}
.hdr-grade-list{display:grid;gap:8px;padding:16px 20px;border-bottom:1px solid var(--border)}
.hdr-grade-row{padding:10px 0;border-bottom:1px solid var(--border)}
.hdr-grade-row:last-child{border-bottom:none}
.hdr-grade-top{display:flex;justify-content:space-between;gap:12px;align-items:center;font-weight:600}
.hdr-val,.hdr-rec{display:block;margin-top:6px;font-size:0.8rem;word-break:break-all;color:var(--text2)}
</style>

<?php $health_check_input_id = 'headers-input'; ?>
<?php include '../_includes/tool-health-check-cta.php'; ?>
<?php $share_tool_name = 'header-inspector'; ?>
<?php include "../_includes/share-button.php"; ?>
<?php
$related_learn = "/learn/understanding-http-headers/";
$related_learn_title = "Understanding HTTP Headers";
?>
<?php include '../_includes/tool-learn-link.php'; ?>
<?php include '../_includes/tool-faq.php'; ?>
<?php include '../_includes/tool-editorial.php'; ?>
</div>

<?php include "../_includes/tool-sidebar.php"; ?>
</div><!-- /tool-content-wrapper -->

<?php include "../_includes/footer.php"; ?>