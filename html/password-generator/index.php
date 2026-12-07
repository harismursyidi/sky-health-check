<?php
$noindex = true;
$is_tool_page = true;
$active_tool = 'password-generator';
$current_slug = 'tools';
$page_title = 'Free Password Generator — sky-health-check';
$page_desc = 'Generate strong, random passwords with customizable length, character types, and entropy. Copy instantly. Free, no signup, no data stored.';
$page_url = 'https://www.example.com/password-generator/';
$canonical = 'https://www.example.com/password-generator/';
$jsonld = '{"@context":"https://schema.org","@type":"WebApplication","name":"Free Password Generator","url":"https://www.example.com/password-generator/","description":"Generate strong, random passwords with customizable length, character types, and entropy. Free, no signup.","applicationCategory":"UtilitiesApplication","operatingSystem":"Any","offers":{"@type":"Offer","price":"0","priceCurrency":"USD"},"provider":{"@type":"Organization","name":"sky-health-check","url":"https://www.example.com"}}';
?>
<?php
$faq_data = [
  ['q' => 'Are generated passwords sent to your servers?', 'a' => 'No. Generation runs entirely in your browser. We never see or store the password output.'],
  ['q' => 'How long should a password be?', 'a' => 'Prefer at least 16 characters for important accounts when a password manager stores it. Longer is stronger; follow each site\'s policy limits.'],
  ['q' => 'Should I reuse a generated password?', 'a' => 'No. Use a unique password per account and store them in a reputable password manager.'],
];
?>
<?php include '../_includes/head.php'; ?>
<?php include '../_includes/faq-schema.php'; ?>

<div class="breadcrumb"><a href="/">Home</a><span>›</span> <a href="/tools/">Tools</a><span>›</span> Password Generator</div>

<div class="tool-content-wrapper"><div class="tool-content">
  <a href="/" class="tool-back"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg> All Tools</a>
  <div class="tool-header"><h2><span class="th-icon tc3"><svg class="ico" aria-hidden="true" focusable="false"><use href="#i-password"/></svg></span> Password Generator</h2><p class="subtitle">Generate strong, random passwords. Runs entirely in your browser.</p></div>
