<?php
$is_tool_page = true;
$active_tool = 'website-investigation';
$current_slug = 'website-investigation';
$page_title = 'Free Website Health Check — sky-health-check';
$page_desc = 'Check any website for security, SSL, email, and speed issues. Free instant health report in plain English — no signup.';
$page_url = 'https://www.example.com/website-investigation/';
$canonical = 'https://www.example.com/website-investigation/';
$jsonld = '{"@context":"https://schema.org","@type":"WebApplication","name":"Free Website Health Check","url":"https://www.example.com/website-investigation/","description":"Check any website for security, SSL, email, and speed issues. Free instant health report in plain English — no signup.","applicationCategory":"UtilitiesApplication","operatingSystem":"Any","offers":{"@type":"Offer","price":"0","priceCurrency":"USD"},"provider":{"@type":"Organization","name":"sky-health-check","url":"https://www.example.com"}}';
$faq_data = [
  ['q' => 'How do I check if a website is safe?', 'a' => 'Enter any domain in the box above and run a quick check. You get a plain-English report covering SSL, DNS, email setup, security headers, and page speed — usually in about 5 seconds. No account needed.'],
  ['q' => 'What does the Website Health Check cover?', 'a' => 'Quick check runs 11 tests: HTTPS certificate, DNS records, email authentication (SPF/DKIM/DMARC), security headers, robots.txt, ads.txt, page speed, and more. Full check adds network routing and a check that the site answers on HTTP and HTTPS.'],
  ['q' => 'Is this website checker really free?', 'a' => 'Yes. No signup and no credit card. A health check is generated in real time and is not stored. Fair rate limits apply.'],
  ['q' => 'Can I share a health check report?', 'a' => 'Yes. After a check completes, use the share button to copy a link with the domain pre-filled — useful when sending results to a client or colleague.'],
];
?>
<?php include '../_includes/head.php'; ?>
<?php include '../_includes/faq-schema.php'; ?>

<div class="breadcrumb"><a href="/">Home</a><span>›</span> Check a domain</div>

<div class="tool-content-wrapper tool-solo"><div class="tool-content">

  <div id="inv-app" class="inv-app" data-investigation-type="website">

    <!-- [1] Hero -->
    <section id="inv-hero" class="inv-section" aria-labelledby="inv-hero-title">
      <div class="tool-header">
        <h1 id="inv-hero-title">Check a domain</h1>
        <p class="subtitle">One free report on security, email, DNS, and speed. No account. About 5 seconds.</p>
      </div>
    </section>

    <!-- [2] Input -->
    <section id="inv-input" class="inv-section" aria-label="Website address input">
      <input type="hidden" id="inv-type" value="website">
      <div class="error-box" id="inv-error" role="alert"></div>
      <div class="inv-rate-limit" id="inv-rate-limit" hidden role="alert"></div>
      <div class="input-box">
        <label for="inv-input-field" class="sr-only">Website address to check</label>
        <input type="text" id="inv-input-field" placeholder="example.com or https://example.com" spellcheck="false" autocomplete="url" autocapitalize="none">
        <button type="button" id="inv-btn" onclick="runHealthCheck()">Check This Website</button>
      </div>
      <div class="inv-profile" role="radiogroup" aria-label="Check type">
        <button type="button" class="inv-profile-btn active" id="inv-profile-standard" data-profile="standard" aria-checked="true" role="radio" onclick="setInvProfile('standard')">Quick check</button>
        <button type="button" class="inv-profile-btn" id="inv-profile-full" data-profile="full" aria-checked="false" role="radio" onclick="setInvProfile('full')">Full check</button>
      </div>
      <p class="inv-profile-hint" id="inv-profile-hint">11 checks · about 5 sec</p>
      <div class="tool-examples" aria-label="Example websites">
        <span role="button" tabindex="0" onclick="invExample('example.com')" onkeydown="if(event.key==='Enter')invExample('example.com')">example.com</span>
        <span role="button" tabindex="0" onclick="invExample('github.com')" onkeydown="if(event.key==='Enter')invExample('github.com')">github.com</span>
        <span role="button" tabindex="0" onclick="invExample('cloudflare.com')" onkeydown="if(event.key==='Enter')invExample('cloudflare.com')">cloudflare.com</span>
      </div>
    </section>

    <!-- [3] Progress — populated in Milestone 3 -->
    <section id="inv-progress" class="inv-section" hidden aria-live="polite" aria-busy="false" aria-label="Check progress"></section>

    <!-- [5] Results — populated in Milestones 4–6 -->
    <section id="inv-results" class="results inv-results" aria-label="Health check results">
      <div id="inv-trust" class="inv-section" aria-label="Overall assessment"></div>
      <div id="inv-inventory" class="inv-section" aria-label="Public information"></div>
      <div id="inv-overview" class="inv-section" aria-label="Investigation overview"></div>
      <div id="inv-domains" class="inv-section" aria-label="Security domains overview"></div>
      <div id="inv-priority" class="inv-section" aria-label="Priority issues"></div>
      <div id="inv-other" class="inv-section" aria-label="Other findings"></div>
      <div id="inv-checklist" class="inv-section" aria-label="Action checklist"></div>
      <div id="inv-findings" class="inv-section"></div>
      <div id="inv-recommendations" class="inv-section"></div>
      <div id="inv-modules" class="inv-section" aria-label="Individual check results"></div>
      <div id="inv-closing" class="inv-section" aria-label="Final thoughts"></div>
      <div id="inv-details" class="inv-section" aria-label="Technical evidence"></div>
    </section>

    <!-- Before analysis empty prompt -->
    <p id="inv-empty-prompt" class="inv-empty-prompt">Ready when you are — enter a website address above to see if it's safe and set up correctly.</p>

  </div><!-- /inv-app -->

<?php $share_tool_name = 'website-investigation'; ?>
<?php include '../_includes/share-button.php'; ?>

<details class="inv-about">
  <summary>About this check</summary>
  <div class="tool-desc">
    <p>Enter a website address and the check explains whether the secure connection is valid, email is set up, and the page loads at a reasonable speed.</p>
    <p>Quick check covers the certificate, DNS, email authentication, security headers, robots.txt, and speed. Full check also includes the network route and whether the site answers on HTTP and HTTPS.</p>
    <p>To list the public names under a domain, use the <a href="/surface-map/">public name map</a>. <a href="/learn/how-to-check-domain-health/">Read the domain health guide →</a></p>
  </div>
</details>

<?php
$related_learn = '/learn/how-to-check-domain-health/';
$related_learn_title = 'How to Check Domain Health';
?>
<?php include '../_includes/tool-learn-link.php'; ?>
<?php include '../_includes/tool-faq.php'; ?>
<?php include '../_includes/tool-editorial.php'; ?>
</div>
</div><!-- /tool-content-wrapper -->

<style>
.tool-header h1 { font-size: clamp(1.8rem, 4vw, 2.4rem); font-weight: 800; letter-spacing: -0.03em; margin: 0 0 8px; }
.inv-app { margin-bottom: 1.5rem; }
.inv-verdict { font-size: 1.35rem; font-weight: 800; letter-spacing: -0.02em; margin: 4px 0 12px; line-height: 1.25; }
.inv-inventory { background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius); padding: 16px 18px; }
.inv-inventory h3 { font-size: 1rem; margin: 0 0 4px; }
.inv-inventory dl { margin: 0; }
.inv-inv-row { display: grid; grid-template-columns: 150px 1fr; gap: 10px; padding: 8px 0; border-top: 1px solid var(--border); }
.inv-inv-row:first-child { border-top: none; }
.inv-inv-row dt { color: var(--text3); font-size: 0.78rem; font-weight: 600; }
.inv-inv-row dd { margin: 0; font-size: 0.88rem; line-height: 1.45; word-break: break-word; }
.inv-inv-note { color: var(--text3); font-size: 0.78rem; margin-top: 4px; }
@media (max-width: 640px) { .inv-inv-row { grid-template-columns: 1fr; gap: 2px; } }
.inv-about { margin: 1.5rem 0 0; border: 1px solid var(--border); border-radius: var(--radius); background: var(--surface); }
.inv-about summary { cursor: pointer; font-weight: 700; padding: 14px 18px; }
.inv-about .tool-desc { margin: 0; border: none; border-top: 1px solid var(--border); border-radius: 0; }
.inv-results.active > .inv-section:not(:empty) { animation: fadeUp 0.45s ease both; }
.inv-results.active > .inv-section:nth-child(2) { animation-delay: 0.05s; }
.inv-results.active > .inv-section:nth-child(3) { animation-delay: 0.1s; }
.inv-results.active > .inv-section:nth-child(4) { animation-delay: 0.15s; }
.inv-results.active > .inv-section:nth-child(5) { animation-delay: 0.2s; }
.inv-results.active > .inv-section:nth-child(6) { animation-delay: 0.25s; }
.inv-results .inv-section:not(:empty) { margin-bottom: 16px; }
.inv-results .inv-section:last-child:not(:empty) { margin-bottom: 0; }
.inv-results .inv-section:empty { display: none; }
.inv-results:not(.active) { display: none; }
.inv-results.active ~ .inv-empty-prompt { display: none; }
.inv-meta {
  color: var(--text2);
  font-size: 0.82rem;
  margin-top: 10px;
}
.inv-profile {
  display: flex;
  gap: 0;
  margin-bottom: 8px;
  background: var(--surface2);
  border: 1px solid var(--border);
  border-radius: var(--radius);
  padding: 4px;
  max-width: 360px;
}
.inv-profile-btn {
  flex: 1;
  padding: 10px 16px;
  min-height: 44px;
  border: none;
  border-radius: 10px;
  background: transparent;
  color: var(--text2);
  font-family: var(--font);
  font-size: 0.82rem;
  font-weight: 600;
  cursor: pointer;
  transition: background-color 0.15s, color 0.15s;
}
.inv-profile-btn:hover { color: var(--text); }
.inv-profile-btn.active {
  background: var(--cyan-dim);
  color: var(--cyan2);
}
.inv-profile-btn:focus-visible {
  outline: 2px solid var(--cyan2);
  outline-offset: 2px;
}
.inv-profile-hint {
  color: var(--text3);
  font-size: 0.78rem;
  margin: 0 0 14px;
}
.inv-empty-prompt {
  color: var(--text2);
  font-size: 0.95rem;
  line-height: 1.6;
  padding: 1.5rem;
  text-align: center;
  background: var(--surface);
  border: 1px dashed var(--border2);
  border-radius: var(--radius);
}
.inv-rate-limit {
  background: var(--amber-dim);
  color: var(--amber);
  border: 1px solid var(--amber);
  border-radius: var(--radius);
  padding: 0.75rem 1rem;
  margin-bottom: 1rem;
  font-size: 0.9rem;
}
.inv-rate-limit.active { display: block; }
.tool-desc a { color: var(--cyan2); text-decoration: none; }
.tool-desc a:hover { text-decoration: underline; }

/* Progress experience */
.inv-progress-card {
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: var(--radius-lg);
  padding: 20px 22px;
  margin-bottom: 20px;
}
.inv-progress-head {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
  margin-bottom: 18px;
}
.inv-progress-status {
  display: flex;
  align-items: center;
  gap: 12px;
  min-width: 0;
  flex-wrap: wrap;
}
.inv-progress-status .spinner {
  flex-shrink: 0;
  width: 18px;
  height: 18px;
  margin: 0;
}
.inv-progress-msg {
  font-size: 0.92rem;
  font-weight: 600;
  color: var(--text);
  line-height: 1.4;
  min-width: 0;
}
.inv-elapsed {
  font-family: var(--mono);
  font-size: 0.85rem;
  color: var(--text2);
  font-variant-numeric: tabular-nums;
  flex-shrink: 0;
}
.inv-timeline {
  list-style: none;
  margin: 0;
  padding: 0;
  display: grid;
  gap: 2px;
}
.inv-tl-item {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 8px 6px;
  border-radius: 8px;
  transition: background-color 0.25s ease, opacity 0.25s ease;
}
.inv-tl-icon {
  width: 20px;
  height: 20px;
  flex-shrink: 0;
  display: grid;
  place-items: center;
  border-radius: 50%;
  border: 2px solid var(--border3);
  position: relative;
  transition: all 0.25s ease;
}
.inv-tl-icon .ico { width: 12px; height: 12px; }
.inv-tl-label {
  font-size: 0.86rem;
  color: var(--text2);
  transition: color 0.25s ease;
  min-width: 0;
}
/* pending */
.inv-tl-item[data-state="pending"] .inv-tl-label { color: var(--text3); }
/* running */
.inv-tl-item[data-state="running"] .inv-tl-icon {
  border-color: var(--cyan);
}
.inv-tl-item[data-state="running"] .inv-tl-icon::after {
  content: '';
  width: 8px; height: 8px;
  border-radius: 50%;
  background: var(--cyan);
  animation: invPulse 1s ease-in-out infinite;
}
.inv-tl-item[data-state="running"] .inv-tl-label { color: var(--text); font-weight: 600; }
/* done */
.inv-tl-item[data-state="done"] .inv-tl-icon {
  border-color: var(--green);
  background: var(--green);
  color: #fff;
}
.inv-tl-item[data-state="done"] .inv-tl-label { color: var(--text); }
/* failed */
.inv-tl-item[data-state="failed"] .inv-tl-icon {
  border-color: var(--rose);
  background: var(--rose);
  color: #fff;
}
.inv-tl-item[data-state="failed"] .inv-tl-label { color: var(--text2); }
/* skipped */
.inv-tl-item[data-state="skipped"] .inv-tl-icon {
  border-style: dashed;
  border-color: var(--border3);
}
.inv-tl-item[data-state="skipped"] .inv-tl-icon::after {
  content: '';
  width: 8px; height: 2px;
  background: var(--text3);
  border-radius: 2px;
}
.inv-tl-item[data-state="skipped"] .inv-tl-label { color: var(--text3); }
.inv-progress-hint {
  margin: 16px 0 0;
  font-size: 0.76rem;
  color: var(--text3);
}
@keyframes invPulse {
  0%, 100% { transform: scale(0.7); opacity: 0.6; }
  50% { transform: scale(1); opacity: 1; }
}
/* Smooth reveal of results */
.inv-fade-in { animation: invFadeIn 0.5s ease both; }
@keyframes invFadeIn {
  from { opacity: 0; transform: translateY(8px); }
  to { opacity: 1; transform: translateY(0); }
}
/* Overall Assessment card (Component 1) */
.inv-assessment {
  position: relative;
  display: flex;
  flex-direction: column;
  background: var(--surface);
  border: 1px solid var(--border2);
  border-radius: var(--radius-lg);
  padding: 26px 28px;
  margin-bottom: 14px;
  overflow: hidden;
}
.inv-assessment::before {
  content: '';
  position: absolute;
  top: 0; left: 0; right: 0;
  height: 4px;
}
.inv-assessment.is-ok::before { background: var(--green); }
.inv-assessment.is-warn::before { background: var(--amber); }
.inv-assessment.is-critical::before { background: var(--rose); }
.inv-assessment-label {
  display: block;
  font-size: 0.7rem;
  font-weight: 700;
  letter-spacing: 0.1em;
  text-transform: uppercase;
  color: var(--text3);
  margin-bottom: 12px;
}
.inv-assessment-head { margin-bottom: 12px; }
.inv-assessment .status {
  display: inline-block;
  font-size: 0.72rem;
  font-weight: 700;
  padding: 5px 12px;
  border-radius: 8px;
  text-transform: uppercase;
  letter-spacing: 0.04em;
}
.inv-assessment-headline {
  font-size: clamp(1.2rem, 3vw, 1.5rem);
  font-weight: 800;
  line-height: 1.3;
  letter-spacing: -0.01em;
  margin: 0 0 10px;
  color: var(--text);
}
.inv-assessment-summary {
  font-size: 0.94rem;
  line-height: 1.7;
  color: var(--text2);
  margin: 0;
}
.inv-partial-note {
  margin: 14px 0 0;
  padding: 10px 14px;
  background: var(--amber-dim);
  color: var(--amber);
  border-radius: 10px;
  font-size: 0.84rem;
  line-height: 1.5;
}
.inv-assessment-meta {
  display: flex;
  flex-wrap: wrap;
  gap: 18px 32px;
  margin: 20px 0 0;
  padding-top: 18px;
  border-top: 1px solid var(--border);
}
.inv-assessment-meta > div { margin: 0; }
.inv-assessment-meta dt {
  font-size: 0.72rem;
  color: var(--text3);
  text-transform: uppercase;
  letter-spacing: 0.05em;
  margin-bottom: 4px;
}
.inv-assessment-meta dd {
  margin: 0;
  font-size: 0.88rem;
  color: var(--text);
  font-weight: 600;
  display: flex;
  align-items: center;
  gap: 8px;
}
.inv-ref {
  font-family: var(--mono);
  font-size: 0.8rem;
  font-weight: 500;
  color: var(--text2);
}
.inv-ref-copy {
  display: inline-grid;
  place-items: center;
  width: 44px; height: 44px;
  padding: 0;
  border: 1px solid var(--border);
  border-radius: 7px;
  background: var(--surface2);
  color: var(--text3);
  cursor: pointer;
  transition: color 0.15s, border-color 0.15s;
}
.inv-ref-copy:hover { color: var(--text); border-color: var(--border3); }
.inv-ref-copy:focus-visible { outline: 2px solid var(--cyan2); outline-offset: 2px; }
.inv-ref-copy .ico { width: 13px; height: 13px; }

/* Investigation Overview (Component 2) */
.inv-overview-card {
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: var(--radius-lg);
  padding: 6px;
  margin-bottom: 16px;
}
.inv-overview-stats {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 0;
  margin: 0;
}
.inv-stat {
  text-align: center;
  padding: 18px 12px;
  margin: 0;
  position: relative;
}
.inv-stat + .inv-stat::before {
  content: '';
  position: absolute;
  left: 0; top: 20%;
  height: 60%;
  width: 1px;
  background: var(--border);
}
.inv-stat dd {
  margin: 0 0 4px;
  font-size: clamp(1.5rem, 4vw, 1.9rem);
  font-weight: 800;
  color: var(--text);
  font-variant-numeric: tabular-nums;
  line-height: 1.1;
}
.inv-stat dt {
  font-size: 0.74rem;
  color: var(--text3);
  text-transform: uppercase;
  letter-spacing: 0.04em;
}
.inv-stat.is-warn dd { color: var(--amber); }
.inv-stat.is-fail dd { color: var(--rose); }
.inv-overview-note {
  margin: 0;
  padding: 8px 12px 4px;
  text-align: center;
  font-size: 0.78rem;
  color: var(--text3);
}

/* Security Domains grid (Component 12, docs/15 §4) — answers "which areas
   were checked, and how do they look?", distinct from the one-line verdict
   above and the itemized findings below. Reuses .st-ok/.st-warn tokens;
   no new color is introduced for the "Couldn't check" state (neutral/muted). */
