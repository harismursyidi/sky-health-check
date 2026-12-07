<?php
$noindex = true;
$is_tool_page = true;
$active_tool = 'password-strength';
$current_slug = 'tools';
$page_title = 'Free Password Strength Checker — sky-health-check';
$page_desc = 'Check password strength in real time with entropy analysis, pattern detection, and crack-time estimation. Runs entirely in your browser — no data sent to any server.';
$page_url = 'https://www.example.com/password-strength/';
$canonical = 'https://www.example.com/password-strength/';
$jsonld = '{"@context":"https://schema.org","@type":"WebApplication","name":"Free Password Strength Checker","url":"https://www.example.com/password-strength/","description":"Check password strength in real time with entropy analysis, pattern detection, and crack-time estimation. Free, no signup, no data sent.","applicationCategory":"UtilitiesApplication","operatingSystem":"Any","offers":{"@type":"Offer","price":"0","priceCurrency":"USD"},"provider":{"@type":"Organization","name":"sky-health-check","url":"https://www.example.com"}}';
?>
<?php
$faq_data = [
  ['q' => "How is password strength calculated?", 'a' => "The checker evaluates length, character variety, entropy, and checks against common patterns and dictionaries to estimate how resistant your password is to attacks."],
  ['q' => "Is my password sent to any server?", 'a' => "No. The entire strength check runs in your browser. Your password is never transmitted or stored."],
  ['q' => "What makes a strong password?", 'a' => "A strong password is at least 12 characters long, includes mixed case, numbers, and symbols, and avoids common words or predictable patterns."],
];
?>
<?php include '../_includes/head.php'; ?>
<?php include '../_includes/faq-schema.php'; ?>


<div class="breadcrumb"><a href="/">Home</a><span>›</span> <a href="/tools/">Tools</a><span>›</span> Password Strength Checker</div>

<div class="tool-content-wrapper"><div class="tool-content">
  <a href="/" class="tool-back"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg> All Tools</a>
  <div class="tool-header"><h2><span class="th-icon tc3"><svg class="ico" aria-hidden="true" focusable="false"><use href="#i-password"/></svg></span> Password Strength Checker</h2><p class="subtitle">Check how strong your password is. Runs entirely in your browser — nothing leaves this page.</p></div>
<div class="tool-desc">
<p><strong>Password strength</strong> is measured by <em>entropy</em> — the number of bits of randomness in your password. Higher entropy means exponentially more possible combinations, making brute-force attacks impractical. A password with 80+ bits of entropy is considered very strong.</p>
<p>Even long passwords can be weak if they contain <strong>predictable patterns</strong>: common words, sequential characters (<code>abc</code>, <code>123</code>), repeated characters (<code>aaa</code>), or passwords found in leaked databases. Attackers use dictionaries, <em>markov chains</em>, and <em>rule-based transforms</em> before falling back to brute force.</p>
<p>This checker evaluates length, character diversity, entropy, and common weakness patterns — all <strong>client-side</strong>. Your password is never transmitted to any server.</p>
</div>

  <div class="ps-input-wrap">
    <div class="ps-input-box">
      <input type="password" id="ps-input" placeholder="Type your password…" autocomplete="off" spellcheck="false" />
      <button class="ps-toggle" id="ps-toggle" onclick="toggleVisibility()" title="Show/hide password" aria-label="Toggle password visibility">
        <svg id="ps-eye-off" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/><line x1="1" y1="1" x2="23" y2="23"/><path d="M14.12 14.12a3 3 0 1 1-4.24-4.24"/></svg>
        <svg id="ps-eye-on" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:none"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
      </button>
    </div>
    <div class="ps-char-count"><span id="ps-count">0</span> characters</div>
  </div>

  <div class="ps-results" id="ps-results">
    <div class="ps-strength-bar-wrap">
      <div class="ps-strength-bar"><div class="ps-strength-fill" id="ps-fill"></div></div>
      <span class="ps-strength-label" id="ps-label">Enter a password</span>
    </div>
    <div class="ps-summary-row">
      <div class="ps-stat"><span class="ps-stat-label">Entropy</span><span class="ps-stat-val" id="ps-entropy">—</span></div>
      <div class="ps-stat"><span class="ps-stat-label">Crack Time</span><span class="ps-stat-val" id="ps-crack">—</span></div>
      <div class="ps-stat"><span class="ps-stat-label">Rating</span><span class="ps-stat-val" id="ps-rating">—</span></div>
    </div>
    <div class="ps-breakdown" id="ps-breakdown"></div>
  </div>

