<?php
$is_tool_page = true;
$active_tool = 'ip-geolocation';
$current_slug = 'tools';
$page_title = 'Free IP Geolocation Tool — sky-health-check';
$page_desc = 'Find location, ISP, ASN, timezone of any IP address. Free, instant, no signup required.';
$page_url = 'https://www.example.com/ip-geolocation/';
$canonical = 'https://www.example.com/ip-geolocation/';
$jsonld = '{"@context":"https://schema.org","@type":"WebApplication","name":"Free IP Geolocation Tool","url":"https://www.example.com/ip-geolocation/","description":"Find location, ISP, ASN, timezone of any IP address. Free, instant, no signup required.","applicationCategory":"UtilitiesApplication","operatingSystem":"Any","offers":{"@type":"Offer","price":"0","priceCurrency":"USD"},"provider":{"@type":"Organization","name":"sky-health-check","url":"https://www.example.com"}}';
?>
<?php
$faq_data = [
  ['q' => 'How accurate is IP geolocation?', 'a' => 'Country-level data is usually reliable. City-level estimates can be wrong for mobile carriers, VPNs, and anycast addresses.'],
  ['q' => 'Can I look up any IP?', 'a' => 'Yes — public IPv4/IPv6 addresses. Results come from geolocation datasets and may lag brand-new allocations.'],
  ['q' => 'Does this show a user\'s exact location?', 'a' => 'No. It is not GPS. It estimates network location associated with the IP, which can be a data center far from the person.'],
];
?>
<?php include '../_includes/head.php'; ?>
<?php include '../_includes/faq-schema.php'; ?>

<div class="breadcrumb"><a href="/">Home</a><span>›</span> <a href="/tools/">Tools</a><span>›</span> IP Geolocation</div>

<div class="tool-content-wrapper"><div class="tool-content">
  <a href="/" class="tool-back"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg> All Tools</a>
  <div class="tool-header"><h2><span class="th-icon tc6"><svg class="ico" aria-hidden="true" focusable="false"><use href="#i-geo"/></svg></span> IP Geolocation</h2><p class="subtitle">Find location, ISP, and ASN of any IP.</p></div>
<div class="tool-desc">
<p><strong>IP geolocation</strong> maps an IP address to an approximate physical location using databases compiled from regional internet registries and ISP records. Results include country, region, city, coordinates, timezone, and network provider.</p>
<p>Common uses include fraud detection (flagging transactions from unexpected locations), content localization, enforcing regional licensing restrictions, and tracing network routing issues.</p>
<p><strong>Keep in mind:</strong> results reflect the ISP's infrastructure location, not the end user's exact position. VPNs, proxies, and Tor can obscure actual locations. This tool provides the best available geolocation data for any IP.</p>
</div>
  <div class="error-box" id="geo-error"></div>
  <div class="input-box"><label for="geo-input" class="sr-only">IP address to locate</label><input type="text" id="geo-input" placeholder="8.8.8.8" onkeydown="if(event.key==='Enter')runGeo()" /><button onclick="runGeo()" id="geo-btn">Locate</button></div>
  <div class="tool-examples"><span onclick="pickExample('geo-input','8.8.8.8',runGeo)">8.8.8.8</span><span onclick="pickExample('geo-input','1.1.1.1',runGeo)">1.1.1.1</span></div>
  <div class="loader" hidden id="geo-loader"><div class="spinner"></div><span>Looking up…</span></div>
  <div class="results" id="geo-results"><div class="results-card" id="geo-card"></div></div>

<script>
const API='/api/';
function showLoader(id){document.getElementById(id+'-loader').removeAttribute('hidden');document.getElementById(id+'-results').classList.remove('active');document.getElementById(id+'-error').classList.remove('active');document.getElementById(id+'-btn').disabled=true}
function hideLoader(id){document.getElementById(id+'-loader').setAttribute('hidden','');document.getElementById(id+'-btn').disabled=false}
function showError(id,msg){const el=document.getElementById(id+'-error');el.textContent=msg;el.classList.add('active')}

async function runGeo(){const ip=document.getElementById('geo-input').value.trim();if(!ip)return showError('geo','Enter an IP.');showLoader('geo');try{const r=await fetch(API+'?ip='+encodeURIComponent(ip)+'&tool=geo');const j=await r.json();if(!r.ok)throw new Error(j.error||'Failed.');const loc=j.location,net=j.network;let rows=`<div class="result-row"><span class="rl">Country</span><span class="rv">${loc.country}</span></div><div class="result-row"><span class="rl">Region</span><span class="rv">${loc.region}</span></div><div class="result-row"><span class="rl">City</span><span class="rv">${loc.city}</span></div><div class="result-row"><span class="rl">ZIP</span><span class="rv">${loc.zip}</span></div><div class="result-row"><span class="rl">Coordinates</span><span class="rv">${loc.lat}, ${loc.lon}</span></div><div class="result-row"><span class="rl">Timezone</span><span class="rv">${loc.timezone}</span></div><div class="result-row"><span class="rl">ISP</span><span class="rv">${net.isp}</span></div><div class="result-row"><span class="rl">Organization</span><span class="rv">${net.org}</span></div><div class="result-row"><span class="rl">ASN</span><span class="rv">${net.as}</span></div>`;document.getElementById('geo-card').innerHTML=`<div class="result-header"><span class="domain">${j.ip}</span><span class="status st-ok">${loc.city}, ${loc.country}</span></div>${rows}`;document.getElementById('geo-results').classList.add('active')}catch(e){showError('geo',e.message||'Network error.')}finally{hideLoader('geo')}}
</script>

<?php $health_check_input_id = 'geo-input'; ?>
<?php include '../_includes/tool-health-check-cta.php'; ?>
<?php $share_tool_name = 'ip-geolocation'; ?>
<?php include "../_includes/share-button.php"; ?>
<?php
$related_learn = "/learn/ip-geolocation-explained/";
$related_learn_title = "IP Geolocation Explained";
?>
<?php include '../_includes/tool-learn-link.php'; ?>
<?php include '../_includes/tool-faq.php'; ?>
<?php include '../_includes/tool-editorial.php'; ?>
</div>

<?php include "../_includes/tool-sidebar.php"; ?>
</div><!-- /tool-content-wrapper -->

<?php include "../_includes/footer.php"; ?>