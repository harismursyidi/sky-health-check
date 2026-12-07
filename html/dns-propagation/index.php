<?php
$is_tool_page = true;
$active_tool = 'dns-propagation';
$current_slug = 'tools';
$page_title = 'DNS Propagation Checker — Is My DNS Change Live? — sky-health-check';
$page_desc = 'Free DNS propagation checker. Compare A, AAAA, MX, TXT, CNAME, and NS records at Google, Cloudflare, Quad9, and OpenDNS. See if a DNS change has propagated.';
$page_url = 'https://www.example.com/dns-propagation/';
$canonical = 'https://www.example.com/dns-propagation/';
$jsonld = '{"@context":"https://schema.org","@type":"WebApplication","name":"Free DNS Propagation Checker","url":"https://www.example.com/dns-propagation/","description":"Check DNS propagation across multiple global DNS servers. Free, no signup.","applicationCategory":"UtilitiesApplication","operatingSystem":"Any","offers":{"@type":"Offer","price":"0","priceCurrency":"USD"},"provider":{"@type":"Organization","name":"sky-health-check","url":"https://www.example.com"}}';
?>
<?php
$faq_data = [
  ['q' => "What is a DNS propagation checker?", 'a' => "It queries several public DNS resolvers for the same name and record type so you can see whether a change has reached Google, Cloudflare, Quad9, and OpenDNS yet — not just your laptop's cache."],
  ['q' => "What is DNS propagation?", 'a' => "DNS propagation is the time it takes for DNS record changes to spread across resolvers worldwide, typically minutes to 48 hours depending on TTL."],
  ['q' => "Which DNS servers does this checker query?", 'a' => "Google Public DNS (8.8.8.8 and 8.8.4.4), Cloudflare (1.1.1.1 and 1.0.0.1), Quad9 (9.9.9.9), and OpenDNS (208.67.222.222). We cannot query every ISP cache on Earth."],
  ['q' => "Can I force DNS propagation to speed up?", 'a' => "You cannot force propagation globally, but you can lower your TTL 24–48 hours before making changes and flush your local DNS cache to see updates sooner."],
];
?>
<?php include '../_includes/head.php'; ?>
<?php include '../_includes/faq-schema.php'; ?>


<div class="breadcrumb"><a href="/">Home</a><span>›</span> <a href="/tools/">Tools</a><span>›</span> DNS Propagation Checker</div>

<div class="tool-content-wrapper"><div class="tool-content">
  <a href="/" class="tool-back"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg> All Tools</a>
  <div class="tool-header"><h2><span class="th-icon tc2"><svg class="ico" aria-hidden="true" focusable="false"><use href="#i-dns"/></svg></span> DNS Propagation Checker</h2><p class="subtitle">Check DNS propagation across multiple global DNS servers. Queries Google, Cloudflare, OpenDNS, Quad9, and more.</p></div>
<div class="tool-desc">
<p><strong>DNS propagation</strong> is the time it takes for DNS changes (new records, updated IPs, name server changes) to spread across the internet. When you update a DNS record, it doesn't take effect everywhere instantly — different DNS servers around the world need time to refresh their caches.</p>
<p>Use this tool to <strong>verify DNS changes after migration</strong>, check if <strong>new records are live everywhere</strong>, troubleshoot <strong>mixed results across locations</strong>, and understand your domain's <strong>TTL (Time To Live)</strong> settings. Propagation typically takes 0-48 hours depending on TTL values.</p>
</div>
<p class="tool-desc" style="margin-top:0">This DNS propagation checker queries these public resolvers:</p>
<ul class="tool-desc" style="margin:0 0 1.25rem 1.2rem;line-height:1.7">
  <li>Google Public DNS — <code>8.8.8.8</code>, <code>8.8.4.4</code></li>
  <li>Cloudflare DNS — <code>1.1.1.1</code>, <code>1.0.0.1</code></li>
  <li>Quad9 — <code>9.9.9.9</code></li>
  <li>OpenDNS — <code>208.67.222.222</code></li>