<style>
.ps-input-wrap{margin-top:1.5rem}
.ps-input-box{display:flex;align-items:center;background:var(--surface2);border:1px solid var(--border);border-radius:8px;padding:.75rem 1rem;gap:.5rem;transition:border-color .2s}
.ps-input-box:focus-within{border-color:var(--cyan)}
.ps-input-box input{flex:1;background:none;border:none;outline:none;font-family:'JetBrains Mono',monospace;font-size:1.05rem;color:var(--text);letter-spacing:.03em}
.ps-input-box input::placeholder{color:var(--text2)}
.ps-toggle{display:flex;align-items:center;background:none;border:none;color:var(--text2);cursor:pointer;padding:4px;transition:color .2s}
.ps-toggle:hover{color:var(--cyan)}
.ps-char-count{font-size:.8rem;color:var(--text2);margin-top:6px;text-align:right}
.ps-results{margin-top:1.5rem}
.ps-strength-bar-wrap{display:flex;align-items:center;gap:1rem;flex-wrap:wrap}
.ps-strength-bar{flex:1;min-width:200px;height:8px;background:var(--surface2);border-radius:4px;overflow:hidden}
.ps-strength-fill{height:100%;border-radius:4px;transition:width .35s ease,background .35s ease;width:0;background:var(--text2)}
.ps-strength-label{font-size:.95rem;font-weight:600;white-space:nowrap;color:var(--text2)}
.ps-summary-row{display:flex;gap:1.5rem;margin-top:1.25rem;flex-wrap:wrap}
.ps-stat{flex:1;min-width:120px;background:var(--surface2);border:1px solid var(--border);border-radius:8px;padding:.75rem 1rem;text-align:center}
.ps-stat-label{display:block;font-size:.75rem;color:var(--text2);text-transform:uppercase;letter-spacing:.04em;margin-bottom:4px}
.ps-stat-val{display:block;font-family:'JetBrains Mono',monospace;font-size:1rem;color:var(--text);font-weight:600}
.ps-breakdown{margin-top:1.25rem;display:flex;flex-direction:column;gap:.5rem}
.ps-check{display:flex;align-items:center;gap:.6rem;font-size:.88rem;color:var(--text2);padding:.5rem .75rem;background:var(--surface2);border-radius:6px;border:1px solid var(--border)}
.ps-check .ps-icon{width:20px;text-align:center;flex-shrink:0;font-size:1rem}
.ps-check.pass .ps-icon{color:#2ecc71}
.ps-check.fail .ps-icon{color:#e74c3c}
.ps-check.pass{color:var(--text)}
.ps-check.warn .ps-icon{color:#f39c12}
.ps-check.warn{color:#d4a017}
</style>

<script>
const COMMON_PASSWORDS=new Set(['password','123456','12345678','qwerty','abc123','monkey','1234567','letmein','trustno1','dragon','baseball','iloveyou','master','sunshine','ashley','michael','shadow','123123','654321','superman','qazwsx','!@#$%^&*','password1','password123','admin','welcome','login','princess','starwars','solo','passw0rd','hello','charlie','donald','aa123456','password1','qwerty123','1q2w3e4r','111111','123321','666666','888888','abcdef','abcabc','aaaaaa','000000','121212','696969','batman','access','master','michael','football','thunder','shadow1','banana','nicole','jennifer','joshua','pepper','summer1','winter1','secret','hunter','soccer','ranger','buster','thomas','robert','hockey','ranger','daniel','zxcvbn','starwars','klaster','whatever','internet','service','canada','hello1','samsung','google','drowssap','pass1234','qwer1234','1qaz2wsx','zaq1zaq1','p@ssw0rd','P@ssw0rd','admin123','root','toor','changeme','default','test','test123','pass','pass123']);
const SEQ_ALPHA='abcdefghijklmnopqrstuvwxyz';
const SEQ_DIGITS='0123456789';

function toggleVisibility(){
  const inp=document.getElementById('ps-input');
  const off=document.getElementById('ps-eye-off');
  const on=document.getElementById('ps-eye-on');
  if(inp.type==='password'){inp.type='text';off.style.display='none';on.style.display='block'}
  else{inp.type='password';off.style.display='block';on.style.display='none'}
}

function hasSequential(pw){
  const low=pw.toLowerCase();
  for(let i=0;i<=low.length-3;i++){
    const c=low[i],n=low[i+1],n2=low[i+2];
    for(const s of[SEQ_ALPHA,SEQ_DIGITS]){
      const idx=s.indexOf(c);
      if(idx>=0&&idx<s.length-2&&s[idx+1]===n&&s[idx+2]===n2)return true;
      if(idx>=2&&s[idx-1]===n&&s[idx-2]===n2)return true;
    }
  }
  return false;
}

function hasRepeated(pw){
  return /(.)\1{2,}/.test(pw);
}

function isCommon(pw){
  return COMMON_PASSWORDS.has(pw.toLowerCase());
}

function calcEntropy(pw){
  let charset=0;
  if(/[a-z]/.test(pw))charset+=26;
  if(/[A-Z]/.test(pw))charset+=26;
  if(/[0-9]/.test(pw))charset+=10;
  if(/[^a-zA-Z0-9]/.test(pw))charset+=33;
  if(charset===0)return 0;
  return pw.length*Math.log2(charset);
}

function formatCrackTime(seconds){
  if(seconds<0.001)return 'Instant';
  if(seconds<1)return '<1 second';
  if(seconds<60)return Math.floor(seconds)+' seconds';
  if(seconds<3600)return Math.floor(seconds/60)+' minutes';
  if(seconds<86400)return (seconds/3600).toFixed(1)+' hours';
  if(seconds<86400*30)return Math.floor(seconds/86400)+' days';
  if(seconds<86400*365)return (seconds/86400/30).toFixed(1)+' months';
  if(seconds<86400*365*100)return Math.floor(seconds/86400/365)+' years';
  if(seconds<86400*365*1e6)return (seconds/86400/365/1000).toFixed(1)+' thousand years';
  if(seconds<86400*365*1e9)return (seconds/86400/365/1e6).toFixed(1)+' million years';
  if(seconds<86400*365*1e12)return (seconds/86400/365/1e9).toFixed(1)+' billion years';
  return 'Centuries+';
}

function analyze(pw){
  const checks=[];
  const len=pw.length;

  // Length
  checks.push({label:`Length: ${len} character${len!==1?'s':''}`,pass:len>=12,warn:len>=8&&len<12,fail:len<8});

  // Lowercase
  const hasLower=/[a-z]/.test(pw);
  checks.push({label:'Contains lowercase letters (a-z)',pass:hasLower,fail:!hasLower});

  // Uppercase
  const hasUpper=/[A-Z]/.test(pw);
  checks.push({label:'Contains uppercase letters (A-Z)',pass:hasUpper,fail:!hasUpper});

  // Digits
  const hasDigit=/[0-9]/.test(pw);
  checks.push({label:'Contains digits (0-9)',pass:hasDigit,fail:!hasDigit});

  // Symbols
  const hasSymbol=/[^a-zA-Z0-9]/.test(pw);
  checks.push({label:'Contains special characters (!@#$…)',pass:hasSymbol,fail:!hasSymbol});

  // Entropy
  const entropy=calcEntropy(pw);
  checks.push({label:`Entropy: ${entropy.toFixed(1)} bits`,pass:entropy>=60,warn:entropy>=40&&entropy<60,fail:entropy<40});

  // Sequential
  const seq=hasSequential(pw);
  checks.push({label:'No sequential patterns (abc, 123)',pass:!seq,fail:seq});

  // Repeated
  const rep=hasRepeated(pw);
  checks.push({label:'No repeated characters (aaa)',pass:!rep,fail:rep});

  // Common
  const common=isCommon(pw);
  checks.push({label:'Not a commonly used password',pass:!common,fail:common});

  // Calculate strength score
  let score=0;
  const maxScore=9;
  checks.forEach(c=>{if(c.pass)score+=1;else if(c.warn)score+=0.5});

  // Penalty for common passwords (override)
  if(common)score=Math.min(score,1);

  let rating,color,pct;
  if(score<=2){rating='Very Weak';color='#e74c3c';pct=20}
  else if(score<=3.5){rating='Weak';color='#e67e22';pct=40}
  else if(score<=5.5){rating='Fair';color='#f39c12';pct=60}
  else if(score<=7.5){rating='Strong';color='#3498db';pct=80}
  else{rating='Very Strong';color='#2ecc71';pct=100}

  // Crack time based on entropy
  const guessesPerSec=10e9; // 10 billion
  const combinations=Math.pow(2,entropy);
  const avgSeconds=combinations/(guessesPerSec*2);
  const crackTime=formatCrackTime(avgSeconds);

  return{checks,entropy:entropy.toFixed(1),crackTime,rating,color,pct};
}

function renderResults(pw){
  const fill=document.getElementById('ps-fill');
  const label=document.getElementById('ps-label');
  const entropyEl=document.getElementById('ps-entropy');
  const crackEl=document.getElementById('ps-crack');
  const ratingEl=document.getElementById('ps-rating');
  const breakdown=document.getElementById('ps-breakdown');
  const countEl=document.getElementById('ps-count');

  countEl.textContent=pw.length;

  if(!pw){
    fill.style.width='0';fill.style.background='var(--text2)';
    label.textContent='Enter a password';label.style.color='var(--text2)';
    entropyEl.textContent='—';crackEl.textContent='—';ratingEl.textContent='—';
    ratingEl.style.color='';breakdown.innerHTML='';return;
  }

  const r=analyze(pw);
  fill.style.width=r.pct+'%';fill.style.background=r.color;
  label.textContent=r.rating;label.style.color=r.color;
  entropyEl.textContent=r.entropy+' bits';
  crackEl.textContent=r.crackTime;
  ratingEl.textContent=r.rating;ratingEl.style.color=r.color;

  let html='';
  r.checks.forEach(c=>{
    let cls=c.pass?'pass':c.warn?'warn':'fail';
    let icon=c.pass?'✓':c.warn?'⚠':'✗';
    html+=`<div class="ps-check ${cls}"><span class="ps-icon">${icon}</span><span>${c.label}</span></div>`;
  });
  breakdown.innerHTML=html;
}

document.getElementById('ps-input').addEventListener('input',function(){renderResults(this.value)});
</script>

<?php $share_tool_name = 'Password Strength'; ?>
<?php include "../_includes/share-button.php"; ?>
</div>
<?php include "../_includes/tool-sidebar.php"; ?>
</div><!-- /tool-content-wrapper -->

<?php include "../_includes/footer.php"; ?>
