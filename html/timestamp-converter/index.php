<?php
$noindex = true;
$is_tool_page = true;
$active_tool = 'timestamp-converter';
$current_slug = 'tools';
$page_title = 'Free Unix Timestamp Converter — sky-health-check';
$page_desc = 'Convert Unix timestamps to human-readable dates and vice versa. Live clock, multiple timezones, ISO 8601, RFC 2822. Free, runs entirely in your browser.';
$page_url = 'https://www.example.com/timestamp-converter/';
$canonical = 'https://www.example.com/timestamp-converter/';
$jsonld = '{"@context":"https://schema.org","@type":"WebApplication","name":"Free Unix Timestamp Converter","url":"https://www.example.com/timestamp-converter/","description":"Convert Unix timestamps to human-readable dates and vice versa. Live clock, multiple timezones, ISO 8601, RFC 2822. Free, runs entirely in your browser.","applicationCategory":"UtilitiesApplication","operatingSystem":"Any","offers":{"@type":"Offer","price":"0","priceCurrency":"USD"},"provider":{"@type":"Organization","name":"sky-health-check","url":"https://www.example.com"}}';
?>
<?php
$faq_data = [
  ['q' => "What is a Unix timestamp?", 'a' => "A Unix timestamp is the number of seconds elapsed since January 1, 1970 (UTC). It is a common way to represent dates and times in programming."],
  ['q' => "Can it handle milliseconds?", 'a' => "Yes. The converter detects timestamps in seconds or milliseconds (13 digits) and converts them to human-readable dates and times."],
  ['q' => "What timezone does it use?", 'a' => "Timestamps are converted to your browser local timezone by default. Unix timestamps themselves are always in UTC."],
];
?>
<?php include '../_includes/head.php'; ?>
<?php include '../_includes/faq-schema.php'; ?>


<div class="breadcrumb"><a href="/">Home</a><span>›</span> <a href="/tools/">Tools</a><span>›</span> Timestamp Converter</div>

<div class="tool-content-wrapper"><div class="tool-content">
  <a href="/" class="tool-back"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg> All Tools</a>
  <div class="tool-header"><h2><span class="th-icon tc3"><svg class="ico" aria-hidden="true" focusable="false"><use href="#i-status"/></svg></span> Timestamp Converter</h2><p class="subtitle">Convert Unix timestamps to human-readable dates and back. Live clock, multiple formats, any timezone.</p></div>
<div class="tool-desc">
<p>A <strong>Unix timestamp</strong> (also called Epoch time or POSIX time) is the number of seconds that have elapsed since January 1, 1970 at 00:00:00 UTC (the Unix epoch). It's a simple integer that represents any moment in time, regardless of timezones or date formats.</p>
<p>Unix timestamps are used extensively in <strong>computer systems, databases, APIs, log files, and debugging</strong>. When you see a value like <code>1751246400</code> in a database row or an API response, it's a Unix timestamp. This tool lets you instantly decode it or convert a human date into a timestamp — all client-side, nothing leaves your browser.</p>
</div>

<!-- Live Clock -->
<div class="ts-live-clock" id="live-clock-section">
  <div class="ts-live-label">Current Unix Timestamp</div>
  <div class="ts-live-value" id="live-timestamp">—</div>
  <div class="ts-live-date" id="live-date">—</div>
</div>

