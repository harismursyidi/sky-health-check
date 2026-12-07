<?php
$noindex = true;
$is_tool_page = true;
$active_tool = 'json-formatter';
$current_slug = 'tools';
$page_title = 'Free JSON Formatter & Validator — sky-health-check';
$page_desc = 'Format, validate, and minify JSON in your browser instantly. Syntax highlighting, error detection, and stats. Free, no signup, no data sent to any server.';
$page_url = 'https://www.example.com/json-formatter/';
$canonical = 'https://www.example.com/json-formatter/';
$jsonld = '{"@context":"https://schema.org","@type":"WebApplication","name":"Free JSON Formatter & Validator","url":"https://www.example.com/json-formatter/","description":"Format, validate, and minify JSON in your browser instantly. Free, no signup, no data sent to any server.","applicationCategory":"UtilitiesApplication","operatingSystem":"Any","offers":{"@type":"Offer","price":"0","priceCurrency":"USD"},"provider":{"@type":"Organization","name":"sky-health-check","url":"https://www.example.com"}}';
?>
<?php
$faq_data = [
  ['q' => "What does the JSON formatter do?", 'a' => "It takes raw or minified JSON, validates its structure, and outputs a neatly indented and syntax-highlighted version for easy reading."],
  ['q' => "Can it fix broken JSON?", 'a' => "The formatter validates JSON and highlights errors but does not auto-fix structural problems. You will need to correct syntax errors like missing commas or brackets."],
  ['q' => "Is my JSON data sent to a server?", 'a' => "No. All formatting and validation happens locally in your browser. Your data stays on your device."],
];
?>
<?php include '../_includes/head.php'; ?>
<?php include '../_includes/faq-schema.php'; ?>


<div class="breadcrumb"><a href="/">Home</a><span>›</span> <a href="/tools/">Tools</a><span>›</span> JSON Formatter</div>

<div class="tool-content-wrapper"><div class="tool-content">
  <a href="/" class="tool-back"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg> All Tools</a>
  <div class="tool-header"><h2><span class="th-icon tc3"><svg class="ico" aria-hidden="true" focusable="false"><use href="#i-headers"/></svg></span> JSON Formatter</h2><p class="subtitle">Format, validate, and minify JSON instantly. Runs entirely in your browser.</p></div>
<div class="tool-desc">
<p><strong>JSON</strong> (JavaScript Object Notation) is a lightweight, human-readable data format used for storing and exchanging structured data. It uses key-value pairs and nested arrays to represent complex information in a text format that both humans and machines can easily parse.</p>
<p>JSON is the standard format for <strong>REST APIs</strong>, <strong>configuration files</strong> (package.json, tsconfig.json), and <strong>data interchange</strong> between services. Nearly every programming language has built-in JSON support, making it the universal language of modern web development.</p>
<p>Validating JSON before use catches syntax errors like missing commas, trailing commas (not allowed in strict JSON), unquoted keys, or mismatched brackets. This tool highlights errors with exact line and column positions, and provides syntax highlighting so you can quickly spot structural issues. Everything runs client-side — your data never leaves your device.</p>
</div>

  <div class="jf-toolbar">
    <button class="jf-btn jf-btn-primary" onclick="formatJSON()" title="Format & Pretty Print">
      <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
      Format
    </button>
    <button class="jf-btn" onclick="minifyJSON()" title="Minify JSON">
      <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="4 14 10 14 10 20"/><polyline points="20 10 14 10 14 4"/><line x1="14" y1="10" x2="21" y2="3"/><line x1="3" y1="21" x2="10" y2="14"/></svg>
      Minify
    </button>
    <button class="jf-btn" onclick="validateJSON()" title="Validate JSON">
      <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
      Validate
    </button>
    <button class="jf-btn" onclick="copyOutput()" title="Copy Output">
      <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
      <span id="copy-label">Copy Output</span>
    </button>
    <button class="jf-btn jf-btn-right" onclick="clearAll()" title="Clear All">
      <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
      Clear
    </button>
    <button class="jf-btn jf-btn-right" onclick="loadSample()" title="Load Sample JSON">
      <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
      Sample
    </button>
  </div>

  <div class="jf-panels">
    <div class="jf-panel">
      <div class="jf-panel-header"><span class="jf-panel-label">Input JSON</span></div>
      <textarea id="jf-input" class="jf-textarea" rows="20" placeholder='Paste your JSON here, e.g. {"key": "value"}' spellcheck="false"></textarea>
    </div>
    <div class="jf-panel">
      <div class="jf-panel-header"><span class="jf-panel-label">Output</span></div>
      <pre id="jf-output" class="jf-output"><code id="jf-output-code"></code></pre>
    </div>
  </div>

  <div id="jf-status" class="jf-status" style="display:none"></div>
  <div id="jf-error" class="jf-error" style="display:none"></div>
  <div id="jf-stats" class="jf-stats" style="display:none"></div>

