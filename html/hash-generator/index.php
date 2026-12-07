<?php
$noindex = true;
$is_tool_page = true;
$active_tool = 'hash-generator';
$current_slug = 'tools';
$page_title = 'Free Hash Generator — MD5, SHA-1, SHA-256, SHA-512 — sky-health-check';
$page_desc = 'Generate MD5, SHA-1, SHA-256, and SHA-512 hashes from any text instantly in your browser. Free, no signup, no data sent to any server.';
$page_url = 'https://www.example.com/hash-generator/';
$canonical = 'https://www.example.com/hash-generator/';
$jsonld = '{"@context":"https://schema.org","@type":"WebApplication","name":"Free Hash Generator","url":"https://www.example.com/hash-generator/","description":"Generate MD5, SHA-1, SHA-256, and SHA-512 hashes from any text instantly in your browser. Free, no signup.","applicationCategory":"UtilitiesApplication","operatingSystem":"Any","offers":{"@type":"Offer","price":"0","priceCurrency":"USD"},"provider":{"@type":"Organization","name":"sky-health-check","url":"https://www.example.com"}}';
?>
<?php
$faq_data = [
  ['q' => "What hash algorithms are available?", 'a' => "The tool supports MD5, SHA-1, SHA-256, and SHA-512. Choose the algorithm based on your needs \u2014 SHA-256 is recommended for most security purposes."],
  ['q' => "Is MD5 still secure for passwords?", 'a' => "No. MD5 is considered cryptographically broken and should not be used for passwords. Use bcrypt or Argon2 for password hashing instead."],
  ['q' => "Does this tool store the input text?", 'a' => "No. All hashing is performed in your browser. Your text never leaves your device."],
];
?>
<?php include '../_includes/head.php'; ?>
<?php include '../_includes/faq-schema.php'; ?>


<div class="breadcrumb"><a href="/">Home</a><span>›</span> <a href="/tools/">Tools</a><span>›</span> Hash Generator</div>

<div class="tool-content-wrapper"><div class="tool-content">
  <a href="/" class="tool-back"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg> All Tools</a>
  <div class="tool-header"><h2><span class="th-icon tc3"><svg class="ico" aria-hidden="true" focusable="false"><use href="#i-lock-closed"/></svg></span> Hash Generator</h2><p class="subtitle">Generate MD5, SHA-1, SHA-256, and SHA-512 hashes instantly. Runs entirely in your browser.</p></div>
<div class="tool-desc">
<p><strong>Hashing</strong> is a one-way function that converts any input into a fixed-length string of characters. Unlike encryption, hashing cannot be reversed — the same input always produces the same output, but the output reveals nothing about the original data.</p>
<p>Common use cases include <strong>password storage</strong> (websites store hashes instead of plaintext passwords), <strong>file integrity verification</strong> (comparing hash values to detect tampering or corruption), and <strong>checksums</strong> (ensuring files downloaded correctly).</p>
<p>SHA-256 and SHA-512 are considered secure for modern applications. MD5 and SHA-1 are cryptographically broken and should only be used for non-security purposes like cache keys or deduplication. This generator runs entirely in your browser — your text never leaves your device.</p>
</div>

  <div class="hash-input-section">
    <label for="hash-input" class="hash-label">Enter text to hash:</label>
    <textarea id="hash-input" class="hash-textarea" rows="4" placeholder="Type or paste text here…" oninput="scheduleHash()"></textarea>
  </div>

  <div class="hash-results" id="hash-results">
    <div class="hash-card" id="card-md5">
      <div class="hash-card-header">
        <span class="hash-algo">MD5</span>
        <span class="hash-bits">128-bit</span>
      </div>
      <div class="hash-value-wrap">
        <code class="hash-value" id="hash-md5">—</code>
        <button class="hash-copy" onclick="copyHash('hash-md5',this)" title="Copy to clipboard">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
          <span class="copy-label">Copy</span>
        </button>
      </div>
    </div>

    <div class="hash-card" id="card-sha1">
      <div class="hash-card-header">
        <span class="hash-algo">SHA-1</span>
        <span class="hash-bits">160-bit</span>
      </div>
      <div class="hash-value-wrap">
        <code class="hash-value" id="hash-sha1">—</code>
        <button class="hash-copy" onclick="copyHash('hash-sha1',this)" title="Copy to clipboard">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
          <span class="copy-label">Copy</span>
        </button>
      </div>
    </div>

    <div class="hash-card" id="card-sha256">
      <div class="hash-card-header">
        <span class="hash-algo">SHA-256</span>
        <span class="hash-bits">256-bit</span>
      </div>
      <div class="hash-value-wrap">
        <code class="hash-value" id="hash-sha256">—</code>
        <button class="hash-copy" onclick="copyHash('hash-sha256',this)" title="Copy to clipboard">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
          <span class="copy-label">Copy</span>
        </button>
      </div>
    </div>

    <div class="hash-card" id="card-sha512">
      <div class="hash-card-header">
        <span class="hash-algo">SHA-512</span>
        <span class="hash-bits">512-bit</span>
      </div>
      <div class="hash-value-wrap">
        <code class="hash-value" id="hash-sha512">—</code>
        <button class="hash-copy" onclick="copyHash('hash-sha512',this)" title="Copy to clipboard">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
          <span class="copy-label">Copy</span>
        </button>
      </div>
    </div>
  </div>

