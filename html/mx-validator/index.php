<?php
$is_tool_page = true;
$active_tool = 'mx-validator';
$current_slug = 'tools';
$page_title = 'Free MX Validator — sky-health-check';
$page_desc = 'Check MX records, SPF, DKIM, and DMARC for any domain. Verify email deliverability and security in seconds. Free, no signup.';
$page_url = 'https://www.example.com/mx-validator/';
$canonical = 'https://www.example.com/mx-validator/';
$jsonld = '{"@context":"https://schema.org","@type":"WebApplication","name":"Free MX Validator","url":"https://www.example.com/mx-validator/","description":"Check MX records, SPF, DKIM, and DMARC for any domain. Verify email deliverability and security in seconds. Free, no signup.","applicationCategory":"UtilitiesApplication","operatingSystem":"Any","offers":{"@type":"Offer","price":"0","priceCurrency":"USD"},"provider":{"@type":"Organization","name":"sky-health-check","url":"https://www.example.com"}}';
?>
<?php
$faq_data = [
  ['q' => "What does the MX Validator check?", 'a' => "It looks up the MX (Mail Exchange) records for a domain to verify that email can be received and identifies the mail servers responsible."],
  ['q' => "Why does my domain show no MX records?", 'a' => "If no MX records exist, email delivery will fall back to the domain A record. For reliable email, always configure proper MX records pointing to your mail server."],
  ['q' => "Can I check MX records for any domain?", 'a' => "Yes. Enter any domain name and the tool will query its MX records and display priority and mail server details."],
];
?>
<?php include '../_includes/head.php'; ?>
<?php include '../_includes/faq-schema.php'; ?>


<div class="breadcrumb"><a href="/">Home</a><span>›</span> <a href="/tools/">Tools</a><span>›</span> MX Validator</div>

<div class="tool-content-wrapper"><div class="tool-content">
  <a href="/" class="tool-back"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg> All Tools</a>
  <div class="tool-header"><h2><span class="th-icon tc2"><svg class="ico" aria-hidden="true" focusable="false"><use href="#i-whois"/></svg></span> MX Validator</h2><p class="subtitle">Check email deliverability for any domain.</p></div>
<div class="tool-desc">
<p><strong>MX records</strong> tell the internet where to deliver email for a domain. Without valid MX records, a domain cannot receive any email — messages bounce back to the sender.</p>
<p><strong>SPF</strong> (Sender Policy Framework) is a TXT record that lists which mail servers are authorized to send email on behalf of your domain. It prevents spoofing and helps your emails pass spam filters.</p>
<p><strong>DKIM</strong> (DomainKeys Identified Mail) adds a cryptographic signature to outgoing emails. Receivers verify the signature by looking up a public key in DNS, ensuring the email wasn't tampered with in transit.</p>
<p><strong>DMARC</strong> (Domain-based Message Authentication, Reporting & Conformance) ties SPF and DKIM together with a policy — <em>none</em> (monitor only), <em>quarantine</em> (spam folder), or <em>reject</em> (bounce). It tells receivers what to do when authentication fails.</p>
<p>This tool checks all four — MX, SPF, DKIM, and DMARC — so you can quickly see if a domain is properly configured for sending and receiving email.</p>
</div>
  <div class="error-box" id="mxv-error"></div>
  <div class="input-box"><label for="mxv-input" class="sr-only">Domain to validate</label><input type="text" id="mxv-input" placeholder="gmail.com" onkeydown="if(event.key==='Enter')runMX()" /><button onclick="runMX()" id="mxv-btn">Validate</button></div>
  <div class="tool-examples"><span onclick="pickExample('mxv-input','gmail.com',runMX)">gmail.com</span><span onclick="pickExample('mxv-input','cloudflare.com',runMX)">cloudflare.com</span><span onclick="pickExample('mxv-input','yahoo.com',runMX)">yahoo.com</span></div>
  <div class="loader" hidden id="mxv-loader"><div class="spinner"></div><span>Checking MX, SPF, DKIM &amp; DMARC…</span></div>
  <div class="results" id="mxv-results"><div class="results-card" id="mxv-card"></div></div>

