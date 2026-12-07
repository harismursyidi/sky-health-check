<?php
$noindex = true;
$is_tool_page = true;
$active_tool = 'url-encoder';
$current_slug = 'tools';
$page_title = 'Free URL Encoder / Decoder — sky-health-check';
$page_desc = 'Encode and decode URLs, Base64 strings, and HTML entities instantly in your browser. Free, no signup, no data sent to any server.';
$page_url = 'https://www.example.com/url-encoder/';
$canonical = 'https://www.example.com/url-encoder/';
$jsonld = '{"@context":"https://schema.org","@type":"WebApplication","name":"Free URL Encoder / Decoder","url":"https://www.example.com/url-encoder/","description":"Encode and decode URLs, Base64 strings, and HTML entities instantly in your browser. Free, no signup.","applicationCategory":"UtilitiesApplication","operatingSystem":"Any","offers":{"@type":"Offer","price":"0","priceCurrency":"USD"},"provider":{"@type":"Organization","name":"sky-health-check","url":"https://www.example.com"}}';
?>
<?php
$faq_data = [
  ['q' => "What is URL encoding?", 'a' => "URL encoding converts special characters into percent-encoded format (e.g., spaces become %20) so they can be safely transmitted in URLs."],
  ['q' => "When do I need to URL-encode?", 'a' => "URL encoding is needed when including special characters, spaces, or non-ASCII characters in query parameters, paths, or form data."],
  ['q' => "Is this the same as Base64 encoding?", 'a' => "No. URL encoding replaces specific characters with %HH sequences, while Base64 encodes entire data. They serve different purposes."],
];
?>
<?php include '../_includes/head.php'; ?>
<?php include '../_includes/faq-schema.php'; ?>


<div class="breadcrumb"><a href="/">Home</a><span>›</span> <a href="/tools/">Tools</a><span>›</span> URL Encoder / Decoder</div>

<div class="tool-content-wrapper"><div class="tool-content">
  <a href="/" class="tool-back"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg> All Tools</a>
  <div class="tool-header"><h2><span class="th-icon tc3"><svg class="ico" aria-hidden="true" focusable="false"><use href="#i-code"/></svg></span> URL Encoder / Decoder</h2><p class="subtitle">Encode and decode URLs, Base64, and HTML entities. Runs entirely in your browser.</p></div>
<div class="tool-desc">
<p><strong>URL encoding</strong> (also called <em>percent-encoding</em>) converts characters into a format safe for transmission over the internet. For example, spaces become <code>%20</code> and <code>&amp;</code> becomes <code>%26</code>. It's essential when passing data in query strings, form submissions, and API requests.</p>
<p><strong>When to use encoding:</strong> API parameters (&quot;<code>?q=hello world</code>&quot; must become &quot;<code>?q=hello%20world</code>&quot;), form data in URLs, constructing safe URLs with user input, embedding special characters in hyperlinks, and preparing data for <code>application/x-www-form-urlencoded</code> payloads.</p>
<p><strong>encode vs encodeURI vs encodeURIComponent</strong> — <code>encodeURI()</code> preserves URL structure characters like <code>:/?#[]@!$&amp;'()*+,;=</code> and is meant for full URLs. <code>encodeURIComponent()</code> encodes <em>all</em> special characters including those, making it safe for individual query parameter values. This tool uses <code>encodeURIComponent</code> for maximum safety.</p>
<p>This tool also supports <strong>Base64</strong> encoding/decoding (binary-to-text for data URIs, email attachments, API tokens) and <strong>HTML entity</strong> encoding/decoding (converting <code>&lt;</code> to <code>&amp;lt;</code> for safe HTML rendering). Everything runs client-side — nothing leaves your browser.</p>
</div>

<div class="enc-tabs">
  <button class="enc-tab active" data-mode="url-encode" onclick="switchTab(this)">URL Encode</button>
  <button class="enc-tab" data-mode="url-decode" onclick="switchTab(this)">URL Decode</button>
  <button class="enc-tab" data-mode="base64-encode" onclick="switchTab(this)">Base64 Encode</button>
  <button class="enc-tab" data-mode="base64-decode" onclick="switchTab(this)">Base64 Decode</button>
  <button class="enc-tab" data-mode="html-encode" onclick="switchTab(this)">HTML Encode</button>
  <button class="enc-tab" data-mode="html-decode" onclick="switchTab(this)">HTML Decode</button>
