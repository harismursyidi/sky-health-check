<?php
$noindex = true;
$is_tool_page = true;
$active_tool = 'qr-generator';
$current_slug = 'tools';
$page_title = 'Free QR Code Generator — sky-health-check';
$page_desc = 'Generate QR codes for URLs, text, WiFi networks, and email. Customizable size, colors, and error correction. Free, runs entirely in your browser.';
$page_url = 'https://www.example.com/qr-generator/';
$canonical = 'https://www.example.com/qr-generator/';
$jsonld = '{"@context":"https://schema.org","@type":"WebApplication","name":"Free QR Code Generator","url":"https://www.example.com/qr-generator/","description":"Generate QR codes for URLs, text, WiFi, and email. Customizable size, colors, and error correction. Free, runs in your browser.","applicationCategory":"UtilitiesApplication","operatingSystem":"Any","offers":{"@type":"Offer","price":"0","priceCurrency":"USD"},"provider":{"@type":"Organization","name":"sky-health-check","url":"https://www.example.com"}}';
?>
<?php
$faq_data = [
  ['q' => "What types of content can I encode in a QR code?", 'a' => "You can create QR codes for URLs, plain text, email addresses, phone numbers, WiFi credentials, and vCard contact information."],
  ['q' => "Can I customize the QR code appearance?", 'a' => "Yes. You can customize foreground and background colors, adjust the output size, and choose error correction level before downloading as PNG."],
  ['q' => "Are the QR codes stored on your server?", 'a' => "No. QR codes are generated in your browser and rendered as SVGs. No data is sent to or stored on any server."],
];
?>
<?php include '../_includes/head.php'; ?>
<?php include '../_includes/faq-schema.php'; ?>


<div class="breadcrumb"><a href="/">Home</a><span>›</span> <a href="/tools/">Tools</a><span>›</span> QR Code Generator</div>

<div class="tool-content-wrapper"><div class="tool-content">
  <a href="/" class="tool-back"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg> All Tools</a>
  <div class="tool-header"><h2><span class="th-icon tc7"><svg class="ico" aria-hidden="true" focusable="false"><use href="#i-screenshot"/></svg></span> QR Code Generator</h2><p class="subtitle">Generate custom QR codes for URLs, text, WiFi networks, and email. Runs entirely in your browser.</p></div>
<div class="tool-desc">
<p><strong>QR codes</strong> (Quick Response codes) are two-dimensional barcodes that can be scanned by smartphones to quickly access information. Common uses include <strong>sharing URLs</strong> (website links, app downloads), <strong>WiFi network credentials</strong> (scan to connect), <strong>contact details</strong> (vCard), <strong>event ticketing</strong>, and <strong>payment links</strong>.</p>
<p>All QR code generation happens entirely in your browser — nothing is sent to any server. You can customize the <strong>size</strong>, <strong>foreground/background colors</strong>, and <strong>error correction level</strong> (higher levels allow the code to be scanned even when partially damaged or covered).</p>
</div>

  <div class="qr-tabs">
    <button class="qr-tab active" data-tab="url" onclick="switchTab('url')">URL</button>
    <button class="qr-tab" data-tab="text" onclick="switchTab('text')">Text</button>
    <button class="qr-tab" data-tab="wifi" onclick="switchTab('wifi')">WiFi</button>
    <button class="qr-tab" data-tab="email" onclick="switchTab('email')">Email</button>
  </div>

  <div class="qr-tab-content active" id="tab-url">
    <label class="qr-label">URL</label>
    <input type="url" id="qr-url" class="qr-input" placeholder="https://example.com" oninput="scheduleQR()">
  </div>
  <div class="qr-tab-content" id="tab-text">
    <label class="qr-label">Text</label>
    <textarea id="qr-text" class="qr-textarea" rows="3" placeholder="Enter any text…" oninput="scheduleQR()"></textarea>
  </div>
  <div class="qr-tab-content" id="tab-wifi">
    <div class="qr-wifi-fields">
      <div><label class="qr-label">SSID (Network Name)</label><input type="text" id="qr-wifi-ssid" class="qr-input" placeholder="MyWiFi" oninput="scheduleQR()"></div>
      <div><label class="qr-label">Password</label><input type="text" id="qr-wifi-pass" class="qr-input" placeholder="password" oninput="scheduleQR()"></div>
      <div><label class="qr-label">Encryption</label><select id="qr-wifi-enc" class="qr-select" onchange="scheduleQR()"><option value="WPA">WPA/WPA2</option><option value="WEP">WEP</option><option value="">None</option></select></div>
    </div>
  </div>
  <div class="qr-tab-content" id="tab-email">
    <div class="qr-wifi-fields">
      <div><label class="qr-label">Email</label><input type="email" id="qr-email" class="qr-input" placeholder="you@example.com" oninput="scheduleQR()"></div>
      <div><label class="qr-label">Subject</label><input type="text" id="qr-subject" class="qr-input" placeholder="Subject" oninput="scheduleQR()"></div>
      <div><label class="qr-label">Body</label><textarea id="qr-body" class="qr-textarea" rows="2" placeholder="Body text" oninput="scheduleQR()"></textarea></div>
    </div>
  </div>

  <div class="qr-options">
    <div class="qr-opt-row">
      <div class="qr-opt">
        <label>Size</label>
        <select id="qr-size" onchange="generateQR()">
          <option value="128">128 × 128</option>
          <option value="256" selected>256 × 256</option>
          <option value="384">384 × 384</option>
          <option value="512">512 × 512</option>
        </select>
      </div>
      <div class="qr-opt">
        <label>Error Correction</label>
        <select id="qr-ec" onchange="generateQR()">
          <option value="L">Low (L) — 7%</option>
          <option value="M" selected>Medium (M) — 15%</option>
          <option value="Q">Quartile (Q) — 25%</option>
          <option value="H">High (H) — 30%</option>
        </select>
      </div>
    </div>
    <div class="qr-opt-row">
      <div class="qr-opt color-opt">
        <label>Foreground</label>
        <input type="color" id="qr-fg" value="#000000" onchange="generateQR()">
      </div>
      <div class="qr-opt color-opt">
        <label>Background</label>
        <input type="color" id="qr-bg" value="#ffffff" onchange="generateQR()">
      </div>
    </div>
  </div>

  <div class="qr-output" id="qr-output-section">
    <div class="qr-code-wrap" id="qr-canvas-wrap">
      <canvas id="qr-canvas"></canvas>
    </div>
    <div class="qr-actions">
      <button class="hash-copy" onclick="downloadQR()"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg><span class="copy-label">Download PNG</span></button>
    </div>
  </div>