<!-- Mode 1: Timestamp → Human -->
<div class="ts-section">
  <h3 class="ts-section-title">Timestamp → Human Date</h3>
  <div class="ts-input-row">
    <input type="number" id="ts-input" class="ts-input" placeholder="e.g. 1751246400" aria-label="Unix timestamp to convert">
    <button class="ts-btn" onclick="convertTimestampToHuman()">Convert</button>
  </div>
  <div class="ts-tz-row">
    <label for="ts-tz-select">Timezone:</label>
    <select id="ts-tz-select" class="ts-select" onchange="convertTimestampToHuman()"></select>
  </div>
  <div class="ts-result-cards" id="ts-human-results" style="display:none">
    <div class="ts-card">
      <div class="ts-card-label">Full Date &amp; Time</div>
      <div class="ts-card-value-wrap">
        <code class="ts-card-value" id="ts-out-full">—</code>
        <button class="ts-copy" onclick="copyValue('ts-out-full',this)" title="Copy"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg><span class="copy-label">Copy</span></button>
      </div>
    </div>
    <div class="ts-card">
      <div class="ts-card-label">ISO 8601</div>
      <div class="ts-card-value-wrap">
        <code class="ts-card-value" id="ts-out-iso">—</code>
        <button class="ts-copy" onclick="copyValue('ts-out-iso',this)" title="Copy"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg><span class="copy-label">Copy</span></button>
      </div>
    </div>
    <div class="ts-card">
      <div class="ts-card-label">Relative</div>
      <div class="ts-card-value-wrap">
        <code class="ts-card-value" id="ts-out-relative">—</code>
        <button class="ts-copy" onclick="copyValue('ts-out-relative',this)" title="Copy"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg><span class="copy-label">Copy</span></button>
      </div>
    </div>
  </div>
</div>

<!-- Mode 2: Human → Timestamp -->
<div class="ts-section">
  <h3 class="ts-section-title">Human Date → Timestamp</h3>
  <div class="ts-input-row">
    <input type="datetime-local" id="dt-input" class="ts-input ts-input-dt" aria-label="Date and time">
    <button class="ts-btn" onclick="convertHumanToTimestamp()">Convert</button>
  </div>
  <div class="ts-now-row">
    <button class="ts-btn-link" onclick="setNow()">Set to now</button>
  </div>
  <div class="ts-result-cards" id="ts-ts-results" style="display:none">
    <div class="ts-card">
      <div class="ts-card-label">Unix Timestamp</div>
      <div class="ts-card-value-wrap">
        <code class="ts-card-value" id="ts-out-unix">—</code>
        <button class="ts-copy" onclick="copyValue('ts-out-unix',this)" title="Copy"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg><span class="copy-label">Copy</span></button>
      </div>
    </div>
    <div class="ts-card">
      <div class="ts-card-label">ISO 8601</div>
      <div class="ts-card-value-wrap">
        <code class="ts-card-value" id="ts-out-iso2">—</code>
        <button class="ts-copy" onclick="copyValue('ts-out-iso2',this)" title="Copy"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg><span class="copy-label">Copy</span></button>
      </div>
    </div>
    <div class="ts-card">
      <div class="ts-card-label">RFC 2822 (UTC)</div>
      <div class="ts-card-value-wrap">
        <code class="ts-card-value" id="ts-out-rfc">—</code>
        <button class="ts-copy" onclick="copyValue('ts-out-rfc',this)" title="Copy"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg><span class="copy-label">Copy</span></button>
      </div>
    </div>
  </div>
</div>

<!-- Current formats reference -->
<div class="ts-section">
  <h3 class="ts-section-title">Current Time in All Formats</h3>
  <div class="ts-result-cards" id="ts-current-formats">
    <div class="ts-card">
      <div class="ts-card-label">Unix Timestamp</div>
      <div class="ts-card-value-wrap">
        <code class="ts-card-value" id="ts-cf-unix">—</code>
        <button class="ts-copy" onclick="copyValue('ts-cf-unix',this)" title="Copy"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg><span class="copy-label">Copy</span></button>
      </div>
    </div>
    <div class="ts-card">
      <div class="ts-card-label">ISO 8601</div>
      <div class="ts-card-value-wrap">
        <code class="ts-card-value" id="ts-cf-iso">—</code>
        <button class="ts-copy" onclick="copyValue('ts-cf-iso',this)" title="Copy"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg><span class="copy-label">Copy</span></button>
      </div>
    </div>
    <div class="ts-card">
      <div class="ts-card-label">RFC 2822 (UTC)</div>
      <div class="ts-card-value-wrap">
        <code class="ts-card-value" id="ts-cf-rfc">—</code>
        <button class="ts-copy" onclick="copyValue('ts-cf-rfc',this)" title="Copy"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg><span class="copy-label">Copy</span></button>
      </div>
    </div>
    <div class="ts-card">
      <div class="ts-card-label">Relative</div>
      <div class="ts-card-value-wrap">
        <code class="ts-card-value" id="ts-cf-rel">—</code>
      </div>
    </div>
  </div>
