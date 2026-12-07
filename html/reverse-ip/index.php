<?php
$is_tool_page = true;
$active_tool = 'reverse-ip';
$current_slug = 'tools';
$page_title = 'Free Reverse IP Lookup — sky-health-check';
$page_desc = 'Reverse DNS lookup with hosting detection. Find out if an IP belongs to cloud or residential. Free.';
$page_url = 'https://www.example.com/reverse-ip/';
$canonical = 'https://www.example.com/reverse-ip/';
$jsonld = '{"@context":"https://schema.org","@type":"WebApplication","name":"Free Reverse IP Lookup","url":"https://www.example.com/reverse-ip/","description":"Reverse DNS lookup with hosting detection. Find out if an IP belongs to cloud or residential. Free.","applicationCategory":"UtilitiesApplication","operatingSystem":"Any","offers":{"@type":"Offer","price":"0","priceCurrency":"USD"},"provider":{"@type":"Organization","name":"sky-health-check","url":"https://www.example.com"}}';
$faq_data = [
  ['q' => 'What is reverse IP / reverse DNS?', 'a' => 'Reverse DNS (PTR) maps an IP address back to a hostname. This tool looks up that PTR and adds hosting/ASN context. It does not list every website sharing a shared-hosting IP.'],
  ['q' => 'Why does mail care about PTR records?', 'a' => 'Many receivers expect outbound mail servers to have a sensible PTR that matches the SMTP hostname. Missing or generic PTR values commonly hurt deliverability.'],
  ['q' => 'Can I see all domains on an IP?', 'a' => 'No. That requires commercial co-hosting databases. Use this tool for network identity (PTR, org, ASN), then WHOIS or DNS tools for domain-specific checks.'],
];
?>
<?php include '../_includes/head.php'; ?>
<?php include '../_includes/faq-schema.php'; ?>

<div class="breadcrumb"><a href="/">Home</a><span>›</span> <a href="/tools/">Tools</a><span>›</span> Reverse IP</div>

<div class="tool-content-wrapper"><div class="tool-content">
  <a href="/" class="tool-back"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg> All Tools</a>
  <div class="tool-header"><h2><span class="th-icon tc8"><svg class="ico" aria-hidden="true" focusable="false"><use href="#i-reverse"/></svg></span> Reverse IP Lookup</h2><p class="subtitle">Reverse DNS, hosting detection, and network details.</p></div>
<div class="tool-desc">
<p><strong>Reverse IP lookup</strong> maps an IP address back to its PTR (reverse DNS) hostname and network details. It reveals who owns or operates the IP — useful for identifying hosting providers, CDNs, and cloud infrastructure.</p>
<p>This tool returns the reverse DNS hostname (PTR record), whether the IP belongs to a hosting/datacenter provider, the organization name, and ASN. It does not enumerate all domains hosted on a shared IP — for that you would need a dedicated reverse-IP database service.</p>
<p>Useful for security research, network troubleshooting, and verifying whether traffic is routed through a CDN, VPN, or cloud provider.</p>
</div>
  <div class="error-box" id="reverse-error"></div>
  <div class="input-box"><label for="reverse-input" class="sr-only">IP address to reverse lookup</label><input type="text" id="reverse-input" placeholder="1.1.1.1" onkeydown="if(event.key==='Enter')runReverse()" /><button onclick="runReverse()" id="reverse-btn">Lookup</button></div>
  <div class="tool-examples"><span onclick="pickExample('reverse-input','1.1.1.1',runReverse)">1.1.1.1</span><span onclick="pickExample('reverse-input','8.8.8.8',runReverse)">8.8.8.8</span></div>
  <div class="loader" hidden id="reverse-loader"><div class="spinner"></div><span>Looking up…</span></div>
  <div class="results" id="reverse-results"><div class="results-card" id="reverse-card"></div></div>

<script>
const API='/api/';
function showLoader(id){document.getElementById(id+'-loader').removeAttribute('hidden');document.getElementById(id+'-results').classList.remove('active');document.getElementById(id+'-error').classList.remove('active');document.getElementById(id+'-btn').disabled=true}
function hideLoader(id){document.getElementById(id+'-loader').setAttribute('hidden','');document.getElementById(id+'-btn').disabled=false}
function showError(id,msg){const el=document.getElementById(id+'-error');el.textContent=msg;el.classList.add('active')}

async function runReverse(){const ip=document.getElementById('reverse-input').value.trim();if(!ip)return showError('reverse','Enter an IP.');showLoader('reverse');try{const r=await fetch(API+'?ip='+encodeURIComponent(ip)+'&tool=reverse');const j=await r.json();if(!r.ok)throw new Error(j.error||'Failed.');document.getElementById('reverse-card').innerHTML=`<div class="result-header"><span class="domain">${j.ip}</span><span class="status st-ok">${j.hosting}</span></div><div class="result-row"><span class="rl">IP Address</span><span class="rv">${j.ip}</span></div><div class="result-row"><span class="rl">Hostname</span><span class="rv">${j.hostname||'—'}</span></div><div class="result-row"><span class="rl">Reverse DNS</span><span class="rv">${j.reverse_dns||'—'}</span></div><div class="result-row"><span class="rl">Hosting</span><span class="rv">${j.hosting}</span></div><div class="result-row"><span class="rl">Organization</span><span class="rv">${j.org}</span></div><div class="result-row"><span class="rl">ASN</span><span class="rv">${j.as}</span></div>`;document.getElementById('reverse-results').classList.add('active')}catch(e){showError('reverse',e.message||'Network error.')}finally{hideLoader('reverse')}}
</script>

<?php $health_check_input_id = 'reverse-input'; ?>
<?php include '../_includes/tool-health-check-cta.php'; ?>
<?php $share_tool_name = 'reverse-ip'; ?>
<?php include "../_includes/share-button.php"; ?>
<?php
$related_learn = "/learn/fix-email-after-dns-migration/";
$related_learn_title = "Fix Email After a DNS Migration";
?>
<?php include '../_includes/tool-learn-link.php'; ?>
<?php include '../_includes/tool-faq.php'; ?>
<?php include '../_includes/tool-editorial.php'; ?>
</div>

<?php include "../_includes/tool-sidebar.php"; ?>
</div><!-- /tool-content-wrapper -->

<?php include "../_includes/footer.php"; ?>