.inv-domains-card {
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: var(--radius-lg);
  padding: 18px 20px;
  margin-bottom: 16px;
}
.inv-domains-title {
  font-size: 0.95rem;
  font-weight: 800;
  color: var(--text);
  margin: 0 0 14px;
}
.inv-domains-grid {
  list-style: none;
  margin: 0;
  padding: 0;
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 10px;
}
.inv-domain {
  display: flex;
  align-items: flex-start;
  gap: 10px;
  padding: 12px;
  background: var(--surface2);
  border: 1px solid var(--border);
  border-radius: 10px;
}
.inv-domain-icon {
  flex-shrink: 0;
  display: grid;
  place-items: center;
  width: 30px;
  height: 30px;
  border-radius: 8px;
  color: var(--text2);
  background: var(--surface);
}
.inv-domain-icon .ico { width: 16px; height: 16px; }
.inv-domain.is-attention .inv-domain-icon { color: var(--amber); }
.inv-domain.is-unknown .inv-domain-icon { color: var(--text3); }
.inv-domain-body { min-width: 0; }
.inv-domain-label {
  display: block;
  font-size: 0.84rem;
  font-weight: 700;
  color: var(--text);
  line-height: 1.3;
}
.inv-domain-status {
  display: block;
  font-size: 0.74rem;
  font-weight: 600;
  margin-top: 2px;
}
.inv-domain.is-good .inv-domain-status { color: var(--green); }
.inv-domain.is-attention .inv-domain-status { color: var(--amber); }
.inv-domain.is-unknown .inv-domain-status { color: var(--text3); }
.inv-domain-note {
  display: block;
  margin-top: 4px;
  font-size: 0.78rem;
  line-height: 1.45;
  color: var(--text2);
}

/* Priority Issues / Other Findings (Components 13 & 15, docs/15 §4) */
.inv-issues-section {
  margin-bottom: 16px;
}
.inv-issues-head {
  display: flex;
  align-items: baseline;
  gap: 10px;
  margin: 8px 0 14px;
}
.inv-issues-title {
  font-size: 1.05rem;
  font-weight: 800;
  color: var(--text);
  margin: 0;
}
.inv-issues-empty {
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: var(--radius);
  padding: 16px 18px;
  font-size: 0.92rem;
  line-height: 1.6;
  color: var(--text2);
}
.inv-issues-empty.is-positive {
  background: var(--green-dim);
  border-color: var(--green);
  color: var(--text);
}
.inv-issues-list {
  display: grid;
  gap: 12px;
}

/* Action checklist (Polish Pass) */
.inv-checklist-card {
  background: var(--surface);
  border: 1px solid var(--border2);
  border-radius: var(--radius);
  padding: 16px 18px;
  margin-bottom: 16px;
}
.inv-checklist-title {
  font-size: 1.05rem;
  font-weight: 800;
  color: var(--text);
  margin: 0 0 4px;
}
.inv-checklist-intro {
  margin: 0 0 12px;
  font-size: 0.82rem;
  color: var(--text3);
}
.inv-checklist {
  list-style: none;
  margin: 0;
  padding: 0;
  display: grid;
  gap: 10px;
}
.inv-check-item {
  display: flex;
  align-items: flex-start;
  gap: 10px;
}
.inv-check-box {
  flex: 0 0 auto;
  width: 16px;
  height: 16px;
  margin-top: 2px;
  border: 1.5px solid var(--border3);
  border-radius: 4px;
  background: var(--surface2);
}
.inv-check-text {
  display: block;
  font-size: 0.9rem;
  line-height: 1.5;
  color: var(--text);
}
.inv-check-subject {
  font-weight: 700;
  color: var(--text);
}
.inv-check-subject::after { content: " — "; color: var(--text3); font-weight: 400; }
.inv-check-detail { color: var(--text2); }

/* Final thoughts (Polish Pass) */
.inv-closing-card {
  background: var(--surface);
  border: 1px solid var(--border2);
  border-radius: var(--radius);
  padding: 16px 18px;
  margin-bottom: 16px;
}
.inv-closing-title {
  font-size: 1.05rem;
  font-weight: 800;
  color: var(--text);
  margin: 0 0 8px;
}
.inv-closing-summary {
  margin: 0 0 10px;
  font-size: 0.92rem;
  line-height: 1.6;
  color: var(--text2);
}
.inv-closing-action {
  margin: 0;
  font-size: 0.86rem;
  color: var(--text3);
}
.inv-closing-action-label { font-weight: 600; color: var(--text2); }
.inv-closing-action-value {
  font-weight: 700;
  padding: 1px 8px;
  border-radius: 999px;
}
.inv-closing-action-value.is-yes { background: var(--amber-dim); color: var(--amber); }
.inv-closing-action-value.is-no { background: var(--green-dim); color: var(--green); }
.inv-issue {
  background: var(--surface);
  border: 1px solid var(--border2);
  border-left: 3px solid var(--border3);
  border-radius: var(--radius);
  overflow: hidden;
}
.inv-issue.sev-serious { border-left-color: var(--rose); }
.inv-issue.sev-attention { border-left-color: var(--amber); }
.inv-issue.sev-info { border-left-color: var(--cyan); }
.inv-issue > summary {
  cursor: pointer;
  list-style: none;
  padding: 16px 18px;
  min-height: 44px;
  user-select: none;
}
.inv-issue > summary::-webkit-details-marker { display: none; }
.inv-issue > summary:hover { background: var(--surface2); }
.inv-issue > summary:focus-visible {
  outline: 2px solid var(--cyan2);
  outline-offset: -2px;
}
.inv-issue-top {
  display: flex;
  align-items: flex-start;
  justify-content: space-between;
  gap: 12px;
  margin-bottom: 8px;
}
.inv-issue-title {
  font-size: 1rem;
  font-weight: 700;
  color: var(--text);
  margin: 0;
  line-height: 1.4;
  flex: 1;
  min-width: 0;
}
.inv-difficulty {
  flex-shrink: 0;
  font-size: 0.72rem;
  font-weight: 700;
  padding: 4px 10px;
  border-radius: 999px;
  background: var(--surface2);
  border: 1px solid var(--border);
  color: var(--text2);
  white-space: nowrap;
}
.inv-issue-lead {
  margin: 0 0 8px;
  font-size: 0.9rem;
  line-height: 1.55;
  color: var(--text2);
}
.inv-issue-affects {
  margin: 0;
  font-size: 0.82rem;
  line-height: 1.5;
  color: var(--text3);
}
.inv-issue-partial {
  display: inline-block;
  margin-top: 8px;
  font-size: 0.74rem;
  font-weight: 600;
  color: var(--amber);
}
.inv-issue-hint {
  display: inline-block;
  margin-top: 10px;
  font-size: 0.78rem;
  font-weight: 600;
  color: var(--cyan2);
}
.inv-issue-body {
  padding: 0 18px 18px;
  border-top: 1px solid var(--border);
}
.inv-issue-block {
  margin-top: 14px;
}
.inv-issue-block dt {
  font-size: 0.7rem;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.06em;
  color: var(--text3);
  margin-bottom: 4px;
}
.inv-issue-block dd {
  margin: 0;
  font-size: 0.9rem;
  line-height: 1.6;
  color: var(--text2);
}
.inv-issue-actions {
  margin: 14px 0 0;
  padding: 0;
  list-style: none;
}
.inv-issue-actions li {
  margin: 0 0 12px;
  padding: 12px 14px;
  background: var(--surface2);
  border-radius: 10px;
}
.inv-issue-actions li:last-child { margin-bottom: 0; }
.inv-issue-action-name {
  display: block;
  font-size: 0.84rem;
  font-weight: 700;
  color: var(--text);
  margin-bottom: 4px;
}
.inv-issue-action-text {
  display: block;
  font-size: 0.88rem;
  line-height: 1.55;
  color: var(--text2);
}
.inv-issue-tool-link {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  margin-top: 8px;
  min-height: 44px;
  padding: 4px 0;
  font-size: 0.82rem;
  font-weight: 600;
  color: var(--cyan2);
  text-decoration: none;
}
.inv-issue-tool-link:hover { text-decoration: underline; }
.inv-issue-tool-link:focus-visible {
  outline: 2px solid var(--cyan2);
  outline-offset: 2px;
  border-radius: 4px;
}
.inv-issue-tool-link .ico { width: 14px; height: 14px; }
.inv-issue-refs {
  margin: 14px 0 0;
  padding: 0;
  list-style: none;
}
.inv-issue-refs li { margin: 0 0 6px; }
.inv-issue-refs a {
  font-size: 0.8rem;
  color: var(--text3);
  text-decoration: none;
  word-break: break-all;
}
.inv-issue-refs a:hover { color: var(--cyan2); text-decoration: underline; }

/* Reasoning panel (Component 14) — nested inside grouped issue cards only */
.inv-reasoning {
  margin-top: 16px;
  border: 1px solid var(--border);
  border-radius: 10px;
  overflow: hidden;
  background: var(--surface2);
}
.inv-reasoning > summary {
  cursor: pointer;
  padding: 10px 14px;
  min-height: 44px;
  list-style: none;
  font-size: 0.84rem;
  font-weight: 600;
  color: var(--text);
  user-select: none;
}
.inv-reasoning > summary::-webkit-details-marker { display: none; }
.inv-reasoning > summary:hover { background: rgba(255,255,255,0.02); }
.inv-reasoning-list {
  margin: 0;
  padding: 0 14px 14px 32px;
  font-size: 0.86rem;
  line-height: 1.6;
  color: var(--text2);
}
.inv-reasoning-list li { margin-bottom: 6px; }
.inv-reasoning-list li:last-child { margin-bottom: 0; }

/* Technical Evidence (Component 16) — merged module status + raw data */
.inv-evidence .inv-module-status--nested {
  margin: 16px 0 0;
  padding: 0;
  background: transparent;
  border: none;
}
.inv-evidence-orphans {
  margin: 16px 0 0;
  padding: 12px 14px;
  background: var(--surface2);
  border: 1px solid var(--border);
  border-radius: 10px;
}
.inv-evidence-orphans-title {
  margin: 0 0 8px;
  font-size: 0.8rem;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.05em;
  color: var(--text3);
}
.inv-evidence-orphans ul {
  margin: 0;
  padding-left: 1.2rem;
  font-size: 0.88rem;
  line-height: 1.55;
  color: var(--text2);
}
.inv-evidence-orphans-note {
  margin: 8px 0 0;
  font-size: 0.78rem;
  color: var(--text3);
  line-height: 1.5;
}
.inv-tech-deep {
  margin-top: 16px;
  border: 1px solid var(--border2);
  border-radius: var(--radius);
  overflow: hidden;
  background: var(--surface2);
}
.inv-tech-deep > summary {
  cursor: pointer;
  padding: 12px 16px;
  min-height: 44px;
  list-style: none;
  display: flex;
  align-items: center;
  gap: 10px;
  user-select: none;
}
.inv-tech-deep > summary::-webkit-details-marker { display: none; }
.inv-tech-deep > summary:hover { background: rgba(255,255,255,0.02); }
.inv-tech-deep-title {
  font-size: 0.88rem;
  font-weight: 700;
  color: var(--text);
}
.inv-tech-deep-intro {
  margin: 0 0 12px;
  padding: 0 16px;
  font-size: 0.82rem;
  line-height: 1.55;
  color: var(--text3);
}
.inv-tech-deep .inv-tech-modules { padding: 0 16px 16px; }
.inv-tech-related {
  margin: 0 0 10px;
  font-size: 0.82rem;
  line-height: 1.5;
  color: var(--text2);
}
.inv-tech-related a {
  color: var(--cyan2);
  text-decoration: none;
  font-weight: 600;
}
.inv-tech-related a:hover { text-decoration: underline; }

/* Findings (Component 3) — consultant-style finding cards */
.inv-findings-head {
  display: flex;
  align-items: baseline;
  gap: 10px;
  margin: 8px 0 14px;
}
.inv-findings-title {
  font-size: 1.05rem;
  font-weight: 800;
  color: var(--text);
  margin: 0;
}
.inv-findings-count {
  font-size: 0.8rem;
  color: var(--text3);
}
.inv-findings-list {
  display: grid;
  gap: 14px;
}
.inv-finding {
  background: var(--surface);
  border: 1px solid var(--border2);
  border-left: 3px solid var(--border3);
  border-radius: var(--radius);
  padding: 18px 20px;
}
.inv-finding.sev-serious { border-left-color: var(--rose); }
.inv-finding.sev-attention { border-left-color: var(--amber); }
.inv-finding.sev-info { border-left-color: var(--cyan); }
.inv-finding-top {
  display: flex;
  align-items: flex-start;
  justify-content: space-between;
  gap: 12px;
  margin-bottom: 10px;
}
.inv-finding-issue {
  font-size: 1rem;
  font-weight: 700;
  color: var(--text);
  margin: 0;
  line-height: 1.4;
}
.inv-sev {
  flex-shrink: 0;
  display: inline-flex;
  align-items: center;
  gap: 6px;
  font-size: 0.72rem;
  font-weight: 700;
  padding: 4px 10px;
  border-radius: 999px;
  white-space: nowrap;
}
.inv-sev .dot { width: 7px; height: 7px; border-radius: 50%; background: currentColor; }
.inv-sev.sev-serious { background: var(--rose-dim); color: var(--rose); }
.inv-sev.sev-attention { background: var(--amber-dim); color: var(--amber); }
.inv-sev.sev-info { background: var(--cyan-dim); color: var(--cyan2); }
.inv-finding-block { margin-top: 12px; }
.inv-finding-block:first-of-type { margin-top: 0; }
.inv-finding-block dt {
  font-size: 0.7rem;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.06em;
  color: var(--text3);
  margin-bottom: 4px;
}
.inv-finding-block dd {
  margin: 0;
  font-size: 0.9rem;
  line-height: 1.6;
  color: var(--text2);
}
.inv-finding-action {
  margin-top: 14px;
  padding: 12px 14px;
  background: var(--surface2);
  border-radius: 10px;
}
.inv-finding-action dt {
  font-size: 0.7rem;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.06em;
  color: var(--cyan2);
  margin-bottom: 4px;
}
.inv-finding-action dd {
  margin: 0;
  font-size: 0.9rem;
  line-height: 1.6;
  color: var(--text);
}
.inv-finding-learn {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  margin-top: 12px;
  padding: 10px 4px;
  min-height: 44px;
  font-size: 0.84rem;
  font-weight: 600;
  color: var(--cyan2);
  text-decoration: none;
}
.inv-finding-learn:hover { text-decoration: underline; }
.inv-finding-learn:focus-visible { outline: 2px solid var(--cyan2); outline-offset: 2px; border-radius: 4px; }
.inv-finding-learn .ico { width: 14px; height: 14px; }
/* Reserved slot for future Explain / How to fix / Learn / References expansions.
   Renders nothing until content.expansions is populated (Milestone 5+ roadmap). */
.inv-finding-expansions:empty { display: none; }
.inv-finding-expansions { margin-top: 12px; display: grid; gap: 8px; }
.inv-expansion {
  border: 1px solid var(--border);
  border-radius: 10px;
  overflow: hidden;
}
.inv-expansion > summary {
  cursor: pointer;
  padding: 10px 14px;
  font-size: 0.84rem;
  font-weight: 600;
  color: var(--text);
  list-style: none;
  display: flex;
  align-items: center;
  gap: 8px;
}
.inv-expansion > summary::-webkit-details-marker { display: none; }
.inv-expansion-body {
  padding: 0 14px 12px;
  font-size: 0.86rem;
  line-height: 1.6;
  color: var(--text2);
}
/* Findings empty state (overall ok) */
.inv-findings-empty {
  display: flex;
  align-items: center;
  gap: 12px;
  background: var(--green-dim);
  border: 1px solid var(--green);
  border-radius: var(--radius);
  padding: 16px 18px;
  color: var(--text);
  font-size: 0.92rem;
}
.inv-findings-empty .ico { width: 20px; height: 20px; color: var(--green); flex-shrink: 0; }

/* Component 5 — Individual check results */
.inv-module-status {
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: var(--radius-lg);
  padding: 18px 20px;
  margin-bottom: 14px;
}
.inv-module-status-title {
  font-size: 0.95rem;
  font-weight: 800;
  color: var(--text);
  margin: 0 0 14px;
}
.inv-module-chips {
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
}
.inv-mod-chip {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  padding: 7px 12px;
  background: var(--surface2);
  border: 1px solid var(--border);
  border-radius: 999px;
  font-size: 0.78rem;
}
.inv-mod-chip .label { color: var(--text2); font-weight: 500; }
.inv-mod-chip .status {
  font-size: 0.68rem;
  font-weight: 700;
  padding: 2px 8px;
  border-radius: 6px;
  text-transform: uppercase;
  letter-spacing: 0.03em;
}
.inv-mod-chip .status.st-ok { background: var(--green-dim); color: var(--green); }
.inv-mod-chip .status.st-err { background: var(--rose-dim); color: var(--rose); }
.inv-mod-chip .status.st-skip { background: var(--surface2); color: var(--text3); border: 1px dashed var(--border3); }
.inv-module-footer {
  margin: 14px 0 0;
  font-size: 0.78rem;
  color: var(--text3);
}