</div>


<style>
/* Live clock */
.ts-live-clock{text-align:center;background:var(--surface);border:1px solid var(--border);border-radius:10px;padding:1.25rem 1rem;margin-bottom:1.5rem}
.ts-live-label{font-size:.85rem;color:var(--text2);margin-bottom:.35rem}
.ts-live-value{font-family:'JetBrains Mono',monospace;font-size:2rem;font-weight:700;color:var(--cyan);letter-spacing:.04em;line-height:1.3;cursor:pointer;transition:color .2s}
.ts-live-value:hover{color:var(--text)}
.ts-live-date{font-size:.82rem;color:var(--text2);margin-top:.3rem;font-family:'JetBrains Mono',monospace}

/* Sections */
.ts-section{margin-bottom:1.75rem}
.ts-section-title{font-size:1rem;font-weight:600;color:var(--text);margin-bottom:.75rem;padding-bottom:.4rem;border-bottom:1px solid var(--border)}
.ts-input-row{display:flex;gap:.5rem;align-items:center;margin-bottom:.6rem}
.ts-input{flex:1;background:var(--surface2);border:1px solid var(--border);border-radius:8px;padding:.6rem .85rem;font-family:'JetBrains Mono',monospace;font-size:.92rem;color:var(--text);box-sizing:border-box;transition:border-color .2s;min-width:0}
.ts-input:focus{outline:none;border-color:var(--cyan)}
.ts-input::placeholder{color:var(--text2)}
.ts-input-dt{color-scheme:dark}
.ts-btn{background:var(--cyan);color:#fff;border:none;border-radius:8px;padding:.6rem 1.1rem;font-size:.88rem;font-weight:600;cursor:pointer;transition:opacity .2s;white-space:nowrap}
.ts-btn:hover{opacity:.85}
.ts-tz-row{display:flex;align-items:center;gap:.5rem;margin-bottom:.75rem;font-size:.85rem;color:var(--text2)}
.ts-tz-row label{flex-shrink:0}
.ts-select{background:var(--surface2);border:1px solid var(--border);border-radius:6px;padding:.4rem .6rem;font-size:.85rem;color:var(--text);cursor:pointer}
.ts-select:focus{outline:none;border-color:var(--cyan)}
.ts-now-row{text-align:left;margin-bottom:.75rem}
.ts-btn-link{background:none;border:none;color:var(--cyan);font-size:.82rem;cursor:pointer;padding:0;text-decoration:underline;text-underline-offset:2px}
.ts-btn-link:hover{opacity:.8}

/* Result cards */
.ts-result-cards{display:flex;flex-direction:column;gap:.65rem}
.ts-card{background:var(--surface);border:1px solid var(--border);border-radius:8px;padding:.75rem 1rem;transition:border-color .2s}
.ts-card:hover{border-color:var(--cyan)}
.ts-card-label{font-size:.78rem;color:var(--text2);margin-bottom:.4rem}
.ts-card-value-wrap{display:flex;align-items:center;gap:.75rem}
.ts-card-value{flex:1;font-family:'JetBrains Mono',monospace;font-size:.85rem;color:var(--cyan);word-break:break-all;line-height:1.5;background:none;border:none;padding:0}
.ts-copy{display:flex;align-items:center;gap:4px;background:none;border:1px solid var(--border);color:var(--text2);padding:5px 10px;border-radius:6px;cursor:pointer;font-size:.78rem;transition:.2s;white-space:nowrap;flex-shrink:0}
.ts-copy:hover{color:var(--cyan2);border-color:var(--cyan)}
.ts-copy .copy-label{pointer-events:none}
</style>

<script>
const TIMEZONES = [
  'UTC',
  'America/New_York',
  'America/Chicago',
  'America/Denver',
  'America/Los_Angeles',
  'America/Sao_Paulo',
  'Europe/London',
  'Europe/Paris',
  'Europe/Berlin',
  'Europe/Moscow',
  'Asia/Dubai',
  'Asia/Kolkata',
  'Asia/Shanghai',
  'Asia/Tokyo',
  'Asia/Seoul',
  'Australia/Sydney',
  'Pacific/Auckland',
  'Pacific/Honolulu'
];

// Populate timezone dropdown
(function(){
  const sel = document.getElementById('ts-tz-select');
  // Try to detect user timezone
  const userTz = Intl.DateTimeFormat().resolvedOptions().timeZone;
  TIMEZONES.forEach(tz => {
    const opt = document.createElement('option');
    opt.value = tz;
    opt.textContent = tz.replace(/_/g, ' ');
    if (tz === userTz) opt.selected = true;
    sel.appendChild(opt);
  });
})();

// Relative time formatter
function relativeTime(date) {
  const now = Date.now();
  const diff = now - date.getTime();
  const absDiff = Math.abs(diff);
  const isFuture = diff < 0;

  const seconds = Math.floor(absDiff / 1000);
  const minutes = Math.floor(seconds / 60);
  const hours = Math.floor(minutes / 60);
  const days = Math.floor(hours / 24);
  const weeks = Math.floor(days / 7);
  const months = Math.floor(days / 30);
  const years = Math.floor(days / 365);

  let str;
  if (seconds < 5) str = 'just now';
  else if (seconds < 60) str = seconds + ' seconds ' + (isFuture ? 'from now' : 'ago');
  else if (minutes < 60) str = minutes + (minutes === 1 ? ' minute' : ' minutes') + ' ' + (isFuture ? 'from now' : 'ago');
  else if (hours < 24) str = hours + (hours === 1 ? ' hour' : ' hours') + ' ' + (isFuture ? 'from now' : 'ago');
  else if (days < 7) str = days + (days === 1 ? ' day' : ' days') + ' ' + (isFuture ? 'from now' : 'ago');
  else if (weeks < 5) str = weeks + (weeks === 1 ? ' week' : ' weeks') + ' ' + (isFuture ? 'from now' : 'ago');
  else if (months < 12) str = months + (months === 1 ? ' month' : ' months') + ' ' + (isFuture ? 'from now' : 'ago');
  else str = years + (years === 1 ? ' year' : ' years') + ' ' + (isFuture ? 'from now' : 'ago');

  return isFuture ? str : str;
}

// RFC 2822 formatter
function toRFC2822(date) {
  const days = ['Sun','Mon','Tue','Wed','Thu','Fri','Sat'];
  const months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
  const pad = n => n < 10 ? '0' + n : '' + n;
  const d = date.getUTCDate();
  const dayName = days[date.getUTCDay()];
  const mon = months[date.getUTCMonth()];
  const y = date.getUTCFullYear();
  const h = pad(date.getUTCHours());
  const m = pad(date.getUTCMinutes());
  const s = pad(date.getUTCSeconds());
  return dayName + ', ' + (d < 10 ? ' ' + d : d) + ' ' + mon + ' ' + y + ' ' + h + ':' + m + ':' + s + ' +0000';
}

// Timestamp → Human
function convertTimestampToHuman() {
  const input = document.getElementById('ts-input').value.trim();
  if (!input) return;

  let ts = parseInt(input, 10);
  if (isNaN(ts)) return;

  // Handle milliseconds if value is too large
  if (ts > 1e12) ts = Math.floor(ts / 1000);

  const date = new Date(ts * 1000);
  const tz = document.getElementById('ts-tz-select').value;

  // Full date/time in selected timezone
  const full = date.toLocaleString('en-US', { timeZone: tz, year: 'numeric', month: 'long', day: 'numeric', hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: false }) + ' (' + tz.replace(/_/g, ' ') + ')';

  // ISO 8601
  const iso = date.toISOString();

  // Relative
  const rel = relativeTime(date);

  document.getElementById('ts-out-full').textContent = full;
  document.getElementById('ts-out-iso').textContent = iso;
  document.getElementById('ts-out-relative').textContent = rel;
  document.getElementById('ts-human-results').style.display = '';
}

// Live convert on input
document.getElementById('ts-input').addEventListener('input', convertTimestampToHuman);

// Human → Timestamp
function convertHumanToTimestamp() {
  const input = document.getElementById('dt-input').value;
  if (!input) return;

  const date = new Date(input);
  if (isNaN(date.getTime())) return;

  const unix = Math.floor(date.getTime() / 1000);
  const iso = date.toISOString();
  const rfc = toRFC2822(date);

  document.getElementById('ts-out-unix').textContent = unix;
  document.getElementById('ts-out-iso2').textContent = iso;
  document.getElementById('ts-out-rfc').textContent = rfc;
  document.getElementById('ts-ts-results').style.display = '';
}

// Set date input to now
function setNow() {
  const now = new Date();
  const offset = now.getTimezoneOffset();
  const local = new Date(now.getTime() - offset * 60000);
  document.getElementById('dt-input').value = local.toISOString().slice(0, 16);
  convertHumanToTimestamp();
}

// Live convert on datetime change
document.getElementById('dt-input').addEventListener('input', convertHumanToTimestamp);

// Copy value helper
function copyValue(id, btn) {
  const val = document.getElementById(id).textContent;
  if (!val || val === '—') return;
  navigator.clipboard.writeText(val).then(() => {
    const label = btn.querySelector('.copy-label');
    if (label) {
      label.textContent = 'Copied!';
      setTimeout(() => label.textContent = 'Copy', 1500);
    }
  });
}

// Copy live timestamp on click
document.getElementById('live-timestamp').addEventListener('click', function() {
  const val = this.textContent;
  if (val && val !== '—') {
    navigator.clipboard.writeText(val);
    const dateEl = document.getElementById('live-date');
    const orig = dateEl.textContent;
    dateEl.textContent = 'Copied to clipboard!';
    setTimeout(() => { dateEl.textContent = orig; }, 1500);
  }
});

// Live clock & current formats — update every second
function updateClock() {
  const now = new Date();
  const unix = Math.floor(now.getTime() / 1000);

  document.getElementById('live-timestamp').textContent = unix;
  document.getElementById('live-date').textContent = now.toLocaleString('en-US', { year: 'numeric', month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: false, timeZoneName: 'short' });

  // Current formats section
  document.getElementById('ts-cf-unix').textContent = unix;
  document.getElementById('ts-cf-iso').textContent = now.toISOString();
  document.getElementById('ts-cf-rfc').textContent = toRFC2822(now);
  document.getElementById('ts-cf-rel').textContent = 'right now';
}

updateClock();
setInterval(updateClock, 1000);
</script>

<?php $share_tool_name = 'Timestamp Converter'; ?>
<?php include "../_includes/share-button.php"; ?>
<?php include '../_includes/tool-faq.php'; ?>
<?php include '../_includes/tool-editorial.php'; ?>
</div>
<?php include "../_includes/tool-sidebar.php"; ?>
</div><!-- /tool-content-wrapper -->

<?php include "../_includes/footer.php"; ?>
