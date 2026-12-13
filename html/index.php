<?php
$current_slug = '';
$page_title = 'Check a website — free health report — sky-health-check';
$page_desc = 'Enter a domain and get one free report on security, email, DNS, and speed. Passive checks. No account. Health checks are not stored.';
$page_url = 'http://localhost/';
$canonical = 'http://localhost/';
$jsonld = '{"@context":"https://schema.org","@type":"WebSite","name":"sky-health-check","url":"http://localhost/","description":"Free website health check. SSL, DNS, email authentication, security headers, and speed in one passive report.","potentialAction":{"@type":"SearchAction","target":"http://localhost/website-investigation/?domain={domain}","query-input":"required name=domain"}}';
$faq_data = [
  ['q' => 'What does this check?', 'a' => 'One passive report covering SSL/TLS, DNS, email authentication (SPF/DKIM/DMARC), security headers, robots.txt, and speed. Full check also covers reachability and the network route.'],
  ['q' => 'Is this free?', 'a' => 'Yes. No account and no paid tier. Fair limits apply: about 20 requests a minute, and the same domain can be checked again after a short wait.'],
  ['q' => 'Do you store my queries?', 'a' => 'Health checks are not stored. A public name map is kept for about two hours so the page can finish, then deleted. A cookie remembers your theme. See the privacy policy.'],
  ['q' => 'Where does the data come from?', 'a' => 'DNS resolvers, WHOIS/RDAP registries, the servers themselves (for SSL and headers), and ip-api.com for geolocation. All queried in real time.'],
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
  </section>

  <section class="section hero-follow">
    <div class="hero-stats">
      <div class="hero-stat stat-cyan"><div class="num">1</div><div class="lbl">report</div></div>
      <div class="hero-stat stat-green"><div class="num">~5s</div><div class="lbl">for a quick check</div></div>
      <div class="hero-stat stat-rose"><div class="num">0</div><div class="lbl">accounts</div></div>
    </div>
  </section>

  <section class="section" style="padding-top:0">
    <div class="section-header">
      <h2 class="section-title">What you get</h2>
      <p class="section-desc" style="max-width:720px">
        A plain-English verdict, priority issues with fix steps you can copy, and an action plan you can download as Markdown. Nothing is written back to the site you check.
      </p>
    </div>
  </section>

  <!-- FAQ -->
  <section class="section">
    <div class="section-header">
      <h2 class="section-title">Before you ask</h2>
    </div>
    <div class="faq-list" style="max-width:680px;margin:0 auto">
      <div class="faq-item"><button type="button" class="faq-q" aria-expanded="false" onclick="toggleFaq(this)">What does this check? <svg class="ico" aria-hidden="true" focusable="false"><use href="#i-chevron-down"/></svg></button><div class="faq-a"><p>One passive report covering SSL/TLS, DNS, email authentication (SPF/DKIM/DMARC), security headers, robots.txt, and speed. Full check also covers reachability and the network route.</p></div></div>
      <div class="faq-item"><button type="button" class="faq-q" aria-expanded="false" onclick="toggleFaq(this)">Is this free? <svg class="ico" aria-hidden="true" focusable="false"><use href="#i-chevron-down"/></svg></button><div class="faq-a"><p>Yes. No account and no paid tier. Fair limits apply: about 20 requests a minute, and the same domain can be checked again after a short wait.</p></div></div>
      <div class="faq-item"><button type="button" class="faq-q" aria-expanded="false" onclick="toggleFaq(this)">Do you store my queries? <svg class="ico" aria-hidden="true" focusable="false"><use href="#i-chevron-down"/></svg></button><div class="faq-a"><p>Health checks are not stored. A public name map is kept for about two hours so the page can finish, then deleted. A cookie remembers your theme. See the <a href="/privacy-policy/">privacy policy</a>.</p></div></div>
      <div class="faq-item"><button type="button" class="faq-q" aria-expanded="false" onclick="toggleFaq(this)">Where does the data come from? <svg class="ico" aria-hidden="true" focusable="false"><use href="#i-chevron-down"/></svg></button><div class="faq-a"><p>DNS resolvers, WHOIS/RDAP registries, the servers themselves (for SSL and headers), and ip-api.com for geolocation. All queried in real time.</p></div></div>
    </div>
  </section>

  <div class="cta">
    <div class="cta-box">
      <h2>Check any public website</h2>
      <p>Free health check covering SSL, DNS, email, and more. Run it on your laptop for every site you manage.</p>
      <a href="/website-investigation/" class="btn-primary">Open the checker →</a>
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