/* Component 6 — Technical Details (collapsed by default) */
.inv-tech {
  background: var(--surface);
  border: 1px solid var(--border2);
  border-radius: var(--radius-lg);
  overflow: hidden;
  margin-bottom: 16px;
}
.inv-tech > summary {
  cursor: pointer;
  padding: 16px 20px;
  min-height: 44px;
  list-style: none;
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
  user-select: none;
}
.inv-tech > summary::-webkit-details-marker { display: none; }
.inv-tech > summary:hover { background: var(--surface2); }
.inv-tech-title {
  font-size: 0.95rem;
  font-weight: 800;
  color: var(--text);
}
.inv-tech-badge {
  font-size: 0.72rem;
  font-weight: 600;
  color: var(--text3);
  background: var(--surface2);
  border: 1px solid var(--border);
  padding: 4px 10px;
  border-radius: 999px;
  flex-shrink: 0;
}
.inv-tech-chevron {
  width: 16px; height: 16px;
  color: var(--text3);
  transition: transform 0.2s ease;
  flex-shrink: 0;
}
.inv-tech[open] > summary .inv-tech-chevron { transform: rotate(180deg); }
.inv-tech > summary:focus-visible,
.inv-tech-module > summary:focus-visible {
  outline: 2px solid var(--cyan2);
  outline-offset: -2px;
}
.inv-tech-body {
  padding: 0 20px 20px;
  border-top: 1px solid var(--border);
}
.inv-tech-intro {
  margin: 16px 0 18px;
  font-size: 0.88rem;
  line-height: 1.6;
  color: var(--text2);
}
.inv-tech-modules { display: grid; gap: 8px; }
.inv-tech-module {
  border: 1px solid var(--border);
  border-radius: var(--radius);
  overflow: hidden;
  background: var(--surface2);
}
.inv-tech-module > summary {
  cursor: pointer;
  padding: 12px 14px;
  min-height: 44px;
  list-style: none;
  display: flex;
  align-items: center;
  gap: 10px;
  flex-wrap: wrap;
  user-select: none;
}
.inv-tech-module > summary::-webkit-details-marker { display: none; }
.inv-tech-module > summary:hover { background: rgba(255,255,255,0.02); }
.inv-tech-mod-name {
  flex: 1;
  min-width: 140px;
  font-size: 0.86rem;
  font-weight: 600;
  color: var(--text);
}
.inv-tech-mod-status {
  font-size: 0.68rem;
  font-weight: 700;
  padding: 3px 9px;
  border-radius: 6px;
  text-transform: uppercase;
  letter-spacing: 0.03em;
}
.inv-tech-mod-status.st-ok { background: var(--green-dim); color: var(--green); }
.inv-tech-mod-status.st-err { background: var(--rose-dim); color: var(--rose); }
.inv-tech-mod-status.st-skip { background: transparent; color: var(--text3); border: 1px dashed var(--border3); }
.inv-tech-mod-dur {
  font-family: var(--mono);
  font-size: 0.72rem;
  color: var(--text3);
  font-variant-numeric: tabular-nums;
}
.inv-tech-module-body { padding: 0 14px 14px; }
.inv-tech-raw {
  background: var(--bg);
  border: 1px solid var(--border);
  border-radius: 10px;
  overflow: auto;
  max-height: 320px;
  margin-bottom: 10px;
  -webkit-overflow-scrolling: touch;
}
.inv-tech-raw pre {
  margin: 0;
  padding: 12px 14px;
  font-family: var(--mono);
  font-size: 0.75rem;
  line-height: 1.55;
  color: var(--text2);
  white-space: pre-wrap;
  word-break: break-word;
}
.inv-tech-raw.is-error pre { color: var(--rose); }
.inv-tech-module-link {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  min-height: 44px;
  padding: 8px 4px;
  font-size: 0.82rem;
  font-weight: 600;
  color: var(--cyan2);
  text-decoration: none;
}
.inv-tech-module-link:hover { text-decoration: underline; }
.inv-tech-module-link:focus-visible { outline: 2px solid var(--cyan2); outline-offset: 2px; border-radius: 4px; }
.inv-tech-module-link .ico { width: 14px; height: 14px; }
/* Reserved per-module expansion slots (Explain / How to fix / References). */
.inv-tech-module-expansions:empty { display: none; }
.inv-tech-module-expansions { margin: 10px 0; display: grid; gap: 6px; }

/* Structured technical view — consultant appendix, not a debug dump.
   Raw JSON is nested one level deeper via .inv-tech-rawjson. */
.inv-struct { margin: 2px 0 12px; }
.inv-struct-group { margin-top: 14px; }
.inv-struct-group:first-child { margin-top: 0; }
.inv-struct-group-title {
  margin: 0 0 8px;
  font-size: 0.72rem;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.06em;
  color: var(--text3);
}
.inv-kv {
  margin: 0;
  display: grid;
  gap: 1px;
  background: var(--border);
  border: 1px solid var(--border);
  border-radius: 10px;
  overflow: hidden;
}
.inv-kv-row {
  display: grid;
  grid-template-columns: minmax(120px, 34%) 1fr;
  gap: 12px;
  padding: 9px 12px;
  background: var(--surface);
}
.inv-kv-row dt {
  margin: 0;
  font-size: 0.8rem;
  font-weight: 600;
  color: var(--text3);
}
.inv-kv-row dd {
  margin: 0;
  font-size: 0.82rem;
  line-height: 1.5;
  color: var(--text);
  word-break: break-word;
}
.inv-kv-row dd code {
  font-family: var(--mono);
  font-size: 0.76rem;
  color: var(--text2);
  word-break: break-all;
}
.inv-kv-empty { color: var(--text3); }
.inv-kv-note { color: var(--text3); font-size: 0.76rem; }
.inv-kv-date { border-bottom: 1px dotted var(--border); cursor: help; }
.inv-kv-link { color: var(--cyan); text-decoration: none; word-break: break-all; }
.inv-kv-link:hover { color: var(--cyan2); text-decoration: underline; }
.inv-kv-tag {
  display: inline-block;
  padding: 1px 8px;
  margin: 1px 0;
  border-radius: 999px;
  background: var(--green-dim);
  color: var(--green);
  font-size: 0.74rem;
  font-weight: 600;
}
.inv-struct-list { margin: 0; padding-left: 1.1rem; font-size: 0.82rem; line-height: 1.6; color: var(--text2); }
.inv-struct-list code { font-family: var(--mono); font-size: 0.76rem; word-break: break-all; }
.inv-struct-note { margin: 0; font-size: 0.82rem; line-height: 1.5; color: var(--text2); }
.inv-struct-note.is-error { color: var(--rose); }

.inv-dtable-wrap { overflow-x: auto; border: 1px solid var(--border); border-radius: 10px; -webkit-overflow-scrolling: touch; }
.inv-dtable { width: 100%; border-collapse: collapse; font-size: 0.8rem; }
.inv-dtable th {
  text-align: left;
  padding: 8px 12px;
  font-size: 0.68rem;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.05em;
  color: var(--text3);
  background: var(--surface2);
  border-bottom: 1px solid var(--border);
  white-space: nowrap;
}
.inv-dtable td {
  padding: 9px 12px;
  vertical-align: top;
  color: var(--text);
  line-height: 1.5;
  border-bottom: 1px solid var(--border);
  word-break: break-word;
}
.inv-dtable tbody tr:last-child td { border-bottom: none; }
.inv-dtable td code {
  font-family: var(--mono);
  font-size: 0.75rem;
  color: var(--text2);
  word-break: break-all;
}

.inv-struct-badge {
  display: inline-block;
  padding: 2px 8px;
  border-radius: 999px;
  font-size: 0.68rem;
  font-weight: 700;
  white-space: nowrap;
}
.inv-struct-badge.st-ok { background: var(--green-dim); color: var(--green); }
.inv-struct-badge.st-warn { background: var(--amber-dim); color: var(--amber); }
.inv-struct-badge.st-err { background: var(--rose-dim); color: var(--rose); }
.inv-struct-badge.st-skip { background: var(--surface2); color: var(--text3); }

/* Raw JSON — deepest disclosure level, subordinate to the structured view. */
.inv-tech-rawjson {
  margin: 0 0 10px;
  border: 1px solid var(--border);
  border-radius: 10px;
  overflow: hidden;
  background: var(--surface);
}
.inv-tech-rawjson > summary {
  cursor: pointer;
  padding: 8px 12px;
  min-height: 40px;
  display: flex;
  align-items: center;
  list-style: none;
  font-size: 0.76rem;
  font-weight: 600;
  color: var(--text3);
  user-select: none;
}
.inv-tech-rawjson > summary::-webkit-details-marker { display: none; }
.inv-tech-rawjson > summary::before {
  content: '{ }';
  font-family: var(--mono);
  margin-right: 8px;
  color: var(--text3);
}
.inv-tech-rawjson > summary:hover { color: var(--text2); }
.inv-tech-rawjson .inv-tech-raw { margin: 0 10px 10px; }

/* Action steps, copyable fix snippet, context badge, and Markdown export */
.inv-context-pill {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  margin: 0 0 12px;
  padding: 4px 10px;
  border-radius: 999px;
  font-size: 0.74rem;
  font-weight: 600;
  background: var(--surface2);
  border: 1px solid var(--border);
  color: var(--cyan2);
}
.inv-action-steps {
  margin: 8px 0 0;
  padding-left: 20px;
  display: grid;
  gap: 6px;
  font-size: 0.87rem;
  line-height: 1.58;
  color: var(--text2);
}
.inv-action-steps li::marker {
  color: var(--cyan2);
  font-weight: 700;
}
.inv-code-fix {
  margin: 10px 0 6px;
  background: var(--bg);
  border: 1px solid var(--border);
  border-radius: 10px;
  overflow: hidden;
}
.inv-code-fix-head {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 8px;
  padding: 6px 12px;
  background: var(--surface2);
  border-bottom: 1px solid var(--border);
  font-size: 0.72rem;
  font-weight: 600;
  color: var(--text3);
}
.inv-code-copy {
  display: inline-flex;
  align-items: center;
  gap: 5px;
  padding: 3px 10px;
  border-radius: 6px;
  border: 1px solid var(--border);
  background: var(--surface);
  color: var(--text2);
  font-size: 0.72rem;
  font-weight: 600;
  cursor: pointer;
  font-family: inherit;
}
.inv-code-copy:hover { color: var(--cyan2); border-color: var(--cyan2); }
.inv-code-fix pre {
  margin: 0;
  padding: 10px 12px;
  font-family: var(--mono);
  font-size: 0.76rem;
  line-height: 1.55;
  color: var(--text);
  white-space: pre-wrap;
  word-break: break-word;
  overflow-x: auto;
}
.inv-checklist-head {
  display: flex;
  align-items: flex-start;
  justify-content: space-between;
  gap: 12px;
  flex-wrap: wrap;
}
.inv-export-actions {
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
}
.inv-export-btn {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  padding: 7px 12px;
  border-radius: 8px;
  border: 1px solid var(--border);
  background: var(--surface2);
  color: var(--text);
  font-size: 0.78rem;
  font-weight: 600;
  cursor: pointer;
  font-family: inherit;
  transition: border-color 0.2s, color 0.2s;
}
.inv-export-btn:hover { border-color: var(--cyan2); color: var(--cyan2); }
.inv-check-item { cursor: pointer; }
.inv-check-input {
  width: 17px;
  height: 17px;
  margin: 2px 0 0;
  accent-color: var(--cyan);
  flex-shrink: 0;
  cursor: pointer;
}
.inv-check-item.is-done .inv-check-text {
  opacity: 0.58;
  text-decoration: line-through;
}
.inv-inv-tag {
  display: inline-block;
  margin-right: 6px;
  padding: 1px 7px;
  border-radius: 999px;
  font-size: 0.7rem;
  font-weight: 700;
  vertical-align: baseline;
}
.inv-inv-tag.is-ok { background: var(--green-dim); color: var(--green); }
.inv-inv-tag.is-warn { background: var(--amber-dim); color: var(--amber); }
.inv-inv-tag.is-err { background: var(--rose-dim); color: var(--rose); }

@media (prefers-reduced-motion: reduce) {
  .inv-tl-item[data-state="running"] .inv-tl-icon::after { animation: none; }
  .inv-fade-in { animation: none; }
  .inv-tech-chevron { transition: none; }
}
@media (max-width: 640px) {
  .inv-profile { max-width: none; }
  .inv-assessment { padding: 22px 18px; }
  .inv-assessment-label { order: 0; }
  .inv-assessment-headline { order: 1; margin-bottom: 8px; }
  .inv-assessment-head { order: 2; margin-bottom: 12px; }
  .inv-assessment-summary { order: 3; }
  .inv-partial-note { order: 4; }
  .inv-assessment-meta { order: 5; flex-direction: column; gap: 14px; }
  .inv-assessment-meta > div { width: 100%; }
  .inv-overview-stats { grid-template-columns: repeat(2, 1fr); }
  .inv-domains-grid { grid-template-columns: repeat(2, 1fr); }
  .inv-domains-card { padding: 16px; }
  .inv-stat { padding: 14px 10px; }
  .inv-stat:nth-child(3)::before,
  .inv-stat:nth-child(2)::before { background: transparent; }
  .inv-stat:nth-child(3), .inv-stat:nth-child(4) {
    border-top: 1px solid var(--border);
  }
  .inv-finding { padding: 16px; }
  .inv-assessment-summary { line-height: 1.65; }
  .inv-finding-block dd,
  .inv-finding-action dd { line-height: 1.65; }
  .inv-finding-top { flex-direction: column; gap: 8px; }
  .inv-sev { align-self: flex-start; order: -1; }
  .inv-issue-top { flex-direction: column; gap: 8px; }
  .inv-difficulty { align-self: flex-start; }
  .inv-module-chips {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 8px;
  }
  .inv-mod-chip {
    font-size: 0.74rem;
    padding: 8px 10px;
    justify-content: space-between;
  }
  .inv-module-status { padding: 16px; }
  .inv-progress-card { padding: 16px; }
  .inv-progress-head { flex-wrap: wrap; gap: 8px; }
  .inv-tech > summary { padding: 14px 16px; min-height: 44px; }
  .inv-tech-body { padding: 0 16px 16px; }
  .inv-tech-module > summary {
    min-height: 44px;
    flex-direction: column;
    align-items: flex-start;
    gap: 6px;
  }
  .inv-tech-mod-name { min-width: 0; width: 100%; }
  .inv-tech-raw { max-height: 240px; }
  .inv-kv-row { grid-template-columns: 1fr; gap: 3px; }
  .inv-kv-row dt { font-size: 0.76rem; }
  .inv-app .tool-examples span { min-height: 44px; display: inline-flex; align-items: center; padding-top: 8px; padding-bottom: 8px; }
}
</style>

