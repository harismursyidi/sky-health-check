<?php
$is_tool_page = true;
$active_tool = 'ping-test';
$current_slug = 'tools';
$page_title = 'Free Ping Test / Latency Checker — sky-health-check';
$page_desc = 'Measure network latency and round-trip time to any IP or domain. Check server response time from multiple locations. Free, no signup.';
$page_url = 'https://www.example.com/ping-test/';
$canonical = 'https://www.example.com/ping-test/';
$jsonld = '{"@context":"https://schema.org","@type":"WebApplication","name":"Free Ping Test Tool","url":"https://www.example.com/ping-test/","description":"Measure network latency and round-trip time to any IP or domain. Free, no signup.","applicationCategory":"UtilitiesApplication","operatingSystem":"Any","offers":{"@type":"Offer","price":"0","priceCurrency":"USD"},"provider":{"@type":"Organization","name":"sky-health-check","url":"https://www.example.com"}}';
?>
<?php
$faq_data = [
  ['q' => "What does the ping test measure?", 'a' => "It measures the round-trip time (latency) between your browser and a target host, showing how quickly data travels to the server and back."],
  ['q' => "What is a good ping result?", 'a' => "Under 50ms is excellent, 50-100ms is good for most uses, 100-250ms is acceptable for browsing, and over 250ms may cause noticeable lag."],
  ['q' => "Can I ping any server?", 'a' => "Yes. Enter a domain or IP address. Note that some servers block ICMP or HTTP-based ping requests for security reasons."],
];
?>
<?php include '../_includes/head.php'; ?>
<?php include '../_includes/faq-schema.php'; ?>


<div class="breadcrumb"><a href="/">Home</a><span>›</span> <a href="/tools/">Tools</a><span>›</span> Ping Test</div>

<div class="tool-content-wrapper"><div class="tool-content">
  <a href="/" class="tool-back"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg> All Tools</a>
  <div class="tool-header"><h2><span class="th-icon tc10"><svg class="ico" aria-hidden="true" focusable="false"><use href="#i-speed"/></svg></span> Ping Test</h2><p class="subtitle">Measure round-trip latency to any host from our server.</p></div>
<div class="tool-desc">
<p><strong>Ping</strong> measures the round-trip time (RTT) for a small packet to travel from our server to the target host and back. Lower latency means faster response — critical for gaming, VoIP, API services, and real-time applications.</p>
<p>Common latency benchmarks: <strong>&lt;20ms</strong> excellent (same city), <strong>20-50ms</strong> good (same region), <strong>50-150ms</strong> acceptable (cross-region), <strong>150-300ms</strong> slow (intercontinental), <strong>&gt;300ms</strong> problematic.</p>
<p>Note: this ping originates from <strong>our server</strong> (our hosting server). Your actual latency will differ depending on your location.</p>
</div>
  <div class="error-box" id="ping-error"></div>
  <div class="input-box"><label for="ping-input" class="sr-only">Host to ping</label><input type="text" id="ping-input" placeholder="google.com or 8.8.8.8" onkeydown="if(event.key==='Enter')runPing()" /><button onclick="runPing()" id="ping-btn">Ping</button></div>
  <div class="tool-examples"><span onclick="pickExample('ping-input','google.com',runPing)">google.com</span><span onclick="pickExample('ping-input','1.1.1.1',runPing)">1.1.1.1</span><span onclick="pickExample('ping-input','cloudflare.com',runPing)">cloudflare.com</span></div>
  <div class="loader" hidden id="ping-loader"><div class="spinner"></div><span>Sending pings…</span></div>
  <div class="results" id="ping-results"><div class="results-card" id="ping-card"></div></div>

<script>
const API='/api/';
function showLoader(id){document.getElementById(id+'-loader').removeAttribute('hidden');document.getElementById(id+'-results').classList.remove('active');document.getElementById(id+'-error').classList.remove('active');document.getElementById(id+'-btn').disabled=true}
function hideLoader(id){document.getElementById(id+'-loader').setAttribute('hidden','');document.getElementById(id+'-btn').disabled=false}
function showError(id,msg){const el=document.getElementById(id+'-error');el.textContent=msg;el.classList.add('active')}

