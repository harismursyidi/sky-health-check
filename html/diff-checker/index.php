<?php
$noindex = true;
$is_tool_page = true;
$active_tool = 'diff-checker';
$current_slug = 'tools';
$page_title = 'Free Diff Checker — Compare Text Online — sky-health-check';
$page_desc = 'Compare two texts side by side with a unified diff view. Find added, removed, and changed lines instantly in your browser. Free, no signup.';
$page_url = 'https://www.example.com/diff-checker/';
$canonical = 'https://www.example.com/diff-checker/';
$jsonld = '{"@context":"https://schema.org","@type":"WebApplication","name":"Free Diff Checker","url":"https://www.example.com/diff-checker/","description":"Compare two texts side by side with a unified diff view. Find added, removed, and changed lines instantly in your browser. Free, no signup.","applicationCategory":"UtilitiesApplication","operatingSystem":"Any","offers":{"@type":"Offer","price":"0","priceCurrency":"USD"},"provider":{"@type":"Organization","name":"sky-health-check","url":"https://www.example.com"}}';
?>
<?php
$faq_data = [
  ['q' => "How does the diff checker work?", 'a' => "It compares two text inputs line by line and highlights additions, deletions, and modifications so you can see exactly what changed."],
  ['q' => "Is my text sent to any server?", 'a' => "No. The comparison runs entirely in your browser. No text is uploaded or stored anywhere."],
  ['q' => "Can I compare code files?", 'a' => "Yes. Paste any text or code into both panels. The diff works on plain text, making it suitable for code, config files, and prose."],
];
?>
<?php include '../_includes/head.php'; ?>
<?php include '../_includes/faq-schema.php'; ?>


<div class="breadcrumb"><a href="/">Home</a><span>›</span> <a href="/tools/">Tools</a><span>›</span> Diff Checker</div>

<div class="tool-content-wrapper"><div class="tool-content">
  <a href="/" class="tool-back"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg> All Tools</a>
  <div class="tool-header"><h2><span class="th-icon tc2"><svg class="ico" aria-hidden="true" focusable="false"><use href="#i-reverse"/></svg></span> Diff Checker</h2><p class="subtitle">Compare two texts and see every difference. Runs entirely in your browser.</p></div>
<div class="tool-desc">
<p>A <strong>diff checker</strong> compares two versions of text and highlights exactly what changed between them. It shows lines that were <strong>added</strong>, <strong>removed</strong>, or left <strong>unchanged</strong> — the same way developers review code in Git, GitHub, or similar version control systems.</p>
<p>Common use cases include <strong>code review</strong> (spotting bugs introduced in a new version), <strong>version control</strong> (understanding what changed before committing), <strong>config changes</strong> (comparing old vs. new server configs or JSON files), and <strong>contract/document comparison</strong> (finding edits between revisions of a contract, essay, or legal document).</p>
<p>This diff checker uses a line-based Longest Common Subsequence (LCS) algorithm — the same approach behind <code>git diff</code> and Unix <code>diff</code>. It runs entirely in your browser; your text never leaves your device.</p>
</div>

  <!-- Options -->
  <div class="diff-options">
    <label class="diff-option"><input type="checkbox" id="opt-whitespace"> <span>Ignore whitespace</span></label>
    <label class="diff-option"><input type="checkbox" id="opt-case"> <span>Ignore case</span></label>
    <label class="diff-option"><input type="checkbox" id="opt-auto" checked> <span>Auto-compare on input</span></label>
    <button class="diff-btn-dim" id="btn-sample">Load Sample</button>
  </div>

  <!-- Inputs -->
  <div class="diff-inputs">
    <div class="diff-pane">
      <label class="diff-pane-label" for="text-original">Original</label>
      <textarea id="text-original" class="diff-textarea" rows="12" placeholder="Paste original text here…" spellcheck="false"></textarea>
    </div>
    <div class="diff-pane">
      <label class="diff-pane-label" for="text-modified">Modified</label>
      <textarea id="text-modified" class="diff-textarea" rows="12" placeholder="Paste modified text here…" spellcheck="false"></textarea>
    </div>
  </div>

  <div class="diff-actions">
    <button class="diff-btn-primary" id="btn-compare">Compare</button>
    <button class="diff-btn-dim" id="btn-clear">Clear All</button>
  </div>

  <!-- Stats -->
  <div class="diff-stats" id="diff-stats" style="display:none">
    <span class="diff-stat added"><span id="stat-added">0</span> added</span>
    <span class="diff-stat removed"><span id="stat-removed">0</span> removed</span>
    <span class="diff-stat unchanged"><span id="stat-unchanged">0</span> unchanged</span>
  </div>

  <!-- Diff output -->
  <div class="diff-output" id="diff-output" style="display:none">
    <table class="diff-table">
      <thead>
        <tr>
          <th class="col-ln">Original</th>
          <th class="col-ln">Modified</th>
          <th class="col-mark"></th>
          <th class="col-text">Content</th>
        </tr>
      </thead>
      <tbody id="diff-body"></tbody>
    </table>
  </div>

  <div class="diff-empty" id="diff-empty" style="display:none">
    <p>Both texts are identical — no differences found.</p>
  </div>

