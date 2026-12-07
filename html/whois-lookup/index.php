<?php
$is_tool_page = true;
$active_tool = 'whois-lookup';
$current_slug = 'tools';
$page_title = 'WHOIS Lookup — Who Registered This Domain? — sky-health-check';
$page_desc = 'Free WHOIS lookup: registrar, creation and expiry dates, nameservers, and domain status. Enter any domain. No signup.';
$page_url = 'https://www.example.com/whois-lookup/';
$canonical = 'https://www.example.com/whois-lookup/';
$jsonld = '{"@context":"https://schema.org","@type":"WebApplication","name":"Free WHOIS Lookup Tool","url":"https://www.example.com/whois-lookup/","description":"Look up domain registration details — registrar, creation date, expiry, name servers, DNSSEC. Free, no signup.","applicationCategory":"UtilitiesApplication","operatingSystem":"Any","offers":{"@type":"Offer","price":"0","priceCurrency":"USD"},"provider":{"@type":"Organization","name":"sky-health-check","url":"https://www.example.com"}}';
$faq_data = [
  ['q' => 'How do I look up who owns a domain?', 'a' => 'Enter the domain in the WHOIS lookup above and click Lookup. You get registrar, creation and expiry dates, nameservers, and status codes when the registry publishes them. Personal owner names are often redacted (GDPR).'],
  ['q' => 'What is a WHOIS lookup?', 'a' => 'WHOIS is a public database of domain registration details — registrar, creation and expiry dates, nameservers, and status codes. Use it to verify ownership timelines or investigate suspicious domains.'],
  ['q' => 'Why is some WHOIS information hidden?', 'a' => 'Privacy laws like GDPR led many registrars to redact personal contact details. Registration dates, registrar, and nameservers are usually still visible.'],
  ['q' => 'Is WHOIS lookup free?', 'a' => 'Yes. Enter any domain and get available registration data instantly with no account required.'],
];
?>
<?php include '../_includes/head.php'; ?>
<?php include '../_includes/faq-schema.php'; ?>

<div class="breadcrumb"><a href="/">Home</a><span>›</span> <a href="/tools/">Tools</a><span>›</span> WHOIS Lookup</div>

<div class="tool-content-wrapper"><div class="tool-content">
  <a href="/" class="tool-back"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg> All Tools</a>
  <div class="tool-header"><h2><span class="th-icon tc4"><svg class="ico" aria-hidden="true" focusable="false"><use href="#i-whois"/></svg></span> WHOIS Lookup</h2><p class="subtitle">See who registered a domain — registrar, dates, nameservers, status.</p></div>
<div class="tool-desc">
<p><strong>WHOIS</strong> is the public registry protocol for domain names. When a domain is registered, details like the owner's organization, registrar, creation date, expiry date, nameservers, and status codes are recorded in a publicly accessible database.</p>
<p>WHOIS lookups are used for checking domain availability, verifying registration dates, identifying the managing registrar, and investigating suspicious websites. Security researchers rely on WHOIS data to trace malicious infrastructure and protect brands.</p>
<p>Note that GDPR and similar privacy laws have led many registrars to redact personal details from public WHOIS output. This tool retrieves all available registration data for any domain.</p>
</div>
  <div class="error-box" id="whois-error"></div>
  <div class="input-box"><label for="whois-input" class="sr-only">Domain to look up</label><input type="text" id="whois-input" placeholder="google.com" onkeydown="if(event.key==='Enter')runWhois()" /><button onclick="runWhois()" id="whois-btn">Lookup</button></div>
  <div class="tool-examples"><span onclick="pickExample('whois-input','google.com',runWhois)">google.com</span><span onclick="pickExample('whois-input','tesla.com',runWhois)">tesla.com</span></div>
  <div class="loader" hidden id="whois-loader"><div class="spinner"></div><span>Querying WHOIS…</span></div>
  <div class="results" id="whois-results"><div class="results-card" id="whois-card"></div></div>

<script>
const API='/api/';
function showLoader(id){document.getElementById(id+'-loader').removeAttribute('hidden');document.getElementById(id+'-results').classList.remove('active');document.getElementById(id+'-error').classList.remove('active');document.getElementById(id+'-btn').disabled=true}
function hideLoader(id){document.getElementById(id+'-loader').setAttribute('hidden','');document.getElementById(id+'-btn').disabled=false}
function showError(id,msg){const el=document.getElementById(id+'-error');el.textContent=msg;el.classList.add('active')}
function cleanDomain(v){let d=v.trim().replace(/^https?:\/\//,'').replace(/\/.*$/,'');if(d.includes('/'))d=d.split('/')[0];return d}

async function runWhois(){const d=cleanDomain(document.getElementById('whois-input').value);if(!d)return showError('whois','Enter a domain.');showLoader('whois');try{const r=await fetch(API+'?domain='+encodeURIComponent(d)+'&tool=whois');const j=await r.json();if(!r.ok)throw new Error(j.error||'Failed.');const w=j.whois;let rows='';['Domain Name','Registrar','Registrar URL','Updated Date','Creation Date','Registry Expiry Date','DNSSEC','Registrant Organization','Registrant Country','Registrar Abuse Contact Email','Registrar Abuse Contact Phone','Name Server','Domain Status'].forEach(k=>{if(!w[k])return;const v=Array.isArray(w[k])?w[k].join(', '):w[k];rows+=`<div class="result-row"><span class="rl">${k}</span><span class="rv">${v}</span></div>`});document.getElementById('whois-card').innerHTML=`<div class="result-header"><span class="domain">${d}</span><span class="status st-ok">${Object.keys(w).length} fields</span></div>${rows}`;document.getElementById('whois-results').classList.add('active')}catch(e){showError('whois',e.message||'Network error.')}finally{hideLoader('whois')}}
</script>

<?php $health_check_input_id = 'whois-input'; ?>
<?php include '../_includes/tool-health-check-cta.php'; ?>
<?php $partner_slot = 'whois'; ?>
<?php include '../_includes/partner-next-step.php'; ?>
<?php $share_tool_name = 'whois-lookup'; ?>
<?php include "../_includes/share-button.php"; ?>
<?php
$related_learn = "/learn/what-is-whois/";
$related_learn_title = "What Is WHOIS? Domain Registration Explained";
?>
<?php include '../_includes/tool-learn-link.php'; ?>
<?php include '../_includes/tool-faq.php'; ?>
<?php include '../_includes/tool-editorial.php'; ?>
</div>

<?php include "../_includes/tool-sidebar.php"; ?>
</div><!-- /tool-content-wrapper -->

<?php include "../_includes/footer.php"; ?>