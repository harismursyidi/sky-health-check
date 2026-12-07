<?php
$noindex = true;
$is_tool_page = true;
$active_tool = 'my-ip';
$current_slug = 'tools';
$page_title = 'What Is My IP — Check IP Address & Geolocation — sky-health-check';
$page_desc = 'Check your public IP address, IPv4/IPv6 type, geolocation, browser info, and connection details. Free, instant.';
$page_url = 'https://www.example.com/my-ip/';
$canonical = 'https://www.example.com/my-ip/';
$jsonld = '{"@context":"https://schema.org","@type":"WebApplication","name":"What Is My IP","url":"https://www.example.com/my-ip/","description":"Check your public IP address, geolocation, browser info, and connection details. Free, instant.","applicationCategory":"UtilitiesApplication","operatingSystem":"Any","offers":{"@type":"Offer","price":"0","priceCurrency":"USD"},"provider":{"@type":"Organization","name":"sky-health-check","url":"https://www.example.com"}}';
?>
<?php
$faq_data = [
  ['q' => "How does this tool find my IP?", 'a' => "It uses a server-side lookup to detect your public IP address as seen by the internet, which is different from your local network IP."],
  ['q' => "Does this show IPv4 or IPv6?", 'a' => "It shows whichever protocol your connection uses. If your ISP supports both IPv4 and IPv6, it will display the one in active use for this request."],
  ['q' => "Can someone find my location from my IP?", 'a' => "An IP address can reveal an approximate city-level location but not a precise address. Use a VPN if you want to hide your IP location."],
];
?>
<?php include '../_includes/head.php'; ?>
<?php include '../_includes/faq-schema.php'; ?>


<div class="breadcrumb"><a href="/">Home</a><span>›</span> <a href="/tools/">Tools</a><span>›</span> What's My IP</div>

<div class="tool-content-wrapper"><div class="tool-content">
  <a href="/" class="tool-back"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg> All Tools</a>
  <div class="tool-header"><h2><span class="th-icon tc3"><svg class="ico" aria-hidden="true" focusable="false"><use href="#i-geo"/></svg></span> What's My IP</h2><p class="subtitle">Your public IP address, geolocation, browser info, and connection details.</p></div>
<div class="tool-desc">
<p>Your <strong>IP address</strong> is a unique number assigned to your device on the internet. <strong>IPv4</strong> addresses (like 192.168.1.1) are 32-bit and running out, while <strong>IPv6</strong> addresses are 128-bit and provide virtually unlimited addresses. Knowing your IP helps with <strong>network troubleshooting</strong>, <strong>VPN verification</strong> (checking if your IP changes), <strong>geolocation checks</strong>, and <strong>security audits</strong>.</p>
</div>

  <div id="ip-loading" class="ip-loading">Detecting your IP address…</div>

  <div id="ip-results" style="display:none">
    <div class="ip-main-card">
      <div class="ip-big" id="ip-address">—</div>
      <div class="ip-badges"><span class="ip-badge" id="ip-version">IPv4</span><span class="ip-badge" id="ip-type">Public</span></div>
      <button class="hash-copy" onclick="navigator.clipboard.writeText(document.getElementById('ip-address').textContent).then(()=>{this.querySelector('.copy-label').textContent='Copied!';setTimeout(()=>this.querySelector('.copy-label').textContent='Copy',1500)})"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg><span class="copy-label">Copy</span></button>
    </div>

    <div class="ip-sections">
      <div class="ip-section" id="geo-section">
        <h3>Geolocation</h3>
        <div class="ip-details" id="geo-details"></div>
      </div>
      <div class="ip-section">
        <h3>Browser & Device</h3>
        <div class="ip-details" id="browser-details"></div>
      </div>
      <div class="ip-section" id="conn-section">
        <h3>Connection Info</h3>
        <div class="ip-details" id="conn-details"></div>
      </div>
    </div>

    <div class="ip-map-section" id="map-section" style="display:none">
      <h3>Approximate Location</h3>
      <iframe id="ip-map" width="100%" height="350" style="border:1px solid var(--border);border-radius:8px" loading="lazy" referrerpolicy="no-referrer" title="Map"></iframe>
      <p class="map-note">📍 Map shows approximate location based on IP geolocation — not your exact position.</p>
    </div>
  </div>

<style>
.ip-loading{text-align:center;padding:2rem;color:var(--text2);font-size:1rem}
.ip-main-card{background:var(--surface);border:1px solid var(--border);border-radius:12px;padding:1.5rem;text-align:center;margin-bottom:1.5rem;position:relative}
.ip-big{font-size:2rem;font-weight:700;font-family:'JetBrains Mono',monospace;color:var(--text);margin-bottom:.75rem;word-break:break-all}
.ip-badges{display:flex;justify-content:center;gap:.5rem;margin-bottom:.75rem}
.ip-badge{font-size:.75rem;padding:3px 10px;border-radius:20px;font-weight:600;background:rgba(108,99,255,.15);color:var(--cyan)}
.hash-copy{position:absolute;top:1rem;right:1rem;display:flex;align-items:center;gap:4px;background:none;border:1px solid var(--border);color:var(--text2);padding:5px 10px;border-radius:6px;cursor:pointer;font-size:.78rem;transition:.2s}
.hash-copy:hover{color:var(--cyan2);border-color:var(--cyan)}
.ip-sections{display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:1rem;margin-bottom:1.5rem}
.ip-section{background:var(--surface);border:1px solid var(--border);border-radius:8px;padding:1rem}
.ip-section h3{font-size:.8rem;color:var(--text2);text-transform:uppercase;letter-spacing:.5px;margin:0 0 .75rem;font-weight:600}
.ip-details{display:flex;flex-direction:column;gap:.5rem}
.ip-row{display:flex;justify-content:space-between;align-items:center;font-size:.88rem;gap:.5rem}
.ip-row-label{color:var(--text2);flex-shrink:0}
.ip-row-value{color:var(--text);text-align:right;font-family:'JetBrains Mono',monospace;font-size:.82rem;word-break:break-all}
.ip-map-section{margin-bottom:1.5rem}
.ip-map-section h3{font-size:.8rem;color:var(--text2);text-transform:uppercase;letter-spacing:.5px;margin:0 0 .75rem;font-weight:600}
.map-note{font-size:.78rem;color:var(--text2);margin-top:.5rem}
</style>

