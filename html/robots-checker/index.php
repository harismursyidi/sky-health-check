<?php
$is_tool_page = true;
$active_tool = 'robots-checker';
$current_slug = 'tools';
$page_title = 'Free robots.txt Checker — sky-health-check';
$page_desc = 'Check and analyze any website\'s robots.txt file. Parse directives, detect SEO issues, and verify sitemap URLs. Free, instant results.';
$page_url = 'https://www.example.com/robots-checker/';
$canonical = 'https://www.example.com/robots-checker/';
$jsonld = '{"@context":"https://schema.org","@type":"WebApplication","name":"Free robots.txt Checker","url":"https://www.example.com/robots-checker/","description":"Check and analyze any website\'s robots.txt file. Parse directives, detect SEO issues, and verify sitemap URLs. Free, instant results.","applicationCategory":"UtilitiesApplication","operatingSystem":"Any","offers":{"@type":"Offer","price":"0","priceCurrency":"USD"},"provider":{"@type":"Organization","name":"sky-health-check","url":"https://www.example.com"}}';
?>
<?php
$faq_data = [
  ['q' => "What does the Robots.txt Checker do?", 'a' => "It fetches and parses the robots.txt file for any domain, showing which URLs are allowed or disallowed for search engine crawlers."],
  ['q' => "Why is robots.txt important?", 'a' => "It controls which pages search engines can crawl and index. A misconfigured robots.txt can accidentally block important pages from appearing in search results."],
  ['q' => "What happens if there is no robots.txt file?", 'a' => "If no robots.txt exists, search engine crawlers assume they are allowed to crawl all pages on your site."],
];
?>
<?php include '../_includes/head.php'; ?>
<?php include '../_includes/faq-schema.php'; ?>


<div class="breadcrumb"><a href="/">Home</a><span>›</span> <a href="/tools/">Tools</a><span>›</span> robots.txt Checker</div>

<div class="tool-content-wrapper"><div class="tool-content">
  <a href="/" class="tool-back"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg> All Tools</a>
  <div class="tool-header"><h2><span class="th-icon tc2"><svg class="ico" aria-hidden="true" focusable="false"><use href="#i-search"/></svg></span> robots.txt Checker</h2><p class="subtitle">Analyze any site's robots.txt for SEO and crawlability.</p></div>
<div class="tool-desc">
<p><strong>robots.txt</strong> is a plain-text file at the root of every website that tells search engine crawlers which pages and sections they are allowed (or not allowed) to access. It's the first thing Googlebot, Bingbot, and other bots look for when they visit a domain.</p>
<p>Common directives include <strong>User-agent</strong> (which crawler the rules apply to), <strong>Allow</strong> (explicitly permit a path), <strong>Disallow</strong> (block a path), and <strong>Sitemap</strong> (point to your XML sitemap).</p>
<p>Why check it? A misconfigured robots.txt can accidentally block important pages from being indexed — tanking your SEO. It can also leak admin URLs or fail to declare a sitemap. This tool fetches the live robots.txt, parses all directives, and flags common issues so you can fix them fast.</p>
</div>
  <div class="error-box" id="robots-error"></div>
  <div class="input-box"><label for="robots-input" class="sr-only">Domain to check</label><input type="text" id="robots-input" placeholder="example.com" onkeydown="if(event.key==='Enter')runRobots()" /><button onclick="runRobots()" id="robots-btn">Check</button></div>
  <div class="tool-examples"><span onclick="pickExample('robots-input','cloudflare.com',runRobots)">cloudflare.com</span><span onclick="pickExample('robots-input','github.com',runRobots)">github.com</span><span onclick="pickExample('robots-input','wordpress.org',runRobots)">wordpress.org</span></div>
  <div class="loader" hidden id="robots-loader"><div class="spinner"></div><span>Fetching robots.txt…</span></div>
  <div class="results" id="robots-results"><div class="results-card" id="robots-card"></div></div>

