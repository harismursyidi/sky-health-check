<?php
$noindex = true;
$is_tool_page = true;
$active_tool = 'regex-tester';
$current_slug = 'tools';
$page_title = 'Free Regex Tester — Test Regular Expressions Instantly — sky-health-check';
$page_desc = 'Test and debug regular expressions in real-time with match highlighting, capture groups, and cheat sheet. Free, runs entirely in your browser.';
$page_url = 'https://www.example.com/regex-tester/';
$canonical = 'https://www.example.com/regex-tester/';
$jsonld = '{"@context":"https://schema.org","@type":"WebApplication","name":"Free Regex Tester","url":"https://www.example.com/regex-tester/","description":"Test and debug regular expressions in real-time with match highlighting, capture groups, and cheat sheet. Free, runs entirely in your browser.","applicationCategory":"UtilitiesApplication","operatingSystem":"Any","offers":{"@type":"Offer","price":"0","priceCurrency":"USD"},"provider":{"@type":"Organization","name":"sky-health-check","url":"https://www.example.com"}}';
?>
<?php
$faq_data = [
  ['q' => "What regex flavor does this tool use?", 'a' => "It uses JavaScript regular expressions (ECMAScript). Note that some advanced features from PCRE or Python regex may not be available."],
  ['q' => "Can I test replacement patterns?", 'a' => "Yes. Enter a regex pattern, a test string, and an optional replacement pattern to see the matched groups and replacement result."],
  ['q' => "Is my test input sent to any server?", 'a' => "No. All regex matching runs locally in your browser. Your test strings are never transmitted."],
];
?>
<?php include '../_includes/head.php'; ?>
<?php include '../_includes/faq-schema.php'; ?>


<div class="breadcrumb"><a href="/">Home</a><span>›</span> <a href="/tools/">Tools</a><span>›</span> Regex Tester</div>

<div class="tool-content-wrapper"><div class="tool-content">
  <a href="/" class="tool-back"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg> All Tools</a>
  <div class="tool-header"><h2><span class="th-icon tc3"><svg class="ico" aria-hidden="true" focusable="false"><use href="#i-lock-closed"/></svg></span> Regex Tester</h2><p class="subtitle">Test regular expressions in real-time with match highlighting and capture groups. Runs entirely in your browser.</p></div>