<script>
async function detectIP(){
  try{
    const resp=await fetch('/api/?tool=ip');
    const data=await resp.json();
    document.getElementById('ip-address').textContent=data.ip||'—';
    const ip=data.ip||'';
    document.getElementById('ip-version').textContent=ip.includes(':')?'IPv6':'IPv4';

    // Fetch geo
    try{
      const geoResp=await fetch('/api/?tool=geo&ip='+encodeURIComponent(ip));
      const geo=await geoResp.json();
      const gd=document.getElementById('geo-details');
      gd.innerHTML='';
      const fields=[
        ['Country',geo.country||'—'],
        ['Region',geo.region||'—'],
        ['City',geo.city||'—'],
        ['ISP',geo.isp||'—'],
        ['ASN',geo.asn||'—'],
        ['Timezone',geo.timezone||'—'],
        ['Coords',geo.lat&&geo.lon?geo.lat+', '+geo.lon:'—']
      ];
      fields.forEach(([l,v])=>{gd.innerHTML+='<div class="ip-row"><span class="ip-row-label">'+l+'</span><span class="ip-row-value">'+escapeHtml(v)+'</span></div>'});

      if(geo.lat&&geo.lon){
        const mapSection=document.getElementById('map-section');
        mapSection.style.display='block';
        const pad=.05;
        document.getElementById('ip-map').src='https://www.openstreetmap.org/export/embed.html?bbox='+(geo.lon-pad)+','+(geo.lat-pad)+','+(geo.lon+pad)+','+(geo.lat+pad)+'&layer=mapnik&marker='+geo.lat+','+geo.lon;
      }
    }catch(e){}

    // Browser info
    const bd=document.getElementById('browser-details');
    bd.innerHTML='';
    const ua=navigator.userAgent;
    let browser='Unknown',os='Unknown',device='Desktop';
    if(ua.includes('Firefox/'))browser='Firefox';
    else if(ua.includes('Edg/'))browser='Microsoft Edge';
    else if(ua.includes('Chrome/'))browser='Chrome';
    else if(ua.includes('Safari/')&&!ua.includes('Chrome'))browser='Safari';
    else if(ua.includes('Opera')||ua.includes('OPR/'))browser='Opera';

    if(ua.includes('Windows'))os='Windows';
    else if(ua.includes('Mac OS'))os='macOS';
    else if(ua.includes('Linux')&&!ua.includes('Android'))os='Linux';
    else if(ua.includes('Android'))os='Android';
    else if(ua.includes('iPhone')||ua.includes('iPad'))os='iOS';

    if(/Mobi|Android|iPhone/i.test(ua))device='Mobile';
    else if(/iPad|Tablet/i.test(ua))device='Tablet';

    const lang=navigator.language||'—';
    const cookies=navigator.cookieEnabled?'Enabled':'Disabled';
    const doNotTrack=navigator.doNotTrack==='1'?'Enabled':'Disabled';
    [['Browser',browser],['OS',os],['Device',device],['Language',lang],['Cookies',cookies],['Do Not Track',doNotTrack]].forEach(([l,v])=>{bd.innerHTML+='<div class="ip-row"><span class="ip-row-label">'+l+'</span><span class="ip-row-value">'+escapeHtml(v)+'</span></div>'});

    // Connection info
    const cd=document.getElementById('conn-details');
    cd.innerHTML='';
    const conn=navigator.connection||navigator.mozConnection||null;
    const connType=conn?conn.effectiveType||'—':'—';
    const downlink=conn?conn.downlink+' Mbps':'—';
    const online=navigator.onLine?'Online':'Offline';
    const protocol=location.protocol.replace(':','').toUpperCase();
    const secure=location.protocol==='https:'?'Yes':'No';
    [['Status',online],['Protocol',protocol],['HTTPS',secure],['Connection',connType],['Downlink',downlink]].forEach(([l,v])=>{cd.innerHTML+='<div class="ip-row"><span class="ip-row-label">'+l+'</span><span class="ip-row-value">'+escapeHtml(v)+'</span></div>'});

    document.getElementById('ip-loading').style.display='none';
    document.getElementById('ip-results').style.display='block';
  }catch(e){
    document.getElementById('ip-loading').textContent='Failed to detect IP. Please try again.';
  }
}

function escapeHtml(s){return s.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;')}

detectIP();
</script>

<?php $share_tool_name = 'My IP'; ?>
<?php include "../_includes/share-button.php"; ?>
</div>
<?php include "../_includes/tool-sidebar.php"; ?>
</div><!-- /tool-content-wrapper -->

<?php include "../_includes/footer.php"; ?>
