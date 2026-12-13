#!/usr/bin/env node
/**
 * Renders the branded PDF report from fixtures with the vendored jsPDF build,
 * exactly as the browser does, and checks the result.
 *
 * Usage:
 *   node tests/health-report-pdf-test.mjs
 *   node tests/health-report-pdf-test.mjs --out /tmp/reports [--report run.json] [--logo logo.png] [--company "Acme"]
 */
import { readFileSync, writeFileSync, mkdirSync, existsSync } from 'node:fs';
import { dirname, join, basename, extname } from 'node:path';
import { fileURLToPath } from 'node:url';
import vm from 'node:vm';

const root = join(dirname(fileURLToPath(import.meta.url)), '..');
const assetDirs = [join(root, 'html/assets'), join(root, 'scripts/public-export/html/assets')];
const assets = assetDirs.find((d) => existsSync(join(d, 'health-report.js')) && existsSync(join(d, 'jspdf.umd.min.js')));
if (!assets) {
  console.error('health-report.js or jspdf.umd.min.js not found');
  process.exit(1);
}

const args = process.argv.slice(2);
function arg(name) {
  const i = args.indexOf(name);
  return i === -1 ? null : args[i + 1];
}
const outDir = arg('--out');
const extraReport = arg('--report');
const logoPath = arg('--logo');
const company = arg('--company') || 'Acme Security';

const sandbox = {
  console,
  atob,
  btoa,
  TextEncoder,
  TextDecoder,
  Uint8Array,
  ArrayBuffer,
  setTimeout,
  clearTimeout,
  navigator: { userAgent: 'node' },
};
sandbox.window = sandbox;
sandbox.self = sandbox;
sandbox.globalThis = sandbox;
vm.createContext(sandbox);
vm.runInContext(readFileSync(join(assets, 'jspdf.umd.min.js'), 'utf8'), sandbox);
vm.runInContext(readFileSync(join(assets, 'health-report.js'), 'utf8'), sandbox);

const HR = sandbox.SkyHealthReport;
const JsPDF = sandbox.jspdf && sandbox.jspdf.jsPDF;
if (!HR || typeof JsPDF !== 'function') {
  console.error('SkyHealthReport or jsPDF did not load');
  process.exit(1);
}

const fontFiles = {
  normal: 'Inter-Regular.ttf',
  medium: 'Inter-Medium.ttf',
  semibold: 'Inter-SemiBold.ttf',
  bold: 'Inter-Bold.ttf',
  mono: 'JetBrainsMono-Regular.ttf',
};
let fonts = null;
if (Object.values(fontFiles).every((f) => existsSync(join(assets, 'fonts', f)))) {
  fonts = {};
  for (const [k, f] of Object.entries(fontFiles)) fonts[k] = readFileSync(join(assets, 'fonts', f)).toString('base64');
}

let logoDataUrl = '';
if (logoPath) {
  const mime = extname(logoPath).toLowerCase() === '.png' ? 'image/png' : 'image/jpeg';
  logoDataUrl = `data:${mime};base64,${readFileSync(logoPath).toString('base64')}`;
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

const fixturesDir = join(root, 'tests/fixtures/health-reports');
const cases = ['clean.json', 'grouped.json', 'incomplete.json', 'orphan-fallback.json'].map((f) => ({
  name: basename(f, '.json'),
  report: JSON.parse(readFileSync(join(fixturesDir, f), 'utf8')),
}));
if (extraReport) {
  cases.push({ name: basename(extraReport, '.json'), report: JSON.parse(readFileSync(extraReport, 'utf8')) });
}
if (outDir) mkdirSync(outDir, { recursive: true });

for (const c of cases) {
  for (const branded of [false, true]) {
    const brand = branded ? { company, logoDataUrl } : { company: '', logoDataUrl: '' };
    const snap = HR.buildSnapshot(c.report, brand);
    const doc = HR.buildPdf(snap, JsPDF, { fonts });
    const pages = doc.getNumberOfPages();
    const bytes = Buffer.from(doc.output('arraybuffer'));
    const label = `${c.name}${branded ? ' (branded)' : ''}`;
    assert(bytes.subarray(0, 5).toString() === '%PDF-', `${label}: valid PDF header`);
    assert(pages >= 3, `${label}: cover plus at least two content pages (${pages})`);
    if (outDir) {
      const file = join(outDir, `${c.name}${branded ? '-branded' : ''}.pdf`);
      writeFileSync(file, bytes);
      console.log('   wrote', file);
    }
  }
}

assert(fonts !== null, 'bundled report fonts are present');
const fallback = HR.buildPdf(HR.buildSnapshot(cases[1].report, {}), JsPDF);
assert(Buffer.from(fallback.output('arraybuffer')).subarray(0, 5).toString() === '%PDF-', 'builds with Helvetica when fonts are missing');

const grouped = HR.buildSnapshot(cases[1].report, {});
const refs = grouped.lists.all.map((i) => i.ref);
assert(refs[0] === 'F-01' && new Set(refs).size === refs.length, 'finding refs are sequential and unique');
const sslItem = grouped.lists.all.find((i) => i.data && i.data.concept_id === 'ssl_certificate');
assert(sslItem && HR.titleFor(sslItem) === 'TLS Certificate Validity', 'individual titles come from the label map');

if (failed) {
  console.error(`\n${failed} assertion(s) failed`);
  process.exit(1);
}
console.log('\nAll health-report PDF checks passed');
