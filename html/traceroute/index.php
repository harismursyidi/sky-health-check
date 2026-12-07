<?php
$is_tool_page = true;
$active_tool = 'traceroute';
$current_slug = 'tools';
$page_title = 'Free Traceroute — Network Path Visualizer — sky-health-check';
$page_desc = 'Trace the network path to any host — hop by hop with latency and DNS info. Visualize routing, identify bottlenecks, and troubleshoot connectivity. Free, no signup.';
$page_url = 'https://www.example.com/traceroute/';
$canonical = 'https://www.example.com/traceroute/';
$jsonld = '{"@context":"https://schema.org","@type":"WebApplication","name":"Free Traceroute Tool","url":"https://www.example.com/traceroute/","description":"Trace the network path to any host — hop by hop with latency and DNS info. Visualize routing, identify bottlenecks, and troubleshoot connectivity. Free, no signup.","applicationCategory":"UtilitiesApplication","operatingSystem":"Any","offers":{"@type":"Offer","price":"0","priceCurrency":"USD"},"provider":{"@type":"Organization","name":"sky-health-check","url":"https://www.example.com"}}';
?>
<?php
$faq_data = [
  ['q' => "What does a traceroute show?", 'a' => "A traceroute maps the network path between your location and a target host, showing each hop (router) along the way and the latency at each step."],
  ['q' => "Why do some hops show asterisks?", 'a' => "Asterisks mean the router at that hop did not respond within the timeout. This is common and does not necessarily indicate a problem with the final destination."],
  ['q' => "Can I traceroute any host?", 'a' => "Yes. Enter a domain or IP address. Some networks block traceroute packets, which may result in incomplete paths."],
];
?>
<?php include '../_includes/head.php'; ?>
<?php include '../_includes/faq-schema.php'; ?>


<div class="breadcrumb"><a href="/">Home</a><span>›</span> <a href="/tools/">Tools</a><span>›</span> Traceroute</div>

<div class="tool-content-wrapper"><div class="tool-content">
  <a href="/" class="tool-back"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg> All Tools</a>
  <div class="tool-header"><h2><span class="th-icon tc2"><svg class="ico" aria-hidden="true" focusable="false"><use href="#i-speed"/></svg></span> Traceroute</h2><p class="subtitle">Map the network path to any destination.</p></div>
<div class="tool-desc">
<p><strong>Traceroute</strong> maps the network path packets take to reach a destination, hop by hop. It sends probes with incrementing TTL (Time-To-Live) values; each router along the path decrements the TTL and returns an ICMP "time exceeded" when it hits zero, revealing each intermediate hop.</p>
<p>Use this tool to <strong>troubleshoot network connectivity</strong> — identify where packets are being dropped, discover high-latency hops, understand routing paths between networks, and diagnose DNS resolution issues at each hop. It's essential for debugging slow websites, VPN connections, and multi-network architectures.</p>
<p>The trace runs from our server location — results may differ from your local network due to geographic routing differences.</p>
</div>
  <div class="error-box" id="tr-error"></div>
  <div class="input-box"><label for="tr-input" class="sr-only">Host or IP to trace</label><input type="text" id="tr-input" placeholder="google.com" onkeydown="if(event.key==='Enter')runTraceroute()" /><button onclick="runTraceroute()" id="tr-btn">Trace</button></div>
  <div class="tool-examples"><span onclick="pickExample('tr-input','google.com',runTraceroute)">google.com</span><span onclick="pickExample('tr-input','cloudflare.com',runTraceroute)">cloudflare.com</span><span onclick="pickExample('tr-input','github.com',runTraceroute)">github.com</span></div>
  <div class="loader" hidden id="tr-loader"><div class="spinner"></div><span id="tr-loader-msg">Tracing route… this may take 30-60 seconds.</span></div>
  <div class="results" id="tr-results"><div class="results-card" id="tr-card"></div></div>

<script>
const API='/api/';
function showLoader(id){document.getElementById(id+'-loader').removeAttribute('hidden');document.getElementById(id+'-results').classList.remove('active');document.getElementById(id+'-error').classList.remove('active');document.getElementById(id+'-btn').disabled=true}
function hideLoader(id){document.getElementById(id+'-loader').setAttribute('hidden','');document.getElementById(id+'-btn').disabled=false}
function showError(id,msg){const el=document.getElementById(id+'-error');el.textContent=msg;el.classList.add('active')}

