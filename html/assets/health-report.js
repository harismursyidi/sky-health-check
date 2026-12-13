/**
 * Public sky-health-check branded report formatter.
 * Pure model helpers live on window.SkyHealthReport for fixture tests.
 * UI hooks enhance the investigation page without changing the private site source.
 */
(function (global) {
  'use strict';

  var SEV_RANK = { critical: 0, high: 1, medium: 2, low: 3 };
  var BRAND_KEY = 'skyHealthReportBrand';

  function escapeHtml(s) {
    return String(s == null ? '' : s)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#39;');
  }

  function severityRank(sev) {
    return Object.prototype.hasOwnProperty.call(SEV_RANK, sev) ? SEV_RANK[sev] : 4;
  }

  function isPrioritySeverity(sev) {
    return severityRank(sev) <= 1;
  }

  function findingsById(report) {
    var map = {};
    (report.findings || []).forEach(function (f) {
      if (f && f.id) map[f.id] = f;
    });
    return map;
  }

  function explainedFindingIds(report) {
    var ids = {};
    var intel = report.intelligence || {};
    (intel.grouped_issues || []).forEach(function (g) {
      (g.member_findings || []).forEach(function (id) { ids[id] = true; });
    });
    (intel.individual_findings || []).forEach(function (ind) {
      if (ind.finding_id) ids[ind.finding_id] = true;
    });
    return ids;
  }

  function orphanFindings(report) {
    var explained = explainedFindingIds(report);
    return (report.findings || []).filter(function (f) {
      return f && f.id && !explained[f.id];
    });
  }

  function usesIntelligence(report) {
    var intel = report.intelligence;
    return !!(intel && typeof intel === 'object' && Object.keys(intel).length);
  }

  function formatUtc(iso) {
    if (!iso) return '';
    var d = new Date(iso);
    if (isNaN(d.getTime())) return String(iso);
    return d.toISOString().replace('T', ' ').replace(/\.\d{3}Z$/, ' UTC');
  }

  function formatDuration(ms) {
    var n = Number(ms) || 0;
    if (n < 1000) return n + ' ms';
    return (n / 1000).toFixed(n >= 10000 ? 0 : 1) + ' s';
  }

  function confidenceOf(item) {
    if (!item) return 'confirmed';
    if (item.type === 'group') {
      var members = item.data && item.data.member_concepts ? item.data.member_concepts : [];
      var partial = members.some(function (m) { return m && m.confidence === 'partial'; });
      return partial ? 'partial' : 'confirmed';
    }
    return (item.data && item.data.confidence) || 'confirmed';
  }

  function buildIssueLists(report) {
    var intel = report.intelligence || {};
    var byId = findingsById(report);
    var items = [];

    (intel.grouped_issues || []).forEach(function (group) {
      items.push({ type: 'group', severity: group.severity || 'medium', data: group });
    });
    (intel.individual_findings || []).forEach(function (ind) {
      var raw = byId[ind.finding_id] || {};
      items.push({ type: 'individual', severity: raw.severity || 'low', data: ind });
    });
    orphanFindings(report).forEach(function (f) {
      items.push({
        type: 'orphan',
        severity: f.severity || 'low',
        data: {
          finding_id: f.id,
          concept_id: null,
          what_happened: f.message || f.id,
          what_to_do: f.recommendation || '',
          why_it_matters: '',
          confidence: 'confirmed',
          action_steps: []
        }
      });
    });

    items.sort(function (a, b) {
      return severityRank(a.severity) - severityRank(b.severity);
    });

    return {
      all: items,
      priority: items.filter(function (i) { return isPrioritySeverity(i.severity); }),
      other: items.filter(function (i) { return !isPrioritySeverity(i.severity); })
    };
  }

  function titleFor(item) {
    if (!item) return 'Issue';
    if (item.type === 'group') return (item.data && (item.data.group_as || item.data.name)) || 'Combined issue';
    if (item.type === 'orphan') return (item.data && item.data.what_happened) || 'Finding';
    var d = item.data || {};
    if (d.name) return d.name;
    if (d.concept_id) {
      return String(d.concept_id).replace(/_/g, ' ').replace(/\b\w/g, function (c) { return c.toUpperCase(); });
    }
    return d.what_happened || 'Finding';
  }

  function observationFor(item) {
    var d = item.data || {};
    if (item.type === 'group') return d.what_happened || '';
    return d.what_happened || '';
  }

  function impactFor(item) {
    var d = item.data || {};
    return d.why_it_matters || d.if_ignored || d.should_i_worry || '';
  }

  function nextStepFor(item) {
    var d = item.data || {};
    if (item.type === 'group' && d.member_concepts && d.member_concepts.length) {
      return d.member_concepts[0].what_to_do || d.what_to_do || '';
    }
    return d.what_to_do || '';
  }

  function verifyFor(item) {
    var d = item.data || {};
    var steps = d.action_steps || [];
    if (steps.length) return steps[steps.length - 1];
    if (item.type === 'group' && d.member_concepts && d.member_concepts[0] && d.member_concepts[0].action_steps) {
      var ms = d.member_concepts[0].action_steps;
      if (ms.length) return ms[ms.length - 1];
    }
    return 'Re-run this check after the change and confirm the finding no longer appears.';
  }

  function buildFocusFirst(report, lists) {
    var confirmed = [];
    var needsVerify = [];
    var source = (lists && lists.all) ? lists.all : buildIssueLists(report).all;
    source.forEach(function (item) {
      var conf = confidenceOf(item);
      if (conf === 'partial' || conf === 'not_evaluated') needsVerify.push(item);
      else confirmed.push(item);
    });
    // Distinct by title+observation; keep severity order; max 3.
    var seen = {};
    var focus = [];
    confirmed.forEach(function (item) {
      if (focus.length >= 3) return;
      var key = titleFor(item) + '|' + observationFor(item);
      if (seen[key]) return;
      seen[key] = true;
      focus.push(item);
    });
    return { focus: focus, needsVerify: needsVerify };
  }

  function coverageSummary(report) {
    var meta = report.meta || {};
    var mods = report.modules || {};
    var requested = meta.modules_requested || Object.keys(mods);
    var completed = 0;
    var failed = 0;
    var skipped = 0;
    var okIds = [];
    var failIds = [];
    var skipIds = [];
    requested.forEach(function (id) {
      var st = (mods[id] && mods[id].status) || 'skipped';
      if (st === 'ok') { completed++; okIds.push(id); }
      else if (st === 'error') { failed++; failIds.push(id); }
      else { skipped++; skipIds.push(id); }
    });
    if (!requested.length) {
      completed = meta.modules_completed || 0;
      failed = meta.modules_failed || 0;
      skipped = meta.modules_skipped || 0;
    }
    return {
      requested: requested.length || (completed + failed + skipped),
      completed: completed,
      failed: failed,
      skipped: skipped,
      okIds: okIds,
      failIds: failIds,
      skipIds: skipIds
    };
  }

  function buildSnapshot(report, brand) {
    var lists = buildIssueLists(report);
    var focusPack = buildFocusFirst(report, lists);
    var cov = coverageSummary(report);
    var meta = report.meta || {};
    var input = report.input || {};
    var profile = input.profile === 'full' ? 'full' : 'standard';
    return {
      domain: input.domain || '',
      profile: profile,
      profileLabel: profile === 'full' ? 'Full check' : 'Quick check',
      investigationId: report.investigation_id || '',
      startedAt: meta.started_at || null,
      finishedAt: meta.finished_at || null,
      durationMs: meta.duration_ms || 0,
      overallStatus: report.overall_status || 'ok',
      executiveSummary: (report.intelligence && report.intelligence.executive_summary) || '',
      lists: lists,
      focus: focusPack.focus,
      needsVerify: focusPack.needsVerify,
      coverage: cov,
      brand: brand || { company: '', logoDataUrl: '' },
      findingsCount: (report.findings || []).length,
      disclaimer: 'Point-in-time passive website health check. Not a security certification, penetration test, or uptime guarantee.'
    };
  }

  function loadBrand() {
    try {
      var raw = localStorage.getItem(BRAND_KEY);
      if (!raw) return { company: '', logoDataUrl: '' };
      var parsed = JSON.parse(raw);
      return {
        company: String(parsed.company || '').slice(0, 120),
        logoDataUrl: String(parsed.logoDataUrl || '')
      };
    } catch (e) {
      return { company: '', logoDataUrl: '' };
    }
  }

  function saveBrand(brand) {
    try {
      localStorage.setItem(BRAND_KEY, JSON.stringify({
        company: brand.company || '',
        logoDataUrl: brand.logoDataUrl || ''
      }));
    } catch (e) { /* ignore quota */ }
  }

  function clearBrand() {
    try { localStorage.removeItem(BRAND_KEY); } catch (e) {}
  }

  function severityLabel(sev) {
    var map = {
      critical: 'Critical',
      high: 'High',
      medium: 'Medium',
      low: 'Low'
    };
    return map[sev] || 'Info';
  }

  function renderFocusHtml(snapshot) {
    var focus = snapshot.focus || [];
    var verify = snapshot.needsVerify || [];
    var head = '<section class="hr-focus">' +
      '<div class="hr-section-head">' +
        '<h2 class="hr-h2">Focus first</h2>' +
        '<p class="hr-lead">Confirmed issues to address first. Ordered by severity from this check only.</p>' +
      '</div>';

    if (!focus.length) {
      var emptyMsg = snapshot.findingsCount === 0
        ? 'No issues found in completed checks.'
        : 'No confirmed high-priority actions. Review other findings and coverage below.';
      head += '<p class="hr-empty">' + escapeHtml(emptyMsg) + '</p>';
    } else {
      head += '<ol class="hr-focus-list">';
      focus.forEach(function (item, idx) {
        head += '<li class="hr-focus-item sev-' + escapeHtml(item.severity || 'low') + '">' +
          '<div class="hr-focus-num">' + (idx + 1) + '</div>' +
          '<div class="hr-focus-body">' +
            '<div class="hr-focus-title-row">' +
              '<span class="hr-sev" data-sev="' + escapeHtml(item.severity || 'low') + '">' +
                escapeHtml(severityLabel(item.severity)) + '</span>' +
              '<h3 class="hr-focus-title">' + escapeHtml(titleFor(item)) + '</h3>' +
            '</div>' +
            '<dl class="hr-focus-dl">' +
              '<div><dt>Observation</dt><dd>' + escapeHtml(observationFor(item)) + '</dd></div>' +
              (impactFor(item) ? '<div><dt>Likely impact</dt><dd>' + escapeHtml(impactFor(item)) + '</dd></div>' : '') +
              (nextStepFor(item) ? '<div><dt>Next step</dt><dd>' + escapeHtml(nextStepFor(item)) + '</dd></div>' : '') +
              '<div><dt>Verify</dt><dd>' + escapeHtml(verifyFor(item)) + '</dd></div>' +
            '</dl>' +
          '</div>' +
        '</li>';
      });
      head += '</ol>';
    }

    if (verify.length) {
      head += '<div class="hr-verify">' +
        '<h3 class="hr-h3">Needs verification</h3>' +
        '<p class="hr-lead">Evidence for these items is incomplete. Confirm before treating them as proven.</p>' +
        '<ul class="hr-verify-list">';
      verify.forEach(function (item) {
        head += '<li><strong>' + escapeHtml(titleFor(item)) + ':</strong> ' +
          escapeHtml(observationFor(item) || 'Partial evidence') + '</li>';
      });
      head += '</ul></div>';
    }
    head += '</section>';
    return head;
  }

  function renderCoverageHtml(snapshot) {
    var c = snapshot.coverage;
    var missing = [];
    if (c.failed) missing.push(c.failed + ' failed');
    if (c.skipped) missing.push(c.skipped + ' skipped');
    var note = missing.length
      ? ('Coverage gap: ' + missing.join(', ') + '. Completed checks are not automatically passes.')
      : 'All requested checks completed. A completed check is not automatically a pass.';
    return '<section class="hr-coverage">' +
      '<div class="hr-section-head"><h2 class="hr-h2">What was checked</h2></div>' +
      '<dl class="hr-cov-stats">' +
        '<div><dt>Completed</dt><dd>' + c.completed + '</dd></div>' +
        '<div><dt>Failed</dt><dd>' + c.failed + '</dd></div>' +
        '<div><dt>Skipped</dt><dd>' + c.skipped + '</dd></div>' +
        '<div><dt>Duration</dt><dd>' + escapeHtml(formatDuration(snapshot.durationMs)) + '</dd></div>' +
      '</dl>' +
      '<p class="hr-cov-note">' + escapeHtml(note) + '</p>' +
      '<p class="hr-disclaimer">' + escapeHtml(snapshot.disclaimer) + '</p>' +
    '</section>';
  }

  function renderDetailCards(snapshot) {
    var items = snapshot.lists.all || [];
    if (!items.length) {
      return '<section class="hr-details"><div class="hr-section-head"><h2 class="hr-h2">Detailed findings</h2></div>' +
        '<p class="hr-empty">No issues found in completed checks.</p></section>';
    }
    var html = '<section class="hr-details"><div class="hr-section-head"><h2 class="hr-h2">Detailed findings</h2>' +
      '<p class="hr-lead">Severity, observation, impact, next step, and how to verify.</p></div><div class="hr-detail-list">';
    items.forEach(function (item) {
      html += '<article class="hr-detail sev-' + escapeHtml(item.severity || 'low') + '">' +
        '<div class="hr-detail-head">' +
          '<span class="hr-sev" data-sev="' + escapeHtml(item.severity || 'low') + '">' +
            escapeHtml(severityLabel(item.severity)) + '</span>' +
          '<h3>' + escapeHtml(titleFor(item)) + '</h3>' +
          (confidenceOf(item) === 'partial' ? '<span class="hr-conf">Partial evidence</span>' : '') +
        '</div>' +
        '<dl class="hr-focus-dl">' +
          '<div><dt>Observation</dt><dd>' + escapeHtml(observationFor(item)) + '</dd></div>' +
          (impactFor(item) ? '<div><dt>Impact</dt><dd>' + escapeHtml(impactFor(item)) + '</dd></div>' : '') +
          (nextStepFor(item) ? '<div><dt>Next step</dt><dd>' + escapeHtml(nextStepFor(item)) + '</dd></div>' : '') +
          '<div><dt>Verify</dt><dd>' + escapeHtml(verifyFor(item)) + '</dd></div>' +
        '</dl>' +
      '</article>';
    });
    html += '</div></section>';
    return html;
  }

  function renderMasthead(snapshot) {
    var brand = snapshot.brand || {};
    var logo = brand.logoDataUrl
      ? '<img class="hr-logo" src="' + escapeHtml(brand.logoDataUrl) + '" alt="" />'
      : '';
    var prepared = brand.company
      ? '<div class="hr-prepared"><span class="hr-prepared-label">Prepared by</span><span class="hr-prepared-name">' +
          escapeHtml(brand.company) + '</span></div>'
      : '<div class="hr-prepared hr-prepared-neutral"><span class="hr-prepared-label">Website health report</span></div>';
    return '<header class="hr-masthead">' +
      '<div class="hr-brand-block">' + logo + prepared + '</div>' +
      '<div class="hr-run">' +
        '<h1 class="hr-title">Website Health Report</h1>' +
        '<dl class="hr-run-meta">' +
          '<div><dt>Domain</dt><dd class="hr-mono">' + escapeHtml(snapshot.domain) + '</dd></div>' +
          '<div><dt>Profile</dt><dd>' + escapeHtml(snapshot.profileLabel) + '</dd></div>' +
          '<div><dt>Checked at</dt><dd class="hr-mono">' + escapeHtml(formatUtc(snapshot.startedAt) || '—') + '</dd></div>' +
          '<div><dt>Finished</dt><dd class="hr-mono">' + escapeHtml(formatUtc(snapshot.finishedAt) || '—') + '</dd></div>' +
          '<div><dt>Report ID</dt><dd class="hr-mono">' + escapeHtml(snapshot.investigationId || '—') + '</dd></div>' +
        '</dl>' +
        (snapshot.executiveSummary ? '<p class="hr-exec">' + escapeHtml(snapshot.executiveSummary) + '</p>' : '') +
      '</div>' +
    '</header>';
  }

  function buildPrintDocument(snapshot) {
    return '<div class="hr-print-doc">' +
      renderMasthead(snapshot) +
      renderFocusHtml(snapshot) +
      renderDetailCards(snapshot) +
      renderCoverageHtml(snapshot) +
      '<footer class="hr-print-foot">' + escapeHtml(snapshot.disclaimer) + '</footer>' +
    '</div>';
  }

  function buildMarkdown(snapshot) {
    var lines = [];
    var brand = snapshot.brand || {};
    lines.push('# Website Health Report: ' + snapshot.domain);
    lines.push('');
    if (brand.company) {
      lines.push('- **Prepared by:** ' + brand.company);
    }
    lines.push('- **Profile:** ' + snapshot.profileLabel);
    if (snapshot.startedAt) lines.push('- **Checked at:** ' + formatUtc(snapshot.startedAt));
    if (snapshot.finishedAt) lines.push('- **Finished:** ' + formatUtc(snapshot.finishedAt));
    if (snapshot.investigationId) lines.push('- **Report ID:** ' + snapshot.investigationId);
    lines.push('- **Overall status:** ' + snapshot.overallStatus);
    lines.push('');
    if (snapshot.executiveSummary) {
      lines.push('> ' + snapshot.executiveSummary);
      lines.push('');
    }
    lines.push('## Focus first');
    lines.push('');
    if (!snapshot.focus.length) {
      lines.push(snapshot.findingsCount === 0
        ? 'No issues found in completed checks.'
        : 'No confirmed high-priority actions from this check.');
      lines.push('');
    } else {
      snapshot.focus.forEach(function (item, i) {
        lines.push('### ' + (i + 1) + '. [' + severityLabel(item.severity).toUpperCase() + '] ' + titleFor(item));
        lines.push('- **Observation:** ' + observationFor(item));
        if (impactFor(item)) lines.push('- **Likely impact:** ' + impactFor(item));
        if (nextStepFor(item)) lines.push('- **Next step:** ' + nextStepFor(item));
        lines.push('- **Verify:** ' + verifyFor(item));
        lines.push('');
      });
    }
    if (snapshot.needsVerify.length) {
      lines.push('## Needs verification');
      lines.push('');
      snapshot.needsVerify.forEach(function (item) {
        lines.push('- **' + titleFor(item) + ':** ' + (observationFor(item) || 'Partial evidence'));
      });
      lines.push('');
    }
    lines.push('## Detailed findings');
    lines.push('');
    if (!snapshot.lists.all.length) {
      lines.push('No issues found in completed checks.');
      lines.push('');
    } else {
      snapshot.lists.all.forEach(function (item) {
        lines.push('### [' + severityLabel(item.severity).toUpperCase() + '] ' + titleFor(item));
        lines.push('- **Observation:** ' + observationFor(item));
        if (impactFor(item)) lines.push('- **Impact:** ' + impactFor(item));
        if (nextStepFor(item)) lines.push('- **Next step:** ' + nextStepFor(item));
        lines.push('- **Verify:** ' + verifyFor(item));
        lines.push('');
      });
    }
    var c = snapshot.coverage;
    lines.push('## What was checked');
    lines.push('');
    lines.push('- **Completed:** ' + c.completed);
    lines.push('- **Failed:** ' + c.failed);
    lines.push('- **Skipped:** ' + c.skipped);
    lines.push('- **Duration:** ' + formatDuration(snapshot.durationMs));
    lines.push('');
    lines.push('_' + snapshot.disclaimer + '_');
    lines.push('');
    return lines.join('\n');
  }

  /* ---------- UI wiring (browser only) ---------- */

  function ensureMounts() {
    var results = document.getElementById('inv-results');
    if (!results) return null;
    var branding = document.getElementById('inv-branding');
    if (!branding) {
      branding = document.createElement('div');
      branding.id = 'inv-branding';
      branding.className = 'inv-section';
      branding.setAttribute('aria-label', 'Report branding');
      results.insertBefore(branding, results.firstChild);
    }
    var focus = document.getElementById('inv-focus-first');
    if (!focus) {
      focus = document.createElement('div');
      focus.id = 'inv-focus-first';
      focus.className = 'inv-section';
      focus.setAttribute('aria-label', 'Focus first');
      var after = document.getElementById('inv-domains') || document.getElementById('inv-overview') || branding;
      if (after && after.nextSibling) results.insertBefore(focus, after.nextSibling);
      else results.appendChild(focus);
    }
    var exportBar = document.getElementById('inv-export-bar');
    if (!exportBar) {
      exportBar = document.createElement('div');
      exportBar.id = 'inv-export-bar';
      exportBar.className = 'inv-section';
      exportBar.setAttribute('aria-label', 'Export report');
      var checklist = document.getElementById('inv-checklist');
      if (checklist) results.insertBefore(exportBar, checklist);
      else results.appendChild(exportBar);
    }
    var printRoot = document.getElementById('inv-print-root');
    if (!printRoot) {
      printRoot = document.createElement('div');
      printRoot.id = 'inv-print-root';
      printRoot.className = 'hr-print-root';
      printRoot.setAttribute('aria-hidden', 'true');
      document.body.appendChild(printRoot);
    }
    return { branding: branding, focus: focus, exportBar: exportBar, printRoot: printRoot };
  }

  function renderBrandingPanel(mount, brand) {
    mount.innerHTML =
      '<div class="hr-brand-panel">' +
        '<div class="hr-brand-panel-head">' +
          '<h3 class="hr-brand-panel-title">White-label this report</h3>' +
          '<p class="hr-brand-panel-help">Add your company name and logo for Print / PDF. Stored only in this browser.</p>' +
        '</div>' +
        '<div class="hr-brand-fields">' +
          '<label class="hr-field">Company name' +
            '<input type="text" id="hr-company" maxlength="120" placeholder="Acme Security" value="' +
              escapeHtml(brand.company || '') + '">' +
          '</label>' +
          '<label class="hr-field">Logo (PNG or JPEG)' +
            '<input type="file" id="hr-logo" accept="image/png,image/jpeg">' +
          '</label>' +
          '<div class="hr-brand-actions">' +
            '<button type="button" class="hr-btn" id="hr-brand-apply">Apply</button>' +
            '<button type="button" class="hr-btn hr-btn-ghost" id="hr-brand-clear">Clear</button>' +
          '</div>' +
        '</div>' +
        '<div class="hr-brand-preview" id="hr-brand-preview">' +
          (brand.logoDataUrl ? '<img src="' + escapeHtml(brand.logoDataUrl) + '" alt="">' : '') +
          (brand.company ? '<span>' + escapeHtml(brand.company) + '</span>' : '<span class="hr-muted">No branding yet</span>') +
        '</div>' +
      '</div>';

    var fileInput = document.getElementById('hr-logo');
    var pendingLogo = brand.logoDataUrl || '';
    if (fileInput) {
      fileInput.addEventListener('change', function () {
        var file = fileInput.files && fileInput.files[0];
        if (!file) return;
        if (file.type !== 'image/png' && file.type !== 'image/jpeg') {
          alert('Please choose a PNG or JPEG logo.');
          fileInput.value = '';
          return;
        }
        if (file.size > 1.5 * 1024 * 1024) {
          alert('Logo must be under 1.5 MB.');
          fileInput.value = '';
          return;
        }
        var reader = new FileReader();
        reader.onload = function () {
          pendingLogo = String(reader.result || '');
          var prev = document.getElementById('hr-brand-preview');
          if (prev) {
            prev.innerHTML = '<img src="' + escapeHtml(pendingLogo) + '" alt=""><span>' +
              escapeHtml((document.getElementById('hr-company') || {}).value || 'Logo ready') + '</span>';
          }
        };
        reader.readAsDataURL(file);
      });
    }
    var applyBtn = document.getElementById('hr-brand-apply');
    if (applyBtn) {
      applyBtn.addEventListener('click', function () {
        var company = ((document.getElementById('hr-company') || {}).value || '').trim();
        var next = { company: company, logoDataUrl: pendingLogo };
        saveBrand(next);
        if (global.__invReport) enhanceReport(global.__invReport);
      });
    }
    var clearBtn = document.getElementById('hr-brand-clear');
    if (clearBtn) {
      clearBtn.addEventListener('click', function () {
        clearBrand();
        pendingLogo = '';
        if (fileInput) fileInput.value = '';
        if (global.__invReport) enhanceReport(global.__invReport);
        else renderBrandingPanel(mount, { company: '', logoDataUrl: '' });
      });
    }
  }

  function renderExportBar(mount) {
    mount.innerHTML =
      '<div class="hr-export-bar">' +
        '<div>' +
          '<h3 class="hr-export-title">Export</h3>' +
          '<p class="hr-export-help">Print opens your browser dialog — choose Save as PDF. Disable headers/footers there to omit the local URL.</p>' +
        '</div>' +
        '<div class="hr-export-actions">' +
          '<button type="button" class="hr-btn" id="hr-print">Open PDF</button>' +
          '<button type="button" class="hr-btn hr-btn-ghost" id="hr-copy-md">Copy Markdown</button>' +
          '<button type="button" class="hr-btn hr-btn-ghost" id="hr-dl-md">Download .md</button>' +
        '</div>' +
      '</div>';
    var printBtn = document.getElementById('hr-print');
    if (printBtn) printBtn.addEventListener('click', function () { openPdfInBrowser(printBtn); });
    var copyBtn = document.getElementById('hr-copy-md');
    if (copyBtn) copyBtn.addEventListener('click', function () { copyMarkdown(copyBtn); });
    var dlBtn = document.getElementById('hr-dl-md');
    if (dlBtn) dlBtn.addEventListener('click', function () { downloadMarkdown(); });
  }

  function currentSnapshot() {
    if (!global.__invReport) return null;
    return buildSnapshot(global.__invReport, loadBrand());
  }

  function enhanceReport(report) {
    var mounts = ensureMounts();
    if (!mounts) return;
    var brand = loadBrand();
    var snapshot = buildSnapshot(report, brand);
    global.__hrSnapshot = snapshot;
    renderBrandingPanel(mounts.branding, brand);
    mounts.focus.innerHTML = renderFocusHtml(snapshot) + renderCoverageHtml(snapshot);
    renderExportBar(mounts.exportBar);
    mounts.printRoot.innerHTML = buildPrintDocument(snapshot);

    // Strip nested export buttons from checklist (they move to export bar).
    var checklist = document.getElementById('inv-checklist');
    if (checklist) {
      checklist.querySelectorAll('.inv-export-actions').forEach(function (el) { el.remove(); });
    }
  }

  function printReport() {
    openPdfInBrowser();
  }

  function openPdfInBrowser(btn) {
    var snapshot = currentSnapshot();
    if (!snapshot) return;
    if (typeof global.html2pdf !== 'function') {
      alert('PDF library failed to load. Hard-refresh the page and try again.');
      return;
    }
    var mounts = ensureMounts();
    if (mounts) mounts.printRoot.innerHTML = buildPrintDocument(snapshot);
    var source = mounts && mounts.printRoot
      ? mounts.printRoot.querySelector('.hr-print-doc')
      : null;
    if (!source) return;

    var oldLabel = btn ? btn.textContent : '';
    if (btn) {
      btn.disabled = true;
      btn.textContent = 'Building PDF…';
    }

    // Clone into an off-screen but layout-visible host so html2canvas measures correctly.
    var host = document.createElement('div');
    host.className = 'hr-pdf-capture';
    host.setAttribute('aria-hidden', 'true');
    host.appendChild(source.cloneNode(true));
    document.body.appendChild(host);

    var filename = ((snapshot.domain || 'domain').replace(/[^a-z0-9.\-]/gi, '-') || 'domain') +
      '-health-report.pdf';
    var opt = {
      margin: [12, 12, 12, 12],
      filename: filename,
      image: { type: 'jpeg', quality: 0.96 },
      html2canvas: { scale: 2, useCORS: true, backgroundColor: '#ffffff', logging: false },
      jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' },
      pagebreak: { mode: ['css', 'legacy'], avoid: ['.hr-focus-item', '.hr-detail', '.hr-masthead'] }
    };

    global.html2pdf().set(opt).from(host.querySelector('.hr-print-doc')).toPdf().get('pdf').then(function (pdf) {
      var blob = pdf.output('blob');
      var url = URL.createObjectURL(blob);
      var win = window.open(url, '_blank');
      if (!win) {
        // Popup blocked — fall back to download so the user still gets a PDF.
        var a = document.createElement('a');
        a.href = url;
        a.download = filename;
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
      }
      setTimeout(function () { URL.revokeObjectURL(url); }, 60000);
    }).catch(function (err) {
      console.error(err);
      alert('Could not build the PDF. Try Download .md instead.');
    }).finally(function () {
      if (host.parentNode) host.parentNode.removeChild(host);
      if (btn) {
        btn.disabled = false;
        btn.textContent = oldLabel || 'Open PDF';
      }
    });
  }

  function copyMarkdown(btn) {
    var snapshot = currentSnapshot();
    if (!snapshot) return;
    var md = buildMarkdown(snapshot);
    if (navigator.clipboard && navigator.clipboard.writeText) {
      navigator.clipboard.writeText(md).then(function () {
        if (btn) {
          var old = btn.textContent;
          btn.textContent = 'Copied';
          setTimeout(function () { btn.textContent = old; }, 1600);
        }
      });
    }
  }

  function downloadMarkdown() {
    var snapshot = currentSnapshot();
    if (!snapshot) return;
    var domain = (snapshot.domain || 'domain').replace(/[^a-z0-9.\-]/gi, '-');
    var blob = new Blob([buildMarkdown(snapshot)], { type: 'text/markdown;charset=utf-8' });
    var url = URL.createObjectURL(blob);
    var a = document.createElement('a');
    a.href = url;
    a.download = domain + '-health-report.md';
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
    setTimeout(function () { URL.revokeObjectURL(url); }, 800);
  }

  function hookRender() {
    var prev = global.invRenderReport;
    if (typeof prev !== 'function') return;
    if (prev.__hrWrapped) return;
    function wrapped(report) {
      prev(report);
      try { enhanceReport(report); } catch (e) { console.error(e); }
    }
    wrapped.__hrWrapped = true;
    global.invRenderReport = wrapped;
    global.copyActionPlan = function (btn) { copyMarkdown(btn); };
    global.downloadMarkdownReport = function () { downloadMarkdown(); };
    global.printHealthReport = printReport;
  }

  global.SkyHealthReport = {
    buildSnapshot: buildSnapshot,
    buildIssueLists: buildIssueLists,
    buildFocusFirst: buildFocusFirst,
    coverageSummary: coverageSummary,
    buildMarkdown: buildMarkdown,
    buildPrintDocument: buildPrintDocument,
    orphanFindings: orphanFindings,
    formatUtc: formatUtc,
    loadBrand: loadBrand,
    saveBrand: saveBrand,
    clearBrand: clearBrand
  };

  if (global.document) {
    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', hookRender);
    } else {
      hookRender();
    }
  }
})(typeof window !== 'undefined' ? window : globalThis);