<style>
.jf-toolbar{display:flex;flex-wrap:wrap;gap:.5rem;margin-bottom:1.25rem;align-items:center}
.jf-btn{display:inline-flex;align-items:center;gap:6px;background:var(--surface);border:1px solid var(--border);color:var(--text2);padding:8px 14px;border-radius:8px;cursor:pointer;font-size:.85rem;font-family:inherit;transition:.2s;white-space:nowrap}
.jf-btn:hover{color:var(--cyan2);border-color:var(--cyan)}
.jf-btn-primary{background:var(--cyan);color:#fff;border-color:var(--cyan)}
.jf-btn-primary:hover{opacity:.9;color:#fff;border-color:var(--cyan)}
.jf-btn-right{margin-left:auto}
.jf-panels{display:grid;grid-template-columns:1fr 1fr;gap:1rem;margin-bottom:1rem}
.jf-panel{display:flex;flex-direction:column}
.jf-panel-header{margin-bottom:.4rem}
.jf-panel-label{font-size:.85rem;font-weight:600;color:var(--text2);text-transform:uppercase;letter-spacing:.05em}
.jf-textarea{width:100%;background:var(--surface2);border:1px solid var(--border);border-radius:8px;padding:.75rem 1rem;font-family:'JetBrains Mono',monospace;font-size:.9rem;color:var(--text);resize:vertical;box-sizing:border-box;line-height:1.6;tab-size:2;transition:border-color .2s;min-height:200px}
.jf-textarea:focus{outline:none;border-color:var(--cyan)}
.jf-textarea::placeholder{color:var(--text2)}
.jf-output{background:var(--surface2);border:1px solid var(--border);border-radius:8px;padding:.75rem 1rem;margin:0;overflow:auto;min-height:200px;font-family:'JetBrains Mono',monospace;font-size:.9rem;line-height:1.6;color:var(--text);box-sizing:border-box;white-space:pre-wrap;word-wrap:break-word}
.jf-output code{display:block;font-family:inherit;font-size:inherit;line-height:inherit;background:none;border:none;padding:0}
.jf-status{padding:.6rem 1rem;border-radius:8px;font-size:.85rem;font-weight:600;margin-bottom:.75rem}
.jf-status.valid{background:rgba(52,211,153,.1);color:#34d399;border:1px solid rgba(52,211,153,.3)}
.jf-status.invalid{background:rgba(248,113,113,.1);color:#f87171;border:1px solid rgba(248,113,113,.3)}
.jf-error{background:rgba(248,113,113,.08);color:#f87171;border:1px solid rgba(248,113,113,.2);border-radius:8px;padding:.75rem 1rem;font-family:'JetBrains Mono',monospace;font-size:.85rem;margin-bottom:.75rem;line-height:1.6;white-space:pre-wrap;word-wrap:break-word}
.jf-stats{display:flex;gap:1.5rem;flex-wrap:wrap;font-size:.82rem;color:var(--text2);margin-bottom:.5rem}
.jf-stats span{display:inline-flex;align-items:center;gap:4px}
.jf-stats strong{color:var(--text);font-weight:600}
/* Syntax highlighting */
.jf-str{color:#4ade80}
.jf-num{color:#60a5fa}
.jf-bool{color:#fb923c}
.jf-null{color:#6b7280;font-style:italic}
.jf-key{color:#c084fc}
.jf-brace{color:var(--text2)}
.jf-err-line{background:rgba(248,113,113,.15);display:inline}
@media(max-width:768px){
  .jf-panels{grid-template-columns:1fr}
  .jf-btn-right{margin-left:0}
}
</style>

<script>
const inputEl=document.getElementById('jf-input');
const outputEl=document.getElementById('jf-output-code');
const statusEl=document.getElementById('jf-status');
const errorEl=document.getElementById('jf-error');
const statsEl=document.getElementById('jf-stats');

// Auto-format on paste
inputEl.addEventListener('paste',()=>{
  setTimeout(()=>{if(inputEl.value.trim())formatJSON()},50);
});

// Keyboard shortcut: Ctrl+Enter to format
inputEl.addEventListener('keydown',(e)=>{
  if((e.ctrlKey||e.metaKey)&&e.key==='Enter'){e.preventDefault();formatJSON()}
  // Allow tab to insert spaces
  if(e.key==='Tab'){
    e.preventDefault();
    const s=inputEl.selectionStart,en=inputEl.selectionEnd;
    inputEl.value=inputEl.value.substring(0,s)+'  '+inputEl.value.substring(en);
    inputEl.selectionStart=inputEl.selectionEnd=s+2;
  }
});

function formatJSON(){
  const raw=inputEl.value.trim();
  hideMessages();
  if(!raw){outputEl.innerHTML='';statsEl.style.display='none';return}
  try{
    const obj=JSON.parse(raw);
    const pretty=JSON.stringify(obj,null,2);
    outputEl.innerHTML=syntaxHighlight(pretty);
    showStatus('valid','✓ Valid JSON — formatted successfully');
    showStats(pretty);
    errorEl.style.display='none';
  }catch(e){
    showStatus('invalid','✗ Invalid JSON');
    errorEl.textContent=formatError(e.message,raw);
    errorEl.style.display='block';
    // Show input in output with error location
    outputEl.innerHTML=syntaxHighlight(raw);
    highlightErrorLine(raw,e.message);
    statsEl.style.display='none';
  }
}

function minifyJSON(){
  const raw=inputEl.value.trim();
  hideMessages();
  if(!raw){outputEl.innerHTML='';statsEl.style.display='none';return}
  try{
    const obj=JSON.parse(raw);
    const mini=JSON.stringify(obj);
    outputEl.innerHTML=syntaxHighlight(mini);
    showStatus('valid','✓ Valid JSON — minified successfully');
    showStats(mini);
    errorEl.style.display='none';
  }catch(e){
    showStatus('invalid','✗ Invalid JSON');
    errorEl.textContent=formatError(e.message,raw);
    errorEl.style.display='block';
    outputEl.innerHTML=syntaxHighlight(raw);
    highlightErrorLine(raw,e.message);
    statsEl.style.display='none';
  }
}

function validateJSON(){
  const raw=inputEl.value.trim();
  hideMessages();
  if(!raw){outputEl.innerHTML='';statsEl.style.display='none';return}
  try{
    const obj=JSON.parse(raw);
    const pretty=JSON.stringify(obj,null,2);
    outputEl.innerHTML=syntaxHighlight(pretty);
    showStatus('valid','✓ Valid JSON');
    showStats(pretty);
    errorEl.style.display='none';
  }catch(e){
    showStatus('invalid','✗ Invalid JSON');
    errorEl.textContent=formatError(e.message,raw);
    errorEl.style.display='block';
    outputEl.innerHTML=syntaxHighlight(raw);
    highlightErrorLine(raw,e.message);
    statsEl.style.display='none';
  }
}

function copyOutput(){
  const text=outputEl.textContent;
  if(!text)return;
  navigator.clipboard.writeText(text).then(()=>{
    const lbl=document.getElementById('copy-label');
    lbl.textContent='Copied!';
    setTimeout(()=>lbl.textContent='Copy Output',1500);
  });
}

function clearAll(){
  inputEl.value='';
  outputEl.innerHTML='';
  hideMessages();
}

function loadSample(){
  const sample={
    "name": "sky-health-check",
    "version": "2.0.0",
    "description": "Free online tools for developers",
    "features": [
      "JSON Formatter",
      "Hash Generator",
      "Base64 Encoder",
      "Color Picker"
    ],
    "author": {
      "name": "Developer",
      "url": "https://www.example.com",
      "tools": 15
    },
    "config": {
      "darkMode": true,
      "analytics": false,
      "maxFileSize": 5242880,
      "supportedFormats": ["json", "xml", "yaml", "csv"]
    },
    "stats": {
      "users": 42000,
      "rating": 4.9,
      "isOpenSource": true
    },
    "tags": ["tools", "developer", "free", "privacy"],
    "metadata": null
  };
  inputEl.value=JSON.stringify(sample,null,2);
  formatJSON();
}

function syntaxHighlight(json){
  let html=json.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;');
  return html.replace(
    /("(\\u[\da-fA-F]{4}|\\[^u]|[^\\"])*"(\s*:)?|\b(true|false)\b|\bnull\b|-?\d+(?:\.\d*)?(?:[eE][+\-]?\d+)?)/g,
    function(match){
      let cls='jf-num';
      if(/^"/.test(match)){
        cls=/:$/.test(match)?'jf-key':'jf-str';
      }else if(/true|false/.test(match)){
        cls='jf-bool';
      }else if(/null/.test(match)){
        cls='jf-null';
      }
      return '<span class="'+cls+'">'+match+'</span>';
    }
  );
}

function formatError(msg,raw){
  // Parse position from common error messages
  const posMatch=msg.match(/position\s+(\d+)/i);
  if(posMatch){
    const pos=parseInt(posMatch[1],10);
    const before=raw.substring(0,pos);
    const lines=before.split('\n');
    const line=lines.length;
    const col=lines[lines.length-1].length+1;
    const context=raw.substring(Math.max(0,pos-20),pos+20);
    return msg+'\n\nPosition: line '+line+', column '+col+'\nContext: …'+context.replace(/\n/g,'↵')+'…';
  }
  return msg;
}

function highlightErrorLine(raw,msg){
  const posMatch=msg.match(/position\s+(\d+)/i);
  if(!posMatch)return;
  const pos=parseInt(posMatch[1],10);
  const lineNum=raw.substring(0,pos).split('\n').length;
  const lines=raw.split('\n');
  outputEl.innerHTML=lines.map((line,i)=>{
    const content=syntaxHighlight(line);
    return i+1===lineNum?'<div class="jf-err-line">'+content+'</div>':content;
  }).join('\n');
}

function showStatus(type,text){
  statusEl.className='jf-status '+type;
  statusEl.textContent=text;
  statusEl.style.display='block';
}

function showStats(jsonStr){
  const lines=jsonStr.split('\n').length;
  const bytes=new Blob([jsonStr]).size;
  const words=jsonStr.split(/\s+/).filter(Boolean).length;
  statsEl.innerHTML='<span>Lines: <strong>'+lines+'</strong></span>'
    +'<span>Words: <strong>'+words+'</strong></span>'
    +'<span>Size: <strong>'+formatBytes(bytes)+'</strong></span>';
  statsEl.style.display='flex';
}

function formatBytes(b){
  if(b<1024)return b+' B';
  if(b<1048576)return(b/1024).toFixed(1)+' KB';
  return(b/1048576).toFixed(2)+' MB';
}

function hideMessages(){
  statusEl.style.display='none';
  errorEl.style.display='none';
}
</script>

<?php $share_tool_name = 'JSON Formatter'; ?>
<?php include "../_includes/share-button.php"; ?>
<?php include '../_includes/tool-faq.php'; ?>
<?php include '../_includes/tool-editorial.php'; ?>
</div>
<?php include "../_includes/tool-sidebar.php"; ?>
</div><!-- /tool-content-wrapper -->

<?php include "../_includes/footer.php"; ?>
