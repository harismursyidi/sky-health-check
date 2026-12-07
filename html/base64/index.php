<?php
$noindex = true;
$is_tool_page = true;
$active_tool = 'base64';
$current_slug = 'tools';
$page_title = 'Free Base64 Encoder & Decoder — sky-health-check';
$page_desc = 'Encode and decode Base64 strings instantly in your browser. Supports standard and URL-safe Base64. Free, no signup, no data sent to any server.';
$page_url = 'https://www.example.com/base64/';
$canonical = 'https://www.example.com/base64/';
$jsonld = '{"@context":"https://schema.org","@type":"WebApplication","name":"Free Base64 Encoder & Decoder","url":"https://www.example.com/base64/","description":"Encode and decode Base64 strings instantly in your browser. Supports standard and URL-safe Base64. Free, no signup.","applicationCategory":"UtilitiesApplication","operatingSystem":"Any","offers":{"@type":"Offer","price":"0","priceCurrency":"USD"},"provider":{"@type":"Organization","name":"sky-health-check","url":"https://www.example.com"}}';
?>
<?php
$faq_data = [
  ['q' => "What is Base64 encoding?", 'a' => "Base64 is a binary-to-text encoding scheme that represents binary data as ASCII characters. It is commonly used in email attachments, data URLs, and API payloads."],
  ['q' => "Is Base64 the same as encryption?", 'a' => "No. Base64 is encoding, not encryption. It can be decoded by anyone. Never use Base64 to protect sensitive data \u2014 use proper encryption instead."],
  ['q' => "Can I encode files with this tool?", 'a' => "The tool handles text-based encoding and decoding. Paste text or Base64 strings and convert them instantly in your browser."],
];
?>
<?php include '../_includes/head.php'; ?>
<?php include '../_includes/faq-schema.php'; ?>


<div class="breadcrumb"><a href="/">Home</a><span>›</span> <a href="/tools/">Tools</a><span>›</span> Base64 Encoder / Decoder</div>

<div class="tool-content-wrapper"><div class="tool-content">
  <a href="/" class="tool-back"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg> All Tools</a>
  <div class="tool-header"><h2><span class="th-icon tc3"><svg class="ico" aria-hidden="true" focusable="false"><use href="#i-headers"/></svg></span> Base64 Encoder / Decoder</h2><p class="subtitle">Encode text to Base64 or decode Base64 back to text. Runs entirely in your browser.</p></div>
<div class="tool-desc">
<p><strong>Base64</strong> is a binary-to-text encoding scheme that converts binary data into an ASCII string using 64 characters (A–Z, a–z, 0–9, +, /). It takes 3 bytes of input and produces 4 characters of output, making the encoded result roughly 33% larger than the original.</p>
<p>Common use cases include <strong>data URIs</strong> (embedding small images or files directly in HTML/CSS), <strong>email attachments</strong> (MIME encoding for binary content in email), <strong>API credentials</strong> (Basic Auth sends <code>username:password</code> as Base64), and <strong>embedding images in HTML/CSS</strong> (<code>data:image/png;base64,…</code>).</p>
<p><strong>URL-safe Base64</strong> replaces <code>+</code> with <code>-</code> and <code>/</code> with <code>_</code>, and strips <code>=</code> padding — making the output safe to use in URLs, query parameters, and filenames without additional escaping. This tool runs entirely in your browser — your data never leaves your device.</p>
</div>

  <div class="b64-controls">
    <div class="b64-mode">
      <label class="b64-mode-option"><input type="radio" name="b64mode" value="encode" checked onchange="scheduleConvert()"> Encode</label>
      <label class="b64-mode-option"><input type="radio" name="b64mode" value="decode" onchange="scheduleConvert()"> Decode</label>
    </div>
    <div class="b64-urlsafe">
      <label class="b64-toggle"><input type="checkbox" id="b64-urlsafe" onchange="scheduleConvert()"> <span>URL-safe Base64</span></label>
    </div>
  </div>

  <div class="b64-io">
    <div class="b64-pane">
      <div class="b64-pane-header">
        <label for="b64-input">Input</label>
        <span class="b64-bytes" id="b64-input-bytes">0 bytes</span>
      </div>
      <textarea id="b64-input" class="b64-textarea" rows="6" placeholder="Type or paste text here…" oninput="scheduleConvert()"></textarea>
    </div>
    <div class="b64-pane">
      <div class="b64-pane-header">
        <label for="b64-output">Output</label>
        <span class="b64-bytes" id="b64-output-bytes">0 bytes</span>
      </div>
      <textarea id="b64-output" class="b64-textarea" rows="6" placeholder="Result will appear here…" readonly></textarea>
    </div>
  </div>

  <div class="b64-actions">
    <button class="b64-btn b64-btn-primary" onclick="doConvert()">Convert</button>
    <button class="b64-btn" onclick="copyOutput()">Copy Output</button>
    <button class="b64-btn" onclick="swapFields()">Swap</button>
    <button class="b64-btn" onclick="clearAll()">Clear</button>
  </div>

  <div id="b64-error" class="b64-error" style="display:none"></div>