<style>
.hash-input-section{margin-bottom:1.5rem}
.hash-label{display:block;color:var(--text2);font-size:.9rem;margin-bottom:.5rem}
.hash-textarea{width:100%;background:var(--surface2);border:1px solid var(--border);border-radius:8px;padding:.75rem 1rem;font-family:'JetBrains Mono',monospace;font-size:.95rem;color:var(--text);resize:vertical;box-sizing:border-box;line-height:1.5;transition:border-color .2s}
.hash-textarea:focus{outline:none;border-color:var(--cyan)}
.hash-textarea::placeholder{color:var(--text2)}
.hash-results{display:flex;flex-direction:column;gap:1rem}
.hash-card{background:var(--surface);border:1px solid var(--border);border-radius:8px;padding:.85rem 1rem;transition:border-color .2s}
.hash-card:hover{border-color:var(--cyan)}
.hash-card-header{display:flex;align-items:center;gap:.75rem;margin-bottom:.6rem}
.hash-algo{font-weight:700;font-size:.95rem;color:var(--text)}
.hash-bits{font-size:.75rem;color:var(--text2);background:var(--surface2);padding:2px 8px;border-radius:4px}
.hash-value-wrap{display:flex;align-items:center;gap:.75rem}
.hash-value{flex:1;font-family:'JetBrains Mono',monospace;font-size:.85rem;color:var(--cyan);word-break:break-all;line-height:1.5;background:none;border:none;padding:0}
.hash-copy{display:flex;align-items:center;gap:4px;background:none;border:1px solid var(--border);color:var(--text2);padding:5px 10px;border-radius:6px;cursor:pointer;font-size:.78rem;transition:.2s;white-space:nowrap;flex-shrink:0}
.hash-copy:hover{color:var(--cyan2);border-color:var(--cyan)}
.hash-copy .copy-label{pointer-events:none}
</style>

<script>
let hashTimer=null;
function scheduleHash(){clearTimeout(hashTimer);hashTimer=setTimeout(computeHashes,200)}

async function computeHashes(){
  const text=document.getElementById('hash-input').value;
  if(!text){document.getElementById('hash-md5').textContent='—';document.getElementById('hash-sha1').textContent='—';document.getElementById('hash-sha256').textContent='—';document.getElementById('hash-sha512').textContent='—';return}
  const encoder=new TextEncoder();
  const data=encoder.encode(text);
  const sha1=await crypto.subtle.digest('SHA-1',data);
  const sha256=await crypto.subtle.digest('SHA-256',data);
  const sha512=await crypto.subtle.digest('SHA-512',data);
  document.getElementById('hash-sha1').textContent=bufToHex(sha1);
  document.getElementById('hash-sha256').textContent=bufToHex(sha256);
  document.getElementById('hash-sha512').textContent=bufToHex(sha512);
  // MD5 fallback: Web Crypto doesn't support MD5, use lightweight pure-JS
  document.getElementById('hash-md5').textContent=md5Hex(data);
}