<style>
.diff-options{display:flex;flex-wrap:wrap;align-items:center;gap:1rem;margin-bottom:1.25rem;padding:.75rem 1rem;background:var(--surface2);border-radius:8px;border:1px solid var(--border)}
.diff-option{display:flex;align-items:center;gap:.4rem;font-size:.85rem;color:var(--text2);cursor:pointer}
.diff-option input{accent-color:var(--cyan);width:15px;height:15px;cursor:pointer}
.diff-btn-dim{background:none;border:1px solid var(--border);color:var(--text2);padding:6px 14px;border-radius:6px;cursor:pointer;font-size:.8rem;transition:.2s;margin-left:auto}
.diff-btn-dim:hover{color:var(--text);border-color:var(--cyan)}
.diff-inputs{display:grid;grid-template-columns:1fr 1fr;gap:1rem;margin-bottom:1rem}
@media(max-width:700px){.diff-inputs{grid-template-columns:1fr}}
.diff-pane{display:flex;flex-direction:column;gap:.35rem}
.diff-pane-label{font-size:.85rem;font-weight:600;color:var(--text2)}
.diff-textarea{width:100%;background:var(--surface2);border:1px solid var(--border);border-radius:8px;padding:.75rem 1rem;font-family:'JetBrains Mono',monospace;font-size:.88rem;color:var(--text);resize:vertical;box-sizing:border-box;line-height:1.6;tab-size:4;transition:border-color .2s}
.diff-textarea:focus{outline:none;border-color:var(--cyan)}
.diff-textarea::placeholder{color:var(--text2)}
.diff-actions{display:flex;gap:.75rem;margin-bottom:1.5rem}
.diff-btn-primary{background:var(--cyan);border:none;color:#fff;padding:8px 24px;border-radius:8px;cursor:pointer;font-weight:600;font-size:.9rem;transition:.2s}
.diff-btn-primary:hover{filter:brightness(1.15)}
.diff-btn-primary:active{transform:scale(.97)}
.diff-stats{display:flex;gap:1.25rem;margin-bottom:1rem;padding:.6rem 1rem;background:var(--surface2);border-radius:8px;border:1px solid var(--border);flex-wrap:wrap}
.diff-stat{font-size:.85rem;font-weight:600}
.diff-stat.added{color:#22c55e}
.diff-stat.removed{color:#ef4444}
.diff-stat.unchanged{color:var(--text2)}
.diff-output{overflow-x:auto;border:1px solid var(--border);border-radius:8px;margin-bottom:1.5rem}
.diff-table{width:100%;border-collapse:collapse;font-family:'JetBrains Mono',monospace;font-size:.83rem;line-height:1.65}
.diff-table th{position:sticky;top:0;background:var(--surface);color:var(--text2);font-size:.75rem;font-weight:600;text-transform:uppercase;letter-spacing:.04em;padding:6px 10px;border-bottom:1px solid var(--border);text-align:center}
.col-ln{width:60px;user-select:none}
.col-mark{width:24px;text-align:center;user-select:none}
.col-text{text-align:left}
.diff-table td{padding:1px 10px;white-space:pre-wrap;word-break:break-word}
.diff-table tr{border:none}
.diff-table td.col-ln{color:var(--text2);text-align:right;background:var(--surface2);user-select:none;font-size:.78rem}
.diff-table td.col-mark{user-select:none;font-weight:700;text-align:center}
.diff-table tr.line-removed{background:rgba(239,68,68,.12)}
.diff-table tr.line-removed td.col-mark{color:#ef4444}
.diff-table tr.line-added{background:rgba(34,197,94,.12)}
.diff-table tr.line-added td.col-mark{color:#22c55e}
.diff-table tr.line-unchanged td.col-mark{color:var(--text2)}
.diff-table tr.line-removed:hover,.diff-table tr.line-added:hover{filter:brightness(1.2)}
.diff-empty{text-align:center;padding:2rem 1rem;color:var(--text2);font-size:.9rem;background:var(--surface2);border-radius:8px;border:1px dashed var(--border);margin-bottom:1.5rem}
</style>

<script>
/* ── LCS diff engine ── */
function computeLCS(a, b) {
  const m = a.length, n = b.length;
  const dp = [];
  for (let i = 0; i <= m; i++) {
    dp[i] = new Array(n + 1).fill(0);
  }
  for (let i = 1; i <= m; i++) {
    for (let j = 1; j <= n; j++) {
      dp[i][j] = a[i - 1] === b[j - 1] ? dp[i - 1][j - 1] + 1 : Math.max(dp[i - 1][j], dp[i][j - 1]);
    }
  }
  // backtrace
  const result = [];
  let i = m, j = n;
  while (i > 0 || j > 0) {
    if (i > 0 && j > 0 && a[i - 1] === b[j - 1]) {
      result.push({ type: 'unchanged', oldIdx: i - 1, newIdx: j - 1 });
      i--; j--;
    } else if (j > 0 && (i === 0 || dp[i][j - 1] >= dp[i - 1][j])) {
      result.push({ type: 'added', newIdx: j - 1 });
      j--;
    } else {
      result.push({ type: 'removed', oldIdx: i - 1 });
      i--;
    }
  }
  return result.reverse();
}

function normalizeLine(line, opts) {
  let l = line;
  if (opts.ignoreWhitespace) l = l.replace(/\s+/g, ' ').trim();
  if (opts.ignoreCase) l = l.toLowerCase();
  return l;
}

function runDiff() {
  const orig = document.getElementById('text-original').value;
  const mod = document.getElementById('text-modified').value;
  const ignoreWS = document.getElementById('opt-whitespace').checked;
  const ignoreCase = document.getElementById('opt-case').checked;
  const opts = { ignoreWhitespace: ignoreWS, ignoreCase: ignoreCase };

  const oldLines = orig.split('\n');
  const newLines = mod.split('\n');

  if (orig === '' && mod === '') {
    document.getElementById('diff-output').style.display = 'none';
    document.getElementById('diff-empty').style.display = 'none';
    document.getElementById('diff-stats').style.display = 'none';
    return;
  }

  const normalizedOld = oldLines.map(l => normalizeLine(l, opts));
  const normalizedNew = newLines.map(l => normalizeLine(l, opts));

  const ops = computeLCS(normalizedOld, normalizedNew);

  let added = 0, removed = 0, unchanged = 0;
  const tbody = document.getElementById('diff-body');
  tbody.innerHTML = '';

  ops.forEach(op => {
    const tr = document.createElement('tr');
    if (op.type === 'unchanged') {
      unchanged++;
      tr.className = 'line-unchanged';
      tr.innerHTML = `<td class="col-ln">${op.oldIdx + 1}</td><td class="col-ln">${op.newIdx + 1}</td><td class="col-mark">&nbsp;</td><td class="col-text">${escHtml(oldLines[op.oldIdx])}</td>`;
    } else if (op.type === 'removed') {
      removed++;
      tr.className = 'line-removed';
      tr.innerHTML = `<td class="col-ln">${op.oldIdx + 1}</td><td class="col-ln"></td><td class="col-mark">−</td><td class="col-text">${escHtml(oldLines[op.oldIdx])}</td>`;
    } else {
      added++;
      tr.className = 'line-added';
      tr.innerHTML = `<td class="col-ln"></td><td class="col-ln">${op.newIdx + 1}</td><td class="col-mark">+</td><td class="col-text">${escHtml(newLines[op.newIdx])}</td>`;
    }
    tbody.appendChild(tr);
  });

  document.getElementById('stat-added').textContent = added;
  document.getElementById('stat-removed').textContent = removed;
  document.getElementById('stat-unchanged').textContent = unchanged;

  if (added === 0 && removed === 0) {
    document.getElementById('diff-output').style.display = 'none';
    document.getElementById('diff-empty').style.display = 'block';
  } else {
    document.getElementById('diff-output').style.display = 'block';
    document.getElementById('diff-empty').style.display = 'none';
  }
  document.getElementById('diff-stats').style.display = 'flex';
}

function escHtml(s) {
  return s.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

/* ── Debounced auto-compare ── */
let diffTimer = null;
function scheduleDiff() {
  if (!document.getElementById('opt-auto').checked) return;
  clearTimeout(diffTimer);
  diffTimer = setTimeout(runDiff, 400);
}

document.getElementById('text-original').addEventListener('input', scheduleDiff);
document.getElementById('text-modified').addEventListener('input', scheduleDiff);
document.getElementById('opt-whitespace').addEventListener('change', runDiff);
document.getElementById('opt-case').addEventListener('change', runDiff);
document.getElementById('btn-compare').addEventListener('click', runDiff);

document.getElementById('btn-clear').addEventListener('click', function() {
  document.getElementById('text-original').value = '';
  document.getElementById('text-modified').value = '';
  document.getElementById('diff-output').style.display = 'none';
  document.getElementById('diff-empty').style.display = 'none';
  document.getElementById('diff-stats').style.display = 'none';
});

document.getElementById('btn-sample').addEventListener('click', function() {
  document.getElementById('text-original').value = `# Server Configuration\nhost = 0.0.0.0\nport = 8080\ndebug = false\nworkers = 4\n\n[database]\nengine = postgres\nhost = db.internal\nport = 5432\nname = app_prod\n\n[cache]\nenabled = true\nttl = 3600`;

  document.getElementById('text-modified').value = `# Server Configuration\nhost = 0.0.0.0\nport = 8080\ndebug = true\nworkers = 8\nmax_connections = 1024\n\n[database]\nengine = postgres\nhost = db.internal\nport = 5432\nname = app_prod\nssl_mode = require\n\n[cache]\nenabled = true\nttl = 1800\nprovider = redis`;

  runDiff();
});
</script>

<?php $share_tool_name = 'Diff Checker'; ?>
<?php include "../_includes/share-button.php"; ?>
</div>
<?php include "../_includes/tool-sidebar.php"; ?>
</div><!-- /tool-content-wrapper -->

<?php include "../_includes/footer.php"; ?>