<style>
.qr-tabs{display:flex;gap:0;border-bottom:2px solid var(--border);margin-bottom:1.25rem}
.qr-tab{background:none;border:none;border-bottom:2px solid transparent;margin-bottom:-2px;padding:.6rem 1.2rem;font-size:.9rem;color:var(--text2);cursor:pointer;transition:.2s}
.qr-tab:hover{color:var(--text)}
.qr-tab.active{color:var(--cyan);border-bottom-color:var(--cyan)}
.qr-tab-content{display:none;margin-bottom:1.25rem}
.qr-tab-content.active{display:block}
.qr-label{display:block;color:var(--text2);font-size:.82rem;margin-bottom:.35rem;font-weight:600}
.qr-input{width:100%;background:var(--surface2);border:1px solid var(--border);border-radius:8px;padding:.65rem 1rem;font-size:.95rem;color:var(--text);outline:none;transition:border-color .2s;box-sizing:border-box}
.qr-input:focus{border-color:var(--cyan)}
.qr-textarea{width:100%;background:var(--surface2);border:1px solid var(--border);border-radius:8px;padding:.65rem 1rem;font-size:.95rem;color:var(--text);resize:vertical;box-sizing:border-box;line-height:1.5;font-family:inherit;transition:border-color .2s}
.qr-textarea:focus{border-color:var(--cyan)}
.qr-select{width:100%;background:var(--surface2);border:1px solid var(--border);border-radius:8px;padding:.65rem .75rem;font-size:.9rem;color:var(--text);outline:none;cursor:pointer;transition:border-color .2s}
.qr-select:focus{border-color:var(--cyan)}
.qr-wifi-fields{display:flex;flex-direction:column;gap:.75rem}
.qr-options{background:var(--surface);border:1px solid var(--border);border-radius:8px;padding:1rem;margin-bottom:1.25rem}
.qr-opt-row{display:flex;gap:1rem;margin-bottom:.75rem}
.qr-opt-row:last-child{margin-bottom:0}
.qr-opt{flex:1}
.qr-opt label{display:block;color:var(--text2);font-size:.78rem;margin-bottom:.3rem;font-weight:600}
.qr-opt select,.qr-opt input[type=color]{width:100%;background:var(--surface2);border:1px solid var(--border);border-radius:6px;padding:.45rem .5rem;font-size:.85rem;color:var(--text);outline:none;cursor:pointer;transition:border-color .2s}
.qr-opt select:focus{border-color:var(--cyan)}
.color-opt input[type=color]{height:40px;padding:3px}
.qr-output{text-align:center}
.qr-code-wrap{display:inline-block;background:var(--surface);border:1px solid var(--border);border-radius:8px;padding:1rem;margin-bottom:1rem}
#qr-canvas{max-width:100%;height:auto}
.qr-actions{display:flex;justify-content:center;gap:.5rem}
.hash-copy{display:inline-flex;align-items:center;gap:6px;background:var(--cyan);color:#fff;border:none;padding:.55rem 1.25rem;border-radius:8px;font-size:.85rem;font-weight:600;cursor:pointer;transition:.2s}
.hash-copy:hover{opacity:.85}
</style>

<script src="https://cdn.jsdelivr.net/npm/qrcode-generator@1.4.4/qrcode.min.js"></script>
<script>
let qrTimer=null;
function scheduleQR(){clearTimeout(qrTimer);qrTimer=setTimeout(generateQR,200)}

function getEncodedData(){
  const active=document.querySelector('.qr-tab.active');
  if(!active)return '';

  const tab=active.dataset.tab;
  switch(tab){
    case 'url':return document.getElementById('qr-url').value.trim();
    case 'text':return document.getElementById('qr-text').value.trim();
    case 'wifi':{
      const ssid=document.getElementById('qr-wifi-ssid').value.trim();
      const pass=document.getElementById('qr-wifi-pass').value.trim();
      const enc=document.getElementById('qr-wifi-enc').value;
      if(!ssid)return '';
      const esc=s=>s.replace(/[\\;,"]/g,'\\$&');
      if(enc)return 'WIFI:T:'+enc+';S:'+esc(ssid)+';P:'+esc(pass)+';;';
      return 'WIFI:T:nopass;S:'+esc(ssid)+';;';
    }
    case 'email':{
      const email=document.getElementById('qr-email').value.trim();
      const subj=document.getElementById('qr-subject').value.trim();
      const body=document.getElementById('qr-body').value.trim();
      if(!email)return '';
      let uri='mailto:'+email;
      const params=[];
      if(subj)params.push('subject='+encodeURIComponent(subj));
      if(body)params.push('body='+encodeURIComponent(body));
      if(params.length)uri+='?'+params.join('&');
      return uri;
    }
    default:return '';
  }
}

function generateQR(){
  const data=getEncodedData();
  const ecMap={L:QRCode.CorrectLevel.L,M:QRCode.CorrectLevel.M,Q:QRCode.CorrectLevel.Q,H:QRCode.CorrectLevel.H};
  const ec=ecMap[document.getElementById('qr-ec').value]||QRCode.CorrectLevel.M;
  const size=parseInt(document.getElementById('qr-size').value)||256;
  const fg=document.getElementById('qr-fg').value;
  const bg=document.getElementById('qr-bg').value;

  const canvas=document.getElementById('qr-canvas');

  if(!data){
    canvas.width=size;
    canvas.height=size;
    const ctx=canvas.getContext('2d');
    ctx.fillStyle=bg;
    ctx.fillRect(0,0,size,size);
    ctx.fillStyle='#555';
    ctx.font='14px sans-serif';
    ctx.textAlign='center';
    ctx.fillText('Enter data to generate QR code',size/2,size/2);
    return;
  }

  try{
    const qr=QRCode(0,ec);
    qr.addData(data,'Byte');
    qr.make();
    const modCount=qr.getModuleCount();
    const cellSize=size/modCount;

    canvas.width=size;
    canvas.height=size;
    const ctx=canvas.getContext('2d');

    // Background
    ctx.fillStyle=bg;
    ctx.fillRect(0,0,size,size);

    // Modules
    ctx.fillStyle=fg;
    for(let r=0;r<modCount;r++){
      for(let c=0;c<modCount;c++){
        if(qr.isDark(r,c)){
          ctx.fillRect(Math.floor(c*cellSize),Math.floor(r*cellSize),Math.ceil(cellSize),Math.ceil(cellSize));
        }
      }
    }
  }catch(e){
    console.error('QR generation error:',e);
  }
}

function downloadQR(){
  const canvas=document.getElementById('qr-canvas');
  const link=document.createElement('a');
  link.download='qrcode.png';
  link.href=canvas.toDataURL('image/png');
  link.click();
}

function switchTab(name){
  document.querySelectorAll('.qr-tab').forEach(t=>t.classList.remove('active'));
  document.querySelectorAll('.qr-tab-content').forEach(t=>t.classList.remove('active'));
  document.querySelector('.qr-tab[data-tab="'+name+'"]').classList.add('active');
  document.getElementById('tab-'+name).classList.add('active');
  setTimeout(generateQR,50);
}

// Fix hash-copy style for QR actions
document.addEventListener('DOMContentLoaded',generateQR);
</script>

<?php $share_tool_name = 'QR Generator'; ?>
<?php include "../_includes/share-button.php"; ?>
<?php include '../_includes/tool-faq.php'; ?>
<?php include '../_includes/tool-editorial.php'; ?>
</div>
<?php include "../_includes/tool-sidebar.php"; ?>
</div><!-- /tool-content-wrapper -->

<?php include "../_includes/footer.php"; ?>