function bufToHex(buf){return Array.from(new Uint8Array(buf)).map(b=>b.toString(16).padStart(2,'0')).join('')}

// Minimal MD5 implementation (pure JS, UTF-8 bytes)
function md5Hex(bytes){
  const u8=bytes instanceof Uint8Array?bytes:new Uint8Array(bytes);
  function cmn(q,a,b,x,s,t){a=add32(add32(a,q),add32(x,t));return add32((a<<s)|(a>>>(32-s)),b)}
  function ff(a,b,c,d,x,s,t){return cmn((b&c)|((~b)&d),a,b,x,s,t)}
  function gg(a,b,c,d,x,s,t){return cmn((b&d)|(c&(~d)),a,b,x,s,t)}
  function hh(a,b,c,d,x,s,t){return cmn(b^c^d,a,b,x,s,t)}
  function ii(a,b,c,d,x,s,t){return cmn(c^(b|(~d)),a,b,x,s,t)}
  function add32(a,b){return(a+b)&0xFFFFFFFF}
  function md5cycle(x,k){let a=x[0],b=x[1],c=x[2],d=x[3];a=ff(a,b,c,d,k[0],7,0xd76aa478);d=ff(d,a,b,c,k[1],12,0xe8c7b756);c=ff(c,d,a,b,k[2],17,0x242070db);b=ff(b,c,d,a,k[3],22,0xc1bdceee);a=ff(a,b,c,d,k[4],7,0xf57c0faf);d=ff(d,a,b,c,k[5],12,0x4787c62a);c=ff(c,d,a,b,k[6],17,0xa8304613);b=ff(b,c,d,a,k[7],22,0xfd469501);a=ff(a,b,c,d,k[8],7,0x698098d8);d=ff(d,a,b,c,k[9],12,0x8b44f7af);c=ff(c,d,a,b,k[10],17,0xffff5bb1);b=ff(b,c,d,a,k[11],22,0x895cd7be);a=ff(a,b,c,d,k[12],7,0x6b901122);d=ff(d,a,b,c,k[13],12,0xfd987193);c=ff(c,d,a,b,k[14],17,0xa679438e);b=ff(b,c,d,a,k[15],22,0x49b40821);a=gg(a,b,c,d,k[1],5,0xf61e2562);d=gg(d,a,b,c,k[6],9,0xc040b340);c=gg(c,d,a,b,k[11],14,0x265e5a51);b=gg(b,c,d,a,k[0],20,0xe9b6c7aa);a=gg(a,b,c,d,k[5],5,0xd62f105d);d=gg(d,a,b,c,k[10],9,0x02441453);c=gg(c,d,a,b,k[15],14,0xd8a1e681);b=gg(b,c,d,a,k[4],20,0xe7d3fbc8);a=gg(a,b,c,d,k[9],5,0x21e1cde6);d=gg(d,a,b,c,k[14],9,0xc33707d6);c=gg(c,d,a,b,k[3],14,0xf4d50d87);b=gg(b,c,d,a,k[8],20,0x455a14ed);a=gg(a,b,c,d,k[13],5,0xa9e3e905);d=gg(d,a,b,c,k[2],9,0xfcefa3f8);c=gg(c,d,a,b,k[7],14,0x676f02d9);b=gg(b,c,d,a,k[12],20,0x8d2a4c8a);a=hh(a,b,c,d,k[5],4,0xfffa3942);d=hh(d,a,b,c,k[8],11,0x8771f681);c=hh(c,d,a,b,k[11],16,0x6d9d6122);b=hh(b,c,d,a,k[14],23,0xfde5380c);a=hh(a,b,c,d,k[1],4,0xa4beea44);d=hh(d,a,b,c,k[4],11,0x4bdecfa9);c=hh(c,d,a,b,k[7],16,0xf6bb4b60);b=hh(b,c,d,a,k[10],23,0xbebfbc70);a=hh(a,b,c,d,k[13],4,0x289b7ec6);d=hh(d,a,b,c,k[0],11,0xeaa127fa);c=hh(c,d,a,b,k[3],16,0xd4ef3085);b=hh(b,c,d,a,k[6],23,0x04881d05);a=hh(a,b,c,d,k[9],4,0xd9d4d039);d=hh(d,a,b,c,k[12],11,0xe6db99e5);c=hh(c,d,a,b,k[15],16,0x1fa27cf8);b=hh(b,c,d,a,k[2],23,0xc4ac5665);a=ii(a,b,c,d,k[0],6,0xf4292244);d=ii(d,a,b,c,k[7],10,0x432aff97);c=ii(c,d,a,b,k[14],15,0xab9423a7);b=ii(b,c,d,a,k[5],21,0xfc93a039);a=ii(a,b,c,d,k[12],6,0x655b59c3);d=ii(d,a,b,c,k[3],10,0x8f0ccc92);c=ii(c,d,a,b,k[10],15,0xffeff47d);b=ii(b,c,d,a,k[1],21,0x85845dd1);a=ii(a,b,c,d,k[8],6,0x6fa87e4f);d=ii(d,a,b,c,k[15],10,0xfe2ce6e0);c=ii(c,d,a,b,k[6],15,0xa3014314);b=ii(b,c,d,a,k[13],21,0x4e0811a1);a=ii(a,b,c,d,k[4],6,0xf7537e82);d=ii(d,a,b,c,k[11],10,0xbd3af235);c=ii(c,d,a,b,k[2],15,0x2ad7d2bb);b=ii(b,c,d,a,k[9],21,0xeb86d391);x[0]=add32(a,x[0]);x[1]=add32(b,x[1]);x[2]=add32(c,x[2]);x[3]=add32(d,x[3])}
  function md5blk(off){const md5blks=[];for(let i=0;i<64;i+=4){md5blks[i>>2]=u8[off+i]+(u8[off+i+1]<<8)+(u8[off+i+2]<<16)+(u8[off+i+3]<<24)}return md5blks}
  const n=u8.length;let state=[0x67452301,0xefcdab89,0x98badcfe,0x10325476];
  let i;for(i=64;i<=n;i+=64){md5cycle(state,md5blk(i-64))}
  const tail=new Uint8Array(64);const rem=n-(i-64);tail.set(u8.subarray(i-64,i-64+rem));tail[rem]=0x80;
  const words=[];for(i=0;i<56;i+=4){words[i>>2]=tail[i]+(tail[i+1]<<8)+(tail[i+2]<<16)+(tail[i+3]<<24)}
  words[14]=((n*8)&0xFFFFFFFF);words[15]=(((n*8)>>>32)&0xFFFFFFFF);
  md5cycle(state,words);
  function rhex(n){let s='';for(let j=0;j<4;j++)s+=((n>>(j*8))&0xFF).toString(16).padStart(2,'0');return s}
  return rhex(state[0])+rhex(state[1])+rhex(state[2])+rhex(state[3]);
}

function copyHash(id,btn){
  const val=document.getElementById(id).textContent;
  if(!val||val==='—')return;
  navigator.clipboard.writeText(val).then(()=>{
    const label=btn.querySelector('.copy-label');
    label.textContent='Copied!';
    setTimeout(()=>label.textContent='Copy',1500);
  });
}
</script>

<?php $share_tool_name = 'Hash Generator'; ?>
<?php include "../_includes/share-button.php"; ?>
<?php include '../_includes/tool-faq.php'; ?>
<?php include '../_includes/tool-editorial.php'; ?>
</div>
<?php include "../_includes/tool-sidebar.php"; ?>
</div><!-- /tool-content-wrapper -->

<?php include "../_includes/footer.php"; ?>
