#!/usr/bin/env node
/**
 * Fixture tests for the public branded report model (SkyHealthReport).
 * Usage: node tests/health-report-model-test.mjs
 */
import { readFileSync } from 'node:fs';
import { dirname, join } from 'node:path';
import { fileURLToPath, pathToFileURL } from 'node:url';
import vm from 'node:vm';

const root = join(dirname(fileURLToPath(import.meta.url)), '..');
const jsCandidates = [
  join(root, 'html/assets/health-report.js'),
  join(root, 'scripts/public-export/html/assets/health-report.js'),
];
const jsPath = jsCandidates.find((p) => {
  try { readFileSync(p); return true; } catch { return false; }
});
if (!jsPath) {
  console.error('health-report.js not found');
  process.exit(1);
}
const fixturesDir = join(root, 'tests/fixtures/health-reports');

const sandbox = { console, globalThis: {} };
sandbox.window = sandbox;
sandbox.globalThis = sandbox;
vm.createContext(sandbox);
vm.runInContext(readFileSync(jsPath, 'utf8'), sandbox);

const HR = sandbox.SkyHealthReport;
if (!HR) {
  console.error('SkyHealthReport not defined');
  process.exit(1);
}

function load(name) {
  return JSON.parse(readFileSync(join(fixturesDir, name), 'utf8'));
}

let failed = 0;
function assert(cond, msg) {
  if (!cond) {
    failed += 1;
    console.error('FAIL:', msg);
  } else {
    console.log('ok:', msg);
  }
}

const clean = HR.buildSnapshot(load('clean.json'), { company: '', logoDataUrl: '' });
assert(clean.focus.length === 0, 'clean report has empty Focus first');
assert(clean.findingsCount === 0, 'clean report findingsCount is 0');
assert(clean.coverage.completed === 11, 'clean report completed=11');
assert(clean.coverage.failed === 0 && clean.coverage.skipped === 0, 'clean report no gaps');
assert(clean.startedAt === '2026-12-13T10:00:00Z', 'uses check start time, not export time');
assert(HR.buildMarkdown(clean).includes('No issues found in completed checks'), 'markdown empty-state wording');

const grouped = HR.buildSnapshot(load('grouped.json'), { company: 'Acme Security', logoDataUrl: '' });
assert(grouped.focus.length === 3, 'grouped focus capped at 3');
assert(grouped.focus[0].severity === 'critical' || grouped.focus[0].severity === 'high', 'focus leads with severe items');
assert(grouped.brand.company === 'Acme Security', 'brand company preserved');
assert(HR.buildMarkdown(grouped).includes('Prepared by:** Acme Security'), 'markdown includes prepared by');
assert(HR.buildPrintDocument(grouped).includes('Website Health Report'), 'print doc has title');
assert(HR.buildPrintDocument(grouped).includes('Acme Security'), 'print doc includes company');

const incomplete = HR.buildSnapshot(load('incomplete.json'), {});
assert(incomplete.coverage.failed === 2, 'incomplete failed count');
assert(incomplete.coverage.skipped === 1, 'incomplete skipped count');
assert(incomplete.needsVerify.length >= 1, 'partial confidence goes to Needs verification');
assert(incomplete.focus.every((i) => (i.data && i.data.confidence) !== 'partial'), 'focus excludes partial');

const orphan = HR.buildSnapshot(load('orphan-fallback.json'), {});
const titles = orphan.lists.all.map((i) => i.type).sort();
assert(titles.includes('orphan'), 'orphan findings preserved in lists');
assert(orphan.focus.some((i) => i.type === 'orphan' || (i.data && i.data.finding_id === 'custom_legacy_issue') || i.severity === 'critical'), 'critical orphan can enter focus');
assert(orphan.lists.all.length >= 2, 'no findings lost when one lacks SIE narrative');

const dupReport = load('grouped.json');
dupReport.intelligence.individual_findings.push({
  finding_id: 'ssl_invalid',
  concept_id: 'ssl_certificate',
  name: 'TLS certificate',
  what_happened: 'Certificate hostname mismatch.',
  what_to_do: 'Install a certificate that covers shop.example.',
  confidence: 'confirmed'
});
const dupSnap = HR.buildSnapshot(dupReport, {});
assert(dupSnap.focus.length <= 3, 'duplicate titles do not inflate focus beyond cap');
const focusKeys = dupSnap.focus.map((i) => `${i.data && (i.data.group_as || i.data.name || i.data.what_happened)}`);
assert(new Set(focusKeys).size === focusKeys.length, 'focus items are distinct');

if (failed) {
  console.error(`\n${failed} assertion(s) failed`);
  process.exit(1);
}
console.log('\nAll health-report model fixtures passed');
