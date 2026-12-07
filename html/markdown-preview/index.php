<?php
$noindex = true;
$is_tool_page = true;
$active_tool = 'markdown-preview';
$current_slug = 'tools';
$page_title = 'Free Markdown Preview — sky-health-check';
$page_desc = 'Preview Markdown in real time with a live two-panel editor. Supports GitHub-flavored Markdown, tables, code blocks, and more — completely free and client-side.';
$page_url = 'https://www.example.com/markdown-preview/';
$canonical = 'https://www.example.com/markdown-preview/';
$jsonld = '{"@context":"https://schema.org","@type":"WebApplication","name":"Free Markdown Preview","url":"https://www.example.com/markdown-preview/","description":"Preview Markdown in real time with a live two-panel editor. Free, no signup, no data sent to any server.","applicationCategory":"UtilitiesApplication","operatingSystem":"Any","offers":{"@type":"Offer","price":"0","priceCurrency":"USD"},"provider":{"@type":"Organization","name":"sky-health-check","url":"https://www.example.com"}}';
?>
<?php
$faq_data = [
  ['q' => "What Markdown features are supported?", 'a' => "The preview supports headings, bold, italic, links, images, code blocks, lists, blockquotes, tables, and most standard Markdown syntax."],
  ['q' => "Is my Markdown sent to a server?", 'a' => "No. Rendering happens entirely in your browser. Your content never leaves your device."],
  ['q' => "Can I copy the rendered HTML?", 'a' => "Yes. You can copy the rendered output or use it as a live preview while writing Markdown content."],
];
?>
<?php include '../_includes/head.php'; ?>
<?php include '../_includes/faq-schema.php'; ?>


<div class="breadcrumb"><a href="/">Home</a><span>›</span> <a href="/tools/">Tools</a><span>›</span> Markdown Preview</div>

<div class="tool-content-wrapper"><div class="tool-content">
  <a href="/" class="tool-back"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg> All Tools</a>
  <div class="tool-header"><h2><span class="th-icon tc3"><svg class="ico" aria-hidden="true" focusable="false"><use href="#i-headers"/></svg></span> Markdown Preview</h2><p class="subtitle">Write Markdown on the left, see the rendered result on the right — instantly and in your browser.</p></div>