function countryFlag(code){if(!code||code.length!==2)return '';const pts=[...code.toUpperCase()].map(c=>127397+c.charCodeAt(0));return String.fromCodePoint(...pts)}
async function runTraceroute(){const host=document.getElementById('tr-input').value.trim();if(!host)return showError('tr','Enter a hostname or IP address.');showLoader('tr');
// Progress updates while waiting
const msgs=['Tracing route… this may take 30-60 seconds.','Contacting network hops…','Still tracing — each hop has a 2s timeout…','Almost there…'];
let mi=0;const iv=setInterval(()=>{mi=(mi+1)%msgs.length;document.getElementById('tr-loader-msg').textContent=msgs[mi]},8000);
try{const r=await fetch(API+'?tool=traceroute&host='+encodeURIComponent(host));const j=await r.json();if(!r.ok)throw new Error(j.error||'Trace failed.');
let hopsHtml='';const hops=j.hops||[];const maxAvg=Math.max(...hops.map(h=>h.avg||0),1);
hops.forEach(h=>{const noResp=h.latency[0]===null;const avg=h.avg||0;const pct=Math.round((avg/maxAvg)*100);const barStyle=noResp?'':'width:'+Math.max(pct,2)+'%';const dns=h.dns?'<div class="hop-dns">'+h.dns+'</div>':'';
const loc=h.country?(countryFlag(h.countryCode)+' '+(h.city?h.city+', ':'')+h.country):'—';
const net=h.datacenter?('<span class="hop-dc">DC: '+h.datacenter+'</span>'):(h.isp||h.org||'—');
const latCells=h.latency.map(l=>'<td>'+(l!==null?l+'ms':'*')+'</td>').join('');
hopsHtml+=`<div class="hop-row${noResp?' hop-timeout':''}">
  <div class="hop-num">${h.hop}</div>
  <div class="hop-timeline"><div class="hop-dot"></div>${h.hop<hops.length?'<div class="hop-line"></div>':''}</div>
  <div class="hop-info"><div class="hop-ip">${h.ip||'*'}</div>${dns}</div>
  <div class="hop-location">${loc}</div>
  <div class="hop-network">${net}</div>
  <div class="hop-latencies"><table><tr><th>1</th><th>2</th><th>3</th></tr><tr>${latCells}</tr></table></div>
  <div class="hop-bar-wrap"><div class="hop-bar" style="${barStyle}"></div></div>
  <div class="hop-avg">${noResp?'Timeout':avg+'ms'}</div>
</div>`});
const loss=j.packet_loss!==undefined?j.packet_loss+'%':'—';
const avgLat=j.avg_latency!==undefined?j.avg_latency+'ms':'—';
document.getElementById('tr-card').innerHTML=`<div class="result-header"><span class="domain">${host}</span><span class="status st-ok">${j.total_hops} hops</span></div>
<div class="tr-summary"><div class="tr-stat"><span class="tr-stat-label">Total Hops</span><span class="tr-stat-value">${j.total_hops}</span></div><div class="tr-stat"><span class="tr-stat-label">Avg Latency</span><span class="tr-stat-value">${avgLat}</span></div><div class="tr-stat"><span class="tr-stat-label">Packet Loss</span><span class="tr-stat-value">${loss}</span></div></div>
<div class="hops-list">${hopsHtml}</div><div class="tr-note">⚠️ Results are from our server location and may differ from your local network path.</div>`;
document.getElementById('tr-results').classList.add('active')}catch(e){showError('tr',e.message||'Network error.')}finally{clearInterval(iv);hideLoader('tr')}}
</script>

<style>
.tr-summary{display:flex;gap:1.5rem;flex-wrap:wrap;margin:1rem 0 1.5rem;padding:1rem;background:var(--surface2);border-radius:8px}
.tr-stat{flex:1;min-width:100px;text-align:center}
.tr-stat-label{display:block;font-size:.75rem;color:var(--text2);margin-bottom:.25rem}
.tr-stat-value{display:block;font-size:1.25rem;font-weight:700;color:var(--text)}
.hops-list{display:flex;flex-direction:column;gap:0}
.hop-row{display:flex;align-items:center;gap:.75rem;padding:.6rem .75rem;border-bottom:1px solid var(--border);font-size:.875rem}
.hop-row:hover{background:var(--surface2)}
.hop-row.hop-timeout{opacity:.6}
.hop-num{width:2rem;text-align:center;font-weight:700;color:var(--cyan);font-size:.8rem;flex-shrink:0}
.hop-timeline{display:flex;flex-direction:column;align-items:center;width:1.5rem;flex-shrink:0;position:relative}
.hop-dot{width:12px;height:12px;border-radius:50%;background:var(--cyan);border:2px solid var(--surface);box-shadow:0 0 0 2px var(--cyan);z-index:1}
.hop-line{position:absolute;top:14px;width:2px;height:calc(100% + 4px);background:var(--border)}
.hop-ip{font-family:monospace;font-weight:600;color:var(--text);font-size:.85rem}
.hop-dns{font-size:.75rem;color:var(--text2);margin-top:.1rem;max-width:180px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.hop-location{font-size:.78rem;color:var(--text);min-width:120px;max-width:160px;flex-shrink:0}
.hop-network{font-size:.78rem;color:var(--text2);min-width:100px;max-width:180px;flex-shrink:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.hop-dc{color:var(--cyan2);font-weight:600}
.hop-latencies table{width:100%;border-collapse:collapse}
.hop-latencies th{font-size:.65rem;color:var(--text2);font-weight:400;text-align:center;padding:0 .25rem}
.hop-latencies td{font-family:monospace;font-size:.8rem;text-align:center;padding:.15rem .25rem;color:var(--text)}
.hop-bar-wrap{width:100px;height:6px;background:var(--surface2);border-radius:3px;overflow:hidden;flex-shrink:0}
.hop-bar{height:100%;background:linear-gradient(90deg,var(--cyan),var(--violet));border-radius:3px;transition:width .3s}
.hop-avg{font-weight:700;min-width:60px;text-align:right;flex-shrink:0;color:var(--text)}
.hop-timeout .hop-dot{background:var(--rose);box-shadow:0 0 0 2px var(--rose)}
.hop-timeout .hop-bar{background:var(--rose)}
.tr-note{margin-top:1rem;padding:.75rem 1rem;background:var(--amber-dim);color:var(--amber);border:1px solid rgba(245,158,11,0.2);border-radius:var(--radius);font-size:.8rem;line-height:1.4}
</style>

<?php $health_check_input_id = 'tr-input'; ?>
<?php include '../_includes/tool-health-check-cta.php'; ?>
<?php $share_tool_name = 'Traceroute'; ?>
<?php include "../_includes/share-button.php"; ?>
<?php include '../_includes/tool-faq.php'; ?>
<?php include '../_includes/tool-editorial.php'; ?>
</div>
<?php include "../_includes/tool-sidebar.php"; ?>
</div><!-- /tool-content-wrapper -->

<?php include "../_includes/footer.php"; ?>