<style>
.b64-controls{display:flex;align-items:center;flex-wrap:wrap;gap:1.25rem;margin-bottom:1.25rem}
.b64-mode{display:flex;gap:.25rem;background:var(--surface2);border-radius:8px;padding:3px;border:1px solid var(--border)}
.b64-mode-option{cursor:pointer;padding:6px 14px;border-radius:6px;font-size:.85rem;color:var(--text2);transition:.2s;user-select:none;display:flex;align-items:center;gap:6px}
.b64-mode-option input{display:none}
.b64-mode-option:has(input:checked){background:var(--cyan);color:#fff;font-weight:600}
.b64-urlsafe{display:flex;align-items:center}
.b64-toggle{display:flex;align-items:center;gap:6px;font-size:.85rem;color:var(--text2);cursor:pointer;user-select:none}
.b64-toggle input[type=checkbox]{accent-color:var(--cyan);width:15px;height:15px;cursor:pointer}
.b64-toggle:has(input:checked) span{color:var(--text)}
.b64-io{display:grid;grid-template-columns:1fr 1fr;gap:1rem;margin-bottom:1rem}
@media(max-width:640px){.b64-io{grid-template-columns:1fr}}
.b64-pane{display:flex;flex-direction:column;gap:.4rem}
.b64-pane-header{display:flex;align-items:center;justify-content:space-between}
.b64-pane-header label{font-size:.85rem;font-weight:600;color:var(--text2)}
.b64-bytes{font-size:.75rem;color:var(--text2);font-family:'JetBrains Mono',monospace}
.b64-textarea{width:100%;background:var(--surface2);border:1px solid var(--border);border-radius:8px;padding:.75rem 1rem;font-family:'JetBrains Mono',monospace;font-size:.9rem;color:var(--text);resize:vertical;box-sizing:border-box;line-height:1.5;transition:border-color .2s}
.b64-textarea:focus{outline:none;border-color:var(--cyan)}
.b64-textarea::placeholder{color:var(--text2)}
.b64-textarea[readonly]{cursor:default;opacity:.85}
.b64-actions{display:flex;flex-wrap:wrap;gap:.6rem;margin-bottom:.75rem}
.b64-btn{display:inline-flex;align-items:center;gap:6px;padding:8px 16px;border-radius:8px;border:1px solid var(--border);background:var(--surface);color:var(--text2);font-size:.85rem;cursor:pointer;transition:.2s;user-select:none}
.b64-btn:hover{border-color:var(--cyan);color:var(--cyan)}
.b64-btn-primary{background:var(--cyan);color:#fff;border-color:var(--cyan);font-weight:600}
.b64-btn-primary:hover{opacity:.9;color:#fff}
.b64-error{background:#3b1515;border:1px solid #7f2b2b;color:#ff9999;border-radius:8px;padding:.6rem 1rem;font-size:.85rem;font-family:'JetBrains Mono',monospace}
</style>

<script>
let b64Timer=null;
function scheduleConvert(){clearTimeout(b64Timer);b64Timer=setTimeout(doConvert,250)}

function getMode(){return document.querySelector('input[name="b64mode"]:checked').value}
function isUrlSafe(){return document.getElementById('b64-urlsafe').checked}

function updateBytes(){
  const inp=document.getElementById('b64-input').value;
  const out=document.getElementById('b64-output').value;
  document.getElementById('b64-input-bytes').textContent=new Blob([inp]).size+' bytes';
  document.getElementById('b64-output-bytes').textContent=new Blob([out]).size+' bytes';
}

function utf8ToBytes(str){return new TextEncoder().encode(str)}
function bytesToUtf8(bytes){return new TextDecoder().decode(bytes)}

function base64Encode(bytes){
  let binary='';
  for(let i=0;i<bytes.length;i++) binary+=String.fromCharCode(bytes[i]);
  return btoa(binary);
}

function base64Decode(str){
  let binary=atob(str);
  let bytes=new Uint8Array(binary.length);
  for(let i=0;i<binary.length;i++) bytes[i]=binary.charCodeAt(i);
  return bytes;
}

function toUrlSafe(s){return s.replace(/\+/g,'-').replace(/\//g,'_').replace(/=+$/,'')}
function fromUrlSafe(s){
  let r=s.replace(/-/g,'+').replace(/_/g,'/');
  while(r.length%4!==0) r+='=';
  return r;
}

function showError(msg){
  const el=document.getElementById('b64-error');
  el.textContent=msg;el.style.display='block';
}
function hideError(){document.getElementById('b64-error').style.display='none'}

function doConvert(){
  hideError();
  const input=document.getElementById('b64-input').value;
  const output=document.getElementById('b64-output');
  const mode=getMode();
  const urlSafe=isUrlSafe();

  try{
    if(mode==='encode'){
      if(!input){output.value='';updateBytes();return}
      const bytes=utf8ToBytes(input);
      let encoded=base64Encode(bytes);
      if(urlSafe) encoded=toUrlSafe(encoded);
      output.value=encoded;
    } else {
      if(!input){output.value='';updateBytes();return}
      let toDecode=input.trim();
      if(urlSafe) toDecode=fromUrlSafe(toDecode);
      const bytes=base64Decode(toDecode);
      output.value=bytesToUtf8(bytes);
    }
  } catch(e){
    output.value='';
    if(mode==='decode') showError('Invalid Base64 input: '+e.message);
    else showError('Encoding error: '+e.message);
  }
  updateBytes();
}

function copyOutput(){
  const val=document.getElementById('b64-output').value;
  if(!val) return;
  navigator.clipboard.writeText(val).then(()=>{
    const btn=document.querySelector('.b64-actions .b64-btn:nth-child(2)');
    const orig=btn.textContent;
    btn.textContent='Copied!';
    setTimeout(()=>{btn.textContent=orig},1500);
  });
}

function swapFields(){
  const inp=document.getElementById('b64-input');
  const out=document.getElementById('b64-output');
  const temp=inp.value;
  inp.value=out.value;
  out.value=temp;
  // Flip mode
  const newMode=getMode()==='encode'?'decode':'encode';
  document.querySelector('input[name="b64mode"][value="'+newMode+'"]').checked=true;
  hideError();
  updateBytes();
  doConvert();
}

function clearAll(){
  document.getElementById('b64-input').value='';
  document.getElementById('b64-output').value='';
  hideError();
  updateBytes();
}

updateBytes();
</script>

<?php $share_tool_name = 'Base64'; ?>
<?php include "../_includes/share-button.php"; ?>
</div>
<?php include "../_includes/tool-sidebar.php"; ?>
</div><!-- /tool-content-wrapper -->

<?php include "../_includes/footer.php"; ?>