<div class="tool-desc">
<p><strong>Markdown</strong> is a lightweight markup language that lets you format text using plain-text syntax. It was designed to be easy to read and write, and converts cleanly to HTML for web publishing.</p>
<p>Common syntax includes <strong>headers</strong> (<code># H1</code>, <code>## H2</code>), <strong>bold</strong> (<code>**text**</code>), <em>italic</em> (<code>*text*</code>), <strong>lists</strong> (ordered with <code>1.</code>, unordered with <code>-</code> or <code>*</code>), <strong>links</strong> (<code>[text](url)</code>), <strong>images</strong> (<code>![alt](url)</code>), fenced <code>code blocks</code> with triple backticks, and <strong>tables</strong> with pipe-delimited rows.</p>
<p>Markdown is the standard format for <strong>README files</strong> on GitHub, technical <strong>documentation</strong>, <strong>blog posts</strong> (Jekyll, Hugo, Gatsby), <strong>changelelogs</strong>, <strong>forum posts</strong> (Reddit, Stack Overflow), and note-taking apps (Notion, Obsidian). This tool runs entirely in your browser — your content never leaves your device.</p>
</div>

<div class="md-wrapper" id="md-wrapper">
  <div class="md-toolbar" id="md-toolbar">
    <button type="button" class="tb-btn" data-insert="bold" title="Bold (**text**)"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M6 4h8a4 4 0 0 1 4 4 4 4 0 0 1-4 4H6z"/><path d="M6 12h9a4 4 0 0 1 4 4 4 4 0 0 1-4 4H6z"/></svg></button>
    <button type="button" class="tb-btn" data-insert="italic" title="Italic (*text*)"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="4" x2="10" y2="4"/><line x1="14" y1="20" x2="5" y2="20"/><line x1="15" y1="4" x2="9" y2="20"/></svg></button>
    <button type="button" class="tb-btn" data-insert="heading" title="Heading (# )"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h8"/><path d="M4 18V6"/><path d="M12 18V6"/><path d="m17 12 3-2v8"/></svg></button>
    <button type="button" class="tb-btn" data-insert="link" title="Link [text](url)"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg></button>
    <button type="button" class="tb-btn" data-insert="image" title="Image ![alt](url)"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg></button>
    <button type="button" class="tb-btn" data-insert="code" title="Inline code (`code`)"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg></button>
    <button type="button" class="tb-btn" data-insert="codeblock" title="Fenced code block"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="18" rx="2"/><path d="m8 10 3 3-3 3"/><path d="M14 16h2"/></svg></button>
    <button type="button" class="tb-btn" data-insert="list" title="Unordered list (- item)"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><circle cx="3.5" cy="6" r="1.5" fill="currentColor"/><circle cx="3.5" cy="12" r="1.5" fill="currentColor"/><circle cx="3.5" cy="18" r="1.5" fill="currentColor"/></svg></button>
    <button type="button" class="tb-btn" data-insert="orderedlist" title="Ordered list (1. item)"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="10" y1="6" x2="21" y2="6"/><line x1="10" y1="12" x2="21" y2="12"/><line x1="10" y1="18" x2="21" y2="18"/><text x="2" y="8" font-size="8" fill="currentColor" stroke="none" font-family="sans-serif">1</text><text x="2" y="14" font-size="8" fill="currentColor" stroke="none" font-family="sans-serif">2</text><text x="2" y="20" font-size="8" fill="currentColor" stroke="none" font-family="sans-serif">3</text></svg></button>
    <button type="button" class="tb-btn" data-insert="table" title="Table"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><line x1="3" y1="9" x2="21" y2="9"/><line x1="3" y1="15" x2="21" y2="15"/><line x1="9" y1="3" x2="9" y2="21"/><line x1="15" y1="3" x2="15" y2="21"/></svg></button>
    <button type="button" class="tb-btn" data-insert="quote" title="Blockquote (> )"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21c3 0 7-1 7-8V5c0-1.25-.756-2.017-2-2H4c-1.25 0-2 .75-2 1.972V11c0 1.25.75 2 2 2 1 0 1 0 1 1v1c0 1-1 2-2 2s-1 .008-1 1.031V21z"/><path d="M15 21c3 0 7-1 7-8V5c0-1.25-.757-2.017-2-2h-4c-1.25 0-2 .75-2 1.972V11c0 1.25.75 2 2 2h.75c0 2.25.25 4-2.75 4v3c0 1 0 1 1 1z"/></svg></button>
    <div class="tb-spacer"></div>
    <button type="button" class="tb-btn tb-copy-html" id="copy-html-btn" title="Copy rendered HTML"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg> <span>Copy HTML</span></button>
  </div>
  <div class="md-panels" id="md-panels">
    <div class="md-panel md-editor-pane" id="md-editor-pane">
      <div class="md-pane-label">Markdown</div>
      <textarea id="md-editor" class="md-editor" spellcheck="false"></textarea>
    </div>
    <div class="md-resizer" id="md-resizer"></div>
    <div class="md-panel md-preview-pane" id="md-preview-pane">
      <div class="md-pane-label">Preview</div>
      <div id="md-preview" class="md-preview"></div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/marked/marked.min.js"></script>
<script>
(function(){
  const editor=document.getElementById('md-editor');
  const preview=document.getElementById('md-preview');
  const wrapperEl=document.getElementById('md-panels');
  const editorPane=document.getElementById('md-editor-pane');
  const previewPane=document.getElementById('md-preview-pane');
  const resizer=document.getElementById('md-resizer');

  /* ── Sample Markdown ── */
  editor.value=`# Welcome to Markdown Preview ✨

This is a **live Markdown editor**. Whatever you type on the left appears rendered on the right.

## Features

- **Real-time preview** — see changes as you type
- **Toolbar shortcuts** — insert common syntax with one click
- **GitHub-Flavored Markdown** — tables, task lists, strikethrough
- **100% client-side** — your content never leaves your browser

## Syntax Examples

### Text Formatting

You can write **bold text**, *italic text*, or ***both***. Add ~~strikethrough~~ with tildes.

### Links and Images

[Visit sky-health-check](https://www.example.com) for more free tools.

![Placeholder image](https://placehold.co/600x200/6c63ff/white?text=Markdown+Preview)

### Code

Inline \`code\` looks like this.

\`\`\`javascript
function greet(name) {
  return \`Hello, \${name}!\`;
}
console.log(greet('World'));
\`\`\`

\`\`\`css
.markdown-preview {
  font-family: 'Inter', sans-serif;
  line-height: 1.7;
}
\`\`\`

### Blockquotes

> "Markdown is the way of the future. Simple, elegant, and readable."
> — Every developer, probably

### Tables

| Feature        | Status   | Notes          |
| -------------- | -------- | -------------- |
| Headers        | ✅       | H1 through H6  |
| Bold / Italic  | ✅       | \`**bold**\`    |
| Lists          | ✅       | Ordered & unordered |
| Code Blocks    | ✅       | Syntax fenced  |
| Tables         | ✅       | Pipe syntax    |

### Task Lists

- [x] Set up the project
- [x] Write the Markdown parser
- [ ] Add PDF export
- [ ] World domination

---

Made with ❤️ using [marked.js](https://marked.js.org)
`;

  /* ── Marked config ── */
  marked.setOptions({
    gfm: true,
    breaks: true
  });

  let debounceTimer = null;

  function sanitizeHtml(html) {
    const doc = new DOMParser().parseFromString(html, 'text/html');
    doc.querySelectorAll('script,iframe,object,embed,form,link,meta').forEach(el => el.remove());
    doc.querySelectorAll('*').forEach(el => {
      [...el.attributes].forEach(attr => {
        const name = attr.name.toLowerCase();
        const val = (attr.value || '').trim().toLowerCase();
        if (name.startsWith('on') || val.startsWith('javascript:') || val.startsWith('data:text/html')) {
          el.removeAttribute(attr.name);
        }
      });
    });
    return doc.body.innerHTML;
  }

  function updatePreview() {
    const html = marked.parse(editor.value);
    preview.innerHTML = sanitizeHtml(html);
  }

  editor.addEventListener('input', function() {
    clearTimeout(debounceTimer);
    debounceTimer = setTimeout(updatePreview, 150);
  });

  // Initial render
  updatePreview();

  /* ── Toolbar insertions ── */
  const snippets = {
    bold: { before: '**', after: '**', placeholder: 'bold text' },
    italic: { before: '*', after: '*', placeholder: 'italic text' },
    heading: { before: '## ', after: '', placeholder: 'Heading', newline: true },
    link: { before: '[', after: '](url)', placeholder: 'link text' },
    image: { before: '![', after: '](url)', placeholder: 'alt text' },
    code: { before: '\`', after: '\`', placeholder: 'code' },
    codeblock: { before: '\`\`\`javascript\n', after: '\n\`\`\`', placeholder: '// your code here', newline: true },
    list: { before: '- ', after: '', placeholder: 'list item', newline: true },
    orderedlist: { before: '1. ', after: '', placeholder: 'list item', newline: true },
    table: { before: '| Header 1 | Header 2 | Header 3 |\n| --- | --- | --- |\n| ', after: ' | cell 2 | cell 3 |', placeholder: 'cell 1', newline: true },
    quote: { before: '> ', after: '', placeholder: 'blockquote text', newline: true }
  };

  document.querySelectorAll('.tb-btn[data-insert]').forEach(btn => {
    btn.addEventListener('click', function() {
      const type = this.dataset.insert;
      const s = snippets[type];
      if (!s) return;
      const start = editor.selectionStart;
      const end = editor.selectionEnd;
      const selected = editor.value.substring(start, end) || s.placeholder;
      let prefix = s.newline ? '\n' : '';
      let insertion = prefix + s.before + selected + s.after;
      editor.setRangeText(insertion, start, end, 'end');
      editor.focus();
      clearTimeout(debounceTimer);
      debounceTimer = setTimeout(updatePreview, 150);
    });
  });

  /* ── Copy HTML ── */
  document.getElementById('copy-html-btn').addEventListener('click', function() {
    const html = marked.parse(editor.value);
    navigator.clipboard.writeText(html).then(() => {
      const span = this.querySelector('span');
      span.textContent = 'Copied!';
      setTimeout(() => span.textContent = 'Copy HTML', 1500);
    });
  });

  /* ── Resizable panels ── */
  let isDragging = false;

  resizer.addEventListener('mousedown', function(e) {
    isDragging = true;
    document.body.style.cursor = 'col-resize';
    document.body.style.userSelect = 'none';
    e.preventDefault();
  });

  document.addEventListener('mousemove', function(e) {
    if (!isDragging) return;
    const rect = wrapperEl.getBoundingClientRect();
    let pct = ((e.clientX - rect.left) / rect.width) * 100;
    pct = Math.max(20, Math.min(80, pct));
    editorPane.style.flex = 'none';
    editorPane.style.width = pct + '%';
    previewPane.style.flex = 'none';
    previewPane.style.width = (100 - pct) + '%';
  });

  document.addEventListener('mouseup', function() {
    if (isDragging) {
      isDragging = false;
      document.body.style.cursor = '';
      document.body.style.userSelect = '';
    }
  });

  /* ── Touch support for resizer ── */
  resizer.addEventListener('touchstart', function(e) {
    isDragging = true;
    e.preventDefault();
  }, { passive: false });

  document.addEventListener('touchmove', function(e) {
    if (!isDragging) return;
    const touch = e.touches[0];
    const rect = wrapperEl.getBoundingClientRect();
    let pct = ((touch.clientX - rect.left) / rect.width) * 100;
    pct = Math.max(20, Math.min(80, pct));
    editorPane.style.flex = 'none';
    editorPane.style.width = pct + '%';
    previewPane.style.flex = 'none';
    previewPane.style.width = (100 - pct) + '%';
  }, { passive: false });

  document.addEventListener('touchend', function() {
    isDragging = false;
  });

  /* ── Sync scroll positions ── */
  let syncLock = false;
  editor.addEventListener('scroll', function() {
    if (syncLock) return;
    syncLock = true;
    const pct = this.scrollTop / (this.scrollHeight - this.clientHeight || 1);
    preview.scrollTop = pct * (preview.scrollHeight - preview.clientHeight);
    requestAnimationFrame(() => syncLock = false);
  });

})();
</script>

<style>
.md-wrapper{border:1px solid var(--border);border-radius:10px;overflow:hidden;background:var(--surface);margin-bottom:1.5rem}

/* ── Toolbar ── */
.md-toolbar{display:flex;flex-wrap:wrap;align-items:center;gap:4px;padding:8px 12px;background:var(--surface2);border-bottom:1px solid var(--border)}
.tb-btn{display:inline-flex;align-items:center;justify-content:center;gap:4px;background:none;border:1px solid transparent;color:var(--text2);padding:6px 8px;border-radius:6px;cursor:pointer;transition:.2s;font-size:.8rem;line-height:1}
.tb-btn:hover{color:var(--cyan);background:rgba(108,99,255,.08);border-color:var(--border)}
.tb-btn:active{transform:scale(.95)}
.tb-btn svg{flex-shrink:0}
.tb-spacer{flex:1;min-width:8px}
.tb-copy-html{border:1px solid var(--border);padding:5px 12px}
.tb-copy-html:hover{border-color:var(--cyan);color:var(--cyan)}

/* ── Panels ── */
.md-panels{display:flex;min-height:500px;position:relative}
.md-panel{display:flex;flex-direction:column;overflow:hidden}
.md-editor-pane{width:50%;flex:1 1 50%}
.md-preview-pane{width:50%;flex:1 1 50%}
.md-pane-label{padding:8px 16px;font-size:.75rem;font-weight:600;text-transform:uppercase;letter-spacing:.06em;color:var(--text2);background:var(--surface2);border-bottom:1px solid var(--border);flex-shrink:0}

/* ── Editor textarea ── */
.md-editor{flex:1;width:100%;background:transparent;border:none;padding:16px;font-family:'JetBrains Mono',monospace;font-size:.9rem;line-height:1.65;color:var(--text);resize:none;outline:none;box-sizing:border-box;tab-size:2;white-space:pre-wrap;word-wrap:break-word;overflow-y:auto}
.md-editor::placeholder{color:var(--text2)}

/* ── Resizer ── */
.md-resizer{width:6px;cursor:col-resize;background:var(--border);flex-shrink:0;position:relative;transition:background .2s}
.md-resizer:hover,.md-resizer:active{background:var(--cyan)}
.md-resizer::after{content:'';position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);width:2px;height:30px;border-radius:1px;background:var(--text2);opacity:0;transition:opacity .2s}
.md-resizer:hover::after{opacity:1}