</ul>

  <div class="dns-input-section">
    <div class="dns-input-row">
      <div class="dns-input-group" style="flex:1">
        <label for="dns-domain" class="dns-label">Domain</label>
        <input type="text" id="dns-domain" class="dns-input" placeholder="example.com" spellcheck="false" autocomplete="off">
      </div>
      <div class="dns-input-group" style="width:120px">
        <label for="dns-type" class="dns-label">Record Type</label>
        <select id="dns-type" class="dns-select">
          <option value="A">A</option>
          <option value="AAAA">AAAA</option>
          <option value="MX">MX</option>
          <option value="TXT">TXT</option>
          <option value="CNAME">CNAME</option>
          <option value="NS">NS</option>
        </select>
      </div>
      <div class="dns-input-group dns-btn-group">
        <label class="dns-label">&nbsp;</label>
        <button class="dns-check-btn" onclick="checkPropagation()">Check</button>
      </div>
    </div>
    <div class="dns-examples">
      <span>Examples:</span>
      <button onclick="document.getElementById('dns-domain').value='google.com';checkPropagation()">google.com</button>
      <button onclick="document.getElementById('dns-domain').value='cloudflare.com';checkPropagation()">cloudflare.com</button>
      <button onclick="document.getElementById('dns-domain').value='github.com';checkPropagation()">github.com</button>
    </div>
  </div>

  <div id="dns-loading" class="dns-loading" style="display:none">
    <div class="spinner"></div>
    <span>Querying DNS servers around the world…</span>
  </div>

  <div id="dns-error" class="dns-error" style="display:none"></div>

  <div id="dns-results" style="display:none">
    <div class="propagation-status" id="prop-status"></div>
    <div class="dns-table-wrap">
      <table class="dns-table" id="dns-table">
        <thead><tr><th>Server</th><th>Location</th><th>Records</th></tr></thead>
        <tbody id="dns-tbody"></tbody>
      </table>
    </div>
  </div>

<style>
.dns-input-section{margin-bottom:1.5rem}
.dns-label{display:block;color:var(--text2);font-size:.82rem;margin-bottom:.35rem;font-weight:600}
.dns-input-row{display:flex;gap:.75rem;flex-wrap:wrap}
.dns-input-group{min-width:0}
.dns-btn-group{flex-shrink:0}
.dns-input{width:100%;background:var(--surface2);border:1px solid var(--border);border-radius:8px;padding:.65rem 1rem;font-family:'JetBrains Mono',monospace;font-size:.95rem;color:var(--text);outline:none;transition:border-color .2s;box-sizing:border-box}
.dns-input:focus{outline:none;border-color:var(--cyan)}
.dns-select{width:100%;background:var(--surface2);border:1px solid var(--border);border-radius:8px;padding:.65rem .75rem;font-size:.9rem;color:var(--text);outline:none;cursor:pointer;transition:border-color .2s}
.dns-select:focus{border-color:var(--cyan)}
.dns-check-btn{background:var(--cyan);color:var(--bg);border:none;padding:.65rem 1.75rem;border-radius:8px;font-size:.9rem;font-weight:600;cursor:pointer;transition:.2s;white-space:nowrap}
.dns-check-btn:hover{opacity:.85}
.dns-examples{display:flex;align-items:center;gap:.5rem;margin-top:.6rem;font-size:.82rem;color:var(--text2);flex-wrap:wrap}
.dns-examples button{background:none;border:1px solid var(--border);color:var(--text2);padding:3px 10px;border-radius:5px;cursor:pointer;font-size:.78rem;transition:.2s}
.dns-examples button:hover{color:var(--cyan2);border-color:var(--cyan)}
.dns-loading{display:flex;align-items:center;gap:.75rem;padding:1.5rem;justify-content:center;color:var(--text2)}
.dns-error{background:var(--rose-dim);border:1px solid rgba(244,63,94,0.25);color:var(--rose);padding:.75rem 1rem;border-radius:8px;margin-bottom:1rem;font-size:.9rem}
.propagation-status{padding:.75rem 1rem;border-radius:8px;margin-bottom:1rem;font-size:.9rem;font-weight:600;text-align:center}
.prop-full{background:var(--green-dim);color:var(--green);border:1px solid rgba(16,185,129,0.25)}
.prop-partial{background:var(--amber-dim);color:var(--amber);border:1px solid rgba(245,158,11,0.25)}
.prop-pending{background:var(--rose-dim);color:var(--rose);border:1px solid rgba(244,63,94,0.25)}
.dns-table-wrap{overflow-x:auto;border:1px solid var(--border);border-radius:var(--radius-lg);overflow:hidden}
.dns-table{width:100%;border-collapse:collapse;font-size:.88rem}
.dns-table th{background:var(--surface2);color:var(--text);padding:.65rem .75rem;text-align:left;border-bottom:1px solid var(--border);font-weight:600;white-space:nowrap}
.dns-table td{padding:.6rem .75rem;border-bottom:1px solid var(--border);color:var(--text);vertical-align:top}
.dns-table tr:last-child td{border-bottom:none}
.dns-table tr:hover td{background:var(--cyan-dim)}
.dns-table .cell-ok{color:var(--green);font-weight:500}
.dns-table .cell-diff{color:var(--amber);font-weight:500}
.dns-table .cell-miss{color:var(--rose);font-weight:500}
.dns-records{display:flex;flex-direction:column;gap:2px}
.dns-record{font-family:var(--mono);font-size:.85rem;padding:1px 0;color:var(--text)}
.dns-host-sub{font-size:.78rem;color:var(--text2);font-weight:400}
.spinner{width:20px;height:20px;border:2px solid var(--border);border-top-color:var(--cyan);border-radius:50%;animation:spin .7s linear infinite}
@keyframes spin{to{transform:rotate(360deg)}}
</style>

