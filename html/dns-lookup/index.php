<?php
$is_tool_page = true;
$active_tool = 'dns-lookup';
$current_slug = 'tools';
$page_title = 'Free DNS Lookup — A, MX, TXT Records — sky-health-check';
$page_desc = 'Free DNS lookup for any domain. Query A, AAAA, MX, TXT, CNAME, and NS records from authoritative servers. Instant results, no signup.';
$page_url = 'https://www.example.com/dns-lookup/';
$canonical = 'https://www.example.com/dns-lookup/';
$jsonld = '{"@context":"https://schema.org","@type":"WebApplication","name":"Free DNS Lookup Tool","url":"https://www.example.com/dns-lookup/","description":"Query DNS records for any domain — A, AAAA, MX, TXT, CNAME, NS. Real-time results from authoritative servers. Free, no signup.","applicationCategory":"UtilitiesApplication","operatingSystem":"Any","offers":{"@type":"Offer","price":"0","priceCurrency":"USD"},"provider":{"@type":"Organization","name":"sky-health-check","url":"https://www.example.com"}}';
$faq_data = [
  ['q' => 'What DNS record types can I look up?', 'a' => 'This tool queries A (IPv4), AAAA (IPv6), MX (mail), TXT, CNAME, and NS (nameserver) records for any domain in real time.'],
  ['q' => 'Why are my DNS records not showing?', 'a' => 'The domain may not have that record type configured, or DNS changes may still be propagating. Try our <a href="/dns-propagation/">DNS Propagation Checker</a> to see if updates have reached global resolvers.'],
  ['q' => 'Is DNS lookup free and private?', 'a' => 'Yes. Lookups run in real time with no account required. We do not store your queries or results.'],
];
?>
<?php include '../_includes/head.php'; ?>
<?php include '../_includes/faq-schema.php'; ?>

<div class="breadcrumb"><a href="/">Home</a><span>›</span> <a href="/tools/">Tools</a><span>›</span> DNS Lookup</div>

<div class="tool-content-wrapper"><div class="tool-content">
  <a href="/" class="tool-back"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg> All Tools</a>
  <div class="tool-header"><h2><span class="th-icon tc2"><svg class="ico" aria-hidden="true" focusable="false"><use href="#i-dns"/></svg></span> DNS Lookup</h2><p class="subtitle">Query DNS records for any hostname.</p></div>
<div class="tool-desc">
<p><strong>DNS</strong> (Domain Name System) is the phonebook of the internet. It translates domain names like <em>example.com</em> into IP addresses that computers use to communicate. Every website visit, email sent, or API call starts with a DNS lookup.</p>
<p>Several record types serve different purposes: <strong>A</strong> maps to IPv4, <strong>AAAA</strong> to IPv6, <strong>MX</strong> routes email, <strong>CNAME</strong> creates aliases, <strong>TXT</strong> stores SPF/DKIM data for email security, <strong>NS</strong> points to nameservers, and <strong>SOA</strong> holds zone admin info.</p>
<p>This tool queries all key record types for any domain — useful for troubleshooting mail delivery, verifying DNS propagation, and diagnosing connectivity issues.</p>
</div>
  <div class="error-box" id="dns-error"></div>
  <div class="input-box"><label for="dns-input" class="sr-only">Domain to look up</label><input type="text" id="dns-input" placeholder="cloudflare.com" onkeydown="if(event.key==='Enter')runDNS()" /><button onclick="runDNS()" id="dns-btn">Lookup</button></div>
  <div class="tool-examples"><span onclick="pickExample('dns-input','cloudflare.com',runDNS)">cloudflare.com</span><span onclick="pickExample('dns-input','netflix.com',runDNS)">netflix.com</span></div>
  <div class="loader" hidden id="dns-loader"><div class="spinner"></div><span>Querying DNS…</span></div>
  <div class="results" id="dns-results"><div class="results-card" id="dns-card"></div></div>

<script>
const API='/api/';
function showLoader(id){document.getElementById(id+'-loader').removeAttribute('hidden');document.getElementById(id+'-results').classList.remove('active');document.getElementById(id+'-error').classList.remove('active');document.getElementById(id+'-btn').disabled=true}
function hideLoader(id){document.getElementById(id+'-loader').setAttribute('hidden','');document.getElementById(id+'-btn').disabled=false}
function showError(id,msg){const el=document.getElementById(id+'-error');el.textContent=msg;el.classList.add('active')}
function cleanDomain(v){let d=v.trim().replace(/^https?:\/\//,'').replace(/\/.*$/,'');if(d.includes('/'))d=d.split('/')[0];return d}

async function runDNS(){const d=cleanDomain(document.getElementById('dns-input').value);if(!d)return showError('dns','Enter a hostname.');showLoader('dns');try{const r=await fetch(API+'?domain='+encodeURIComponent(d)+'&tool=dns');const j=await r.json();if(!r.ok)throw new Error(j.error||'Failed.');let groups='';let total=0;const labels={A:'A (IPv4)',AAAA:'AAAA (IPv6)',MX:'MX (Mail)',TXT:'TXT',CNAME:'CNAME',NS:'NS (Nameserver)'};['A','AAAA','MX','TXT','CNAME','NS'].forEach(t=>{const recs=j.records[t];if(recs&&recs.length){total+=recs.length;groups+=`<div class="rec-group"><div class="rec-head"><span class="rec-type">${labels[t]||t}</span><span class="rec-count">${recs.length}</span></div><div class="rec-values">${recs.map(v=>`<div class="rec-val">${v}</div>`).join('')}</div></div>`}});if(!groups)groups='<div class="result-row"><span class="rl">No records</span><span class="rv">—</span></div>';document.getElementById('dns-card').innerHTML=`<div class="result-header"><span class="domain">${d}</span><span class="status st-ok">${total} records</span></div><div class="rec-grid">${groups}</div>`;document.getElementById('dns-results').classList.add('active')}catch(e){showError('dns',e.message||'Network error.')}finally{hideLoader('dns')}}
</script>

<?php $health_check_input_id = 'dns-input'; ?>
<?php include '../_includes/tool-health-check-cta.php'; ?>
<?php $share_tool_name = 'dns-lookup'; ?>
<?php include "../_includes/share-button.php"; ?>
<?php
$related_learn = "/learn/what-is-dns/";
$related_learn_title = "What Is DNS? The Internet Phonebook";
?>
<?php include '../_includes/tool-learn-link.php'; ?>
<?php include '../_includes/tool-faq.php'; ?>
<?php include '../_includes/tool-editorial.php'; ?>
</div>

<?php include "../_includes/tool-sidebar.php"; ?>
</div><!-- /tool-content-wrapper -->

<?php include "../_includes/footer.php"; ?>