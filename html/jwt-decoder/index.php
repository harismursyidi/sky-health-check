<?php
$noindex = true;
$is_tool_page = true;
$active_tool = 'jwt-decoder';
$current_slug = 'tools';
$page_title = 'Free JWT Decoder — Decode JSON Web Tokens — sky-health-check';
$page_desc = 'Decode and inspect JWT (JSON Web Token) tokens instantly in your browser. View header, payload, and signature with claim highlighting. Free, no data sent to any server.';
$page_url = 'https://www.example.com/jwt-decoder/';
$canonical = 'https://www.example.com/jwt-decoder/';
$jsonld = '{"@context":"https://schema.org","@type":"WebApplication","name":"Free JWT Decoder","url":"https://www.example.com/jwt-decoder/","description":"Decode and inspect JWT tokens instantly. View header, payload, and signature with claim highlighting. Free, no data sent to any server.","applicationCategory":"UtilitiesApplication","operatingSystem":"Any","offers":{"@type":"Offer","price":"0","priceCurrency":"USD"},"provider":{"@type":"Organization","name":"sky-health-check","url":"https://www.example.com"}}';
?>
<?php
$faq_data = [
  ['q' => "What is a JWT?", 'a' => "A JSON Web Token (JWT) is a compact, URL-safe token used for authentication and information exchange. It consists of a header, payload, and signature separated by dots."],
  ['q' => "Can this tool verify JWT signatures?", 'a' => "The decoder displays the token contents and structure. For signature verification, use a dedicated library with your secret key or public key."],
  ['q' => "Is it safe to paste JWTs here?", 'a' => "The decoding runs entirely in your browser. Tokens are not sent to any server or stored anywhere."],
];
?>
<?php include '../_includes/head.php'; ?>
<?php include '../_includes/faq-schema.php'; ?>


<div class="breadcrumb"><a href="/">Home</a><span>›</span> <a href="/tools/">Tools</a><span>›</span> JWT Decoder</div>

<div class="tool-content-wrapper"><div class="tool-content">
  <a href="/" class="tool-back"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg> All Tools</a>
  <div class="tool-header"><h2><span class="th-icon tc3"><svg class="ico" aria-hidden="true" focusable="false"><use href="#i-lock-closed"/></svg></span> JWT Decoder</h2><p class="subtitle">Decode and inspect JSON Web Tokens instantly. Runs entirely in your browser — nothing sent to any server.</p></div>
<div class="tool-desc">
<p><strong>JWT (JSON Web Token)</strong> is a compact, URL-safe token format used for authentication and authorization. A JWT consists of three parts separated by dots: <strong>Header</strong> (algorithm and token type), <strong>Payload</strong> (claims/data), and <strong>Signature</strong> (cryptographic verification).</p>
<p>Common use cases: <strong>API authentication</strong> (OAuth2/OpenID Connect tokens), <strong>session management</strong> (stateless sessions), <strong>information exchange</strong> (securely transmitting claims between parties). ⚠️ <strong>Never store secrets or sensitive data in a JWT payload</strong> — the payload is only base64-encoded, not encrypted. Anyone who intercepts the token can read it.</p>
</div>

  <div class="jwt-input-section">
    <label for="jwt-input" class="jwt-label">Paste your JWT token:</label>
    <textarea id="jwt-input" class="jwt-textarea" rows="5" placeholder="eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJzdWIiOiIxMjM0NTY3ODkwIiwibmFtZSI6IkpvaG4gRG9lIiwiaWF0IjoxNTE2MjM5MDIyfQ.SflKxwRJSMeKKF2QT4fwpMeJf36POk6yJV_adQssw5c" spellcheck="false"></textarea>
  </div>

  <div class="jwt-alerts" id="jwt-alerts"></div>

  <div class="jwt-decoded" id="jwt-decoded" style="display:none">
    <div class="jwt-part jwt-header-part">
      <div class="jwt-part-header"><span class="jwt-dot dot-blue"></span><h3>Header</h3></div>
      <pre class="jwt-code code-blue" id="jwt-header"></pre>
    </div>
    <div class="jwt-part jwt-payload-part">
      <div class="jwt-part-header"><span class="jwt-dot dot-green"></span><h3>Payload</h3><span class="jwt-age" id="jwt-age"></span></div>
      <pre class="jwt-code code-green" id="jwt-payload"></pre>
    </div>
    <div class="jwt-part jwt-signature-part">
      <div class="jwt-part-header"><span class="jwt-dot dot-orange"></span><h3>Signature</h3></div>
      <div class="jwt-sig-info">
        <div class="jwt-sig-row">
          <span class="sig-label">Algorithm</span>
          <code id="sig-alg"></code>
        </div>
        <div class="jwt-sig-row">
          <span class="sig-label">Base64</span>
          <code class="sig-val" id="sig-b64"></code>
        </div>
        <div class="jwt-sig-row">
          <span class="sig-label">Hex</span>
          <code class="sig-val" id="sig-hex"></code>
        </div>
        <div class="jwt-sig-note">🔒 Cannot verify signature without secret key. This only decodes — it does not validate.</div>
      </div>
    </div>
  </div>