<div class="tool-desc">
<p><strong>Password security</strong> comes down to entropy — how many possible combinations exist. A 12-character password using uppercase, lowercase, digits, and symbols has roughly 72 bits of entropy, making brute-force cracking impractical with current hardware.</p>
<p>Common attacks include <strong>brute-force</strong> (trying every combination), <strong>dictionary attacks</strong> (using word lists and leaked passwords), and <strong>credential stuffing</strong> (reusing passwords from breached databases on other services).</p>
<p>Best practices: use a unique password for every account, enable multi-factor authentication, and store everything in a password manager. This generator runs entirely in your browser — nothing is sent to any server.</p>
</div>

  <div class="results" id="pw-results" style="display:block">
    <div class="results-card" id="pw-card">
      <div class="pw-display">
        <div class="pw-output" id="pw-output">Click Generate</div>
        <button class="pw-copy" id="pw-copy" onclick="copyPw()" title="Copy to clipboard">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
          <span id="pw-copy-text">Copy</span>
        </button>
      </div>
      <div style="display:flex;gap:1rem;margin:1rem 0;flex-wrap:wrap">
        <div style="flex:1;min-width:120px">
          <div class="pw-strength"><div class="pw-strength-fill" id="pw-strength-fill"></div></div>
          <span class="pw-strength-text" id="pw-strength-text">—</span>
        </div>
        <div style="flex:1;min-width:120px">
          <span class="pw-entropy-label">Entropy: </span><span id="pw-entropy" class="pw-entropy-val">—</span>
        </div>
      </div>
    </div>
  </div>

  <div class="pw-controls">
    <div class="pw-row">
      <label>Length: <strong id="pw-len-val">16</strong></label>
      <input type="range" id="pw-len" min="4" max="128" value="16" oninput="updateLen()" />
    </div>
    <div class="pw-row">
      <label class="pw-check"><input type="checkbox" id="pw-upper" checked /> Uppercase (A-Z)</label>
      <label class="pw-check"><input type="checkbox" id="pw-lower" checked /> Lowercase (a-z)</label>
    </div>
    <div class="pw-row">
      <label class="pw-check"><input type="checkbox" id="pw-digits" checked /> Digits (0-9)</label>
      <label class="pw-check"><input type="checkbox" id="pw-symbols" checked /> Symbols (!@#$%...)</label>
    </div>
    <div class="pw-row">
      <label class="pw-check"><input type="checkbox" id="pw-ambiguous" /> Exclude ambiguous (0OoIl1)</label>
    </div>
    <button class="btn-primary" onclick="generatePw()" id="pw-btn">Generate Password</button>
  </div>

<style>
.pw-display{display:flex;align-items:center;background:var(--surface2);border:1px solid var(--border);border-radius:8px;padding:.75rem 1rem;gap:.75rem}
.pw-output{flex:1;font-family:'JetBrains Mono',monospace;font-size:1.1rem;word-break:break-all;color:var(--text)}
.pw-copy{display:flex;align-items:center;gap:4px;background:none;border:1px solid var(--border);color:var(--text2);padding:6px 12px;border-radius:6px;cursor:pointer;font-size:.8rem;transition:.2s}
.pw-copy:hover{color:var(--cyan2);border-color:var(--cyan)}
.pw-controls{margin-top:1.5rem}
.pw-row{display:flex;align-items:center;gap:1rem;margin-bottom:1rem;flex-wrap:wrap}
.pw-row label{color:var(--text2);font-size:.9rem}
.pw-row input[type=range]{flex:1;min-width:200px;accent-color:var(--cyan)}
.pw-check{display:flex;align-items:center;gap:6px;cursor:pointer;font-size:.9rem;color:var(--text2)}
.pw-check input{accent-color:var(--cyan);width:16px;height:16px}
.pw-strength{height:6px;background:var(--surface2);border-radius:3px;overflow:hidden}
.pw-strength-fill{height:100%;border-radius:3px;transition:width .3s,background .3s;width:0}
.pw-strength-text,.pw-entropy-label{font-size:.8rem;color:var(--text2)}
.pw-entropy-val{font-family:'JetBrains Mono',monospace;font-size:.85rem;color:var(--text)}
</style>

<script>
function updateLen(){document.getElementById('pw-len-val').textContent=document.getElementById('pw-len').value}
function generatePw(){
  const len=parseInt(document.getElementById('pw-len').value);
  let upper='ABCDEFGHIJKLMNOPQRSTUVWXYZ',lower='abcdefghijklmnopqrstuvwxyz',digits='0123456789',symbols='!@#$%^&*()_+-=[]{}|;:,.<>?/~`';
  let pool='',sets=[];
  if(document.getElementById('pw-upper').checked){pool+=upper;sets.push(upper)}
  if(document.getElementById('pw-lower').checked){pool+=lower;sets.push(lower)}
  if(document.getElementById('pw-digits').checked){pool+=digits;sets.push(digits)}
  if(document.getElementById('pw-symbols').checked){pool+=symbols;sets.push(symbols)}
  if(document.getElementById('pw-ambiguous').checked){
    pool=pool.replace(/[0OoIl1]/g,'');sets=sets.map(s=>s.replace(/[0OoIl1]/g,'')).filter(s=>s)
  }
  if(!pool){document.getElementById('pw-output').textContent='Select at least one type';return}
  const arr=new Uint32Array(len);crypto.getRandomValues(arr);
  let pw=Array.from(arr,v=>pool[v%pool.length]).join('');
  const insertArr=new Uint32Array(sets.length*2);
  crypto.getRandomValues(insertArr);
  sets.forEach((set,idx)=>{
    const i=insertArr[idx*2]%len;
    const ch=set[insertArr[idx*2+1]%set.length];
    pw=pw.substring(0,i)+ch+pw.substring(i+1);
  });
  document.getElementById('pw-output').textContent=pw;
  const entropy=Math.round(len*Math.log2(pool.length));
  document.getElementById('pw-entropy').textContent=entropy+' bits';
  let pct,color,label;
  if(entropy<40){pct=25;color='#e74c3c';label='Weak'}
  else if(entropy<60){pct=50;color='#f39c12';label='Fair'}
  else if(entropy<80){pct=75;color='#3498db';label='Strong'}
  else{pct=100;color='#2ecc71';label='Very Strong'}
  const fill=document.getElementById('pw-strength-fill');
  fill.style.width=pct+'%';fill.style.background=color;
  const st=document.getElementById('pw-strength-text');st.textContent=label;st.style.color=color;
}
function copyPw(){
  const pw=document.getElementById('pw-output').textContent;
  if(!pw||pw==='Click Generate')return;
  navigator.clipboard.writeText(pw).then(()=>{
    const t=document.getElementById('pw-copy-text');t.textContent='Copied!';setTimeout(()=>t.textContent='Copy',1500);
  })
}
generatePw();
</script>

<?php $share_tool_name = 'password-generator'; ?>
<?php include "../_includes/share-button.php"; ?>
<?php
$related_learn = "/learn/what-is-hashing/";
$related_learn_title = "What Is Hashing?";
?>
<?php include '../_includes/tool-learn-link.php'; ?>
<?php include '../_includes/tool-faq.php'; ?>
<?php include '../_includes/tool-editorial.php'; ?>
</div>

<?php include "../_includes/tool-sidebar.php"; ?>
</div><!-- /tool-content-wrapper -->

<?php include "../_includes/footer.php"; ?>