<script>
const API='/api/';
function showLoader(id){document.getElementById(id+'-loader').removeAttribute('hidden');document.getElementById(id+'-results').classList.remove('active');document.getElementById(id+'-error').classList.remove('active');document.getElementById(id+'-btn').disabled=true}
function hideLoader(id){document.getElementById(id+'-loader').setAttribute('hidden','');document.getElementById(id+'-btn').disabled=false}
function showError(id,msg){const el=document.getElementById(id+'-error');el.textContent=msg;el.classList.add('active')}
function cleanDomain(v){let d=v.trim().replace(/^https?:\/\//,'').replace(/\/.*$/,'');if(d.includes('/'))d=d.split('/')[0];return d}

function issueHtml(issues){
  if(!issues||!issues.length)return '';
  const colors={problem:'red',warning:'yellow',good:'green'};
  let h='<div class="rec-group"><div class="rec-head"><span class="rec-type">Issues Detected</span><span class="rec-count">'+issues.length+'</span></div><div class="rec-values">';
  issues.forEach(i=>{
    const c=colors[i.level]||'yellow';
    h+='<div class="rec-val" style="border-left:3px solid var(--c-'+c+',#e5e7eb);padding-left:10px"><strong style="color:var(--c-'+c+')">'+i.level.toUpperCase()+':</strong> '+escHtml(i.message)+'</div>';
  });
  h+='</div></div>';
  return h;
}

function rulesHtml(rules){
  if(!rules||!rules.length)return '';
  let h='';
  rules.forEach(g=>{
    const ua=g.agent||'*';
    h+='<div class="rec-group"><div class="rec-head"><span class="rec-type">User-agent: '+escHtml(ua)+'</span><span class="rec-count">'+(g.rules.length)+'</span></div><div class="rec-values">';
    g.rules.forEach(r=>{
      const clr=r.type==='Allow'?'var(--c-green,#16a34a)':r.type==='Disallow'?'var(--c-red,#dc2626)':'var(--c-yellow,#ca8a04)';
      h+='<div class="rec-val"><span style="color:'+clr+';font-weight:600">'+r.type+':</span> '+escHtml(r.path)+'</div>';
    });
    h+='</div></div>';
  });
  return h;
}

function escHtml(s){return s.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;')}

async function runRobots(){
  const d=cleanDomain(document.getElementById('robots-input').value);
  if(!d)return showError('robots','Enter a domain.');
  showLoader('robots');
  try{
    const r=await fetch(API+'?tool=robots-checker&domain='+encodeURIComponent(d));
    const j=await r.json();
    if(!r.ok)throw new Error(j.error||'Failed.');
    let html='';

    // Status
    const found=j.found;
    const stClass=found?'st-ok':'st-warn';
    const stLabel=found?'Found':'Not Found';
    html+='<div class="result-header"><span class="domain">'+escHtml(j.domain)+'</span><span class="status '+stClass+'">'+stLabel+'</span></div>';

    if(!found){
      html+='<div class="rec-group"><div class="rec-values"><div class="rec-val" style="border-left:3px solid var(--c-yellow,#ca8a04);padding-left:10px"><strong style="color:var(--c-yellow)">WARNING:</strong> No robots.txt file was found at <code>/robots.txt</code>. Search engines will assume all pages are crawlable. This is not an error, but declaring a robots.txt with at least a Sitemap directive is recommended for SEO best practices.</div></div></div>';
    }

    // Raw content
    if(j.raw){
      html+='<div class="rec-group"><div class="rec-head"><span class="rec-type">Raw robots.txt</span></div><div class="rec-values"><pre class="robots-raw">'+escHtml(j.raw)+'</pre></div></div>';
    }

    // Sitemap
    if(j.sitemaps&&j.sitemaps.length){
      html+='<div class="rec-group"><div class="rec-head"><span class="rec-type">Sitemaps</span><span class="rec-count">'+j.sitemaps.length+'</span></div><div class="rec-values">';
      j.sitemaps.forEach(s=>{
        html+='<div class="rec-val">🔗 <a href="'+escHtml(s)+'" target="_blank" rel="noopener">'+escHtml(s)+'</a></div>';
      });
      html+='</div></div>';
    }

    // Parsed rules
    if(j.rules&&j.rules.length){
      html+='<div class="rec-group"><div class="rec-head"><span class="rec-type">Parsed Directives</span><span class="rec-count">'+j.rules.length+' groups</span></div><div class="rec-values">'+rulesHtml(j.rules)+'</div></div>';
    }

    // Issues
    html+=issueHtml(j.issues);

    document.getElementById('robots-card').innerHTML=html;
    document.getElementById('robots-results').classList.add('active');
  }catch(e){showError('robots',e.message||'Network error.')}
  finally{hideLoader('robots')}
}
</script>

<?php $health_check_input_id = 'robots-input'; ?>
<?php include '../_includes/tool-health-check-cta.php'; ?>
<?php $share_tool_name = 'Robots Checker'; ?>
<?php include "../_includes/share-button.php"; ?>
<?php include '../_includes/tool-faq.php'; ?>
<?php include '../_includes/tool-editorial.php'; ?>
</div>
<?php include "../_includes/tool-sidebar.php"; ?>
</div><!-- /tool-content-wrapper -->

<?php include "../_includes/footer.php"; ?>