<script>
(function() {
  var API = '/api/';
  var PROFILE_HINTS = {
    standard: '11 checks · about 5 sec',
    full: '14 checks · about 18 sec · includes network tests'
  };
  var PROFILE_KEY = 'inv_profile';

  window.getInvProfile = function() {
    var btn = document.querySelector('.inv-profile-btn.active');
    return (btn && btn.dataset.profile) || 'standard';
  };

  window.setInvProfile = function(profile) {
    profile = profile === 'full' ? 'full' : 'standard';
    document.querySelectorAll('.inv-profile-btn').forEach(function(b) {
      var on = b.dataset.profile === profile;
      b.classList.toggle('active', on);
      b.setAttribute('aria-checked', on ? 'true' : 'false');
    });
    var hint = document.getElementById('inv-profile-hint');
    if (hint) hint.textContent = PROFILE_HINTS[profile];
    try { sessionStorage.setItem(PROFILE_KEY, profile); } catch (e) {}
  };

  window.invExample = function(domain) {
    var el = document.getElementById('inv-input-field');
    if (el) { el.value = domain; el.focus(); }
    clearInvError();
  };

  window.clearInvError = function() {
    var err = document.getElementById('inv-error');
    if (err) { err.textContent = ''; err.classList.remove('active'); }
    var rate = document.getElementById('inv-rate-limit');
    if (rate) { rate.textContent = ''; rate.classList.remove('active'); rate.hidden = true; }
  };

  window.showInvError = function(msg) {
    var err = document.getElementById('inv-error');
    if (err) { err.textContent = msg; err.classList.add('active'); }
  };

  window.cleanInvInput = function(v) {
    return v.trim().replace(/^https?:\/\//i, '').replace(/\/.*$/, '').split('/')[0];
  };

  window.runHealthCheck = function() {
    clearInvError();
    var raw = (document.getElementById('inv-input-field') || {}).value || '';
    if (!raw.trim()) {
      showInvError('Please enter a website address.');
      return;
    }
    var host = cleanInvInput(raw).toLowerCase();
    if (!host || host === 'localhost') {
      showInvError('We can\'t check that address. Try a public website instead.');
      return;
    }
    window.invExecuteCheck(raw.trim(), getInvProfile());
  };

  /* ---------- Milestone 3: Investigation progress experience ---------- */

  var MODULE_LABELS = {
    whois: 'Domain registration',
    dns: 'DNS records',
    ssl: 'Secure connection (SSL)',
    security_headers: 'Security headers',
    robots: 'Search engine rules (robots.txt)',
    mx: 'Email authentication',
    speed: 'Page speed',
    subdomains: 'Public names',
    reverse_ip: 'Server identity',
    geo: 'Server location',
    ping: 'Response time (ping)',
    dns_propagation: 'DNS propagation',
    traceroute: 'Network route',
    ports: 'Website reachability'
  };
  var STANDARD_MODULES = ['whois','dns','ssl','security_headers','robots','mx','speed','subdomains','reverse_ip','geo','ping'];
  var FULL_MODULES = STANDARD_MODULES.concat(['dns_propagation','traceroute','ports']);

  var PROGRESS_MESSAGES = [
    'Preparing analysis…',
    'Checking secure connection…',
    'Reviewing website configuration…',
    'Inspecting email and DNS setup…',
    'Measuring speed and response…',
    'Building recommendations…'
  ];

  var CHECK_SVG = '<svg class="ico" aria-hidden="true"><use href="#i-check"/></svg>';

  var invTimers = { elapsed: null, sim: null, msg: null, start: 0 };
  var invRunning = false;

  function fmtElapsed(ms) {
    var s = Math.floor(ms / 1000);
    return Math.floor(s / 60) + ':' + ('0' + (s % 60)).slice(-2);
  }

  function invModuleListFor(profile) {
    return profile === 'full' ? FULL_MODULES.slice() : STANDARD_MODULES.slice();
  }

  function renderProgress(modules) {
    var items = modules.map(function(id) {
      return '<li class="inv-tl-item" data-module="' + id + '" data-state="pending">' +
        '<span class="inv-tl-icon" aria-hidden="true"></span>' +
        '<span class="inv-tl-label">' + (MODULE_LABELS[id] || id) + '</span>' +
      '</li>';
    }).join('');
    var html =
      '<div class="inv-progress-card">' +
        '<div class="inv-progress-head">' +
          '<div class="inv-progress-status">' +
            '<div class="spinner"></div>' +
            '<span class="inv-progress-msg" id="inv-progress-msg">' + PROGRESS_MESSAGES[0] + '</span>' +
          '</div>' +
          '<span class="inv-elapsed" id="inv-elapsed">0:00</span>' +
        '</div>' +
        '<ol class="inv-timeline" id="inv-timeline">' + items + '</ol>' +
        '<p class="inv-progress-hint">Each line updates as that check finishes. The report appears when they are all done.</p>' +
      '</div>';
    var sec = document.getElementById('inv-progress');
    sec.innerHTML = html;
    sec.hidden = false;
    sec.setAttribute('aria-busy', 'true');
  }

  function setModuleState(id, state) {
    var el = document.querySelector('.inv-tl-item[data-module="' + id + '"]');
    if (!el) return;
    el.setAttribute('data-state', state);
    var icon = el.querySelector('.inv-tl-icon');
    if (!icon) return;
    icon.innerHTML = state === 'done' ? CHECK_SVG
      : state === 'failed' ? '<span aria-hidden="true">✕</span>'
      : '';
  }

  function startElapsed() {
    invTimers.start = Date.now();
    var el = document.getElementById('inv-elapsed');
    invTimers.elapsed = setInterval(function() {
      if (el) el.textContent = fmtElapsed(Date.now() - invTimers.start);
    }, 250);
  }

  function startMessages() {
    var i = 0;
    invTimers.msg = setInterval(function() {
      i = (i + 1) % PROGRESS_MESSAGES.length;
      var m = document.getElementById('inv-progress-msg');
      if (m) m.textContent = PROGRESS_MESSAGES[i];
    }, 2600);
  }

  // Simulated progression: advance modules to "running" then "done" on a natural
  // cadence, but hold the final module in "running" until the real API responds.
  function startSimProgress(modules) {
    var i = 0;
    var perStep = (getInvProfile() === 'full' ? 1100 : 420);
    if (modules.length) setModuleState(modules[0], 'running');
    invTimers.sim = setInterval(function() {
      if (i >= modules.length - 1) return; // hold last module until API returns
      setModuleState(modules[i], 'done');
      i++;
      setModuleState(modules[i], 'running');
    }, perStep);
  }

  function stopInvTimers() {
    ['elapsed', 'sim', 'msg'].forEach(function(k) {
      if (invTimers[k]) { clearInterval(invTimers[k]); invTimers[k] = null; }
    });
  }

  function snapTimelineToReport(report) {
    var mods = report.modules || {};
    document.querySelectorAll('.inv-tl-item').forEach(function(el) {
      var id = el.getAttribute('data-module');
      var status = mods[id] && mods[id].status;
      var state = status === 'ok' ? 'done'
        : status === 'error' ? 'failed'
        : status === 'skipped' ? 'skipped'
        : 'done';
      setModuleState(id, state);
    });
  }

  function completeProgress(report) {
    var head = document.querySelector('.inv-progress-status .inv-progress-msg');
    var spinner = document.querySelector('.inv-progress-card .spinner');
    if (head) head.textContent = 'Report ready — building your summary…';
    if (spinner) { spinner.classList.add('inv-spinner-done'); spinner.style.display = 'none'; }
    var el = document.getElementById('inv-elapsed');
    if (el && report.meta && report.meta.duration_ms) el.textContent = fmtElapsed(report.meta.duration_ms);
  }

  function revealResults(report) {
    var progress = document.getElementById('inv-progress');
    var results = document.getElementById('inv-results');
    // Brief pause so the "Report ready" state is perceptible, then transition.
    setTimeout(function() {
      if (progress) {
        progress.hidden = true;
        progress.setAttribute('aria-busy', 'false');
      }
      window.invRenderReport(report);
      results.classList.add('active', 'inv-fade-in');
      var prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      var target = document.getElementById('inv-trust') || results;
      requestAnimationFrame(function() {
        requestAnimationFrame(function() {
          target.scrollIntoView({ behavior: prefersReduced ? 'auto' : 'smooth', block: 'start' });
        });
      });
    }, 650);
  }

  function resetForRun() {
    clearInvError();
    var empty = document.getElementById('inv-empty-prompt');
    if (empty) empty.style.display = 'none';
    var results = document.getElementById('inv-results');
    if (results) results.classList.remove('active', 'inv-fade-in');
    var btn = document.getElementById('inv-btn');
    if (btn) { btn.disabled = true; btn.textContent = 'Checking…'; }
  }

  function finishRun() {
    invRunning = false;
    stopInvTimers();
    var btn = document.getElementById('inv-btn');
    if (btn) { btn.disabled = false; btn.textContent = 'Check This Website'; }
  }

  window.invExecuteCheck = function(rawInput, profile) {
    if (invRunning) return;
    invRunning = true;
    resetForRun();

    var modules = invModuleListFor(profile);
    renderProgress(modules);
    startElapsed();
    startMessages();
    startSimProgress(modules);

    var domain = cleanInvInput(rawInput);
    var type = (document.getElementById('inv-type') || {}).value || 'website';
    // &intel=1 requests the additive `intelligence` block (docs/14) so the
    // Assessment Summary can use its consultant-authored executive_summary
    // (docs/15 Phase 5.1). Omitting it, or a response with no `intelligence`
    // key, falls back to the original V1 rendering below — see
    // renderOverallAssessment().
    var url = API + '?tool=investigate&type=' + encodeURIComponent(type) +
      '&domain=' + encodeURIComponent(domain) +
      '&profile=' + encodeURIComponent(profile) +
      '&intel=1';

    fetch(url)
      .then(function(r) {
        return r.json().then(function(j) { return { ok: r.ok, status: r.status, body: j }; });
      })
      .then(function(res) {
        if (res.status === 429) {
          handleInvFailure('rate', res.body);
          return;
        }
        if (!res.ok || (res.body && res.body.error)) {
          handleInvFailure('error', res.body);
          return;
        }
        stopInvTimers();
        snapTimelineToReport(res.body);
        completeProgress(res.body);
        revealResults(res.body);
        finishRun();
      })
      .catch(function() {
        handleInvFailure('network', null);
      });
  };

  function handleInvFailure(kind, body) {
    finishRun();
    var progress = document.getElementById('inv-progress');
    if (progress) {
      progress.hidden = true;
      progress.innerHTML = '';
      progress.setAttribute('aria-busy', 'false');
    }
    var empty = document.getElementById('inv-empty-prompt');
    if (empty) empty.style.display = '';
    if (kind === 'rate') {
      var rate = document.getElementById('inv-rate-limit');
      if (rate) {
        rate.textContent = (body && body.error) || "We've received several requests from you recently. Please wait about a minute before running another check.";
        rate.hidden = false;
        rate.classList.add('active');
      }
      return;
    }
    var msg = kind === 'network'
      ? "We couldn't reach the analysis service. Check your connection and try again."
      : ((body && body.error) || 'Something went wrong running this check. Please try again.');
    showInvError(msg);
  }

  function fmtDuration(ms) {
    if (!ms && ms !== 0) return '—';
    var sec = ms / 1000;
    return (sec < 10 ? sec.toFixed(1) : Math.round(sec)) + ' sec';
  }

  function escapeHtml(s) {
    return String(s || '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
  }

  var ASSESSMENT = {
    ok: {
      badge: 'Healthy',
      cls: 'st-ok',
      cardCls: 'is-ok',
      headline: 'This website looks in good shape',
      lead: 'Your website looks healthy. No critical issues were found.',
      summary: 'We checked the basics that matter most for security and reliability — including the secure connection (SSL), DNS setup, security headers, and email configuration — and didn\'t find anything that needs urgent action. That doesn\'t guarantee perfection, but it suggests the site follows sensible practices. Keep monitoring certificates and renewals over time.'
    },
    warn: {
      badge: 'Needs attention',
      cls: 'st-warn',
      cardCls: 'is-warn',
      headline: 'This website needs some attention',
      lead: 'Your website has a few issues worth addressing.',
      summary: 'The site is reachable and some fundamentals look fine, but we found a few issues that could cause problems over time — for example with email deliverability or page speed. None of these are necessarily emergencies, but addressing them will make the site more trustworthy and reliable for visitors.'
    },
    critical: {
      badge: 'Serious issues',
      cls: 'st-err',
      cardCls: 'is-critical',
      headline: 'This website has serious problems you should fix soon',
      lead: 'Your website has serious issues that should be addressed soon.',
      summary: 'We found serious problems that could affect visitor safety or trust — such as an invalid secure connection or major missing security protections. If this is your website, treat these as priority fixes. If you\'re deciding whether to trust this site with personal data, proceed with caution until the issues are resolved.'
    }
  };

  // docs/15 Phase 5.1: prefer the SIE's consultant-authored executive_summary
  // (intelligence{} is additive and may be absent — e.g. &intel=1 omitted,
  // or a future investigation type with no SIE concepts yet). Headline and
  // status badge keep coming from the existing status-keyed ASSESSMENT map;
  // only the paragraph's text source changes. No card structure changes.
  function assessmentSummaryHtml(report, a) {
    var intel = report.intelligence;
    if (intel && intel.executive_summary) {
      return '<p class="inv-assessment-summary">' + escapeHtml(intel.executive_summary) + '</p>';
    }
    return '<p class="inv-assessment-summary"><strong>' + escapeHtml(a.lead) + '</strong> ' + escapeHtml(a.summary) + '</p>';
  }

  function verdictLine(report) {
    var n = (report.findings || []).length;
    if (n === 0) return 'Nothing needs attention right now.';
    if (n === 1) return '1 thing needs attention.';
    return n + ' things need attention.';
  }

  function daysLeftLabel(n) {
    n = Number(n);
    if (!isFinite(n)) return '';
    var abs = Math.abs(n);
    var unit = abs === 1 ? 'day' : 'days';
    if (n < 0) return 'expired ' + abs + ' ' + unit + ' ago';
    if (n === 0) return 'expires today';
    return abs + ' ' + unit + ' left';
  }

  function invBadge(state, label) {
    return '<span class="inv-inv-tag is-' + state + '">' + escapeHtml(label) + '</span>';
  }

  function renderInventory(report) {
    var mods = report.modules || {};
    var rows = [];
    function row(label, html) {
      rows.push('<div class="inv-inv-row"><dt>' + escapeHtml(label) + '</dt><dd>' + html + '</dd></div>');
    }

    var whois = mods.whois || {};
    var whoisData = whois.data || {};
    if (whois.status === 'ok' && whoisData.expiry_date) {
      var dDays = Number(whoisData.days_remaining);
      var dState = dDays < 0 ? 'err' : (dDays < 30 ? 'warn' : 'ok');
      var dBadge = dDays < 0 ? 'Expired' : (dDays < 30 ? 'Renew soon' : 'Active');
      row('Domain registration', invBadge(dState, dBadge) + escapeHtml(daysLeftLabel(whoisData.days_remaining) + ' · ' + whoisData.expiry_date));
    } else if (whois.status === 'error') {
      row('Domain registration', 'Could not read registration expiry from WHOIS or RDAP.');
    }
    if (whois.status === 'ok' && whoisData.transfer_lock && whoisData.transfer_lock.known) {
      var isLocked = !!whoisData.transfer_lock.locked;
      row('Transfer lock', isLocked
        ? invBadge('ok', 'Locked') + 'Registrar transfer lock enabled'
        : invBadge('warn', 'Unlocked') + 'clientTransferProhibited not set — enable registrar lock');
    }

    var ssl = mods.ssl || {};
    var sslData = ssl.data || {};
    if (ssl.status === 'ok') {
      if (sslData.valid) {
        var cDays = Number(sslData.days_remaining);
        var cState = cDays < 30 ? 'warn' : 'ok';
        var proto = sslData.protocol ? (' · ' + sslData.protocol) : '';
        var issuer = (sslData.issuer && sslData.issuer !== '—') ? (' · ' + sslData.issuer) : '';
        row('TLS certificate', invBadge(cState, cDays < 30 ? 'Expiring soon' : 'Valid') +
          escapeHtml(daysLeftLabel(sslData.days_remaining) + ' (' + String(sslData.valid_to || '').slice(0, 10) + ')' + proto + issuer));
      } else {
        var whyBad = sslData.invalid_reason || sslData.error || 'Certificate failed validation';
        row('TLS certificate', invBadge('err', 'Invalid') + escapeHtml(whyBad));
      }
      if (sslData.www && sslData.www.host) {
        if (!sslData.www.resolves) {
          row('www companion', escapeHtml(sslData.www.host + ' has no DNS record'));
        } else if (sslData.www.valid) {
          row('www companion', invBadge('ok', 'Valid') + escapeHtml(sslData.www.host + ' resolves and HTTPS is valid'));
        } else {
          row('www companion', invBadge('warn', 'Mismatch') + escapeHtml(sslData.www.host + ' resolves, but HTTPS failed' + (sslData.www.reason ? ' (' + sslData.www.reason + ')' : '')));
        }
      }
    } else if (ssl.status && ssl.status !== 'ok') {
      row('TLS certificate', invBadge('err', 'Unreachable') + 'Could not complete TLS handshake on port 443.');
    }

    var dns = mods.dns || {};
    var dnsData = dns.data || {};
    if (dns.status === 'ok') {
      var dnssecState = dnsData.dnssec || 'unknown';
      var dnssecHtml = dnssecState === 'on'
        ? invBadge('ok', 'Signed') + 'Enabled and verified via DS record'
        : dnssecState === 'signed_only'
          ? invBadge('warn', 'Incomplete') + 'Zone has DNSKEY, but parent registry has no DS record'
          : dnssecState === 'off'
            ? 'Off (unsigned zone)'
            : 'Could not verify';
      row('DNSSEC', dnssecHtml);
      var caa = dnsData.caa || [];
      row('CAA', caa.length
        ? invBadge('ok', 'Restricted') + escapeHtml(caa.join(', '))
        : 'None published (any public CA may issue)');
      var ns = dnsData.nameservers || [];
      if (ns.length) row('Nameservers', escapeHtml(ns.join(', ')));
      var aaaaList = (dnsData.records && dnsData.records.AAAA) || [];
      var hasIpv6 = (aaaaList && aaaaList.length > 0) || !!dnsData.has_aaaa;
      row('IPv6', hasIpv6 ? invBadge('ok', 'Published') + escapeHtml(aaaaList.length ? aaaaList.slice(0, 2).join(', ') : 'IPv6 address published') : 'IPv4 only (no AAAA record)');
    }

    var mx = mods.mx || {};
    var mxData = mx.data || {};
    if (mx.status === 'ok') {
      var hosts = mxData.mail_hosts || [];
      if (hosts.length) {
        var anyDeadMx = hosts.some(function(h) { return !h.null_mx && !h.resolves; });
        var mxText = hosts.map(function(host) {
          if (host.null_mx) return 'Null MX (0 . — explicitly sends/receives no mail)';
          return host.host + (host.resolves ? '' : ' (no IP address!)');
        }).join(', ');
        row('Mail hosts (MX)', (anyDeadMx ? invBadge('err', 'Broken host') : invBadge('ok', 'Active')) + escapeHtml(mxText));
      } else {
        row('Mail hosts (MX)', 'No MX record published');
      }

      var spfObj = mxData.spf || {};
      var strength = spfObj.strength || 'none';
      var strengthLabel = { strict: 'Strict (-all)', soft: 'Soft fail (~all)', neutral: 'Neutral (?all)', open: 'Open (+all — unsafe)', none: 'Missing' };
      var spfParts = [strengthLabel[strength] || strength];
      if (spfObj.pass && typeof spfObj.dns_lookups === 'number') {
        spfParts.push(spfObj.dns_lookups + '/10 DNS lookups');
      }
      if ((spfObj.count || 0) > 1) {
        spfParts.push(spfObj.count + ' duplicate records (RFC 7208 error)');
      }
      var spfBad = !spfObj.pass || (spfObj.count || 0) > 1 || (spfObj.dns_lookups || 0) > 10 || strength === 'open' || strength === 'neutral';
      row('SPF policy', (spfBad ? invBadge('warn', 'Review') : invBadge('ok', 'Pass')) + escapeHtml(spfParts.join(' · ')));

      var dmarcObj = mxData.dmarc || {};
      if (dmarcObj.found) {
        var pol = dmarcObj.policy || 'none';
        var ruaNote = dmarcObj.rua ? 'reports enabled (rua)' : 'no rua report address';
        row('DMARC policy', (dmarcObj.enforced ? invBadge('ok', pol) : invBadge('warn', pol)) + escapeHtml('p=' + pol + ' · ' + ruaNote));
      } else {
        row('DMARC policy', invBadge('warn', 'Missing') + 'No _dmarc record published');
      }

      row('Mail extras', escapeHtml(
        'DKIM ' + ((mxData.dkim && mxData.dkim.found) ? ('found (' + mxData.dkim.selector + ')') : 'not in common selectors') +
        ' · MTA-STS ' + (mxData.mta_sts ? 'on' : 'off') +
        ' · TLS-RPT ' + (mxData.tls_rpt ? 'on' : 'off') +
        ' · BIMI ' + (mxData.bimi ? 'on' : 'off')
      ));
    }

    var headerData = (mods.security_headers || {}).data || {};
    if ((mods.security_headers || {}).status === 'ok') {
      var redirect = headerData.https_redirect;
      if (redirect === 'https') {
        row('HTTP redirect', invBadge('ok', 'Redirects') + 'Port 80 redirects visitors to HTTPS');
      } else if (redirect === 'stays') {
        row('HTTP redirect', invBadge('warn', 'Unencrypted') + 'Port 80 serves plain HTTP without redirecting to HTTPS');
      } else {
        row('HTTP redirect', 'Port 80 closed or did not answer');
      }
      row('security.txt', headerData.security_txt ? invBadge('ok', 'Published') + '/.well-known/security.txt found' : 'Not published');
      var cookies = headerData.cookies || {};
      if (cookies.count) {
        var missingFlags = (cookies.missing_secure || 0) + (cookies.missing_httponly || 0);
        row('Cookies', missingFlags > 0
          ? invBadge('warn', 'Flags missing') + escapeHtml(cookies.count + ' cookie(s) set; missing Secure or HttpOnly')
          : invBadge('ok', 'Hardened') + escapeHtml(cookies.count + ' cookie(s) set with Secure and HttpOnly'));
      }
    }

    var announced = headerData.announced || [];
    if (announced.length) {
      row('Announced software', escapeHtml(announced.map(function(item) {
        return item.name + ': ' + item.value;
      }).join(' · ')));
    }

    var nameMod = mods.subdomains || {};
    var nameData = nameMod.data || {};
    var dangling = nameData.dangling || [];
    if (dangling.length) {
      row('Dangling DNS', invBadge('err', 'Takeover risk') + escapeHtml(dangling.map(function(item) {
        return item.name + ' → ' + item.target;
      }).join(', ')));
    }
    if (nameMod.status === 'ok') {
      var list = nameData.public_names || [];
      var total = nameData.public_names_total || list.length;
      var shown = list.slice(0, 12).join(', ');
      var more = total > list.slice(0, 12).length ? ' and ' + (total - Math.min(list.length, 12)) + ' more' : '';
      var text = total ? (total + ' — ' + shown + more) : 'None besides the domain itself.';
      row('Public names', escapeHtml(text));
    }
    if (!rows.length) return '';
    return '<div class="inv-inventory"><h3>What is public (passive snapshot)</h3><dl>' + rows.join('') + '</dl></div>';
  }

  function renderOverallAssessment(report) {
    var status = report.overall_status || 'ok';
    var a = ASSESSMENT[status] || ASSESSMENT.ok;
    var domain = (report.input && report.input.domain) || '';
    var profile = (report.input && report.input.profile) || 'standard';
    var profileLabel = profile === 'full' ? 'Full check' : 'Quick check';
    var meta = report.meta || {};
    var invId = report.investigation_id || '';
    var partial = '';
    var failed = meta.modules_failed || 0;
    var skipped = meta.modules_skipped || 0;
    var requested = (meta.modules_requested || []).length;
    var completed = meta.modules_completed || 0;

    if (failed > 0 || skipped > 0) {
      partial = '<p class="inv-partial-note">Note: We couldn\'t complete every check (' +
        completed + ' of ' + requested + ' finished). The summary below reflects what we were able to verify.</p>';
    }

    var refCopy = invId
      ? '<button type="button" class="inv-ref-copy" title="Copy report reference" aria-label="Copy report reference" onclick="copyText(\'' + escapeHtml(invId).replace(/'/g, "\\'") + '\', this)">' +
          '<svg class="ico" aria-hidden="true"><use href="#i-copy"/></svg></button>'
      : '';

    return '<div class="inv-assessment ' + a.cardCls + '" role="status" aria-live="polite">' +
      '<span class="inv-assessment-label">Overall assessment</span>' +
      '<div class="inv-assessment-head">' +
        '<span class="status ' + a.cls + '">' + a.badge + '</span>' +
      '</div>' +
      '<h3 class="inv-assessment-headline">' + escapeHtml(a.headline) + '</h3>' +
      '<p class="inv-verdict">' + escapeHtml(verdictLine(report)) + '</p>' +
      assessmentSummaryHtml(report, a) +
      partial +
      '<dl class="inv-assessment-meta">' +
        '<div><dt>Website checked</dt><dd>' + escapeHtml(domain) + '</dd></div>' +
        '<div><dt>Check type</dt><dd>' + escapeHtml(profileLabel) + '</dd></div>' +
        (invId ? '<div><dt>Report reference</dt><dd><span class="inv-ref">' + escapeHtml(invId) + '</span>' + refCopy + '</dd></div>' : '') +
      '</dl>' +
    '</div>';
  }

  function renderInvestigationOverview(report) {
    var meta = report.meta || {};
    var findings = report.findings || [];
    var warnings = findings.length;
    var failed = meta.modules_failed || 0;
    var completed = meta.modules_completed || 0;
    var duration = fmtDuration(meta.duration_ms);
    var skipped = meta.modules_skipped || 0;
    var skippedNote = skipped > 0
      ? '<p class="inv-overview-note">' + skipped + ' check' + (skipped === 1 ? '' : 's') + ' not applicable</p>'
      : '';
    var srSummary = completed + ' checks completed, ' + warnings + ' warnings, ' +
      failed + ' failed, took ' + duration + '.';

    return '<div class="inv-overview-card" aria-label="Investigation overview">' +
      '<p class="sr-only">' + escapeHtml(srSummary) + '</p>' +
      '<dl class="inv-overview-stats">' +
        '<div class="inv-stat"><dd>' + completed + '</dd><dt>Checks completed</dt></div>' +
        '<div class="inv-stat' + (warnings > 0 ? ' is-warn' : '') + '"><dd>' + warnings + '</dd><dt>Warnings</dt></div>' +
        '<div class="inv-stat' + (failed > 0 ? ' is-fail' : '') + '"><dd>' + failed + '</dd><dt>Failed checks</dt></div>' +
        '<div class="inv-stat"><dd>' + duration + '</dd><dt>Scan duration</dt></div>' +
      '</dl>' +
      skippedNote +
    '</div>';
  }

  /* ---------- Security Domains (Component 12, docs/15 §1.3 / §4) ----------
     Frontend-owned taxonomy, additive over intelligence.security_posture[].
     The backend only lists categories that have at least one implicated
     concept (see sieSecurityPosture()) — it never says "this domain is
     clean" explicitly. This registry lets the UI show every domain that was
     actually checked, including the healthy ones, without any backend
     change: a category absent from security_posture[] is treated as
     "Good" unless every module backing that domain failed to run, in which
     case it is truthfully labeled "Couldn't check" rather than a false
     "Good" (never invent a status the backend didn't support — docs/15 §13). */
  var DOMAIN_TAXONOMY = [
    { key: 'transport_security', label: 'Secure connection',       icon: 'ssl',         modules: ['ssl', 'dns', 'security_headers'] },
    { key: 'browser_hardening',  label: 'Browser protections',     icon: 'lock-closed', modules: ['security_headers'] },
    { key: 'privacy',            label: 'Privacy',                 icon: 'password',    modules: ['security_headers'] },
    { key: 'email_security',     label: 'Email security',          icon: 'dns',         modules: ['mx'] },
    { key: 'crawlability',       label: 'Search visibility',       icon: 'search',      modules: ['robots'] },
    { key: 'performance',        label: 'Speed',                   icon: 'speed',       modules: ['speed'] },
    { key: 'attack_surface',     label: 'Public exposure',         icon: 'subdomains',  modules: ['subdomains', 'ports'] },
    { key: 'foundation',         label: 'Domain & DNS foundation', icon: 'headers',     modules: ['dns', 'whois'] }
  ];

  function postureFor(report, key) {
    var posture = (report.intelligence && report.intelligence.security_posture) || [];
    for (var i = 0; i < posture.length; i++) {
      if (posture[i].category === key) return posture[i];
    }
    return null;
  }

  function domainStatus(domain, report) {
    var posture = postureFor(report, domain.key);
    if (posture) {
      return { state: 'attention', label: 'Needs attention', note: posture.summary || '' };
    }
    var mods = report.modules || {};
    var ranAnyOk = domain.modules.some(function(id) { return mods[id] && mods[id].status === 'ok'; });
    if (!ranAnyOk) {
      return { state: 'unknown', label: "Couldn't check", note: "We couldn't finish the checks that cover this area." };
    }
    return { state: 'good', label: 'Good', note: '' };
  }

  function renderDomainPill(domain, status) {
    return '<li class="inv-domain is-' + status.state + '">' +
      '<span class="inv-domain-icon"><svg class="ico" aria-hidden="true"><use href="#i-' + domain.icon + '"/></svg></span>' +
      '<span class="inv-domain-body">' +
        '<span class="inv-domain-label">' + escapeHtml(domain.label) + '</span>' +
        '<span class="inv-domain-status">' + escapeHtml(status.label) + '</span>' +
        (status.note ? '<span class="inv-domain-note">' + escapeHtml(status.note) + '</span>' : '') +
      '</span>' +
    '</li>';
  }

  // Renders nothing (and the section stays hidden via the existing
  // .inv-section:empty rule) when intelligence{} is absent — e.g. a response
  // without &intel=1, or a future investigation type with no SIE concepts
  // yet. This is a wholly new section; it must never render a half-built
  // grid from partial data, matching the fallback rule already used for the
  // Assessment Summary paragraph.
  function renderSecurityDomains(report) {
    if (!report.intelligence) return '';
    var pills = DOMAIN_TAXONOMY.map(function(d) {
      return renderDomainPill(d, domainStatus(d, report));
    }).join('');
    return '<div class="inv-domains-card">' +
      '<h3 class="inv-domains-title">Security domains</h3>' +
      '<ul class="inv-domains-grid">' + pills + '</ul>' +
    '</div>';
  }

  /* ---------- Priority Issues / Other Findings (Components 13 & 15) ----------
     docs/15 §1.4: merge grouped_issues[] + individual_findings[], rank by
     severity from findings[], split at high/critical. Recommendations render
     inline inside each card (what_to_do) — no standalone list. Reasoning panel
     (Component 14) nested inside grouped issue cards. Falls back to V1
     renderFindings() when intelligence{} is absent or empty. */
  function usesIntelligenceReport(report) {
    var intel = report.intelligence;
    if (!intel || typeof intel !== 'object') return false;
    return Object.keys(intel).length > 0;
  }

  function severityRank(severity) {
    var ranks = { critical: 0, high: 1, medium: 2, low: 3 };
    return ranks[severity] || 4;
  }

  function isPrioritySeverity(severity) {
    return severityRank(severity) <= 1;
  }

  function findingDisplay(severity) {
    return SEVERITY_DISPLAY[severity] || SEVERITY_DISPLAY.low;
  }

  function findingsById(report) {
    var map = {};
    (report.findings || []).forEach(function(f) {
      if (f && f.id) map[f.id] = f;
    });
    return map;
  }

  function technicalEvidenceByFinding(report) {
    var map = {};
    var evidence = (report.intelligence && report.intelligence.technical_evidence) || [];
    evidence.forEach(function(ev) {
      if (ev && ev.finding_id) map[ev.finding_id] = ev;
    });
    return map;
  }

  var DIFFICULTY_LABELS = {
    quick: 'Quick fix',
    moderate: 'Takes some effort',
    involved: 'Bigger project'
  };

  var EFFORT_RANK = { quick: 0, moderate: 1, involved: 2 };

  function difficultyLabel(effort) {
    return DIFFICULTY_LABELS[effort] || DIFFICULTY_LABELS.moderate;
  }

  function conceptLabel(conceptId) {
    if (!conceptId) return '';
    return conceptId.split('_').map(function(word) {
      return word.charAt(0).toUpperCase() + word.slice(1);
    }).join(' ');
  }

  // Human-readable concept titles, keyed by SIE concept_id. Replaces the
  // ID-derived fallback (e.g. "Ssl Certificate", "Robots Txt") so titles read
  // consistently everywhere they appear (issue cards, cross-links, actions).
  var CONCEPT_LABELS = {
    csp: 'Content Security Policy (CSP)',
    hsts: 'HTTPS Enforcement (HSTS)',
    x_frame_options: 'Clickjacking Protection (X-Frame-Options)',
    x_content_type_options: 'MIME-Type Protection (X-Content-Type-Options)',
    referrer_policy: 'Referrer Policy',
    permissions_policy: 'Browser Feature Restrictions (Permissions-Policy)',
    cookie_security: 'Cookie Security Flags (Secure & HttpOnly)',
    version_disclosure: 'Software Version Disclosure',
    https_redirect: 'HTTP to HTTPS Redirect',
    ssl_certificate: 'SSL/TLS Certificate Validity',
    ssl_certificate_expiry: 'SSL Certificate Expiry',
    www_consistency: 'www Subdomain HTTPS Consistency',
    tls_protocol: 'Modern TLS Protocol & Cryptography',
    dns_a_record: 'DNS IPv4 Address (A Record)',
    dnssec: 'DNSSEC Cryptographic Signing',
    caa: 'Certificate Authority Control (CAA)',
    domain_expiry: 'Domain Registration Renewal',
    domain_transfer_lock: 'Domain Registrar Transfer Lock',
    mx_records: 'Email Delivery (MX Records)',
    dangling_mail_host: 'Unresolvable Mail Host (MX)',
    spf: 'Email Anti-Spoofing (SPF)',
    spf_hygiene: 'SPF Syntax & 10-Lookup Limit',
    dkim: 'Email Signing (DKIM)',
    dmarc: 'Email Impersonation Policy (DMARC)',
    dmarc_reporting: 'DMARC Aggregate Reporting (rua)',
    robots_txt: 'Search Engine Crawl Rules (robots.txt)',
    page_speed: 'Page Load Speed',
    subdomain_exposure: 'Public Subdomain Footprint',
    dangling_dns: 'Dangling DNS Record (Subdomain Takeover Risk)'
  };

  // Prefer the curated label, then the SIE-provided name, then the ID fallback.
  function conceptTitle(conceptId, sieName) {
    return CONCEPT_LABELS[conceptId] || sieName || conceptLabel(conceptId);
  }

  function findingIdForConcept(report, group, conceptId) {
    var ids = group.member_findings || [];
    var byId = findingsById(report);
    for (var i = 0; i < ids.length; i++) {
      var f = byId[ids[i]];
      if (f && f.concept === conceptId) return ids[i];
    }
    return ids[0] || '';
  }

  function hardestEffort(efforts) {
    var worst = 'quick';
    efforts.forEach(function(e) {
      if ((EFFORT_RANK[e] || 0) > (EFFORT_RANK[worst] || 0)) worst = e;
    });
    return worst;
  }

  function toolLinkForFinding(report, findingId, domain) {
    var ev = technicalEvidenceByFinding(report)[findingId];
    var href = (ev && ev.tool_href) || '';
    var moduleId = (ev && ev.module) || (findingsById(report)[findingId] || {}).module || '';
    if (!href && moduleId && MODULE_TOOL[moduleId]) href = MODULE_TOOL[moduleId].href;
    if (!href) return '';
    var toolName = MODULE_TOOL_NAMES[moduleId] || 'tool';
    var url = href + (domain ? '?domain=' + encodeURIComponent(domain) : '');
    return '<a class="inv-issue-tool-link" href="' + escapeHtml(url) + '">' +
      'Open ' + escapeHtml(toolName) +
      ' <svg class="ico" aria-hidden="true"><use href="#i-arrow-right"/></svg></a>';
  }

  function renderReferences(refs) {
    if (!refs || !refs.length) return '';
    var items = refs.map(function(url) {
      return '<li><a href="' + escapeHtml(url) + '" target="_blank" rel="noopener noreferrer">' + escapeHtml(url) + '</a></li>';
    }).join('');
    return '<dl class="inv-issue-block"><dt>References</dt><dd><ul class="inv-issue-refs">' + items + '</ul></dd></dl>';
  }

  function renderIssueBlock(label, text) {
    if (!text) return '';
    return '<dl class="inv-issue-block"><dt>' + escapeHtml(label) + '</dt><dd>' + escapeHtml(text) + '</dd></dl>';
  }

  function renderContextPill(report) {
    var ctx = (report.intelligence && report.intelligence.context) || {};
    var names = {
      cloudflare: 'Cloudflare',
      fastly: 'Fastly',
      cloudfront: 'CloudFront',
      nginx: 'Nginx',
      apache: 'Apache',
      litespeed: 'LiteSpeed',
      iis: 'Microsoft IIS',
      wordpress: 'WordPress'
    };
    var detected = [];
    ['cms', 'cdn', 'server'].forEach(function(k) {
      var v = ctx[k];
      if (v && v !== 'unknown' && names[v] && detected.indexOf(names[v]) === -1) {
        detected.push(names[v]);
      }
    });
    if (!detected.length) return '';
    return '<div class="inv-context-pill">Guidance tailored for detected stack: ' + escapeHtml(detected.join(' · ')) + '</div>';
  }

  function renderActionStepsHtml(steps) {
    if (!steps || !steps.length) return '';
    var lis = steps.map(function(s) {
      return '<li>' + escapeHtml(s) + '</li>';
    }).join('');
    return '<dl class="inv-issue-block"><dt>Step-by-step actions to take</dt><dd><ol class="inv-action-steps">' + lis + '</ol></dd></dl>';
  }

  var __fixSnippets = [];
  window.copyFixSnippet = function(idx, btn) {
    var text = __fixSnippets[idx] || '';
    if (!text) return;
    if (typeof window.copyText === 'function') {
      window.copyText(text, btn);
      return;
    }
    if (navigator.clipboard && navigator.clipboard.writeText) {
      navigator.clipboard.writeText(text).then(function() {
        if (btn) {
          var prev = btn.textContent;
          btn.textContent = 'Copied';
          setTimeout(function() { btn.textContent = prev; }, 1600);
        }
      });
    }
  };

  function renderExampleFixHtml(snippet, domain) {
    if (!snippet) return '';
    var personalized = domain ? String(snippet).replace(/example\.com/g, domain) : String(snippet);
    var idx = __fixSnippets.length;
    __fixSnippets.push(personalized);
    return '<div class="inv-code-fix">' +
      '<div class="inv-code-fix-head">' +
        '<span>Example record / configuration</span>' +
        '<button type="button" class="inv-code-copy" onclick="copyFixSnippet(' + idx + ', this)">Copy</button>' +
      '</div>' +
      '<pre><code>' + escapeHtml(personalized) + '</code></pre>' +
    '</div>';
  }

  function groupedActionsHtml(report, group, domain) {
    var members = group.member_concepts || [];
    if (!members.length) return '';
    var items = members.map(function(member) {
      var findingId = findingIdForConcept(report, group, member.concept_id);
      var link = findingId ? toolLinkForFinding(report, findingId, domain) : '';
      var stepsHtml = (member.action_steps && member.action_steps.length)
        ? '<ol class="inv-action-steps">' + member.action_steps.map(function(s) { return '<li>' + escapeHtml(s) + '</li>'; }).join('') + '</ol>'
        : '';
      var fixHtml = renderExampleFixHtml(member.example_fix, domain);
      return '<li>' +
        '<span class="inv-issue-action-name">' + escapeHtml(conceptTitle(member.concept_id, member.name)) + '</span>' +
        '<span class="inv-issue-action-text">' + escapeHtml(member.what_to_do || '') + '</span>' +
        stepsHtml +
        fixHtml +
        link +
      '</li>';
    }).join('');
    return renderContextPill(report) + '<dl class="inv-issue-block"><dt>What to do</dt><dd><ul class="inv-issue-actions">' + items + '</ul></dd></dl>';
  }

  function explainedFindingIds(report) {
    var ids = {};
    var intel = report.intelligence || {};
    (intel.grouped_issues || []).forEach(function(group) {
      (group.member_findings || []).forEach(function(id) { ids[id] = true; });
    });
    (intel.individual_findings || []).forEach(function(ind) {
      if (ind.finding_id) ids[ind.finding_id] = true;
    });
    return ids;
  }

  function orphanFindings(report) {
    var explained = explainedFindingIds(report);
    return (report.findings || []).filter(function(f) {
      return f && f.id && !explained[f.id];
    });
  }

  function findingMessage(report, findingId) {
    var f = findingsById(report)[findingId];
    return (f && f.message) || findingId;
  }

  /* Component 14 — translate reasoning_chain steps; never expose internal names */
  function renderReasoningPanel(report, group) {
    var chain = group.reasoning_chain || [];
    if (!chain.length) return '';
    var lines = [];
    chain.forEach(function(step) {
      if (step.step === 'finding_present') {
        lines.push('We noticed: ' + findingMessage(report, step.finding_id));
      } else if (step.step === 'pattern_matched') {
        lines.push('These issues combine into one bigger concern: ' + (group.group_as || ''));
      } else if (step.step === 'severity_escalated') {
        lines.push('Because these happen together, we treat this as more urgent than any one of them alone.');
      }
    });
    if (!lines.length) return '';
    var items = lines.map(function(line) {
      return '<li>' + escapeHtml(line) + '</li>';
    }).join('');
    return '<details class="inv-reasoning">' +
      '<summary>How we reached this</summary>' +
      '<ol class="inv-reasoning-list">' + items + '</ol>' +
    '</details>';
  }

  function issueLinksForModule(report, moduleId) {
    var links = [];
    var intel = report.intelligence || {};
    var byId = findingsById(report);
    (intel.grouped_issues || []).forEach(function(group) {
      var related = (group.member_findings || []).some(function(fid) {
        return (byId[fid] || {}).module === moduleId;
      });
      if (related && group.pattern_id) {
        links.push({
          href: '#inv-issue-group-' + group.pattern_id,
          label: group.group_as || 'Combined issue'
        });
      }
    });
    (intel.individual_findings || []).forEach(function(ind) {
      var f = byId[ind.finding_id];
      if (f && f.module === moduleId && ind.finding_id) {
        links.push({
          href: '#inv-issue-' + ind.finding_id,
          label: conceptTitle(ind.concept_id) || ind.what_happened || 'Finding'
        });
      }
    });
    return links;
  }

  function renderModuleRelatedLinks(report, moduleId) {
    var links = issueLinksForModule(report, moduleId);
    if (!links.length) return '';
    var anchors = links.map(function(link) {
      return '<a href="' + escapeHtml(link.href) + '">' + escapeHtml(link.label) + '</a>';
    }).join(' · ');
    return '<p class="inv-tech-related">Related in this report: ' + anchors + '</p>';
  }

  function individualExpandedHtml(report, item, domain) {
    var d = item.data;
    var blocks = renderContextPill(report) +
      renderIssueBlock('Why it matters', d.why_it_matters) +
      renderIssueBlock('Who is affected', d.who_is_affected) +
      renderIssueBlock('What happens if ignored', d.if_ignored);
    var action = '<dl class="inv-issue-block"><dt>Summary recommendation</dt><dd>' + escapeHtml(d.what_to_do || '') + '</dd></dl>' +
      renderActionStepsHtml(d.action_steps) +
      renderExampleFixHtml(d.example_fix, domain) +
      toolLinkForFinding(report, d.finding_id, domain);
    return blocks + action + renderReferences(d.references);
  }

  function renderIssueCard(report, item) {
    var sev = findingDisplay(item.severity);
    var domain = (report.input && report.input.domain) || '';
    var partialTag = '';

    if (item.type === 'group') {
      var group = item.data;
      var members = group.member_concepts || [];
      var affects = members.map(function(m) { return conceptTitle(m.concept_id, m.name); }).filter(Boolean).join(' · ');
      var effort = hardestEffort(members.map(function(m) { return m.difficulty || 'moderate'; }));
      var hasPartial = members.some(function(m) { return m.confidence === 'partial'; });
      if (hasPartial) {
        partialTag = '<span class="inv-issue-partial">Based on partial results</span>';
      }
      var groupAnchor = group.pattern_id ? ' id="inv-issue-group-' + escapeHtml(group.pattern_id) + '"' : '';
      return '<details class="inv-issue ' + sev.cls + '"' + groupAnchor + '>' +
        '<summary>' +
          '<div class="inv-issue-top">' +
            '<h4 class="inv-issue-title"><span class="sr-only">' + escapeHtml(sev.label + ': ') + '</span>' + escapeHtml(group.group_as || 'Combined issue') + '</h4>' +
            '<span class="inv-difficulty">' + escapeHtml(difficultyLabel(effort)) + '</span>' +
          '</div>' +
          '<p class="inv-issue-lead">' + escapeHtml(group.what_happened || '') + '</p>' +
          (affects ? '<p class="inv-issue-affects">Affects: ' + escapeHtml(affects) + '</p>' : '') +
          partialTag +
          '<span class="inv-issue-hint">Fix this</span>' +
        '</summary>' +
        '<div class="inv-issue-body">' +
          groupedActionsHtml(report, group, domain) +
          renderReasoningPanel(report, group) +
        '</div>' +
      '</details>';
    }

    var ind = item.data;
    if (ind.confidence === 'partial') {
      partialTag = '<span class="inv-issue-partial">Based on partial results</span>';
    }
    var indTitle = conceptTitle(ind.concept_id) || 'Issue found';
    var indAnchor = ind.finding_id ? ' id="inv-issue-' + escapeHtml(ind.finding_id) + '"' : '';
    return '<details class="inv-issue ' + sev.cls + '"' + indAnchor + '>' +
      '<summary>' +
        '<div class="inv-issue-top">' +
          '<h4 class="inv-issue-title"><span class="sr-only">' + escapeHtml(sev.label + ': ') + '</span>' + escapeHtml(indTitle) + '</h4>' +
          '<span class="inv-difficulty">' + escapeHtml(difficultyLabel(ind.difficulty || 'moderate')) + '</span>' +
        '</div>' +
        '<p class="inv-issue-lead">' + escapeHtml(ind.what_happened || '') + '</p>' +
        partialTag +
        '<span class="inv-issue-hint">Fix this</span>' +
      '</summary>' +
      '<div class="inv-issue-body">' +
        individualExpandedHtml(report, item, domain) +
      '</div>' +
    '</details>';
  }

  function buildIssueLists(report) {
    var intel = report.intelligence;
    var byId = findingsById(report);
    var items = [];

    (intel.grouped_issues || []).forEach(function(group) {
      items.push({
        type: 'group',
        severity: group.severity || 'medium',
        data: group
      });
    });

    (intel.individual_findings || []).forEach(function(ind) {
      var raw = byId[ind.finding_id] || {};
      items.push({
        type: 'individual',
        severity: raw.severity || 'low',
        data: ind
      });
    });

    items.sort(function(a, b) {
      return severityRank(a.severity) - severityRank(b.severity);
    });

    return {
      all: items,
      priority: items.filter(function(i) { return isPrioritySeverity(i.severity); }),
      other: items.filter(function(i) { return !isPrioritySeverity(i.severity); })
    };
  }

  function renderPriorityIssues(report) {
    if (!usesIntelligenceReport(report)) return '';
    var lists = buildIssueLists(report);

    if (!lists.priority.length) {
      // Release Blocker 1: an orphan finding (no concept link) is shown only in
      // Technical Evidence and never becomes a card. A high/critical orphan
      // must therefore never let this section fall back to a reassuring line,
      // which would make the report look healthy while a serious problem sits
      // unexplained below. This surfaces it without inventing a narrative card.
      var hiddenSevere = orphanFindings(report).filter(function(f) {
        return isPrioritySeverity(f.severity);
      });
      if (hiddenSevere.length) {
        return '<div class="inv-issues-section">' +
          '<div class="inv-issues-head"><h3 class="inv-issues-title">Priority issues</h3></div>' +
          '<p class="inv-issues-empty">Some checks reported issues that need a closer look — see Technical Evidence below.</p>' +
        '</div>';
      }
      if (!lists.all.length) {
        return '<div class="inv-issues-section">' +
          '<div class="inv-issues-head"><h3 class="inv-issues-title">Priority issues</h3></div>' +
          '<p class="inv-issues-empty is-positive">Nothing to prioritize — this site looks healthy.</p>' +
        '</div>';
      }
      return '<div class="inv-issues-section">' +
        '<div class="inv-issues-head"><h3 class="inv-issues-title">Priority issues</h3></div>' +
        '<p class="inv-issues-empty">Nothing urgent — see Other Findings below for smaller improvements.</p>' +
      '</div>';
    }

    var cards = lists.priority.map(function(item) {
      return renderIssueCard(report, item);
    }).join('');
    // Release Blocker 2: no per-section item count. Issue quantity is described
    // once, by findings[] (Executive Summary + Overview "Warnings"). A card
    // count contradicts it, since grouping collapses many findings into one
    // card and orphans produce none.
    return '<div class="inv-issues-section">' +
      '<div class="inv-issues-head">' +
        '<h3 class="inv-issues-title">Priority issues</h3>' +
      '</div>' +
      '<div class="inv-issues-list">' + cards + '</div>' +
    '</div>';
  }

  function renderOtherFindings(report) {
    if (!usesIntelligenceReport(report)) return '';
    var lists = buildIssueLists(report);
    if (!lists.other.length) return '';

    var cards = lists.other.map(function(item) {
      return renderIssueCard(report, item);
    }).join('');
    // Release Blocker 2: no per-section item count (see renderPriorityIssues).
    return '<div class="inv-issues-section">' +
      '<div class="inv-issues-head">' +
        '<h3 class="inv-issues-title">Other findings</h3>' +
      '</div>' +
      '<div class="inv-issues-list">' + cards + '</div>' +
    '</div>';
  }

  function buildMarkdownReport(report) {
    var domain = (report.input && report.input.domain) || 'domain';
    var profile = (report.input && report.input.profile) === 'full' ? 'Full check' : 'Quick check';
    var status = report.overall_status || 'ok';
    var a = ASSESSMENT[status] || ASSESSMENT.ok;
    var intel = report.intelligence || {};
    var lines = [];
    lines.push('# Website Health & Security Report: ' + domain);
    lines.push('');
    lines.push('- **Overall status:** ' + a.badge + ' (' + verdictLine(report) + ')');
    lines.push('- **Check profile:** ' + profile);
    if (report.meta && report.meta.started_at) {
      lines.push('- **Checked at:** ' + report.meta.started_at);
    }
    lines.push('');
    if (intel.executive_summary) {
      lines.push('> ' + intel.executive_summary);
      lines.push('');
    }

    var lists = usesIntelligenceReport(report) ? buildIssueLists(report) : { priority: [], other: [], all: [] };
    function appendCards(heading, arr) {
      if (!arr.length) return;
      lines.push('## ' + heading);
      lines.push('');
      arr.forEach(function(item) {
        if (item.type === 'group') {
          var g = item.data;
          lines.push('### [' + String(item.severity || 'medium').toUpperCase() + '] ' + (g.group_as || 'Combined issue'));
          lines.push(g.what_happened || '');
          lines.push('');
          (g.member_concepts || []).forEach(function(m) {
            lines.push('- **' + conceptTitle(m.concept_id, m.name) + ':** ' + (m.what_to_do || ''));
            (m.action_steps || []).forEach(function(s, i) {
              lines.push('  ' + (i + 1) + '. ' + s);
            });
          });
          lines.push('');
        } else {
          var d = item.data;
          lines.push('### [' + String(item.severity || 'low').toUpperCase() + '] ' + conceptTitle(d.concept_id));
          lines.push('- **Finding:** ' + (d.what_happened || ''));
          if (d.why_it_matters) lines.push('- **Why it matters:** ' + d.why_it_matters);
          if (d.what_to_do) lines.push('- **What to do:** ' + d.what_to_do);
          if (d.action_steps && d.action_steps.length) {
            lines.push('- **Steps:**');
            d.action_steps.forEach(function(s, i) {
              lines.push('  ' + (i + 1) + '. ' + s);
            });
          }
          if (d.example_fix) {
            lines.push('');
            lines.push('```');
            lines.push(String(d.example_fix).replace(/example\.com/g, domain));
            lines.push('```');
          }
          lines.push('');
        }
      });
    }

    appendCards('Priority Issues', lists.priority);
    appendCards('Other Findings', lists.other);

    var recs = intel.recommendations || [];
    if (recs.length) {
      lines.push('## Action Checklist');
      lines.push('');
      var seen = {};
      recs.forEach(function(r) {
        var msg = (r && r.message) ? String(r.message).trim() : '';
        if (!msg || seen[msg]) return;
        seen[msg] = true;
        var subj = conceptTitle(r.concept_id, r.group_as);
        lines.push('- [ ] ' + (subj ? ('**' + subj + ':** ') : '') + msg);
      });
      lines.push('');
    }
    return lines.join('\n');
  }

  window.copyActionPlan = function(btn) {
    if (!window.__invReport) return;
    var md = buildMarkdownReport(window.__invReport);
    if (navigator.clipboard && navigator.clipboard.writeText) {
      navigator.clipboard.writeText(md).then(function() {
        if (btn) {
          var orig = btn.textContent;
          btn.textContent = 'Copied Markdown!';
          setTimeout(function() { btn.textContent = orig; }, 1800);
        }
      });
    }
  };

  window.downloadMarkdownReport = function() {
    if (!window.__invReport) return;
    var domain = ((window.__invReport.input && window.__invReport.input.domain) || 'domain').replace(/[^a-z0-9.\-]/gi, '-');
    var md = buildMarkdownReport(window.__invReport);
    var blob = new Blob([md], { type: 'text/markdown;charset=utf-8' });
    var url = URL.createObjectURL(blob);
    var a = document.createElement('a');
    a.href = url;
    a.download = domain + '-health-report.md';
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
    setTimeout(function() { URL.revokeObjectURL(url); }, 1000);
  };

  /* ---------- Action checklist (Polish Pass) ----------
     A scannable, deterministic to-do list built ONLY from the SIE's existing
     recommendations[] — verbatim messages, deduplicated, in SIE order. No new
     reasoning, no AI. Renders nothing when there are no recommendations. */
  function renderActionChecklist(report) {
    if (!usesIntelligenceReport(report)) return '';
    var intel = report.intelligence || {};
    var recs = intel.recommendations || [];
    if (!recs.length) return '';

    var seen = {};
    var items = [];
    recs.forEach(function(rec) {
      var msg = (rec && rec.message) ? String(rec.message).trim() : '';
      if (!msg || seen[msg]) return;
      seen[msg] = true;
      var subject = conceptTitle(rec.concept_id, rec.group_as);
      items.push(
        '<li>' +
          '<label class="inv-check-item">' +
            '<input type="checkbox" class="inv-check-input" onchange="this.closest(\'.inv-check-item\').classList.toggle(\'is-done\', this.checked)">' +
            '<span class="inv-check-text">' +
              (subject ? '<span class="inv-check-subject">' + escapeHtml(subject) + '</span>' : '') +
              '<span class="inv-check-detail">' + escapeHtml(msg) + '</span>' +
            '</span>' +
          '</label>' +
        '</li>'
      );
    });
    if (!items.length) return '';

    return '<div class="inv-checklist-card">' +
      '<div class="inv-checklist-head">' +
        '<div>' +
          '<h3 class="inv-checklist-title">Today\u2019s action checklist</h3>' +
          '<p class="inv-checklist-intro">Tick items off as you apply them, or copy the full action plan for your team.</p>' +
        '</div>' +
        '<div class="inv-export-actions">' +
          '<button type="button" class="inv-export-btn" onclick="copyActionPlan(this)">Copy action plan</button>' +
          '<button type="button" class="inv-export-btn" onclick="downloadMarkdownReport()">Download .md</button>' +
        '</div>' +
      '</div>' +
      '<ul class="inv-checklist">' + items.join('') + '</ul>' +
    '</div>';
  }

  /* ---------- Final thoughts (Polish Pass) ----------
     One calm closing paragraph, fully deterministic from existing SIE data
     (overall_status + the same priority/other split already shown above).
     Never introduces a new finding and never contradicts the Executive
     Summary — it only restates the report's shape in plain language. */
  function renderFinalThoughts(report) {
    if (!usesIntelligenceReport(report)) return '';
    var status = report.overall_status || 'ok';
    var lists = buildIssueLists(report);
    var priorityCount = lists.priority.length;
    var otherCount = lists.other.length;
    var domain = (report.input && report.input.domain) || 'this website';
    // A high/critical finding can sit as an orphan (shown only in Technical
    // Evidence, no card). Fold it into the "urgent" signal so the closing note
    // never disagrees with the assessment badge or the Priority Issues section.
    var severeOrphan = orphanFindings(report).some(function(f) { return isPrioritySeverity(f.severity); });
    var immediate = (status === 'critical') || priorityCount > 0 || severeOrphan;

    var summary;
    if (status === 'critical') {
      summary = 'Overall, ' + domain + ' has some serious issues worth prioritising. The good news is that each one is well understood and fixable — this report explains exactly what to do for each.';
    } else if (status === 'warn') {
      summary = 'Overall, ' + domain + ' is in reasonable shape, with a few areas worth tidying up. None of what we found is an emergency, but addressing these items will make the site more reliable and trustworthy over time.';
    } else {
      summary = 'Overall, ' + domain + ' looks in good shape. The checks that matter most for security and reliability came back clean, and nothing here needs urgent attention.';
    }

    // Next-step guidance branches on `immediate` first, so it can never say
    // "nothing urgent" while the flag above reads "Yes".
    var next;
    if (priorityCount > 0) {
      next = 'We\u2019d suggest starting with the priority items above' +
        (otherCount > 0 ? ', then working through the smaller improvements when you have time.' : '.');
    } else if (immediate) {
      next = 'A few checks flagged something worth a closer look — see the details below before deciding what to change.';
    } else if (otherCount > 0) {
      next = 'There\u2019s nothing urgent to act on — the items above are smaller improvements you can make whenever it\u2019s convenient.';
    } else {
      next = 'There\u2019s nothing to act on right now. It\u2019s worth re-checking periodically, as certificates renew and configurations change over time.';
    }

    return '<div class="inv-closing-card">' +
      '<h3 class="inv-closing-title">Final thoughts</h3>' +
      '<p class="inv-closing-summary">' + escapeHtml(summary) + ' ' + escapeHtml(next) + '</p>' +
      '<p class="inv-closing-action">' +
        '<span class="inv-closing-action-label">Immediate action recommended:</span> ' +
        '<span class="inv-closing-action-value ' + (immediate ? 'is-yes' : 'is-no') + '">' + (immediate ? 'Yes' : 'No') + '</span>' +
      '</p>' +
    '</div>';
  }

  /* ---------- Findings (Component 3, V1 fallback) ---------- */

  // Map backend severity -> user-facing display. `rank` drives ordering
  // (lower renders first): Serious issues -> Needs attention -> Information.
  var SEVERITY_DISPLAY = {
    critical: { label: 'Serious issue', cls: 'sev-serious', rank: 0 },
    high:     { label: 'Serious issue', cls: 'sev-serious', rank: 1 },
    medium:   { label: 'Needs attention', cls: 'sev-attention', rank: 2 },
    low:      { label: 'Information', cls: 'sev-info', rank: 3 }
  };

  // "Learn more" contextual tool per module. href falls back to the API's
  // recommendation.tool_href when present.
  var MODULE_TOOL = {
    ssl:              { label: 'Open SSL Checker', href: '/ssl-checker/' },
    security_headers: { label: 'Open Header Inspector', href: '/header-inspector/' },
    dns:              { label: 'Open DNS Lookup', href: '/dns-lookup/' },
    mx:               { label: 'Open MX Checker', href: '/mx-validator/' },
    speed:            { label: 'Open Speed Test', href: '/speed-test/' },
    robots:           { label: 'Open Robots.txt Checker', href: '/robots-checker/' },
    whois:            { label: 'Open WHOIS Lookup', href: '/whois-lookup/' },
    subdomains:       { label: 'Open Public Name Map', href: '/surface-map/' },
    reverse_ip:       { label: 'Open Reverse IP', href: '/reverse-ip/' },
    geo:              { label: 'Open IP Geolocation', href: '/ip-geolocation/' },
    ping:             { label: 'Open Ping Test', href: '/ping-test/' },
    dns_propagation:  { label: 'Open DNS Propagation', href: '/dns-propagation/' },
    traceroute:       { label: 'Open Traceroute', href: '/traceroute/' },
    ports:            { label: 'Website Reachability', href: '/port-scanner/' }
  };

  // Consultant-grade content keyed by rule id. The backend supplies only a
  // terse finding.message + recommend.message; the human "Issue" title and
  // "Why this matters" narrative live here (no backend change).
  //
  // FUTURE EXPANSION (not implemented yet): each entry may later carry an
  // `expansions` array of { icon, label, body } for Explain this / How to fix /
  // Learn more / References. renderFindingCard already renders them if present,
  // so adding those requires data only — no card redesign.
  var FINDING_CONTENT = {
    ssl_invalid: {
      title: 'Invalid or broken secure connection',
      why: 'Visitors\u2019 browsers may warn that this site isn\u2019t secure, and sensitive information like passwords or payment details could be exposed. Many people leave immediately when they see a security warning.'
    },
    ssl_expiring_soon: {
      title: 'Secure certificate is expiring soon',
      why: 'When the SSL certificate expires, browsers block access with a full-page security warning. Renewing ahead of time prevents unexpected downtime and protects visitor trust.'
    },
    security_grade_low: {
      title: 'Missing important security headers',
      why: 'Security headers tell browsers how to protect your visitors. Without them, the site is more exposed to attacks like clickjacking and content injection, and visitors may briefly connect over an insecure connection before HTTPS takes over.'
    },
    dns_no_a_record: {
      title: 'The domain has no public address',
      why: 'Without an A record, browsers can\u2019t find your server, so the website may be unreachable for most people. This usually points to a DNS misconfiguration.'
    },
    mx_missing: {
      title: 'Email delivery isn\u2019t set up',
      why: 'With no MX records, this domain can\u2019t reliably receive email. If you expect messages at this domain, they may bounce or never arrive.'
    },
    spf_missing: {
      title: 'Email isn\u2019t protected against spoofing',
      why: 'Without an SPF record, anyone can send email that appears to come from your domain. This makes it easier for scammers to impersonate you and increases the chance your genuine email is flagged as spam.'
    },
    dmarc_missing: {
      title: 'No policy to stop email impersonation',
      why: 'DMARC tells receiving mail servers what to do with suspicious messages claiming to be from your domain. Without it, phishing and impersonation attempts are harder to detect and block.'
    },
    speed_slow: {
      title: 'Pages are loading slowly',
      why: 'Slow pages frustrate visitors and can push people away before the site finishes loading. Speed also influences search rankings, so this can quietly reduce your traffic over time.'
    },
    robots_missing: {
      title: 'No robots.txt file found',
      why: 'A robots.txt file guides search engines on what to crawl. It isn\u2019t urgent, but adding one gives you more control over how your site appears in search results.'
    }
  };

  function renderFindingCard(finding, rec) {
    var content = FINDING_CONTENT[finding.id] || {};
    var sev = findingDisplay(finding.severity);
    // Issue title: curated title, else fall back to the API finding message.
    var title = content.title || finding.message || 'Issue found';
    // Why it matters: curated narrative, else fall back to API finding message.
    var why = content.why || finding.message || '';
    // What to do: API recommendation message.
    var action = rec && rec.message ? rec.message : '';

    var tool = MODULE_TOOL[finding.module];
    var href = (rec && rec.tool_href) || (tool && tool.href) || '';
    var learnLabel = (tool && tool.label) || 'Learn more';
    var learn = href
      ? '<a class="inv-finding-learn" href="' + escapeHtml(href) + '">' +
          escapeHtml(learnLabel) +
          ' <svg class="ico" aria-hidden="true"><use href="#i-arrow-right"/></svg></a>'
      : '';

    // Reserved future-expansion slot (renders only when content.expansions set).
    var expansions = '';
    if (content.expansions && content.expansions.length) {
      expansions = '<div class="inv-finding-expansions">' +
        content.expansions.map(function(x) {
          return '<details class="inv-expansion"><summary>' + escapeHtml(x.label) + '</summary>' +
            '<div class="inv-expansion-body">' + x.body + '</div></details>';
        }).join('') +
      '</div>';
    }

    return '<article class="inv-finding ' + sev.cls + '">' +
      '<div class="inv-finding-top">' +
        '<h4 class="inv-finding-issue">' +
          '<span class="sr-only">' + escapeHtml(sev.label + ': ') + '</span>' +
          escapeHtml(title) +
        '</h4>' +
        '<span class="inv-sev ' + sev.cls + '" aria-hidden="true"><span class="dot"></span>' + sev.label + '</span>' +
      '</div>' +
      (why ? '<dl class="inv-finding-block"><dt>Why this matters</dt><dd>' + escapeHtml(why) + '</dd></dl>' : '') +
      (action ? '<dl class="inv-finding-action"><dt>What you should do</dt><dd>' + escapeHtml(action) + '</dd></dl>' : '') +
      learn +
      expansions +
    '</article>';
  }

  function renderFindings(report) {
    var findings = (report.findings || []).slice();
    var recs = report.recommendations || [];
    var recById = {};
    recs.forEach(function(r) { if (r && r.id) recById[r.id] = r; });

    if (!findings.length) {
      return '<div class="inv-findings-head"><h3 class="inv-findings-title">What we found</h3></div>' +
        '<div class="inv-findings-empty">' +
          '<svg class="ico" aria-hidden="true"><use href="#i-check"/></svg>' +
          '<span>Nothing urgent stood out in this check.</span>' +
        '</div>';
    }

    // Sort by importance (never alphabetical): Serious -> Needs attention -> Information.
    findings.sort(function(a, b) {
      return findingDisplay(a.severity).rank - findingDisplay(b.severity).rank;
    });

    var cards = findings.map(function(f) { return renderFindingCard(f, recById[f.id]); }).join('');
    var count = findings.length;
    return '<div class="inv-findings-head">' +
        '<h3 class="inv-findings-title">What we found</h3>' +
        '<span class="inv-findings-count">' + count + ' item' + (count === 1 ? '' : 's') + '</span>' +
      '</div>' +
      '<div class="inv-findings-list">' + cards + '</div>';
  }

  /* ---------- Technical Details (Components 5 & 6) ---------- */

  var MODULE_STATUS = {
    ok:      { label: 'Passed', cls: 'st-ok' },
    error:   { label: "Couldn't complete", cls: 'st-err' },
    skipped: { label: 'Not applicable', cls: 'st-skip' }
  };

  // Short tool names for "View full report in {name} →"
  var MODULE_TOOL_NAMES = {
    ssl: 'SSL Checker',
    security_headers: 'Header Inspector',
    dns: 'DNS Lookup',
    mx: 'MX Validator',
    speed: 'Speed Test',
    robots: 'Robots.txt Checker',
    whois: 'WHOIS Lookup',
    subdomains: 'Public Name Map',
    reverse_ip: 'Reverse IP',
    geo: 'IP Geolocation',
    ping: 'Ping Test',
    dns_propagation: 'DNS Propagation',
    traceroute: 'Traceroute',
    ports: 'Website Reachability'
  };

  function moduleOrder(report) {
    var requested = (report.meta && report.meta.modules_requested) || [];
    if (requested.length) return requested;
    return Object.keys(report.modules || {});
  }

  function moduleEnvelope(report, id) {
    var mods = report.modules || {};
    return mods[id] || null;
  }

  function formatModuleRaw(envelope) {
    if (!envelope) return 'No data available.';
    if (envelope.status === 'error') {
      return envelope.error || 'This check could not be completed.';
    }
    if (envelope.status === 'skipped') {
      return 'This check was not applicable for this investigation.';
    }
    try {
      return JSON.stringify(envelope.data != null ? envelope.data : {}, null, 2);
    } catch (e) {
      return String(envelope.data);
    }
  }

  function renderModuleChipsInner(report, options) {
    options = options || {};
    var order = moduleOrder(report);
    var meta = report.meta || {};
    var chips = order.map(function(id) {
      var env = moduleEnvelope(report, id);
      var status = (env && env.status) || 'error';
      var st = MODULE_STATUS[status] || MODULE_STATUS.error;
      return '<span class="inv-mod-chip">' +
        '<span class="label">' + escapeHtml(MODULE_LABELS[id] || id) + '</span>' +
        '<span class="status ' + st.cls + '">' + st.label + '</span>' +
      '</span>';
    }).join('');

    var completed = meta.modules_completed || 0;
    var failed = meta.modules_failed || 0;
    var skipped = meta.modules_skipped || 0;
    var wrapperClass = 'inv-module-status' + (options.nested ? ' inv-module-status--nested' : '');

    return '<div class="' + wrapperClass + '">' +
      '<h3 class="inv-module-status-title">Individual check results</h3>' +
      '<div class="inv-module-chips">' + chips + '</div>' +
      '<p class="inv-module-footer">' +
        completed + ' passed · ' + failed + ' couldn\'t complete · ' + skipped + ' not applicable' +
      '</p>' +
    '</div>';
  }

  function renderModuleStatus(report) {
    return renderModuleChipsInner(report);
  }

  /* ---------- Structured technical view (presentation only) ----------
     Converts each module's raw envelope.data into a human-readable
     appendix — labeled key/value rows and tables — so Technical Evidence
     reads like a consultant appendix, not a debug dump. The complete raw
     JSON stays available at the deepest disclosure level ("View raw JSON")
     so no information is removed. No backend, API, or SIE change: this is
     purely a frontend re-presentation of already-returned data. Any
     unrecognized module or unexpected shape falls back to a generic
     recursive key/value renderer, so nothing is ever hidden. */

  function structIsObject(v) {
    return v && typeof v === 'object' && !Array.isArray(v);
  }

  function structHumanizeKey(key) {
    return String(key)
      .replace(/[_\-]+/g, ' ')
      .replace(/\b\w/g, function(c) { return c.toUpperCase(); });
  }

  function structText(v) {
    if (v === null || v === undefined || v === '') return '<span class="inv-kv-empty">—</span>';
    if (v === true) return 'Yes';
    if (v === false) return 'No';
    return escapeHtml(String(v));
  }

  function structKV(rows) {
    var body = rows.map(function(r) {
      return '<div class="inv-kv-row"><dt>' + escapeHtml(r[0]) + '</dt><dd>' + r[1] + '</dd></div>';
    }).join('');
    return '<dl class="inv-kv">' + body + '</dl>';
  }

  function structTable(headers, rows) {
    var thead = '<tr>' + headers.map(function(h) { return '<th>' + escapeHtml(h) + '</th>'; }).join('') + '</tr>';
    var tbody = rows.map(function(row) {
      return '<tr>' + row.map(function(c) { return '<td>' + c + '</td>'; }).join('') + '</tr>';
    }).join('');
    return '<div class="inv-dtable-wrap"><table class="inv-dtable"><thead>' + thead + '</thead><tbody>' + tbody + '</tbody></table></div>';
  }

  var STRUCT_STATE_CLS = {
    ok: 'st-ok', pass: 'st-ok', good: 'st-ok', configured: 'st-ok',
    warn: 'st-warn', weak: 'st-warn', partial: 'st-warn', pending: 'st-warn', open: 'st-warn',
    err: 'st-err', fail: 'st-err', problem: 'st-err', missing: 'st-err'
  };

  function structBadge(state, label) {
    var cls = STRUCT_STATE_CLS[state] || 'st-skip';
    return '<span class="inv-struct-badge ' + cls + '">' + escapeHtml(label) + '</span>';
  }

  function structCode(v) {
    return '<code>' + escapeHtml(String(v)) + '</code>';
  }

  function structGroup(title, inner) {
    if (!inner) return '';
    return '<div class="inv-struct-group">' +
      (title ? '<h5 class="inv-struct-group-title">' + escapeHtml(title) + '</h5>' : '') +
      inner +
    '</div>';
  }

  function structNote(text, isError) {
    return '<p class="inv-struct-note' + (isError ? ' is-error' : '') + '">' + escapeHtml(text) + '</p>';
  }

  // ---- Humanizers (display only; raw values stay untouched in View raw JSON) ----
  var STRUCT_MONTHS = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];

  // Format an ISO-ish date ("1995-08-14T04:00:00Z" / "2026-05-31 21:39:12 UTC")
  // as a human-friendly "14 Aug 1995". Returns null if it isn't a date.
  function structFormatDate(v) {
    if (v === null || v === undefined || v === '') return null;
    var m = String(v).trim().match(/^(\d{4})-(\d{2})-(\d{2})/);
    if (!m) return null;
    var y = +m[1], mo = +m[2], da = +m[3];
    if (mo < 1 || mo > 12 || da < 1 || da > 31) return null;
    return da + ' ' + STRUCT_MONTHS[mo - 1] + ' ' + y;
  }

  // Human date for display, with the raw value preserved as a hover title.
  function structDate(v) {
    var f = structFormatDate(v);
    if (!f) return structText(v);
    return '<span class="inv-kv-date" title="' + escapeHtml(String(v)) + '">' + escapeHtml(f) + '</span>';
  }

  // Render an http(s) value as a clickable link; otherwise plain text.
  function structUrl(v) {
    if (v === null || v === undefined || v === '') return structText(v);
    var s = String(v).trim();
    if (!/^https?:\/\//i.test(s)) return structText(v);
    return '<a class="inv-kv-link" href="' + escapeHtml(s) + '" target="_blank" rel="noopener noreferrer">' + escapeHtml(s) + '</a>';
  }

  // WHOIS EPP status codes -> plain-English protections (raw kept in JSON).
  var WHOIS_STATUS_LABELS = {
    clienttransferprohibited: 'Transfer Protected',
    clientupdateprohibited: 'Update Protected',
    clientdeleteprohibited: 'Delete Protected',
    clientrenewprohibited: 'Renew Protected',
    clienthold: 'On Hold',
    servertransferprohibited: 'Transfer Protected (Registry)',
    serverupdateprohibited: 'Update Protected (Registry)',
    serverdeleteprohibited: 'Delete Protected (Registry)',
    serverhold: 'On Hold (Registry)',
    ok: 'Active',
    active: 'Active'
  };

  var DNSSEC_LABELS = {
    signeddelegation: 'Enabled (Signed Delegation)',
    signed: 'Enabled',
    unsigned: 'Not enabled'
  };

  function whoisStatusLabel(raw) {
    var code = String(raw).trim().split(/\s+/)[0];
    var label = WHOIS_STATUS_LABELS[code.toLowerCase()];
    return label
      ? '<span class="inv-kv-tag" title="' + escapeHtml(code) + '">' + escapeHtml(label) + '</span>'
      : escapeHtml(structHumanizeKey(code));
  }

  function dnssecLabel(raw) {
    var k = String(raw).trim().toLowerCase();
    return DNSSEC_LABELS[k]
      ? '<span title="' + escapeHtml(String(raw)) + '">' + escapeHtml(DNSSEC_LABELS[k]) + '</span>'
      : escapeHtml(structHumanizeKey(String(raw)));
  }

  // Recursive fallback so unknown modules/shapes still show every field.
  function structGeneric(data) {
    if (Array.isArray(data)) {
      if (!data.length) return '<span class="inv-kv-empty">None</span>';
      return '<ul class="inv-struct-list">' + data.map(function(item) {
        return '<li>' + ((structIsObject(item) || Array.isArray(item)) ? structGeneric(item) : structText(item)) + '</li>';
      }).join('') + '</ul>';
    }
    if (structIsObject(data)) {
      var keys = Object.keys(data);
      if (!keys.length) return '<span class="inv-kv-empty">—</span>';
      return structKV(keys.map(function(k) {
        var v = data[k];
        var cell = (structIsObject(v) || Array.isArray(v)) ? structGeneric(v) : structText(v);
        return [structHumanizeKey(k), cell];
      }));
    }
    return structText(data);
  }

  function structSsl(d) {
    if (d.valid === false && d.error) {
      return structKV([
        ['Status', structBadge('fail', 'Invalid')],
        ['Details', structText(d.error)]
      ]);
    }
    var expires = structDate(d.valid_to);
    if (d.days_remaining != null) {
      expires += ' <span class="inv-kv-note">(' + escapeHtml(String(d.days_remaining)) + ' days remaining)</span>';
    }
    return structKV([
      ['Status', d.valid ? structBadge('ok', 'Valid') : structBadge('fail', 'Invalid')],
      ['Certificate authority', structText(d.issuer)],
      ['Issued to', structText(d.subject)],
      ['Protocol', structText(d.protocol)],
      ['Signature algorithm', structText(d.signature_algorithm)],
      ['Valid from', structDate(d.valid_from)],
      ['Expiry', expires],
      ['Serial number', d.serial ? structCode(d.serial) : structText(d.serial)]
    ]);
  }

  function structHeaders(d) {
    var out = '';
    if (d.grade != null) {
      out += structGroup('Summary', structKV([
        ['Grade', structText(d.grade)],
        ['Headers present', structText((d.score != null ? d.score : '—') + ' of ' + (d.total != null ? d.total : '—'))]
      ]));
    }
    if (Array.isArray(d.headers) && d.headers.length) {
      var labelMap = { pass: 'Present', weak: 'Weak', fail: 'Missing' };
      var rows = d.headers.map(function(h) {
        var st = h.status || 'fail';
        return [
          escapeHtml(h.name || ''),
          h.value ? structCode(h.value) : '<span class="inv-kv-empty">Not set</span>',
          structBadge(st, labelMap[st] || structHumanizeKey(st))
        ];
      });
      out += structGroup('Response headers', structTable(['Header', 'Value', 'Status'], rows));
    }
    return out || structGeneric(d);
  }

  function structDns(d) {
    var records = (d && d.records) || {};
    var types = Object.keys(records);
    var rows = [];
    types.forEach(function(t) {
      (records[t] || []).forEach(function(val) {
        rows.push([escapeHtml(t), structCode(val), structBadge('ok', 'Present')]);
      });
    });
    if (!rows.length) return structNote('No DNS records were returned.');
    return structTable(['Record', 'Value', 'Status'], rows);
  }

  function structMx(d) {
    var mx = d.mx || {}, spf = d.spf || {}, dkim = d.dkim || {}, dmarc = d.dmarc || {};
    var mxVal = (mx.records && mx.records.length)
      ? mx.records.map(function(r) { return escapeHtml((r.pri != null ? r.pri + ' ' : '') + (r.target || '')); }).join('<br>')
      : '<span class="inv-kv-empty">None</span>';
    var dkimVal = dkim.record
      ? structCode(dkim.record) + (dkim.selector ? ' <span class="inv-kv-note">(selector: ' + escapeHtml(dkim.selector) + ')</span>' : '')
      : '<span class="inv-kv-empty">Not found</span>';
    var dmarcVal = dmarc.record
      ? structCode(dmarc.record) + (dmarc.policy ? ' <span class="inv-kv-note">(policy: ' + escapeHtml(dmarc.policy) + ')</span>' : '')
      : '<span class="inv-kv-empty">Not set</span>';
    return structTable(['Mechanism', 'Value', 'Status'], [
      ['MX (mail servers)', mxVal, mx.pass ? structBadge('ok', 'Configured') : structBadge('fail', 'Missing')],
      ['SPF', spf.record ? structCode(spf.record) : '<span class="inv-kv-empty">Not set</span>', spf.pass ? structBadge('ok', 'Configured') : structBadge('fail', 'Missing')],
      ['DKIM', dkimVal, dkim.found ? structBadge('ok', 'Configured') : structBadge('fail', 'Missing')],
      ['DMARC', dmarcVal, dmarc.found ? structBadge('ok', 'Configured') : structBadge('fail', 'Missing')]
    ]);
  }

  function structSpeed(d) {
    return structKV([
      ['URL', structText(d.url)],
      ['Rating', structText(d.rating)],
      ['Total load time', structText(d.total)],
      ['Time to first byte', structText(d.ttfb)],
      ['DNS lookup', structText(d.dns)],
      ['Page size', structText(d.size)],
      ['HTTP status', structText(d.status)]
    ]);
  }

  function structRobots(d) {
    var out = structKV([['robots.txt', d.found ? structBadge('ok', 'Found') : structBadge('warn', 'Not found')]]);
    if (d.sitemaps && d.sitemaps.length) {
      out += structGroup('Sitemaps', '<ul class="inv-struct-list">' + d.sitemaps.map(function(s) {
        return '<li>' + structCode(s) + '</li>';
      }).join('') + '</ul>');
    }
    if (d.rules && d.rules.length) {
      var rows = [];
      d.rules.forEach(function(g) {
        (g.rules || []).forEach(function(r) {
          rows.push([escapeHtml(g.agent || '*'), escapeHtml(r.type || ''), structCode(r.path || '')]);
        });
      });
      if (rows.length) out += structGroup('Crawl rules', structTable(['User-agent', 'Directive', 'Path'], rows));
    }
    if (d.issues && d.issues.length) {
      var levelMap = { good: 'good', warning: 'warn', problem: 'problem' };
      var irows = d.issues.map(function(i) {
        return [structBadge(levelMap[i.level] || 'warn', structHumanizeKey(i.level || 'note')), escapeHtml(i.message || '')];
      });
      out += structGroup('Notes', structTable(['Level', 'Detail'], irows));
    }
    return out;
  }

  function structSubdomains(d) {
    var subs = d.subdomains || [];
    if (!subs.length) {
      var out = structKV([['Subdomains found', structText(0)]]);
      if (d.wildcard) out += structGroup(null, structNote('A wildcard answers for unknown names, so the usual names do not have their own address.'));
      return out;
    }
    var rows = subs.map(function(s) { return [escapeHtml(s.subdomain || ''), structCode(s.ip || '')]; });
    return structGroup((d.total != null ? d.total + ' subdomains discovered' : null), structTable(['Subdomain', 'IP address'], rows));
  }

  function structPorts(d) {
    var answered = {};
    (d.open_ports || []).forEach(function(p) { answered[p.port] = true; });
    var rows = [
      ['80', 'HTTP', answered[80] ? structBadge('ok', 'Answered') : structBadge('warn', 'No answer')],
      ['443', 'HTTPS', answered[443] ? structBadge('ok', 'Answered') : structBadge('warn', 'No answer')]
    ];
    return structGroup('Web ports', structTable(['Port', 'Service', 'Result'], rows));
  }

  // Dedicated structured view for WHOIS — a labeled registration appendix,
  // never the generic recursive renderer. Values may be strings or arrays
  // (e.g. Name Server, Domain Status); arrays render one line each.
  var WHOIS_FIELD_ORDER = [
    'Domain Name', 'Registrar', 'Registrar URL', 'Registrar Abuse Contact Email',
    'Registrar Abuse Contact Phone', 'Creation Date', 'Updated Date',
    'Registry Expiry Date', 'Registrant Organization', 'Registrant Country',
    'Name Server', 'Domain Status', 'DNSSEC'
  ];

  function structWhois(d) {
    var w = (d && d.whois) || d || {};
    if (!structIsObject(w) || !Object.keys(w).length) {
      return structNote('No registration data was returned for this domain.');
    }
    var seen = {};
    var ordered = [];
    WHOIS_FIELD_ORDER.forEach(function(k) {
      if (Object.prototype.hasOwnProperty.call(w, k)) { ordered.push(k); seen[k] = true; }
    });
    Object.keys(w).forEach(function(k) { if (!seen[k]) ordered.push(k); });

    var rows = ordered.map(function(k) {
      var v = w[k];
      var kl = k.toLowerCase();
      // Per-field humanizer: dates, registrar URL, status codes, DNSSEC, and
      // monospace for machine identifiers (name servers, WHOIS server, IDs).
      var render;
      if (kl === 'domain status') {
        render = function(x) { return whoisStatusLabel(x); };
      } else if (kl === 'dnssec') {
        render = function(x) { return dnssecLabel(x); };
      } else if (/date/.test(kl)) {
        render = function(x) { return structDate(x); };
      } else if (/url/.test(kl)) {
        render = function(x) { return structUrl(x); };
      } else if (/name server|whois server|domain id|nameserver/.test(kl)) {
        render = function(x) { return (x === null || x === undefined || x === '') ? structText(x) : structCode(x); };
      } else {
        render = function(x) { return structText(x); };
      }
      var cell;
      if (Array.isArray(v)) {
        cell = v.length
          ? v.map(function(x) { return render(x); }).join('<br>')
          : '<span class="inv-kv-empty">—</span>';
      } else {
        cell = render(v);
      }
      return [structHumanizeKey(k), cell];
    });
    return structKV(rows);
  }

  function structReverseIp(d) {
    return structKV([
      ['IP address', structText(d.ip)],
      ['Hostname', structText(d.hostname)],
      ['Reverse DNS', structText(d.reverse_dns)],
      ['Organization', structText(d.org)],
      ['ASN', structText(d.as)],
      ['Hosting type', structText(d.hosting)]
    ]);
  }

  function structGeo(d) {
    var coords = (d.lat != null && d.lon != null) ? escapeHtml(d.lat + ', ' + d.lon) : '<span class="inv-kv-empty">—</span>';
    return structKV([
      ['IP address', structText(d.ip)],
      ['Country', structText(d.country)],
      ['Region', structText(d.region)],
      ['City', structText(d.city)],
      ['ISP', structText(d.isp)],
      ['ASN', structText(d.asn)],
      ['Timezone', structText(d.timezone)],
      ['Coordinates', coords]
    ]);
  }

  function structPing(d) {
    var p = d.ping || d;
    var rows = [
      ['Host', structText(p.host)],
      ['Reachable', p.reachable ? structBadge('ok', 'Yes') : structBadge('fail', 'No')],
      ['Packet loss', p.loss != null ? escapeHtml(p.loss + '%') : structText(null)],
      ['Average', p.avg != null ? escapeHtml(p.avg + ' ms') : structText(null)],
      ['Min / Max', (p.min != null && p.max != null) ? escapeHtml(p.min + ' ms / ' + p.max + ' ms') : structText(null)],
      ['Jitter', p.jitter != null ? escapeHtml(p.jitter + ' ms') : structText(null)],
      ['Samples received', (p.received != null && p.total != null) ? escapeHtml(p.received + ' of ' + p.total) : structText(null)]
    ];
    if (p.error) rows.push(['Detail', structText(p.error)]);
    return structKV(rows);
  }

  function structTraceroute(d) {
    var hops = d.hops || [];
    var out = structKV([
      ['Total hops', structText(d.total_hops)],
      ['Average latency', d.avg_latency != null ? escapeHtml(d.avg_latency + ' ms') : structText(null)],
      ['Packet loss', d.packet_loss != null ? escapeHtml(d.packet_loss + '%') : structText(null)]
    ]);
    if (hops.length) {
      var rows = hops.map(function(h) {
        var loc = [h.city, h.country].filter(Boolean).join(', ');
        var addr = structCode(h.ip || '*') + (h.dns ? '<br><span class="inv-kv-note">' + escapeHtml(h.dns) + '</span>' : '');
        return [
          escapeHtml(String(h.hop)),
          addr,
          (h.avg != null && h.avg !== 0) ? escapeHtml(h.avg + ' ms') : '<span class="inv-kv-empty">*</span>',
          loc ? escapeHtml(loc) : '<span class="inv-kv-empty">—</span>'
        ];
      });
      out += structGroup('Route', structTable(['Hop', 'Address', 'Avg', 'Location'], rows));
    }
    return out;
  }

  function structDnsPropagation(d) {
    var out = '';
    if (d.propagation) {
      out += structKV([
        ['Propagation', structBadge(d.propagation.status || 'warn', structHumanizeKey(d.propagation.status || 'unknown'))],
        ['Detail', structText(d.propagation.message)]
      ]);
    }
    var results = d.results || [];
    if (results.length) {
      var rows = results.map(function(r) {
        var recs = (r.records && r.records.length)
          ? r.records.map(function(x) { return structCode(x); }).join('<br>')
          : (r.error ? structBadge('fail', 'Error') : '<span class="inv-kv-empty">None</span>');
        var resolver = escapeHtml(r.server || '') + (r.host ? ' <span class="inv-kv-note">' + escapeHtml(r.host) + '</span>' : '');
        return [resolver, escapeHtml(r.location || ''), recs];
      });
      out += structGroup('Resolvers', structTable(['Resolver', 'Location', 'Records'], rows));
    }
    return out || structGeneric(d);
  }

  var STRUCT_RENDERERS = {
    ssl: structSsl,
    security_headers: structHeaders,
    dns: structDns,
    mx: structMx,
    speed: structSpeed,
    robots: structRobots,
    subdomains: structSubdomains,
    ports: structPorts,
    whois: structWhois,
    reverse_ip: structReverseIp,
    geo: structGeo,
    ping: structPing,
    traceroute: structTraceroute,
    dns_propagation: structDnsPropagation
  };

  function renderStructuredModule(id, envelope) {
    if (!envelope) return structNote('No data available.');
    if (envelope.status === 'error') {
      return structNote(envelope.error || 'This check could not be completed.', true);
    }
    if (envelope.status === 'skipped') {
      return structNote('This check was not applicable for this investigation.');
    }
    var data = envelope.data != null ? envelope.data : {};
    if (structIsObject(data) && !Object.keys(data).length) {
      return structNote('No additional detail was returned by this check.');
    }
    var fn = STRUCT_RENDERERS[id];
    var html = '';
    try {
      html = fn ? fn(data) : structGeneric(data);
    } catch (e) {
      html = structGeneric(data);
    }
    return html || structGeneric(data);
  }

  function renderModuleDetailAccordions(report, options) {
    options = options || {};
    var showIssueLinks = !!options.showIssueLinks;
    var order = moduleOrder(report);
    var domain = (report.input && report.input.domain) || '';

    return order.map(function(id) {
      var env = moduleEnvelope(report, id);
      var status = (env && env.status) || 'error';
      var st = MODULE_STATUS[status] || MODULE_STATUS.error;
      var dur = env && env.duration_ms != null ? env.duration_ms + ' ms' : '—';
      var href = (env && env.tool_href) || (MODULE_TOOL[id] && MODULE_TOOL[id].href) || '';
      var toolName = MODULE_TOOL_NAMES[id] || (MODULE_TOOL[id] && MODULE_TOOL[id].label.replace(/^Open /, '').replace(/ Checker$/, '')) || 'tool';
      var link = href
        ? '<a class="inv-tech-module-link" href="' + escapeHtml(href) +
            (domain ? '?domain=' + encodeURIComponent(domain) : '') + '">' +
            'View full report in ' + escapeHtml(toolName) +
            ' <svg class="ico" aria-hidden="true"><use href="#i-arrow-right"/></svg></a>'
        : '';
      var relatedLinks = showIssueLinks ? renderModuleRelatedLinks(report, id) : '';

      // Raw JSON becomes the deepest disclosure level, and only for checks
      // that actually returned data (error/skipped are fully described by the
      // structured note above, and carry no data payload to show).
      var rawJson = '';
      if (status === 'ok') {
        rawJson = '<details class="inv-tech-rawjson">' +
          '<summary>View raw JSON</summary>' +
          '<div class="inv-tech-raw"><pre>' + escapeHtml(formatModuleRaw(env)) + '</pre></div>' +
        '</details>';
      }

      return '<details class="inv-tech-module" data-module="' + escapeHtml(id) + '" aria-label="' + escapeHtml((MODULE_LABELS[id] || id) + ', ' + st.label) + '">' +
        '<summary>' +
          '<span class="inv-tech-mod-name">' + escapeHtml(MODULE_LABELS[id] || id) + '</span>' +
          '<span class="inv-tech-mod-status ' + st.cls + '">' + st.label + '</span>' +
          '<span class="inv-tech-mod-dur">' + dur + '</span>' +
        '</summary>' +
        '<div class="inv-tech-module-body">' +
          relatedLinks +
          '<div class="inv-struct">' + renderStructuredModule(id, env) + '</div>' +
          rawJson +
          '<div class="inv-tech-module-expansions" data-module="' + escapeHtml(id) + '"></div>' +
          link +
        '</div>' +
      '</details>';
    }).join('');
  }

  function renderOrphanFindingsHtml(report) {
    var orphans = orphanFindings(report);
    if (!orphans.length) return '';
    var items = orphans.map(function(f) {
      return '<li>' + escapeHtml(f.message || f.id) + '</li>';
    }).join('');
    return '<div class="inv-evidence-orphans">' +
      '<p class="inv-evidence-orphans-title">Additional signals recorded</p>' +
      '<ul>' + items + '</ul>' +
      '<p class="inv-evidence-orphans-note">These were noted during the check but are not expanded into full recommendations above.</p>' +
    '</div>';
  }

  function renderTechnicalEvidence(report) {
    var order = moduleOrder(report);
    var count = order.length;

    return '<details class="inv-tech inv-evidence" aria-label="Technical evidence, ' + count + ' checks">' +
      '<summary>' +
        '<span class="inv-tech-title">Technical evidence</span>' +
        '<span class="inv-tech-badge">' + count + ' check' + (count === 1 ? '' : 's') + '</span>' +
        '<svg class="ico inv-tech-chevron" aria-hidden="true"><use href="#i-chevron-down"/></svg>' +
      '</summary>' +
      '<div class="inv-tech-body">' +
        '<p class="inv-tech-intro">Supporting detail from each check that informed this assessment. You don\'t need to read this section unless you want to verify a specific conclusion or share data with your developer or host.</p>' +
        renderOrphanFindingsHtml(report) +
        renderModuleChipsInner(report, { nested: true }) +
        '<details class="inv-tech-deep">' +
          '<summary><span class="inv-tech-deep-title">Detailed check data</span></summary>' +
          '<p class="inv-tech-deep-intro">A structured breakdown of each check. Expand any check for its readable detail, then "View raw JSON" within it for the complete underlying data.</p>' +
          '<div class="inv-tech-modules">' + renderModuleDetailAccordions(report, { showIssueLinks: true }) + '</div>' +
        '</details>' +
      '</div>' +
    '</details>';
  }

  function renderTechnicalDetails(report) {
    var order = moduleOrder(report);
    var count = order.length;

    return '<details class="inv-tech" aria-label="Technical Details, ' + count + ' checks">' +
      '<summary>' +
        '<span class="inv-tech-title">Technical Details</span>' +
        '<span class="inv-tech-badge">' + count + ' check' + (count === 1 ? '' : 's') + '</span>' +
        '<svg class="ico inv-tech-chevron" aria-hidden="true"><use href="#i-chevron-down"/></svg>' +
      '</summary>' +
      '<div class="inv-tech-body">' +
        '<p class="inv-tech-intro">Detailed evidence from each check — the raw data used to build your report. Useful for developers and IT staff who want to verify the findings above.</p>' +
        '<div class="inv-tech-modules">' + renderModuleDetailAccordions(report) + '</div>' +
      '</div>' +
    '</details>';
  }

  function countUpStats() {
    var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (reduce) return;
    document.querySelectorAll('.inv-stat dd').forEach(function(dd) {
      var raw = (dd.textContent || '').trim();
      var m = raw.match(/^(\d+)/);
      if (!m) return;
      var target = parseInt(m[1], 10);
      var suffix = raw.slice(m[1].length);
      var start = performance.now();
      function step(now) {
        var t = Math.min(1, (now - start) / 520);
        var eased = 1 - Math.pow(1 - t, 3);
        dd.textContent = Math.round(target * eased) + suffix;
        if (t < 1) requestAnimationFrame(step);
      }
      dd.textContent = '0' + suffix;
      requestAnimationFrame(step);
    });
  }

  window.invRenderReport = function(report) {
    window.__invReport = report;
    __fixSnippets = [];
    var trust = document.getElementById('inv-trust');
    var inventory = document.getElementById('inv-inventory');
    var overview = document.getElementById('inv-overview');
    var domains = document.getElementById('inv-domains');
    var priority = document.getElementById('inv-priority');
    var other = document.getElementById('inv-other');
    var checklist = document.getElementById('inv-checklist');
    var findings = document.getElementById('inv-findings');
    var recommendations = document.getElementById('inv-recommendations');
    var modules = document.getElementById('inv-modules');
    var closing = document.getElementById('inv-closing');
    var details = document.getElementById('inv-details');
    if (trust) trust.innerHTML = renderOverallAssessment(report);
    if (inventory) inventory.innerHTML = renderInventory(report);
    if (overview) overview.innerHTML = renderInvestigationOverview(report);
    if (domains) domains.innerHTML = renderSecurityDomains(report);
    if (usesIntelligenceReport(report)) {
      if (priority) priority.innerHTML = renderPriorityIssues(report);
      if (other) other.innerHTML = renderOtherFindings(report);
      if (checklist) checklist.innerHTML = renderActionChecklist(report);
      if (findings) findings.innerHTML = '';
    } else {
      if (priority) priority.innerHTML = '';
      if (other) other.innerHTML = '';
      if (checklist) checklist.innerHTML = '';
      if (findings) findings.innerHTML = renderFindings(report);
    }
    // Recommendations are embedded inside each issue/finding card.
    if (recommendations) recommendations.innerHTML = '';
    if (usesIntelligenceReport(report)) {
      if (modules) modules.innerHTML = '';
      if (closing) closing.innerHTML = renderFinalThoughts(report);
      if (details) details.innerHTML = renderTechnicalEvidence(report);
    } else {
      if (modules) modules.innerHTML = renderModuleStatus(report);
      if (closing) closing.innerHTML = '';
      if (details) details.innerHTML = renderTechnicalDetails(report);
    }
    countUpStats();
  };

  function initDeepLink() {
    var params = new URLSearchParams(window.location.search);
    var urlProfile = params.get('profile');
    if (urlProfile === 'full' || urlProfile === 'standard') {
      setInvProfile(urlProfile);
    }
    var domain = params.get('domain') || params.get('url') || '';
    if (!domain) return;
    var el = document.getElementById('inv-input-field');
    if (el) el.value = domain;
    runHealthCheck();
  }

  function initProfile() {
    try {
      var saved = sessionStorage.getItem(PROFILE_KEY);
      if (saved === 'full' || saved === 'standard') setInvProfile(saved);
    } catch (e) {}
  }

  document.addEventListener('DOMContentLoaded', function() {
    initProfile();
    initDeepLink();
    var input = document.getElementById('inv-input-field');
    if (input) {
      input.addEventListener('keydown', function(e) {
        if (e.key === 'Enter') runHealthCheck();
      });
    }
    document.querySelectorAll('.inv-profile-btn').forEach(function(btn, i, all) {
      btn.addEventListener('keydown', function(e) {
        if (e.key !== 'ArrowLeft' && e.key !== 'ArrowRight') return;
        e.preventDefault();
        var next = e.key === 'ArrowRight' ? all[i + 1] || all[0] : all[i - 1] || all[all.length - 1];
        setInvProfile(next.dataset.profile);
        next.focus();
      });
    });
  });
})();
</script>

<?php include '../_includes/footer.php'; ?>