<style>
.jwt-input-section{margin-bottom:1.25rem}
.jwt-label{display:block;color:var(--text2);font-size:.9rem;margin-bottom:.5rem}
.jwt-textarea{width:100%;background:var(--surface2);border:1px solid var(--border);border-radius:8px;padding:.75rem 1rem;font-family:'JetBrains Mono',monospace;font-size:.85rem;color:var(--text);resize:vertical;box-sizing:border-box;line-height:1.5;word-break:break-all;transition:border-color .2s}
.jwt-textarea:focus{outline:none;border-color:var(--cyan)}
.jwt-textarea::placeholder{color:var(--text2)}
.jwt-alerts{display:flex;flex-wrap:wrap;gap:.5rem;margin-bottom:1rem}
.jwt-alert{font-size:.82rem;padding:.35rem .75rem;border-radius:6px;font-weight:600}
.alert-expired{background:var(--rose-dim);color:var(--rose);border:1px solid rgba(244,63,94,0.25)}
.alert-nbf{background:var(--amber-dim);color:var(--amber);border:1px solid rgba(245,158,11,0.25)}
.alert-ok{background:var(--green-dim);color:var(--green);border:1px solid rgba(16,185,129,0.25)}
.jwt-decoded{display:flex;flex-direction:column;gap:1rem;margin-top:1.25rem}
.jwt-part{background:var(--surface);border:1px solid var(--border);border-radius:8px;overflow:hidden}
.jwt-part-header{display:flex;align-items:center;gap:.6rem;padding:.65rem .85rem;border-bottom:1px solid var(--border)}
.jwt-dot{width:10px;height:10px;border-radius:50%;flex-shrink:0}
.dot-blue{background:#60a5fa}.dot-green{background:#4ade80}.dot-orange{background:#fb923c}
.jwt-part-header h3{margin:0;font-size:.85rem;font-weight:600;color:var(--text2);text-transform:uppercase;letter-spacing:.5px}
.jwt-age{font-size:.75rem;color:var(--text2);margin-left:auto}
.jwt-code{padding:.75rem 1rem;font-family:'JetBrains Mono',monospace;font-size:.85rem;line-height:1.6;overflow-x:auto;white-space:pre-wrap;word-break:break-all}
.code-blue{color:#93c5fd;background:rgba(96,165,250,.04)}
.code-green{color:#86efac;background:rgba(74,222,128,.04)}
.code-orange{color:#fed7aa;background:rgba(251,146,60,.04)}
.jwt-code .json-key{color:#c084fc}
.jwt-code .json-str{color:#4ade80}
.jwt-code .json-num{color:#60a5fa}
.jwt-code .json-bool{color:#fb923c}
.jwt-code .json-null{color:#6b7280;font-style:italic}
.jwt-code .claim-hl{background:rgba(108,99,255,.12);border-radius:3px;padding:0 2px}
.jwt-sig-info{padding:.75rem 1rem;display:flex;flex-direction:column;gap:.5rem}
.jwt-sig-row{display:flex;align-items:center;gap:.5rem;font-size:.85rem}
.sig-label{color:var(--text2);min-width:60px;flex-shrink:0}
.sig-val{font-family:'JetBrains Mono',monospace;font-size:.78rem;color:var(--text);word-break:break-all;overflow:hidden;text-overflow:ellipsis}
.jwt-sig-note{font-size:.78rem;color:var(--text2);margin-top:.25rem;padding-top:.5rem;border-top:1px solid var(--border)}
</style>

<script>
const KNOWN_CLAIMS={iss:'Issuer',sub:'Subject',aud:'Audience',exp:'Expires At',iat:'Issued At',nbf:'Not Before',jti:'JWT ID',name:'Full Name',email:'Email',role:'Role',scope:'Scope',azp:'Authorized Party',nonce:'Nonce',acr:'Authentication Context',amr:'Authentication Methods',at_hash:'Access Token Hash',c_hash:'Code Hash',auth_time:'Authentication Time'};
const JWT_ALGOS={HS256:'HMAC SHA-256',HS384:'HMAC SHA-384',HS512:'HMAC SHA-512',RS256:'RSA SHA-256',RS384:'RSA SHA-384',RS512:'RSA SHA-512',ES256:'ECDSA P-256',ES384:'ECDSA P-384',ES512:'ECDSA P-521',PS256:'RSA-PSS SHA-256',PS384:'RSA-PSS SHA-384',PS512:'RSA-PSS SHA-512',none:'None (unsecured!)'};

function b64UrlDecode(str){str=str.replace(/-/g,'+').replace(/_/g,'/');while(str.length%4)str+='=';try{return decodeURIComponent(atob(str).split('').map(c=>'%'+('00'+c.charCodeAt(0).toString(16)).slice(-2)).join(''))}catch(e){return null}}

function b64UrlToHex(str){try{str=str.replace(/-/g,'+').replace(/_/g,'/');while(str.length%4)str+='=';const bin=atob(str);return Array.from(bin).map(b=>b.toString(16).padStart(2,'0')).join('')}catch(e){return null}}

function syntaxHighlight(json){
  json=json.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;');
  return json.replace(/("(\\u[a-zA-Z0-9]{4}|\\[^u]|[^\\"])*"(\s*:)?|\b(true|false|null)\b|-?\d+(?:\.\d*)?(?:[eE][+\-]?\d+)?)/g,(match)=>{
    let cls='json-num';
    if(/^"/.test(match)){if(/:$/.test(match)){cls='json-key';const key=match.slice(1,-2);if(KNOWN_CLAIMS[key]){return '<span class="json-key claim-hl" title="'+KNOWN_CLAIMS[key]+'">'+match+'</span>'}}else cls='json-str'}
    else if(/true|false/.test(match))cls='json-bool';
    else if(/null/.test(match))cls='json-null';
    return '<span class="'+cls+'">'+match+'</span>';
  });
}

function decodeJWT(){
  const input=document.getElementById('jwt-input').value.trim();
  const decoded=document.getElementById('jwt-decoded');
  const alerts=document.getElementById('jwt-alerts');
  alerts.innerHTML='';
  decoded.style.display='none';
  document.getElementById('jwt-age').textContent='';

  if(!input)return;

  const parts=input.split('.');
  if(parts.length!==3){alerts.innerHTML='<div class="jwt-alert alert-expired">⚠ Invalid JWT format — expected 3 parts separated by dots</div>';return}

  const header=b64UrlDecode(parts[0]);
  const payload=b64UrlDecode(parts[1]);

  if(!header||!payload){alerts.innerHTML='<div class="jwt-alert alert-expired">⚠ Failed to decode — invalid base64</div>';return}

  let headerObj,payloadObj;
  try{headerObj=JSON.parse(header);payloadObj=JSON.parse(payload)}catch(e){alerts.innerHTML='<div class="jwt-alert alert-expired">⚠ Invalid JSON in token</div>';return}

  decoded.style.display='flex';
  document.getElementById('jwt-header').innerHTML=syntaxHighlight(JSON.stringify(headerObj,null,2));
  document.getElementById('jwt-payload').innerHTML=syntaxHighlight(JSON.stringify(payloadObj,null,2));

  // Signature
  const sigHex=b64UrlToHex(parts[2]);
  if(sigHex===null){alerts.innerHTML='<div class="jwt-alert alert-expired">⚠ Invalid signature encoding</div>';return}
  document.getElementById('sig-alg').textContent=JWT_ALGOS[headerObj.alg]||headerObj.alg||'unknown';
  document.getElementById('sig-b64').textContent=parts[2];
  document.getElementById('sig-hex').textContent=sigHex;

  // Alerts
  const now=Math.floor(Date.now()/1000);
  if(payloadObj.exp){
    if(payloadObj.exp<now)alerts.innerHTML+='<div class="jwt-alert alert-expired">🔴 Token Expired ('+formatTime(payloadObj.exp)+')</div>';
    else alerts.innerHTML+='<div class="jwt-alert alert-ok">✅ Token Valid (expires '+formatTime(payloadObj.exp)+')</div>';
  }
  if(payloadObj.nbf&&payloadObj.nbf>now)alerts.innerHTML+='<div class="jwt-alert alert-nbf">⏳ Not yet valid (active from '+formatTime(payloadObj.nbf)+')</div>';
  if(payloadObj.iat){
    const age=now-payloadObj.iat;
    document.getElementById('jwt-age').textContent='Issued: '+formatTime(payloadObj.iat)+' ('+formatRelative(age)+')';
  }
}

function formatTime(ts){return new Date(ts*1000).toLocaleString()}
function formatRelative(s){
  if(s<60)return s+'s ago';
  if(s<3600)return Math.floor(s/60)+'m ago';
  if(s<86400)return Math.floor(s/3600)+'h ago';
  return Math.floor(s/86400)+'d ago';
}

document.getElementById('jwt-input').addEventListener('input',decodeJWT);
</script>

<?php $share_tool_name = 'JWT Decoder'; ?>
<?php include "../_includes/share-button.php"; ?>
<?php include '../_includes/tool-faq.php'; ?>
<?php include '../_includes/tool-editorial.php'; ?>
</div>
<?php include "../_includes/tool-sidebar.php"; ?>
</div><!-- /tool-content-wrapper -->

<?php include "../_includes/footer.php"; ?>
