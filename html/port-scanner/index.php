<?php
$is_tool_page = true;
$active_tool = 'port-scanner';
$current_slug = 'tools';
$page_title = 'Website Reachability Check — sky-health-check';
$page_desc = 'Check whether a website answers on HTTP and HTTPS. Does not scan SSH, databases, or other services.';
$page_url = 'https://www.example.com/port-scanner/';
$canonical = 'https://www.example.com/port-scanner/';
$jsonld = '{"@context":"https://schema.org","@type":"WebApplication","name":"Website Reachability Check","url":"https://www.example.com/port-scanner/","description":"Check whether a website answers on HTTP and HTTPS.","applicationCategory":"UtilitiesApplication","operatingSystem":"Any","offers":{"@type":"Offer","price":"0","priceCurrency":"USD"},"provider":{"@type":"Organization","name":"sky-health-check","url":"https://www.example.com"}}';
?>
<?php
$faq_data = [
  ['q' => 'Which ports do you check?', 'a' => 'Only the two a website needs: HTTP on port 80 and HTTPS on port 443. SSH, databases, remote desktop, and other services are not probed.'],
  ['q' => 'Can I use this to look for vulnerabilities?', 'a' => 'No. This check only tells you whether the website answers. It does not identify software, test exploits, or scan a host for exposed services.'],
  ['q' => 'Why might a working website show no answer?', 'a' => 'A firewall can accept visitors from some networks and not from ours. The result is what our server could reach, not a complete map of the host.'],
];
?>
<?php include '../_includes/head.php'; ?>
<?php include '../_includes/faq-schema.php'; ?>

<div class="breadcrumb"><a href="/">Home</a><span>›</span> <a href="/tools/">Tools</a><span>›</span> Website reachability</div>

<div class="tool-content-wrapper"><div class="tool-content">
  <a href="/" class="tool-back"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg> All Tools</a>
  <div class="tool-header"><h2><span class="th-icon tc7"><svg class="ico" aria-hidden="true" focusable="false"><use href="#i-ports"/></svg></span> Website reachability</h2><p class="subtitle">See whether a site answers on HTTP and HTTPS.</p></div>
<div class="tool-desc">
<p>This check connects to <strong>port 80</strong> and <strong>port 443</strong> and reports whether the website accepted the connection. That is enough to tell if the site is reachable from the public internet.</p>
<p>It does not scan SSH, email submission, databases, remote desktop, or any other service. It does not identify software versions or look for vulnerabilities.</p>
</div>
  <div class="error-box" id="ports-error"></div>
  <div class="input-box"><label for="ports-input" class="sr-only">Host or IP to scan</label><input type="text" id="ports-input" placeholder="example.com or 1.2.3.4" onkeydown="if(event.key==='Enter')runPorts()" /><button onclick="runPorts()" id="ports-btn">Scan</button></div>
  <div class="tool-examples"><span onclick="pickExample('ports-input','scanbox.io',runPorts)">scanbox.io</span><span onclick="pickExample('ports-input','example.com',runPorts)">example.com</span></div>
  <div class="loader" hidden id="ports-loader"><div class="spinner"></div><span>Checking the website…</span></div>
  <div class="results" id="ports-results"><div class="results-card" id="ports-card"></div></div>

<script>
const API='/api/';
function showLoader(id){document.getElementById(id+'-loader').removeAttribute('hidden');document.getElementById(id+'-results').classList.remove('active');document.getElementById(id+'-error').classList.remove('active');document.getElementById(id+'-btn').disabled=true}
function hideLoader(id){document.getElementById(id+'-loader').setAttribute('hidden','');document.getElementById(id+'-btn').disabled=false}
function showError(id,msg){const el=document.getElementById(id+'-error');el.textContent=msg;el.classList.add('active')}

async function runPorts(){const target=document.getElementById('ports-input').value.trim();if(!target)return showError('ports','Enter a domain or IP.');showLoader('ports');try{const r=await fetch(API+'?domain='+encodeURIComponent(target)+'&tool=ports');const j=await r.json();if(!r.ok)throw new Error(j.error||'Failed.');const open=j.open_ports||[];const cls=open.length>0?'st-ok':'st-err';const statusTxt=open.length>0?'Website answered':'No web response';let body='';if(open.length){body+='<div class="port-grid">'+open.map(p=>`<div class="port-badge"><span class="pb-num">${p.port}</span><span class="pb-svc">${p.service}</span></div>`).join('')+'</div>'}else{body+='<div class="port-none">The website did not answer on HTTP (80) or HTTPS (443).</div>'}body+=`<div class="port-footer">Checked HTTP and HTTPS only. Other services are not probed.</div>`;document.getElementById('ports-card').innerHTML=`<div class="result-header"><span class="domain">${j.target}</span><span class="status ${cls}">${statusTxt}</span></div>${body}`;document.getElementById('ports-results').classList.add('active')}catch(e){showError('ports',e.message||'Network error.')}finally{hideLoader('ports')}}
</script>

<?php $health_check_input_id = 'ports-input'; ?>
<?php include '../_includes/tool-health-check-cta.php'; ?>
<?php $share_tool_name = 'port-scanner'; ?>
<?php include "../_includes/share-button.php"; ?>
<?php
$related_learn = "/learn/port-scanning-basics/";
$related_learn_title = "Website Reachability";
?>
<?php include '../_includes/tool-learn-link.php'; ?>
<?php include '../_includes/tool-faq.php'; ?>
<?php include '../_includes/tool-editorial.php'; ?>
</div>

<?php include "../_includes/tool-sidebar.php"; ?>
</div><!-- /tool-content-wrapper -->

<?php include "../_includes/footer.php"; ?>