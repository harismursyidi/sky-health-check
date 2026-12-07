<?php
$is_tool_page = true;
$active_tool = 'ssl-checker';
$current_slug = 'tools';
$page_title = 'Free SSL Certificate Checker — sky-health-check';
$page_desc = 'Check SSL/TLS certificate details for any domain. Verify issuer, expiry, protocol, and get a validity rating. Free, instant, no signup.';
$page_url = 'https://www.example.com/ssl-checker/';
$canonical = 'https://www.example.com/ssl-checker/';
$jsonld = '{"@context":"https://schema.org","@type":"WebApplication","name":"Free SSL Certificate Checker","url":"https://www.example.com/ssl-checker/","description":"Check SSL/TLS certificate details for any domain. Verify issuer, expiry, protocol, and get a validity rating. Free, instant, no signup.","applicationCategory":"UtilitiesApplication","operatingSystem":"Any","offers":{"@type":"Offer","price":"0","priceCurrency":"USD"},"provider":{"@type":"Organization","name":"sky-health-check","url":"https://www.example.com"}}';
$faq_data = [
  ['q' => 'How do I check if an SSL certificate is valid?', 'a' => 'Enter the domain above and click Check. You will see the issuer, expiry date, days remaining, TLS protocol version, and whether the certificate chain is trusted.'],
  ['q' => 'What happens when an SSL certificate expires?', 'a' => 'Browsers show a security warning and block visitors from reaching your site. Check certificates regularly and renew before expiry — often every 90 days with Let\'s Encrypt.'],
  ['q' => 'Is this SSL checker free?', 'a' => 'Yes. No signup required. The check connects directly to the domain\'s server and returns results in seconds.'],
];
?>
<?php include '../_includes/head.php'; ?>
<?php include '../_includes/faq-schema.php'; ?>

<div class="breadcrumb"><a href="/">Home</a><span>›</span> <a href="/tools/">Tools</a><span>›</span> SSL Checker</div>

<div class="tool-content-wrapper"><div class="tool-content">
  <a href="/" class="tool-back"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg> All Tools</a>
  <div class="tool-header"><h2><span class="th-icon tc1"><svg class="ico" aria-hidden="true" focusable="false"><use href="#i-ssl"/></svg></span> SSL Checker</h2><p class="subtitle">Verify SSL/TLS certificate details for any domain.</p></div>
<div class="tool-desc">
<p><strong>SSL/TLS certificates</strong> encrypt the connection between a website and its visitors. When you see the padlock icon in your browser, that's an active certificate protecting data like passwords, credit cards, and personal info in transit.</p>
<p><strong>Certificate expiry</strong> is one of the most common causes of unexpected downtime. When a certificate lapses, browsers show full-page warning screens that block all traffic — costing thousands of lost visitors within hours.</p>
<p>This tool reveals the issuing authority, validity period, days remaining, protocol version, and signature algorithm for any domain. Check your certificates regularly to renew before they expire.</p>
</div>
  <div class="error-box" id="ssl-error"></div>
  <div class="input-box"><label for="ssl-input" class="sr-only">Domain to check</label><input type="text" id="ssl-input" placeholder="google.com" onkeydown="if(event.key==='Enter')runSSL()" /><button onclick="runSSL()" id="ssl-btn">Check</button></div>
  <div class="tool-examples"><span onclick="pickExample('ssl-input','google.com',runSSL)">google.com</span><span onclick="pickExample('ssl-input','github.com',runSSL)">github.com</span></div>
  <div class="loader" hidden id="ssl-loader"><div class="spinner"></div><span>Checking SSL…</span></div>
  <div class="results" id="ssl-results"><div class="results-card" id="ssl-card"></div></div>

<script>
const API='/api/';
function showLoader(id){document.getElementById(id+'-loader').removeAttribute('hidden');document.getElementById(id+'-results').classList.remove('active');document.getElementById(id+'-error').classList.remove('active');document.getElementById(id+'-btn').disabled=true}
function hideLoader(id){document.getElementById(id+'-loader').setAttribute('hidden','');document.getElementById(id+'-btn').disabled=false}
function showError(id,msg){const el=document.getElementById(id+'-error');el.textContent=msg;el.classList.add('active')}
function cleanDomain(v){let d=v.trim().replace(/^https?:\/\//,'').replace(/\/.*$/,'');if(d.includes('/'))d=d.split('/')[0];return d}

async function runSSL(){const d=cleanDomain(document.getElementById('ssl-input').value);if(!d)return showError('ssl','Enter a domain.');showLoader('ssl');try{const r=await fetch(API+'?domain='+encodeURIComponent(d)+'&tool=ssl');const j=await r.json();if(!r.ok)throw new Error(j.error||'Failed.');const days=j.days_remaining||0;const cls=days>30?'st-ok':days>0?'st-warn':'st-err';const txt=j.valid?(days>30?'Valid':'Expiring '+days+'d'):'Invalid';let rows='';[['Subject',j.subject],['Issuer',j.issuer],['Valid From',j.valid_from],['Expires On',j.valid_to],['Days Remaining',days],['Serial',j.serial],['Algorithm',j.signature_algorithm],['Protocol',j.protocol]].forEach(([l,v])=>{rows+=`<div class="result-row"><span class="rl">${l}</span><span class="rv">${v||'—'}</span></div>`});document.getElementById('ssl-card').innerHTML=`<div class="result-header"><span class="domain">${d}</span><span class="status ${cls}">${txt}</span></div>${rows}`;document.getElementById('ssl-results').classList.add('active')}catch(e){showError('ssl',e.message||'Network error.')}finally{hideLoader('ssl')}}
</script>

<?php $health_check_input_id = 'ssl-input'; ?>
<?php include '../_includes/tool-health-check-cta.php'; ?>
<?php $partner_slot = 'ssl'; ?>
<?php include '../_includes/partner-next-step.php'; ?>
<?php $share_tool_name = 'ssl-checker'; ?>
<?php include "../_includes/share-button.php"; ?>
<?php
$related_learn = "/learn/what-is-ssl/";
$related_learn_title = "What Is SSL? How HTTPS Encryption Works";
?>
<?php include '../_includes/tool-learn-link.php'; ?>
<?php include '../_includes/tool-faq.php'; ?>
<?php include '../_includes/tool-editorial.php'; ?>
</div>

<?php include "../_includes/tool-sidebar.php"; ?>
</div><!-- /tool-content-wrapper -->

<?php include "../_includes/footer.php"; ?>
