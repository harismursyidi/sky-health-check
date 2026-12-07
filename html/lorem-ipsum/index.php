<?php
$noindex = true;
$is_tool_page = true;
$active_tool = 'lorem-ipsum';
$current_slug = 'tools';
$page_title = 'Free Lorem Ipsum Generator — sky-health-check';
$page_desc = 'Generate Lorem Ipsum placeholder text — paragraphs, sentences, or words. Free, no signup, runs entirely in your browser.';
$page_url = 'https://www.example.com/lorem-ipsum/';
$canonical = 'https://www.example.com/lorem-ipsum/';
$jsonld = '{"@context":"https://schema.org","@type":"WebApplication","name":"Free Lorem Ipsum Generator","url":"https://www.example.com/lorem-ipsum/","description":"Generate Lorem Ipsum placeholder text instantly. Free, no signup, runs entirely in your browser.","applicationCategory":"UtilitiesApplication","operatingSystem":"Any","offers":{"@type":"Offer","price":"0","priceCurrency":"USD"},"provider":{"@type":"Organization","name":"sky-health-check","url":"https://www.example.com"}}';
?>
<?php
$faq_data = [
  ['q' => "What is Lorem Ipsum?", 'a' => "Lorem Ipsum is placeholder text used in design and publishing. It mimics the look of real text without distracting from layout evaluation."],
  ['q' => "How much text can I generate?", 'a' => "You can generate paragraphs, sentences, or words. Adjust the count to get the amount of filler text you need for your mockup or prototype."],
  ['q' => "Is the generated text unique each time?", 'a' => "The tool uses the classic Lorem Ipsum text and presents segments in a consistent order. For truly unique text, consider using a more advanced generator."],
];
?>
<?php include '../_includes/head.php'; ?>
<?php include '../_includes/faq-schema.php'; ?>


<div class="breadcrumb"><a href="/">Home</a><span>›</span> <a href="/tools/">Tools</a><span>›</span> Lorem Ipsum Generator</div>

<div class="tool-content-wrapper"><div class="tool-content">
  <a href="/" class="tool-back"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg> All Tools</a>
  <div class="tool-header"><h2><span class="th-icon tc3"><svg class="ico" aria-hidden="true" focusable="false"><use href="#i-whois"/></svg></span> Lorem Ipsum Generator</h2><p class="subtitle">Generate placeholder text for design mockups and typography testing. Runs entirely in your browser.</p></div>
<div class="tool-desc">
<p><strong>Lorem Ipsum</strong> is placeholder text used since the 1500s in the printing and typesetting industry. It's derived from a work by Cicero (45 BC) called "de Finibus Bonorum et Malorum" (On the Ends of Good and Evil).</p>
<p>Designers and developers use it to <strong>fill layout mockups</strong> with realistic-looking text, test <strong>typography and font rendering</strong>, prototype <strong>page layouts and spacing</strong>, and demonstrate <strong>visual design</strong> without distracting content. The text looks like readable English but has no actual meaning, letting viewers focus on design rather than content.</p>
</div>

  <div class="lorem-options">
    <div class="lorem-type-group">
      <label class="lorem-type-btn active"><input type="radio" name="type" value="paragraphs" checked><span>Paragraphs</span></label>
      <label class="lorem-type-btn"><input type="radio" name="type" value="sentences"><span>Sentences</span></label>
      <label class="lorem-type-btn"><input type="radio" name="type" value="words"><span>Words</span></label>
    </div>
    <div class="lorem-count-row">
      <label class="lorem-label">Amount:</label>
      <input type="number" id="lorem-count" class="lorem-count-input" min="1" max="100" value="3">
    </div>
    <div class="lolem-start-row">
      <label class="flag-toggle"><input type="checkbox" id="lorem-start" checked><span>Start with "Lorem ipsum dolor sit amet…"</span></label>
    </div>
    <button class="lorem-generate" onclick="generateLorem()">Generate</button>
  </div>

  <div class="lorem-output-section" id="lorem-output-section" style="display:none">
    <div class="lorem-output-actions">
      <button class="hash-copy" onclick="copyText(this)" title="Copy plain text"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg><span class="copy-label">Copy Text</span></button>
      <button class="hash-copy" onclick="copyHtml(this)" title="Copy as HTML"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg><span class="copy-label">Copy HTML</span></button>
    </div>
    <div class="lorem-output" id="lorem-output"></div>
  </div>