<script>
async function checkPropagation(){
  const domain=document.getElementById('dns-domain').value.trim();
  const type=document.getElementById('dns-type').value;
  const loading=document.getElementById('dns-loading');
  const error=document.getElementById('dns-error');
  const results=document.getElementById('dns-results');

  error.style.display='none';
  results.style.display='none';

  if(!domain){error.textContent='Please enter a domain.';error.style.display='block';return}

  loading.style.display='flex';
  try{
    const resp=await fetch('/api/?tool=dns-propagation&domain='+encodeURIComponent(domain)+'&type='+type);
    const data=await resp.json();
    loading.style.display='none';

    if(data.error){error.textContent=data.error;error.style.display='block';return}

    results.style.display='block';

    // Status
    const ps=document.getElementById('prop-status');
    const {status,message}=data.propagation;
    ps.className='propagation-status prop-'+status;
    if(status==='full')ps.innerHTML='✅ '+message;
    else if(status==='partial')ps.innerHTML='⚠️ '+message;
    else ps.innerHTML='🔴 '+message;

    // Table
    const tbody=document.getElementById('dns-tbody');
    tbody.innerHTML='';

    // Determine consensus records (most common set)
    const recordCounts={};
    data.results.forEach(r=>{
      if(r.error||!r.records.length)return;
      const key=r.records.join(',');
      recordCounts[key]=(recordCounts[key]||0)+1;
    });
    const consensusKey=Object.entries(recordCounts).sort((a,b)=>b[1]-a[1])[0]?.[0]||null;
    const consensusRecords=consensusKey?consensusKey.split(','):[];

    data.results.forEach(r=>{
      const tr=document.createElement('tr');
      const serverCell=document.createElement('td');
      serverCell.innerHTML='<strong>'+r.server+'</strong><br><span class="dns-host-sub">'+r.host+'</span>';
      tr.appendChild(serverCell);

      const locCell=document.createElement('td');
      locCell.textContent=r.location;
      tr.appendChild(locCell);

      const recCell=document.createElement('td');
      if(r.error){
        recCell.innerHTML='<span class="cell-miss">'+r.error+'</span>';
      }else if(r.records.length===0){
        recCell.innerHTML='<span class="cell-miss">No records found</span>';
      }else{
        const div=document.createElement('div');
        div.className='dns-records';
        r.records.forEach(rec=>{
          const span=document.createElement('span');
          span.className='dns-record';
          // Color: green if matches consensus, yellow if different
          if(consensusRecords.includes(rec)&&consensusRecords.length===r.records.length){
            span.className='dns-record cell-ok';
          }else if(consensusRecords.length>0){
            span.className='dns-record cell-diff';
          }
          span.textContent=rec;
          div.appendChild(span);
        });
        recCell.appendChild(div);
      }
      tr.appendChild(recCell);
      tbody.appendChild(tr);
    });
  }catch(e){
    loading.style.display='none';
    error.textContent='Failed to check propagation. Please try again.';
    error.style.display='block';
  }
}

</script>

<?php $health_check_input_id = 'dns-domain'; ?>
<?php include '../_includes/tool-health-check-cta.php'; ?>
<?php $share_tool_name = 'DNS Propagation'; ?>
<?php include "../_includes/share-button.php"; ?>
<?php
$related_learn = "/learn/how-dns-propagation-works/";
$related_learn_title = "How DNS Propagation Works";
?>
<?php include '../_includes/tool-learn-link.php'; ?>
<?php include '../_includes/tool-faq.php'; ?>
<?php include '../_includes/tool-editorial.php'; ?>
</div>
<?php include "../_includes/tool-sidebar.php"; ?>
</div><!-- /tool-content-wrapper -->

<?php include "../_includes/footer.php"; ?>