async function runPing(){
  const input=document.getElementById('ping-input').value.trim().replace(/^https?:\/\//,'').replace(/\/.*$/,'');
  if(!input)return showError('ping','Enter a hostname or IP address.');
  showLoader('ping');
  try{
    const r=await fetch('/api/?tool=ping&domain='+encodeURIComponent(input));
    const j=await r.json();
    if(!r.ok)throw new Error(j.error||'Ping failed.');
    const p=j.ping;
    let html=`<div class="result-header"><span class="domain">${p.host}</span><span class="status st-${p.reachable?'ok':'warn'}">${p.reachable?'Reachable':'Unreachable'}</span></div>`;
    if(p.reachable){
      const pct=Math.min(100,Math.max(0,(1-p.loss/100)*100));
      const latColor=p.avg<20?'#2ecc71':p.avg<50?'#3498db':p.avg<150?'#f39c12':'#e74c3c';
      const lossColor=pct>=100?'#2ecc71':pct>=90?'#f39c12':'#e74c3c';
      const latLabel=p.avg<20?'Excellent':p.avg<50?'Good':p.avg<150?'Acceptable':p.avg<300?'Slow':'Problematic';
      html+=`<div class="ping-summary">
        <div class="ping-stat"><span class="ping-stat-label">Avg Latency</span><span class="ping-stat-value" style="color:${latColor}">${p.avg} ms</span><span class="ping-stat-tag" style="background:${latColor}20;color:${latColor}">${latLabel}</span></div>
        <div class="ping-stat"><span class="ping-stat-label">Min / Max</span><span class="ping-stat-value">${p.min} / ${p.max} ms</span></div>
        <div class="ping-stat"><span class="ping-stat-label">Jitter</span><span class="ping-stat-value">${p.jitter} ms</span></div>
        <div class="ping-stat"><span class="ping-stat-label">Packet Loss</span><span class="ping-stat-value" style="color:${lossColor}">${p.loss}%</span><div class="ping-bar"><div class="ping-bar-fill" style="width:${pct}%;background:${lossColor}"></div></div></div>
        <div class="ping-stat"><span class="ping-stat-label">Packets</span><span class="ping-stat-value">${p.received} / ${p.total}</span></div>
      </div>`;
      if(p.samples&&p.samples.length){
        html+=`<div class="ping-chart">${p.samples.map((s,i)=>`<div class="ping-bar-v" title="Seq ${i+1}: ${s} ms" style="height:${Math.min(100,Math.max(4,s/p.max*100))}%;background:${latColor}"><span>${s}</span></div>`).join('')}</div>`;
      }
    }else{
      html+=`<div class="result-row"><span class="rl">Error</span><span class="rv">${p.error||'Host did not respond.'}</span></div>`;
    }
    document.getElementById('ping-card').innerHTML=html;
    document.getElementById('ping-results').classList.add('active');
  }catch(e){showError('ping',e.message||'Network error.');}finally{hideLoader('ping')}
}
</script>

<style>
.ping-summary{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:1rem;padding:1rem 0}
.ping-stat{display:flex;flex-direction:column;gap:4px}
.ping-stat-label{font-size:.75rem;color:var(--text2);text-transform:uppercase;letter-spacing:.5px}
.ping-stat-value{font-size:1.2rem;font-weight:700;font-family:'JetBrains Mono',monospace;color:var(--text)}
.ping-stat-tag{font-size:.7rem;padding:2px 8px;border-radius:99px;display:inline-block;width:fit-content}
.ping-bar{height:4px;background:var(--surface2);border-radius:2px;overflow:hidden;margin-top:4px}
.ping-bar-fill{height:100%;border-radius:2px;transition:width .3s}
.ping-chart{display:flex;align-items:flex-end;gap:4px;height:80px;padding:1rem 0;border-top:1px solid var(--border)}
.ping-bar-v{flex:1;min-width:24px;border-radius:4px 4px 0 0;position:relative;cursor:default;transition:height .2s;display:flex;align-items:flex-start;justify-content:center}
.ping-bar-v span{font-size:.6rem;font-weight:700;color:var(--text);padding-top:4px;opacity:0;transition:opacity .2s}
.ping-bar-v:hover span{opacity:1}
</style>

<?php $health_check_input_id = 'ping-input'; ?>
<?php include '../_includes/tool-health-check-cta.php'; ?>
<?php $share_tool_name = 'Ping Test'; ?>
<?php include "../_includes/share-button.php"; ?>
<?php include '../_includes/tool-faq.php'; ?>
<?php include '../_includes/tool-editorial.php'; ?>
</div>
<?php include "../_includes/tool-sidebar.php"; ?>
</div><!-- /tool-content-wrapper -->

<?php include "../_includes/footer.php"; ?>