<style>
.lorem-options{display:flex;flex-wrap:wrap;align-items:center;gap:1rem;margin-bottom:1.5rem}
.lorem-type-group{display:flex;gap:.25rem}
.lorem-type-btn{cursor:pointer}
.lorem-type-btn input{display:none}
.lorem-type-btn span{display:block;padding:.5rem 1rem;border:1px solid var(--border);border-radius:6px;font-size:.85rem;color:var(--text2);background:var(--surface);transition:.2s}
.lorem-type-btn input:checked+span{background:var(--cyan);color:#fff;border-color:var(--cyan)}
.lorem-type-btn:hover span{border-color:var(--cyan)}
.lorem-count-row{display:flex;align-items:center;gap:.5rem}
.lorem-label{color:var(--text2);font-size:.9rem}
.lorem-count-input{width:70px;background:var(--surface2);border:1px solid var(--border);border-radius:6px;padding:.45rem .5rem;font-size:.9rem;color:var(--text);text-align:center;outline:none;transition:border-color .2s;-moz-appearance:textfield}
.lorem-count-input:focus{border-color:var(--cyan)}
.lorem-count-input::-webkit-inner-spin-button,.lorem-count-input::-webkit-outer-spin-button{-webkit-appearance:none}
.lolem-start-row{display:flex;align-items:center}
.flag-toggle{display:flex;align-items:center;gap:.4rem;font-size:.82rem;color:var(--text2);cursor:pointer}
.flag-toggle input{accent-color:var(--cyan);cursor:pointer}
.lorem-generate{background:var(--cyan);color:#fff;border:none;padding:.55rem 1.5rem;border-radius:8px;font-size:.9rem;font-weight:600;cursor:pointer;transition:.2s;margin-left:auto}
.lorem-generate:hover{opacity:.85}
.lorem-output-section{margin-top:1rem}
.lorem-output-actions{display:flex;gap:.5rem;margin-bottom:.5rem}
.hash-copy{display:flex;align-items:center;gap:4px;background:none;border:1px solid var(--border);color:var(--text2);padding:5px 10px;border-radius:6px;cursor:pointer;font-size:.78rem;transition:.2s;white-space:nowrap}
.hash-copy:hover{color:var(--cyan2);border-color:var(--cyan)}
.lorem-output{background:var(--surface2);border:1px solid var(--border);border-radius:8px;padding:1rem 1.25rem;color:var(--text);line-height:1.7;font-size:.95rem;max-height:500px;overflow-y:auto}
.lorem-output p{margin:0 0 1rem}
.lorem-output p:last-child{margin-bottom:0}
</style>

<script>
const WORDS=['lorem','ipsum','dolor','sit','amet','consectetur','adipiscing','elit','sed','do','eiusmod','tempor','incididunt','ut','labore','et','dolore','magna','aliqua','enim','ad','minim','veniam','quis','nostrud','exercitation','ullamco','laboris','nisi','aliquip','ex','ea','commodo','consequat','duis','aute','irure','in','reprehenderit','voluptate','velit','esse','cillum','fugiat','nulla','pariatur','excepteur','sint','occaecat','cupidatat','non','proident','sunt','culpa','qui','officia','deserunt','mollit','anim','id','est','laborum','ac','accumsan','aliquet','ante','arcu','at','auctor','augue','bibendum','blandit','condimentum','congue','cras','curabitur','cursus','dapibus','diam','dictum','dignissim','donec','dui','efficitur','egestas','elementum','euismod','facilisis','fames','faucibus','felis','fermentum','finibus','fringilla','fusce','gravida','habitant','habitasse','hendrerit','iaculis','imperdiet','integer','interdum','justo','lacus','laoreet','lectus','leo','libero','ligula','lobortis','luctus','maecenas','massa','mattis','mauris','maximus','metus','mi','morbi','nam','nec','neque','nibh','nunc','odio','orci','ornare','pellentesque','pharetra','phasellus','placerat','plat','praesent','pretium','proin','pulvinar','purus','quam','risus','rutrum','sagittis','sapien','scelerisque','semper','senectus','sollicitudin','suscipit','tellus','tincidunt','tortor','tristique','turpis','ultrices','ultricies','urna','varius','vehicula','vel','vestibulum','vitae','vivamus','viverra','volutpat','vulputate'];

const LOREM_START='Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.';

function randWord(){return WORDS[Math.floor(Math.random()*WORDS.length)]}

function genSentence(minW,maxW){
  const len=minW+Math.floor(Math.random()*(maxW-minW+1));
  let words=[];
  for(let i=0;i<len;i++)words.push(randWord());
  words[0]=words[0].charAt(0).toUpperCase()+words[0].slice(1);
  return words.join(' ')+'.';
}

function genParagraph(sentences){
  let s=[];
  for(let i=0;i<sentences;i++)s.push(genSentence(8,16));
  return s.join(' ');
}

let lastPlain='', lastHtml='';

function generateLorem(){
  const type=document.querySelector('input[name=type]:checked').value;
  const count=Math.max(1,Math.min(100,parseInt(document.getElementById('lorem-count').value)||1));
  const startWith=document.getElementById('lorem-start').checked;
  const output=document.getElementById('lorem-output');
  const section=document.getElementById('lorem-output-section');
  section.style.display='block';
  let plain='';
  let html='';

  if(type==='words'){
    let words=[];
    if(startWith){
      const prefixWords=LOREM_START.replace(/\.$/,'').split(' ');
      for(let i=0;i<Math.min(count,prefixWords.length);i++)words.push(prefixWords[i]);
      for(let i=words.length;i<count;i++)words.push(randWord());
    }else{
      for(let i=0;i<count;i++)words.push(randWord());
    }
    plain=words.join(' ');
    html='<p>'+escapeHtml(plain)+'</p>';
  }else if(type==='sentences'){
    let sentences=[];
    for(let i=0;i<count;i++)sentences.push(genSentence(8,16));
    if(startWith&&sentences[0])sentences[0]=LOREM_START;
    plain=sentences.join(' ');
    html=sentences.map(s=>'<p>'+escapeHtml(s)+'</p>').join('\n');
  }else{
    let paras=[];
    for(let i=0;i<count;i++){
      const sentCount=3+Math.floor(Math.random()*5);
      paras.push(genParagraph(sentCount));
    }
    if(startWith&&paras[0])paras[0]=LOREM_START+' '+paras[0];
    plain=paras.join('\n\n');
    html=paras.map(p=>'<p>'+escapeHtml(p)+'</p>').join('\n');
  }

  output.innerHTML=html;
  lastPlain=plain;
  lastHtml=html;
}

function escapeHtml(s){return s.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;')}

function copyText(btn){
  navigator.clipboard.writeText(lastPlain).then(()=>{const l=btn.querySelector('.copy-label');l.textContent='Copied!';setTimeout(()=>l.textContent='Copy Text',1500)});
}
function copyHtml(btn){
  navigator.clipboard.writeText(lastHtml).then(()=>{const l=btn.querySelector('.copy-label');l.textContent='Copied!';setTimeout(()=>l.textContent='Copy HTML',1500)});
}

// Type toggle active styling
document.querySelectorAll('input[name=type]').forEach(r=>{r.addEventListener('change',()=>{document.querySelectorAll('.lorem-type-btn').forEach(b=>b.classList.remove('active'));r.closest('.lorem-type-btn').classList.add('active')})});

generateLorem();
</script>

<?php $share_tool_name = 'Lorem Ipsum'; ?>
<?php include "../_includes/share-button.php"; ?>
</div>
<?php include "../_includes/tool-sidebar.php"; ?>
</div><!-- /tool-content-wrapper -->

<?php include "../_includes/footer.php"; ?>
