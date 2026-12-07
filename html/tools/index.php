<?php
require_once __DIR__ . '/../_includes/tool-registry.php';
$tool_count = skyai_tool_count($tool_categories);

$current_slug = 'tools';
$page_title = 'All Tools — sky-health-check';
$page_desc = "Browse all {$tool_count} free network & security tools: SSL checker, DNS lookup, WHOIS, JWT decoder, JSON formatter, website reachability, and more.";
$page_url = 'https://www.example.com/tools/';
$canonical = 'https://www.example.com/tools/';
$jsonld = '{"@context":"https://schema.org","@type":"CollectionPage","name":"All Network & Security Tools","url":"https://www.example.com/tools/","description":"Browse all free network & security tools by category.","isPartOf":{"@type":"WebSite","name":"sky-health-check","url":"https://www.example.com"}}';
?>
<?php include '../_includes/head.php'; ?>

<div class="tools-page">
  <div class="tools-page-header">
    <h1>All Tools</h1>
    <p>Start with a <a href="/website-investigation/">domain check</a> if you want one report. Open a tool below when you already know what to look up. No account.</p>
  </div>

  <div class="tools-filter">
    <label for="toolSearch" class="sr-only">Search tools</label>
    <div class="search-wrap">
      <svg class="ico search-ico" aria-hidden="true" focusable="false"><use href="#i-search"/></svg>
      <input type="text" id="toolSearch" placeholder="Search tools…" oninput="filterTools()" />
    </div>
  </div>

  <p class="no-tools" id="noTools" hidden>No tools match your search.</p>

  <?php foreach ($tool_categories as $cat): ?>
  <section class="tool-category" id="<?php echo htmlspecialchars($cat['id']); ?>">
    <h2><span class="cat-icon"><svg class="ico" aria-hidden="true" focusable="false"><use href="#i-<?php echo htmlspecialchars($cat['icon']); ?>"/></svg></span> <?php echo htmlspecialchars($cat['label']); ?></h2>
    <div class="tool-grid">
      <?php foreach ($cat['tools'] as $t): ?>
      <a href="<?php echo htmlspecialchars($t['href']); ?>" class="tool-link">
        <div class="tl-icon <?php echo htmlspecialchars($t['color']); ?>"><svg class="ico" aria-hidden="true" focusable="false"><use href="#i-<?php echo htmlspecialchars($t['icon']); ?>"/></svg></div>
        <div class="tl-body"><h3><?php echo htmlspecialchars($t['name']); ?></h3><p><?php echo htmlspecialchars($t['desc']); ?></p></div>
        <span class="tl-arrow"><svg class="ico" aria-hidden="true" focusable="false"><use href="#i-arrow-right"/></svg></span>
      </a>
      <?php endforeach; ?>
    </div>
  </section>
  <?php endforeach; ?>

  <section class="tools-page-about" style="max-width:720px;margin:3rem auto 0;padding:0 1rem">
    <h2 style="font-size:1.25rem;font-weight:700;margin-bottom:0.75rem">How to use this catalog</h2>
    <p style="color:var(--text2);line-height:1.75;font-size:0.95rem;margin-bottom:1rem">
      Start with the <a href="/website-investigation/" style="color:var(--cyan)">Website Health Check</a> if you want one report covering SSL, DNS, email authentication, security headers, and speed. Use individual tools when you already know what to investigate — for example <a href="/dns-lookup/" style="color:var(--cyan)">DNS Lookup</a> after a migration, or <a href="/mx-validator/" style="color:var(--cyan)">MX Validator</a> when inbound mail stops working.
    </p>
    <p style="color:var(--text2);line-height:1.75;font-size:0.95rem">
      Each tool page includes a written guide explaining what the check does, how to read results, and common failure patterns. For deeper reading, visit <a href="/learn/" style="color:var(--cyan)">Learn</a> — we publish original tutorials on domain health, SPF/DKIM/DMARC, HTTP headers, and pre-launch audits. All tools are free; no account required. Please use them only on domains and servers you own or are authorized to test (<a href="/terms/" style="color:var(--cyan)">Terms of Service</a>).
    </p>
  </section>
</div>

<script>
function filterTools(){
  const q=document.getElementById('toolSearch').value.toLowerCase().trim();
  let anyVisible=false;
  document.querySelectorAll('.tool-link').forEach(el=>{
    const text=el.textContent.toLowerCase();
    const match=!q||text.includes(q);
    el.style.display=match?'':'none';
    if(match) anyVisible=true;
  });
  document.querySelectorAll('.tool-category').forEach(el=>{
    const total=el.querySelectorAll('.tool-link').length;
    const hidden=el.querySelectorAll('.tool-link[style*="display: none"]').length;
    el.style.display=(total===hidden)?'none':'';
  });
  document.getElementById('noTools').hidden=anyVisible;
}
if(location.hash){const el=document.querySelector(location.hash);if(el)el.scrollIntoView({behavior:'smooth',block:'start'})}
</script>

<?php include '../_includes/footer.php'; ?>