<div class="tool-desc">
<p><strong>Regular expressions (regex)</strong> are powerful patterns used to search, match, and manipulate text. They're essential for <strong>form validation</strong> (email, phone, URL formats), <strong>log analysis</strong> (extracting patterns from server logs), <strong>data extraction</strong> (parsing structured text), and <strong>find-and-replace</strong> operations in code editors.</p>
<p>Common use cases include validating user input in web forms, searching codebases with precise patterns, parsing configuration files, and extracting specific data from large text dumps. This tester runs entirely client-side — your text and patterns never leave your device.</p>
</div>

  <div class="regex-section">
    <div class="regex-pattern-row">
      <div class="regex-input-group">
        <label for="regex-pattern" class="regex-label">Regular Expression</label>
        <div class="regex-input-wrap">
          <span class="regex-slash">/</span>
          <input type="text" id="regex-pattern" class="regex-input" placeholder="e.g. \b[A-Z][a-z]+\b" spellcheck="false" autocomplete="off">
          <span class="regex-slash">/</span>
          <input type="text" id="regex-flags" class="regex-flags-input" value="g" placeholder="flags" spellcheck="false" autocomplete="off" title="Flags: g (global), i (case-insensitive), m (multiline), s (dotall)">
        </div>
      </div>
    </div>

    <div class="regex-flag-toggles">
      <label class="flag-toggle"><input type="checkbox" id="flag-g" checked><span>Global (g)</span></label>
      <label class="flag-toggle"><input type="checkbox" id="flag-i"><span>Case-insensitive (i)</span></label>
      <label class="flag-toggle"><input type="checkbox" id="flag-m"><span>Multiline (m)</span></label>
      <label class="flag-toggle"><input type="checkbox" id="flag-s"><span>Dotall (s)</span></label>
    </div>

    <div class="regex-error" id="regex-error"></div>
  </div>

  <div class="regex-section">
    <label for="regex-test-string" class="regex-label">Test String</label>
    <textarea id="regex-test-string" class="regex-textarea" rows="8" placeholder="Enter text to match against…" spellcheck="false"></textarea>
  </div>

  <div class="regex-section">
    <label for="regex-replacement" class="regex-label">Replacement (optional)</label>
    <div class="regex-input-wrap">
      <span class="regex-slash" style="color:var(--text2)">→</span>
      <input type="text" id="regex-replacement" class="regex-input" placeholder="e.g. $1-$2 or leave empty to just match" spellcheck="false" autocomplete="off">
    </div>
  </div>

  <div class="regex-results" id="regex-results">
    <div class="regex-match-info" id="match-info" style="display:none">
      <div class="match-stat"><span class="stat-label">Matches:</span><span id="match-count">0</span></div>
    </div>
    <div class="regex-highlight-wrap">
      <label class="regex-label">Matched Text</label>
      <div class="regex-highlight" id="regex-highlight"><span class="no-match">Enter a pattern and test string above</span></div>
    </div>
    <div class="regex-groups-wrap" id="groups-wrap" style="display:none">
      <label class="regex-label">Capture Groups</label>
      <div class="regex-groups" id="regex-groups"></div>
    </div>
    <div class="regex-replace-wrap" id="replace-wrap" style="display:none">
      <label class="regex-label">Replacement Result</label>
      <pre class="regex-replace-result" id="replace-result"></pre>
      <button class="hash-copy" onclick="copyReplace(this)" title="Copy"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg><span class="copy-label">Copy</span></button>
    </div>
  </div>

  <div class="regex-cheatsheet">
    <button class="cheatsheet-toggle" onclick="toggleCheatsheet()">📖 Regex Cheat Sheet</button>
    <div class="cheatsheet-content" id="cheatsheet" style="display:none">
      <table>
        <thead><tr><th>Token</th><th>Meaning</th><th>Example</th><th>Matches</th></tr></thead>
        <tbody>
          <tr><td><code>.</code></td><td>Any character (except newline)</td><td><code>h.t</code></td><td>hat, hot, h3t</td></tr>
          <tr><td><code>\d</code></td><td>Digit [0-9]</td><td><code>\d{3}</code></td><td>123, 456</td></tr>
          <tr><td><code>\w</code></td><td>Word char [a-zA-Z0-9_]</td><td><code>\w+</code></td><td>hello, test_1</td></tr>
          <tr><td><code>\s</code></td><td>Whitespace</td><td><code>\s+</code></td><td>spaces, tabs</td></tr>
          <tr><td><code>^</code></td><td>Start of string/line</td><td><code>^Hello</code></td><td>Hello at start</td></tr>
          <tr><td><code>$</code></td><td>End of string/line</td><td><code>\.$</code></td><td>. at end</td></tr>
          <tr><td><code>*</code></td><td>0 or more</td><td><code>ab*c</code></td><td>ac, abc, abbc</td></tr>
          <tr><td><code>+</code></td><td>1 or more</td><td><code>ab+c</code></td><td>abc, abbc</td></tr>
          <tr><td><code>?</code></td><td>0 or 1 (optional)</td><td><code>colou?r</code></td><td>color, colour</td></tr>
          <tr><td><code>{n,m}</code></td><td>n to m times</td><td><code>\d{2,4}</code></td><td>12, 123, 1234</td></tr>
          <tr><td><code>[abc]</code></td><td>Character class</td><td><code>[aeiou]</code></td><td>any vowel</td></tr>
          <tr><td><code>(...)</code></td><td>Capture group</td><td><code>(\w+)@(\w+)</code></td><td>Groups email parts</td></tr>
          <tr><td><code>|</code></td><td>Alternation (OR)</td><td><code>cat|dog</code></td><td>cat or dog</td></tr>
          <tr><td><code>\b</code></td><td>Word boundary</td><td><code>\bthe\b</code></td><td>the (not in other)</td></tr>
          <tr><td><code>(?=...)</code></td><td>Lookahead</td><td><code>\w+(?=ing)</code></td><td>run before -ing</td></tr>
          <tr><td><code>(?!...)</code></td><td>Negative lookahead</td><td><code>\d+(?!\.)</code></td><td>digits not before .</td></tr>
        </tbody>
      </table>
    </div>
  </div>