<script>
const API='/api/';
function showLoader(id){document.getElementById(id+'-loader').removeAttribute('hidden');document.getElementById(id+'-results').classList.remove('active');document.getElementById(id+'-error').classList.remove('active');document.getElementById(id+'-btn').disabled=true}
function hideLoader(id){document.getElementById(id+'-loader').setAttribute('hidden','');document.getElementById(id+'-btn').disabled=false}
function showError(id,msg){const el=document.getElementById(id+'-error');el.textContent=msg;el.classList.add('active')}
function cleanDomain(v){let d=v.trim().replace(/^https?:\/\//,'').replace(/\/.*$/,'');if(d.includes('@'))d=d.split('@').pop();if(d.includes('/'))d=d.split('/')[0];return d}

function badge(pass,label){return pass?`<span class="badge-pass">${label||'Pass'}</span>`:`<span class="badge-fail">${label||'Fail'}</span>`}

async function runMX(){
  const d=cleanDomain(document.getElementById('mxv-input').value);
  if(!d)return showError('mxv','Enter a domain (e.g. gmail.com).');
  showLoader('mxv');
  try{
    const r=await fetch(API+'?domain='+encodeURIComponent(d)+'&tool=mx');
    const j=await r.json();
    if(!r.ok)throw new Error(j.error||'Failed.');

    let html='';

    // MX Records
    const mx=j.mx;
    html+=`<div class="rec-group"><div class="rec-head"><span class="rec-type">MX Records</span>${badge(mx.pass,'')}</div>`;
    if(mx.records.length){
      html+=`<div class="rec-values">${mx.records.map(r=>`<div class="rec-val"><span class="rv-label">Priority ${r.pri}</span> ${r.target}</div>`).join('')}</div>`;
    } else {
      html+=`<div class="rec-values"><div class="rec-val badge-fail-inline">No MX records found — this domain cannot receive email.</div></div>`;
    }
    html+=`</div>`;

    // SPF
    const spf=j.spf;
    html+=`<div class="rec-group"><div class="rec-head"><span class="rec-type">SPF</span>${badge(spf.pass, spf.pass?'Pass':'Missing')}</div>`;
    if(spf.record){
      html+=`<div class="rec-values"><div class="rec-val" style="word-break:break-all;font-size:.85em">${escHtml(spf.record)}</div></div>`;
    } else {
      html+=`<div class="rec-values"><div class="rec-val badge-fail-inline">No SPF record found — senders may be spoofed.</div></div>`;
    }
    html+=`</div>`;

    // DKIM
    const dkim=j.dkim;
    html+=`<div class="rec-group"><div class="rec-head"><span class="rec-type">DKIM</span>${badge(dkim.found, dkim.found?'Found':'Not Found')}</div>`;
    if(dkim.found){
      html+=`<div class="rec-values"><div class="rec-val"><span class="rv-label">Selector</span> ${escHtml(dkim.selector)}</div><div class="rec-val" style="word-break:break-all;font-size:.82em">${escHtml(dkim.record)}</div></div>`;
    } else {
      html+=`<div class="rec-values"><div class="rec-val badge-fail-inline">No DKIM key found for common selectors — outgoing emails may not be signed.</div></div>`;
    }
    html+=`</div>`;

    // DMARC
    const dmarc=j.dmarc;
    const dmarcLabel=dmarc.found?(dmarc.policy==='reject'?'Reject':dmarc.policy==='quarantine'?'Quarantine':dmarc.policy||'None'):'Missing';
    const dmarcPass=dmarc.found&&(dmarc.policy==='reject'||dmarc.policy==='quarantine');
    html+=`<div class="rec-group"><div class="rec-head"><span class="rec-type">DMARC</span>${badge(dmarc.found, dmarcLabel)}</div>`;
    if(dmarc.record){
      html+=`<div class="rec-values"><div class="rec-val" style="word-break:break-all;font-size:.85em">${escHtml(dmarc.record)}</div></div>`;
    } else {
      html+=`<div class="rec-values"><div class="rec-val badge-fail-inline">No DMARC record found — receivers have no policy guidance for unauthenticated mail.</div></div>`;
    }
    html+=`</div>`;

    document.getElementById('mxv-card').innerHTML=`<div class="result-header"><span class="domain">${escHtml(d)}</span><span class="status ${mx.pass&&spf.pass&&dmarc.found&&dkim.found?'st-ok':'st-warn'}">${mx.pass&&spf.pass&&dmarc.found&&dkim.found?'All checks passed':'Issues found'}</span></div><div class="rec-grid">${html}</div>`;
    document.getElementById('mxv-results').classList.add('active');
  }catch(e){showError('mxv',e.message||'Network error.')}finally{hideLoader('mxv')}
}

function escHtml(s){const d=document.createElement('div');d.textContent=s;return d.innerHTML}
</script>

<style>
.badge-pass{background:#16a34a;color:#fff;border-radius:4px;padding:1px 8px;font-size:.8em;font-weight:600}
.badge-fail{background:#dc2626;color:#fff;border-radius:4px;padding:1px 8px;font-size:.8em;font-weight:600}
.badge-fail-inline{color:#dc2626;font-style:italic}
.rv-label{color:#64748b;margin-right:6px;font-size:.85em}
</style>

<?php $health_check_input_id = 'mxv-input'; ?>
<?php include '../_includes/tool-health-check-cta.php'; ?>
<?php $partner_slot = 'mx'; ?>
<?php include '../_includes/partner-next-step.php'; ?>
<?php $share_tool_name = 'MX Validator'; ?>
<?php include "../_includes/share-button.php"; ?>
<?php include '../_includes/tool-faq.php'; ?>
<?php include '../_includes/tool-editorial.php'; ?>
</div>
<?php include "../_includes/tool-sidebar.php"; ?>
</div><!-- /tool-content-wrapper -->

<?php include "../_includes/footer.php"; ?>