/* ── Preview ── */
.md-preview{flex:1;overflow-y:auto;padding:24px 28px;line-height:1.75;color:var(--text);font-size:.95rem;scroll-behavior:smooth}

/* Prose styling for rendered Markdown */
.md-preview h1{font-size:2rem;font-weight:800;margin:0 0 .75rem;padding-bottom:.5rem;border-bottom:2px solid var(--border);color:var(--text)}
.md-preview h2{font-size:1.5rem;font-weight:700;margin:1.5rem 0 .5rem;padding-bottom:.35rem;border-bottom:1px solid var(--border);color:var(--text)}
.md-preview h3{font-size:1.25rem;font-weight:600;margin:1.25rem 0 .4rem;color:var(--text)}
.md-preview h4{font-size:1.1rem;font-weight:600;margin:1rem 0 .35rem;color:var(--text)}
.md-preview p{margin:0 0 1rem}
.md-preview a{color:var(--cyan);text-decoration:none;border-bottom:1px solid transparent;transition:border-color .2s}
.md-preview a:hover{border-bottom-color:var(--cyan)}
.md-preview strong{font-weight:700;color:var(--text)}
.md-preview em{font-style:italic}
.md-preview del{text-decoration:line-through;opacity:.7}
.md-preview ul,.md-preview ol{margin:0 0 1rem;padding-left:1.75rem}
.md-preview li{margin-bottom:.35rem}
.md-preview li::marker{color:var(--cyan)}
.md-preview blockquote{margin:0 0 1rem;padding:.5rem 1.25rem;border-left:4px solid var(--cyan);background:rgba(108,99,255,.06);border-radius:0 6px 6px 0;color:var(--text2)}
.md-preview blockquote p:last-child{margin-bottom:0}

