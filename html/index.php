<?php
require_once __DIR__ . '/_includes/tool-registry.php';
$tool_count = skyai_tool_count($tool_categories);

$current_slug = "";
$page_title = 'Check a website — free health report — sky-health-check';
$page_desc = "Enter a domain and get one free report on security, email, DNS, and speed. No account. {$tool_count} other tools if you already know what to look up.";
$page_url = 'https://www.example.com/';
$canonical = 'https://www.example.com/';
$jsonld = '{"@context":"https://schema.org","@type":"WebSite","name":"sky-health-check","url":"https://www.example.com/","description":"Free website health check and network security tools. SSL, DNS, WHOIS, headers, speed tests. Real-time results, no signup.","potentialAction":{"@type":"SearchAction","target":"https://www.example.com/website-investigation/?domain={domain}","query-input":"required name=domain"}}';
$faq_data = [
  ['q' => 'Can I check my whole website at once?', 'a' => 'Yes. Use the Website Health Check — enter any domain and get a free report covering SSL, DNS, email, security headers, speed, and more in about 5 seconds. No account needed.'],
  ['q' => 'Is this actually free?', 'a' => "Yes. All {$tool_count} tools, no account and no paid tier. Fair limits apply: about 20 requests a minute, and the same domain can be checked again after a short wait."],
  ['q' => 'Do you store my queries?', 'a' => 'Health checks are not stored. A public name map is kept for about two hours so the page can finish, then deleted. A cookie remembers your theme. See the privacy policy.'],
  ['q' => 'Where does the data come from?', 'a' => 'DNS resolvers, WHOIS databases, the servers themselves (for SSL and headers), and ip-api.com for geolocation. All queried in real time.'],
];
?>
<?php include '_includes/head.php'; ?>
<?php include '_includes/faq-schema.php'; ?>

  <!-- Hero -->
  <section class="hero">
    <p class="hero-label">Free · passive &amp; non-intrusive · no account</p>
    <h1>Check a website</h1>
    <p>One passive report on SSL/TLS, DNS, email authentication, security headers, and speed — with plain-English explanations and step-by-step fixes. The check is not stored.</p>
    <form class="hero-check" id="home-check" action="/website-investigation/" method="get">
      <label for="home-domain" class="sr-only">Website address</label>
      <input type="hidden" name="profile" id="home-profile" value="standard">
      <input id="home-domain" name="domain" type="text" placeholder="example.com" spellcheck="false" autocomplete="url" autocapitalize="none" required>
      <button type="submit">Check this website</button>
    </form>
    <div class="hero-profile" role="radiogroup" aria-label="Check depth">
      <button type="button" class="hero-profile-btn active" role="radio" aria-checked="true" data-profile="standard" onclick="setHomeProfile('standard')">Quick check <span>11 checks · ~5s</span></button>
      <button type="button" class="hero-profile-btn" role="radio" aria-checked="false" data-profile="full" onclick="setHomeProfile('full')">Full check <span>14 checks · ~18s</span></button>
    </div>
    <div class="tool-examples hero-examples" aria-label="Example websites">
      <span role="button" tabindex="0" onclick="homeExample('example.com')" onkeydown="if(event.key==='Enter')homeExample('example.com')">example.com</span>
      <span role="button" tabindex="0" onclick="homeExample('github.com')" onkeydown="if(event.key==='Enter')homeExample('github.com')">github.com</span>
      <span role="button" tabindex="0" onclick="homeExample('cloudflare.com')" onkeydown="if(event.key==='Enter')homeExample('cloudflare.com')">cloudflare.com</span>
    </div>
    <p class="hero-quiet">Already know the question? <a href="/tools/">Browse <?php echo (int)$tool_count; ?> tools</a></p>
  </section>

  <section class="section hero-follow">
    <div class="hero-stats">
      <div class="hero-stat stat-cyan"><div class="num"><?php echo (int)$tool_count; ?></div><div class="lbl">tools</div></div>
      <div class="hero-stat stat-green"><div class="num">~5s</div><div class="lbl">for a full report</div></div>
      <div class="hero-stat stat-rose"><div class="num">0</div><div class="lbl">accounts</div></div>
    </div>
  </section>

  <!-- Featured Tools -->
  <section class="section" id="tools-section">
    <div class="section-header">
      <h2 class="section-title">Most used</h2>
      <p class="section-desc">The tools people come back for. Hit <a href="/tools/" style="color:var(--cyan);text-decoration:underline;text-underline-offset:2px">browse all tools</a> for the full list.</p>
    </div>
    <div class="tools-showcase">

      <a href="/website-investigation/" class="tool-card">
        <div class="tc-icon tc1"><svg class="ico" aria-hidden="true" focusable="false"><use href="#i-lock-closed"/></svg></div>
        <div class="tc-body">
          <h3>Website Health Check</h3>
          <p class="desc">Is a website safe and set up correctly? One free report covering security, email, DNS, and speed — explained in plain English.</p>
          <div class="examples"><span>example.com</span><span>github.com</span></div>
        </div>
        <span class="tc-arrow"><svg class="ico" aria-hidden="true" focusable="false"><use href="#i-arrow-right"/></svg></span>
      </a>

      <a href="/dns-lookup/" class="tool-card">
        <div class="tc-icon tc2"><svg class="ico" aria-hidden="true" focusable="false"><use href="#i-dns"/></svg></div>
        <div class="tc-body">
          <h3>DNS Lookup</h3>
          <p class="desc">Query A, AAAA, MX, TXT, CNAME, NS records straight from authoritative servers. No middleman.</p>
          <div class="examples"><span>cloudflare.com</span><span>netlify.com</span></div>
        </div>
        <span class="tc-arrow"><svg class="ico" aria-hidden="true" focusable="false"><use href="#i-arrow-right"/></svg></span>
      </a>

      <a href="/header-inspector/" class="tool-card">
        <div class="tc-icon tc3"><svg class="ico" aria-hidden="true" focusable="false"><use href="#i-headers"/></svg></div>
        <div class="tc-body">
          <h3>Header Inspector</h3>
          <p class="desc">See what headers a server sends back. Checks CSP, HSTS, X-Frame-Options — the stuff that actually matters for security.</p>
          <div class="examples"><span>example.com</span><span>vercel.app</span></div>
        </div>
        <span class="tc-arrow"><svg class="ico" aria-hidden="true" focusable="false"><use href="#i-arrow-right"/></svg></span>
      </a>

      <a href="/ip-geolocation/" class="tool-card">
        <div class="tc-icon tc6"><svg class="ico" aria-hidden="true" focusable="false"><use href="#i-geo"/></svg></div>
        <div class="tc-body">
          <h3>IP Geolocation</h3>
          <p class="desc">Find out where an IP actually is. Country, city, ISP, ASN, timezone. Useful when you need to know, annoying when you don't.</p>
          <div class="examples"><span>8.8.8.8</span><span>1.1.1.1</span></div>
        </div>
        <span class="tc-arrow"><svg class="ico" aria-hidden="true" focusable="false"><use href="#i-arrow-right"/></svg></span>
      </a>

      <a href="/port-scanner/" class="tool-card">
        <div class="tc-icon tc7"><svg class="ico" aria-hidden="true" focusable="false"><use href="#i-ports"/></svg></div>
        <div class="tc-body">
          <h3>Website Reachability</h3>
          <p class="desc">Check whether a website answers on HTTP and HTTPS. SSH, databases, and remote desktop are not scanned.</p>
          <div class="examples"><span>example.com</span><span>scanbox.io</span></div>
        </div>
        <span class="tc-arrow"><svg class="ico" aria-hidden="true" focusable="false"><use href="#i-arrow-right"/></svg></span>
      </a>

      <a href="/whois-lookup/" class="tool-card">
        <div class="tc-icon tc4"><svg class="ico" aria-hidden="true" focusable="false"><use href="#i-whois"/></svg></div>
        <div class="tc-body">
          <h3>WHOIS Lookup</h3>
          <p class="desc">Find out who owns a domain, when it was registered, when it expires, and which name servers it's using.</p>
          <div class="examples"><span>google.com</span><span>tesla.com</span></div>
        </div>
        <span class="tc-arrow"><svg class="ico" aria-hidden="true" focusable="false"><use href="#i-arrow-right"/></svg></span>
      </a>
    </div>
  </section>

  <!-- Why sky-health-check -->
  <section class="section" style="padding-top:0">
    <div class="section-header">
      <h2 class="section-title">Why this site exists</h2>
      <p class="section-desc" style="max-width:720px">
        Most online tool sites gate basic checks behind email capture, upsells, or confusing dashboards. sky-health-check is the opposite: start with the free <a href="/website-investigation/" style="color:var(--cyan)">Website Health Check</a> for one plain-English report, then open individual diagnostics when you already know what broke. Every tool runs in real time — we do not store your queries. Alongside the tools, our <a href="/learn/" style="color:var(--cyan)">Learn</a> section publishes original guides on domain health, email authentication, HTTP security, and launch checklists so you can understand <em>why</em> a result matters, not just what it says.
      </p>
    </div>
  </section>

  <!-- Methodology -->
  <section class="section" style="padding-top:0">
    <div class="section-header">
      <h2 class="section-title">How we check websites</h2>
      <p class="section-desc" style="max-width:720px">
        The Health Check is not a black-box vanity score. We probe live TLS, DNS, mail routing, security headers, and performance, then rank findings by impact on visitors and deliverability. Severity rules and module responsibilities are documented in <a href="/learn/how-we-grade-website-health/" style="color:var(--cyan)">How We Grade Website Health</a>. When a migration breaks mail while the homepage still loads, follow <a href="/learn/fix-email-after-dns-migration/" style="color:var(--cyan)">Fix Email After a DNS Migration</a>.
      </p>
    </div>
  </section>

  <!-- Who it's for -->
  <section class="section" style="padding-top:0">
    <div class="section-header">
      <h2 class="section-title">Built for real work</h2>
    </div>
    <div class="tools-showcase" style="grid-template-columns:repeat(auto-fit,minmax(240px,1fr))">
      <div class="tool-card" style="cursor:default">
        <div class="tc-body">
          <h3>Developers &amp; DevOps</h3>
          <p class="desc">Debug DNS, TLS, and headers after deploys. Verify staging matches production before you merge.</p>
        </div>
      </div>
      <div class="tool-card" style="cursor:default">
        <div class="tc-body">
          <h3>Small business owners</h3>
          <p class="desc">Run the free <a href="/website-investigation/">Website Health Check</a> before launch or after hiring a new web agency — no technical background required.</p>
        </div>
      </div>
      <div class="tool-card" style="cursor:default">
        <div class="tc-body">
          <h3>Security researchers</h3>
          <p class="desc">Investigate domains you are authorized to test. See our <a href="/terms/">Terms</a> — scan only systems you own or have permission to assess.</p>
        </div>
      </div>
    </div>
    <p style="text-align:center;margin-top:1.5rem;font-size:0.9rem;color:var(--text2)">
      New guides: <a href="/learn/how-we-grade-website-health/" style="color:var(--cyan)">How we grade health</a> ·
      <a href="/learn/fix-email-after-dns-migration/" style="color:var(--cyan)">Fix email after migration</a> ·
      <a href="/learn/how-to-read-website-health-report/" style="color:var(--cyan)">Reading health reports</a>
    </p>
  </section>

  <!-- Browse by category -->
  <section class="section" style="padding-top:0">
    <div class="cat-strip">
      <?php foreach ($tool_categories as $cat): ?>
      <a href="/tools/#<?php echo htmlspecialchars($cat['id']); ?>" class="cat-chip"><svg class="ico" aria-hidden="true" focusable="false"><use href="#i-<?php echo htmlspecialchars($cat['icon']); ?>"/></svg> <?php echo htmlspecialchars($cat['label']); ?> <span class="cnt"><?php echo count($cat['tools']); ?></span></a>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- FAQ -->
  <section class="section">
    <div class="section-header">
      <h2 class="section-title">Before you ask</h2>
    </div>
    <div class="faq-list" style="max-width:680px;margin:0 auto">
      <div class="faq-item"><button type="button" class="faq-q" aria-expanded="false" onclick="toggleFaq(this)">Can I check my whole website at once? <svg class="ico" aria-hidden="true" focusable="false"><use href="#i-chevron-down"/></svg></button><div class="faq-a"><p>Yes. Use the <a href="/website-investigation/">Website Health Check</a> — enter any domain and get a free report covering SSL, DNS, email, security headers, speed, and more in about 5 seconds. No account needed.</p></div></div>
      <div class="faq-item"><button type="button" class="faq-q" aria-expanded="false" onclick="toggleFaq(this)">Is this actually free? <svg class="ico" aria-hidden="true" focusable="false"><use href="#i-chevron-down"/></svg></button><div class="faq-a"><p>Yes. All <?php echo (int)$tool_count; ?> tools, no account and no paid tier. Fair limits apply: about 20 requests a minute, and the same domain can be checked again after a short wait.</p></div></div>
      <div class="faq-item"><button type="button" class="faq-q" aria-expanded="false" onclick="toggleFaq(this)">Do you store my queries? <svg class="ico" aria-hidden="true" focusable="false"><use href="#i-chevron-down"/></svg></button><div class="faq-a"><p>Health checks are not stored. A public name map is kept for about two hours so the page can finish, then deleted. A cookie remembers your theme. See the <a href="/privacy-policy/">privacy policy</a>.</p></div></div>
      <div class="faq-item"><button type="button" class="faq-q" aria-expanded="false" onclick="toggleFaq(this)">Where does the data come from? <svg class="ico" aria-hidden="true" focusable="false"><use href="#i-chevron-down"/></svg></button><div class="faq-a"><p>DNS resolvers, WHOIS databases, the servers themselves (for SSL and headers), and ip-api.com for geolocation. All queried in real-time.</p></div></div>
      <div class="faq-item"><button type="button" class="faq-q" aria-expanded="false" onclick="toggleFaq(this)">Rate limits? <svg class="ico" aria-hidden="true" focusable="false"><use href="#i-chevron-down"/></svg></button><div class="faq-a"><p>20 requests per minute per IP. That's plenty for normal use. Hit the limit? Wait a minute. That's it.</p></div></div>
      <div class="faq-item"><button type="button" class="faq-q" aria-expanded="false" onclick="toggleFaq(this)">Who made this? <svg class="ico" aria-hidden="true" focusable="false"><use href="#i-chevron-down"/></svg></button><div class="faq-a"><p>A developer who was tired of bloated tool sites that want your email before showing you a DNS record. Built it for himself, decided to share.</p></div></div>
    </div>
  </section>

  <!-- CTA -->
  <div class="cta">
    <div class="cta-box">
      <h2>Check any website in one report</h2>
      <p>Free health check covering SSL, DNS, email, and more — or browse <?php echo (int)$tool_count; ?> individual tools.</p>
      <a href="/website-investigation/" class="btn-primary">Website Health Check →</a>
    </div>
  </div>

<script>
function setHomeProfile(p){
  p=(p==='full')?'full':'standard';
  var h=document.getElementById('home-profile');
  if(h)h.value=p;
  document.querySelectorAll('.hero-profile-btn').forEach(function(b){
    var on=b.getAttribute('data-profile')===p;
    b.classList.toggle('active',on);
    b.setAttribute('aria-checked',on?'true':'false');
  });
}
function homeExample(v){var el=document.getElementById('home-domain');if(!el)return;el.value=v;document.getElementById('home-check').submit()}
</script>
<?php include '_includes/footer.php'; ?>