<style>
.regex-section{margin-bottom:1.25rem}
.regex-label{display:block;color:var(--text2);font-size:.9rem;margin-bottom:.5rem}
.regex-pattern-row{display:flex;gap:.75rem;align-items:flex-end;flex-wrap:wrap}
.regex-input-group{flex:1;min-width:0}
.regex-input-wrap{display:flex;align-items:center;background:var(--surface2);border:1px solid var(--border);border-radius:8px;overflow:hidden;transition:border-color .2s}
.regex-input-wrap:focus-within{border-color:var(--cyan)}
.regex-slash{padding:0 .75rem;color:var(--text2);font-family:'JetBrains Mono',monospace;font-size:1rem;user-select:none}
.regex-input{flex:1;background:none;border:none;padding:.7rem .5rem .7rem 0;font-family:'JetBrains Mono',monospace;font-size:.95rem;color:var(--text);outline:none;min-width:0}
.regex-input::placeholder{color:var(--text2)}
.regex-flags-input{width:60px;background:none;border:none;border-left:1px solid var(--border);padding:.7rem .5rem;font-family:'JetBrains Mono',monospace;font-size:.95rem;color:var(--cyan);outline:none;text-align:center}
.regex-textarea{width:100%;background:var(--surface2);border:1px solid var(--border);border-radius:8px;padding:.75rem 1rem;font-family:'JetBrains Mono',monospace;font-size:.9rem;color:var(--text);resize:vertical;box-sizing:border-box;line-height:1.6;transition:border-color .2s}
.regex-textarea:focus{outline:none;border-color:var(--cyan)}
.regex-textarea::placeholder{color:var(--text2)}
.regex-flag-toggles{display:flex;flex-wrap:wrap;gap:.75rem;margin-top:.75rem}
.flag-toggle{display:flex;align-items:center;gap:.4rem;font-size:.82rem;color:var(--text2);cursor:pointer}
.flag-toggle input{accent-color:var(--cyan);cursor:pointer}
.regex-error{color:var(--rose);font-size:.85rem;margin-top:.5rem;min-height:1.2em}
.regex-results{display:flex;flex-direction:column;gap:1rem;margin-top:1.5rem}
.match-info{display:flex;flex-wrap:wrap;gap:1.5rem}
.match-stat{font-size:.9rem;color:var(--text2)}.match-stat span:last-child{color:var(--cyan);font-weight:700;margin-left:.3rem}
.regex-highlight{background:var(--surface2);border:1px solid var(--border);border-radius:8px;padding:.75rem 1rem;font-family:'JetBrains Mono',monospace;font-size:.9rem;color:var(--text);line-height:1.7;white-space:pre-wrap;word-break:break-all;min-height:60px}
.regex-highlight mark{background:rgba(108,99,255,.25);color:var(--text);border-radius:3px;padding:1px 0;border-bottom:2px solid var(--cyan)}
.regex-highlight mark.g0{background:rgba(108,99,255,.25);border-color:var(--cyan)}
.regex-highlight mark.g1{background:var(--rose-dim);border-color:var(--rose)}
.regex-highlight mark.g2{background:var(--green-dim);border-color:var(--green)}
.regex-highlight mark.g3{background:var(--amber-dim);border-color:var(--amber)}
.regex-highlight mark.g4{background:rgba(107,200,255,.25);border-color:#6bc8ff}
.no-match{color:var(--text2)}
.regex-groups{display:flex;flex-direction:column;gap:.5rem;max-height:200px;overflow-y:auto}
.group-row{display:flex;align-items:center;gap:.5rem;background:var(--surface);border:1px solid var(--border);border-radius:6px;padding:.5rem .75rem;font-size:.85rem}
.group-num{color:var(--text2);min-width:40px}
.group-val{flex:1;font-family:'JetBrains Mono',monospace;color:var(--cyan);word-break:break-all}
.regex-replace-wrap{position:relative}
.regex-replace-result{background:var(--surface2);border:1px solid var(--border);border-radius:8px;padding:.75rem 1rem;font-family:'JetBrains Mono',monospace;font-size:.9rem;color:var(--text);white-space:pre-wrap;word-break:break-all;margin-bottom:.5rem}
.hash-copy{position:absolute;top:0;right:0;display:flex;align-items:center;gap:4px;background:none;border:1px solid var(--border);color:var(--text2);padding:5px 10px;border-radius:6px;cursor:pointer;font-size:.78rem;transition:.2s;white-space:nowrap}
.hash-copy:hover{color:var(--cyan2);border-color:var(--cyan)}
.cheatsheet-toggle{background:var(--surface);border:1px solid var(--border);color:var(--text);padding:.6rem 1rem;border-radius:8px;cursor:pointer;font-size:.9rem;transition:.2s;width:100%;text-align:left;margin-top:1.5rem}
.cheatsheet-toggle:hover{border-color:var(--cyan)}
.cheatsheet-content{margin-top:.75rem;overflow-x:auto}
.cheatsheet-content table{width:100%;border-collapse:collapse;font-size:.85rem}
.cheatsheet-content th{text-align:left;background:var(--surface2);color:var(--text2);padding:.5rem .75rem;border:1px solid var(--border);font-weight:600}
.cheatsheet-content td{padding:.5rem .75rem;border:1px solid var(--border);color:var(--text)}
.cheatsheet-content td code{background:var(--surface2);padding:1px 5px;border-radius:3px;font-family:'JetBrains Mono',monospace;font-size:.82rem;color:var(--cyan)}
.cheatsheet-content tr:hover td{background:rgba(108,99,255,.05)}
</style>

<script>
const patternInput=document.getElementById('regex-pattern');
const flagsInput=document.getElementById('regex-flags');
const testInput=document.getElementById('regex-test-string');
const replaceInput=document.getElementById('regex-replacement');
const errorEl=document.getElementById('regex-error');
const highlightEl=document.getElementById('regex-highlight');
const matchInfo=document.getElementById('match-info');
const matchCountEl=document.getElementById('match-count');
const groupsWrap=document.getElementById('groups-wrap');
const groupsEl=document.getElementById('regex-groups');
const replaceWrap=document.getElementById('replace-wrap');
const replaceResult=document.getElementById('replace-result');
const flagG=document.getElementById('flag-g');
const flagI=document.getElementById('flag-i');
const flagM=document.getElementById('flag-m');
const flagS=document.getElementById('flag-s');

[patternInput,flagsInput,testInput,replaceInput].forEach(el=>{
  el.addEventListener('input',runRegex);
});

[flagG,flagI,flagM,flagS].forEach(cb=>{
  cb.addEventListener('change',()=>{
    let f='';
    if(flagG.checked)f+='g';
    if(flagI.checked)f+='i';
    if(flagM.checked)f+='m';
    if(flagS.checked)f+='s';
    flagsInput.value=f;
    runRegex();
  });
});

flagsInput.addEventListener('input',()=>{
  flagG.checked=flagsInput.value.includes('g');
  flagI.checked=flagsInput.value.includes('i');
  flagM.checked=flagsInput.value.includes('m');
  flagS.checked=flagsInput.value.includes('s');
  runRegex();
});

function runRegex(){
  const pattern=patternInput.value;
  const flags=flagsInput.value;
  const testStr=testInput.value;
  errorEl.textContent='';
  matchInfo.style.display='none';
  groupsWrap.style.display='none';
  replaceWrap.style.display='none';
  groupsEl.innerHTML='';

  if(!pattern){highlightEl.innerHTML='<span class="no-match">Enter a pattern and test string above</span>';return}
  if(!testStr){highlightEl.innerHTML='<span class="no-match">Enter a test string</span>';return}

  let regex;
  try{regex=new RegExp(pattern,flags)}catch(e){errorEl.textContent='⚠ '+e.message;highlightEl.innerHTML='<span class="no-match">Invalid regex</span>';return}

  // Find all matches for highlighting
  const matches=[];
  const isGlobal=flags.includes('g');
  const searchFlags=flags.replace('g','');
  const searchRegex=new RegExp(pattern,searchFlags+(searchFlags.includes('g')?'':'g'));
  let m;
  while((m=searchRegex.exec(testStr))!==null){
    matches.push({index:m.index,length:m[0].length,groups:Array.from(m).slice(1)});
    if(!isGlobal)break;
    if(m[0].length===0)searchRegex.lastIndex++;
  }

  if(matches.length===0){
    highlightEl.textContent=testStr;
    highlightEl.classList.add('no-match');
    matchInfo.style.display='flex';
    matchCountEl.textContent='0';
    return;
  }

  highlightEl.classList.remove('no-match');
  matchInfo.style.display='flex';
  matchCountEl.textContent=matches.length;

  // Build highlighted text
  let html='';
  let last=0;
  matches.forEach(match=>{
    html+=escapeHtml(testStr.slice(last,match.index));
    html+='<mark class="g0">'+escapeHtml(testStr.slice(match.index,match.index+match.length))+'</mark>';
    last=match.index+match.length;
  });
  html+=escapeHtml(testStr.slice(last));
  highlightEl.innerHTML=html;

  // Capture groups
  if(matches.some(m=>m.groups.length>0)){
    groupsWrap.style.display='block';
    matches.forEach((match,mi)=>{
      match.groups.forEach((g,gi)=>{
        if(g===undefined)return;
        const row=document.createElement('div');
        row.className='group-row';
        row.innerHTML='<span class="group-num">$'+(gi+1)+(mi>0?' (match '+(mi+1)+')':'')+'</span><span class="group-val">'+escapeHtml(g)+'</span>';
        groupsEl.appendChild(row);
      });
    });
  }

  // Replacement
  if(replaceInput.value){
    replaceWrap.style.display='block';
    let result;
    try{result=testStr.replace(regex,replaceInput.value)}catch(e){result='Error: '+e.message}
    replaceResult.textContent=result;
  }
}

function escapeHtml(s){
  return s.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

function toggleCheatsheet(){
  const cs=document.getElementById('cheatsheet');
  cs.style.display=cs.style.display==='none'?'block':'none';
}

function copyReplace(btn){
  const val=document.getElementById('replace-result').textContent;
  navigator.clipboard.writeText(val).then(()=>{
    const label=btn.querySelector('.copy-label');
    label.textContent='Copied!';
    setTimeout(()=>label.textContent='Copy',1500);
  });
}
</script>

<?php $share_tool_name = 'Regex Tester'; ?>
<?php include "../_includes/share-button.php"; ?>
</div>
<?php include "../_includes/tool-sidebar.php"; ?>
</div><!-- /tool-content-wrapper -->

<?php include "../_includes/footer.php"; ?>