</div>

<div class="enc-panels">
  <div class="enc-io">
    <div class="enc-field">
      <label for="enc-input">Input</label>
      <textarea id="enc-input" class="enc-textarea" placeholder="Paste or type your text here..." oninput="convert()"></textarea>
    </div>
    <div class="enc-field">
      <label for="enc-output">Output</label>
      <textarea id="enc-output" class="enc-textarea" readonly placeholder="Result will appear here..."></textarea>
      <button class="enc-copy" id="enc-copy-btn" onclick="copyOutput()" title="Copy to clipboard">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
        <span id="enc-copy-text">Copy</span>
      </button>
    </div>
  </div>
</div>


<style>
.enc-tabs{display:flex;gap:0;margin:1.5rem 0 1rem;flex-wrap:wrap;border-bottom:1px solid var(--border)}
.enc-tab{background:none;border:none;border-bottom:2px solid transparent;color:var(--text2);padding:.6rem 1rem;cursor:pointer;font-size:.88rem;font-weight:500;transition:.2s}
.enc-tab:hover{color:var(--text)}
.enc-tab.active{color:var(--cyan);border-bottom-color:var(--cyan)}
.enc-panels{margin-top:.5rem}
.enc-io{display:flex;gap:1rem;flex-wrap:wrap}
.enc-field{flex:1;min-width:250px;display:flex;flex-direction:column;gap:.5rem;position:relative}
.enc-field label{font-size:.85rem;font-weight:500;color:var(--text2)}
.enc-textarea{font-family:'JetBrains Mono',monospace;font-size:.88rem;line-height:1.6;min-height:200px;width:100%;resize:vertical;background:var(--surface2);border:1px solid var(--border);border-radius:8px;padding:.75rem 1rem;color:var(--text);box-sizing:border-box;transition:border-color .2s}
.enc-textarea:focus{outline:none;border-color:var(--cyan)}
.enc-textarea::placeholder{color:var(--text2)}
.enc-textarea[readonly]{cursor:default}
.enc-copy{display:flex;align-items:center;gap:4px;position:absolute;top:1.6rem;right:.75rem;background:var(--surface2);border:1px solid var(--border);color:var(--text2);padding:5px 10px;border-radius:6px;cursor:pointer;font-size:.78rem;transition:.2s;z-index:1}
.enc-copy:hover{color:var(--cyan2);border-color:var(--cyan)}
</style>

<script>
let currentMode = 'url-encode';

function switchTab(btn) {
  document.querySelectorAll('.enc-tab').forEach(t => t.classList.remove('active'));
  btn.classList.add('active');
  currentMode = btn.dataset.mode;
  convert();
}

function convert() {
  const input = document.getElementById('enc-input').value;
  const output = document.getElementById('enc-output');
  try {
    switch (currentMode) {
      case 'url-encode':
        output.value = encodeURIComponent(input);
        break;
      case 'url-decode':
        output.value = decodeURIComponent(input);
        break;
      case 'base64-encode': {
        const bytes = new TextEncoder().encode(input);
        let binary = '';
        for (let i = 0; i < bytes.length; i++) binary += String.fromCharCode(bytes[i]);
        output.value = btoa(binary);
        break;
      }
      case 'base64-decode':
        output.value = new TextDecoder().decode(Uint8Array.from(atob(input.trim()), c => c.charCodeAt(0)));
        break;
      case 'html-encode':
        output.value = input.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;').replace(/'/g,'&#39;');
        break;
      case 'html-decode':
        output.value = new DOMParser().parseFromString(input, 'text/html').documentElement.textContent;
        break;
    }
  } catch (e) {
    output.value = 'Error: ' + e.message;
  }
}

function copyOutput() {
  const val = document.getElementById('enc-output').value;
  if (!val) return;
  navigator.clipboard.writeText(val).then(() => {
    const t = document.getElementById('enc-copy-text');
    t.textContent = 'Copied!';
    setTimeout(() => t.textContent = 'Copy', 1500);
  });
}
</script>

<?php $share_tool_name = 'URL Encoder'; ?>
<?php include "../_includes/share-button.php"; ?>
</div>
<?php include "../_includes/tool-sidebar.php"; ?>
</div><!-- /tool-content-wrapper -->

<?php include "../_includes/footer.php"; ?>