/* Inline code */
.md-preview code:not(pre code){background:var(--surface2);border:1px solid var(--border);padding:2px 6px;border-radius:4px;font-family:'JetBrains Mono',monospace;font-size:.85em;color:var(--cyan)}

/* Fenced code blocks */
.md-preview pre{margin:0 0 1rem;border-radius:8px;overflow:hidden;border:1px solid var(--border)}
.md-preview pre code{display:block;padding:1rem 1.25rem;background:var(--surface2);font-family:'JetBrains Mono',monospace;font-size:.85em;line-height:1.6;overflow-x:auto;color:var(--text)}

/* Tables */
.md-preview table{width:100%;border-collapse:collapse;margin:0 0 1rem;font-size:.9rem}
.md-preview th{font-weight:600;text-align:left;padding:.6rem .85rem;background:var(--surface2);border:1px solid var(--border);color:var(--text)}
.md-preview td{padding:.5rem .85rem;border:1px solid var(--border)}
.md-preview tr:nth-child(even) td{background:rgba(108,99,255,.03)}

/* Horizontal rule */
.md-preview hr{border:none;height:2px;background:var(--border);margin:1.5rem 0;border-radius:1px}

/* Images */
.md-preview img{max-width:100%;height:auto;border-radius:8px;margin:.5rem 0;display:block}

/* Task list items */
.md-preview input[type="checkbox"]{margin-right:.5rem;accent-color:var(--cyan);transform:scale(1.15)}

/* ── Responsive ── */
@media(max-width:768px){
  .md-panels{flex-direction:column;min-height:400px}
  .md-editor-pane,.md-preview-pane{width:100%!important;flex:none!important}
  .md-editor-pane{height:50%}
  .md-preview-pane{height:50%}
  .md-resizer{width:100%;height:6px;cursor:row-resize}
  .md-toolbar{gap:2px;padding:6px 8px}
  .tb-btn{padding:5px 6px}
  .md-preview{padding:16px}
}
</style>

<?php $share_tool_name = 'Markdown Preview'; ?>
<?php include "../_includes/share-button.php"; ?>
</div>
<?php include "../_includes/tool-sidebar.php"; ?>
</div><!-- /tool-content-wrapper -->

<?php include "../_includes/footer.php"; ?>