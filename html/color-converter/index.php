<?php
$noindex = true;
$is_tool_page = true;
$active_tool = 'color-converter';
$current_slug = 'tools';
$page_title = 'Free Color Converter — HEX RGB HSL — sky-health-check';
$page_desc = 'Convert colors between HEX, RGB, HSL, and HWB formats instantly. Get contrast ratios, complementary colors, and CSS values ready to copy. Free, runs in your browser.';
$page_url = 'https://www.example.com/color-converter/';
$canonical = 'https://www.example.com/color-converter/';
$jsonld = '{"@context":"https://schema.org","@type":"WebApplication","name":"Free Color Converter","url":"https://www.example.com/color-converter/","description":"Convert colors between HEX, RGB, HSL, and HWB formats instantly. Get contrast ratios, complementary colors, and CSS values. Free, runs in your browser.","applicationCategory":"UtilitiesApplication","operatingSystem":"Any","offers":{"@type":"Offer","price":"0","priceCurrency":"USD"},"provider":{"@type":"Organization","name":"sky-health-check","url":"https://www.example.com"}}';
?>
<?php
$faq_data = [
  ['q' => "What color formats does this tool support?", 'a' => "You can convert between HEX, RGB, HSL, and RGBA color formats. Enter a value in any format and get conversions to all others."],
  ['q' => "Can I preview colors before converting?", 'a' => "Yes. The tool shows a live color preview swatch so you can verify the exact color before copying the converted value."],
  ['q' => "Why would I need to convert color formats?", 'a' => "Different environments use different formats: CSS uses HEX/RGB/HSL, design tools may use HSL, and some APIs require specific formats."],
];
?>
<?php include '../_includes/head.php'; ?>
<?php include '../_includes/faq-schema.php'; ?>


<div class="breadcrumb"><a href="/">Home</a><span>›</span> <a href="/tools/">Tools</a><span>›</span> Color Converter</div>

<div class="tool-content-wrapper"><div class="tool-content">
  <a href="/" class="tool-back"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg> All Tools</a>
  <div class="tool-header"><h2><span class="th-icon tc3"><svg class="ico" aria-hidden="true" focusable="false"><use href="#i-ssl"/></svg></span> Color Converter</h2><p class="subtitle">Convert colors between HEX, RGB, HSL, and HWB. Instant sync, contrast checker, and complementary colors.</p></div>
<div class="tool-desc">
<p>Different color models serve different purposes. <strong>HEX</strong> is the standard web format — every CSS color property accepts it. <strong>RGB</strong> describes color as red, green, and blue light values (how screens actually display color). <strong>HSL</strong> (Hue, Saturation, Lightness) is more intuitive for design — adjusting lightness or hue is straightforward compared to tweaking RGB channels.</p>
<p>Use cases: converting designer color specs to CSS, generating color palettes, checking <strong>WCAG contrast ratios</strong> for accessibility compliance, finding complementary/analogous colors for harmonious designs, and getting CSS-ready values to paste into stylesheets.</p>
</div>

  <div class="color-preview-section">
    <div class="color-preview" id="color-preview" style="background:#6c63ff">
      <input type="color" id="color-picker" value="#6c63ff" class="color-picker-input">
      <div class="color-picker-label">Click to pick</div>
    </div>
    <div class="color-name-wrap">
      <span class="color-named" id="color-named">Medium Purple</span>
    </div>
  </div>

  <div class="color-inputs">
    <div class="color-input-card">
      <h3>HEX</h3>
      <div class="hex-input-wrap">
        <span class="hash-prefix">#</span>
        <input type="text" id="hex-input" class="ci-text" value="6c63ff" maxlength="6" spellcheck="false" autocomplete="off">
      </div>
    </div>
    <div class="color-input-card">
      <h3>RGB</h3>
      <div class="rgb-row">
        <label class="rgb-label"><span>R</span><input type="number" id="rgb-r" class="ci-num" min="0" max="255" value="108"></label>
        <label class="rgb-label"><span>G</span><input type="number" id="rgb-g" class="ci-num" min="0" max="255" value="99"></label>
        <label class="rgb-label"><span>B</span><input type="number" id="rgb-b" class="ci-num" min="0" max="255" value="255"></label>
      </div>
    </div>
    <div class="color-input-card">
      <h3>HSL</h3>
      <div class="hsl-row">
        <label class="hsl-label"><span>H</span><input type="number" id="hsl-h" class="ci-num" min="0" max="360" value="243"><small>°</small></label>
        <label class="hsl-label"><span>S</span><input type="number" id="hsl-s" class="ci-num" min="0" max="100" value="100"><small>%</small></label>
        <label class="hsl-label"><span>L</span><input type="number" id="hsl-l" class="ci-num" min="0" max="100" value="69"><small>%</small></label>
      </div>
    </div>
  </div>

  <div class="color-output-section">
    <h3>CSS Values</h3>
    <div class="color-output-list">
      <div class="color-output-row">
        <span class="co-label">HEX</span>
        <code class="co-value" id="out-hex">#6c63ff</code>
        <button class="hash-copy" onclick="copyVal('out-hex',this)" title="Copy"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg><span class="copy-label">Copy</span></button>
      </div>
      <div class="color-output-row">
        <span class="co-label">RGB</span>
        <code class="co-value" id="out-rgb">rgb(108, 99, 255)</code>
        <button class="hash-copy" onclick="copyVal('out-rgb',this)" title="Copy"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg><span class="copy-label">Copy</span></button>
      </div>
      <div class="color-output-row">
        <span class="co-label">HSL</span>
        <code class="co-value" id="out-hsl">hsl(243, 100%, 69%)</code>
        <button class="hash-copy" onclick="copyVal('out-hsl',this)" title="Copy"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg><span class="copy-label">Copy</span></button>
      </div>
      <div class="color-output-row">
        <span class="co-label">HWB</span>
        <code class="co-value" id="out-hwb">hwb(243 39% 0%)</code>
        <button class="hash-copy" onclick="copyVal('out-hwb',this)" title="Copy"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg><span class="copy-label">Copy</span></button>
      </div>
    </div>
  </div>

  <div class="color-palette-section">
    <h3>Color Relationships</h3>
    <div class="color-palette-grid">
      <div class="palette-card">
        <div class="palette-label">Complementary</div>
        <div class="palette-swatches" id="complementary"></div>
      </div>
      <div class="palette-card">
        <div class="palette-label">Analogous</div>
        <div class="palette-swatches" id="analogous"></div>
      </div>
    </div>
  </div>

  <div class="color-contrast-section">
    <h3>Contrast Ratios</h3>
    <div class="contrast-grid">
      <div class="contrast-card">
        <div class="contrast-swatch" id="contrast-white" style="background:#6c63ff;color:#ffffff">
          <span>Aa</span>
        </div>
        <div class="contrast-info">
          <span class="contrast-ratio" id="cr-white">4.58:1</span>
          <span class="contrast-grade" id="cg-white">AA Large</span>
        </div>
      </div>
      <div class="contrast-card">
        <div class="contrast-swatch" id="contrast-black" style="background:#6c63ff;color:#000000">
          <span>Aa</span>
        </div>
        <div class="contrast-info">
          <span class="contrast-ratio" id="cr-black">4.58:1</span>
          <span class="contrast-grade" id="cg-black">AA Large</span>
        </div>
      </div>
    </div>
  </div>

<style>
.color-preview-section{margin-bottom:1.5rem;text-align:center}
.color-preview{width:100%;height:140px;border-radius:12px;position:relative;display:flex;align-items:center;justify-content:center;border:1px solid var(--border);transition:background .15s}
.color-picker-input{position:absolute;inset:0;width:100%;height:100%;opacity:0;cursor:pointer;border:none}
.color-picker-label{color:rgba(255,255,255,.6);font-size:.85rem;pointer-events:none;text-shadow:0 1px 3px rgba(0,0,0,.5)}
.color-name-wrap{margin-top:.75rem;font-size:.9rem;color:var(--text2)}
.color-named{color:var(--cyan);font-weight:600}

.color-inputs{display:grid;grid-template-columns:repeat(3,1fr);gap:1rem;margin-bottom:1.5rem}
@media(max-width:700px){.color-inputs{grid-template-columns:1fr}}
.color-input-card{background:var(--surface);border:1px solid var(--border);border-radius:8px;padding:1rem}
.color-input-card h3{font-size:.85rem;color:var(--text2);margin:0 0 .75rem;font-weight:600;text-transform:uppercase;letter-spacing:.5px}

.hex-input-wrap{display:flex;align-items:center;background:var(--surface2);border:1px solid var(--border);border-radius:6px;overflow:hidden;transition:border-color .2s}
.hex-input-wrap:focus-within{border-color:var(--cyan)}
.hash-prefix{padding:0 .5rem;color:var(--text2);font-family:'JetBrains Mono',monospace;font-size:1rem}
.ci-text{flex:1;background:none;border:none;padding:.6rem .5rem;font-family:'JetBrains Mono',monospace;font-size:.95rem;color:var(--text);outline:none;text-transform:uppercase;width:0}

.rgb-row,.hsl-row{display:flex;flex-direction:column;gap:.5rem}
.rgb-label,.hsl-label{display:flex;align-items:center;gap:.5rem}
.rgb-label span,.hsl-label span{width:16px;font-size:.75rem;font-weight:700;color:var(--text2);flex-shrink:0}
.hsl-label small{font-size:.7rem;color:var(--text2);flex-shrink:0}
.ci-num{flex:1;background:var(--surface2);border:1px solid var(--border);border-radius:6px;padding:.5rem .6rem;font-family:'JetBrains Mono',monospace;font-size:.9rem;color:var(--text);outline:none;transition:border-color .2s;-moz-appearance:textfield}
.ci-num:focus{border-color:var(--cyan)}
.ci-num::-webkit-inner-spin-button,.ci-num::-webkit-outer-spin-button{-webkit-appearance:none}

.color-output-section,.color-palette-section,.color-contrast-section{margin-bottom:1.5rem}
.color-output-section h3,.color-palette-section h3,.color-contrast-section h3{font-size:.85rem;color:var(--text2);margin:0 0 .75rem;font-weight:600;text-transform:uppercase;letter-spacing:.5px}
.color-output-list{display:flex;flex-direction:column;gap:.5rem}
.color-output-row{display:flex;align-items:center;gap:.75rem;background:var(--surface);border:1px solid var(--border);border-radius:8px;padding:.6rem .75rem}
.co-label{font-size:.78rem;color:var(--text2);font-weight:600;min-width:40px;text-transform:uppercase}
.co-value{flex:1;font-family:'JetBrains Mono',monospace;font-size:.85rem;color:var(--text);background:none;border:none;padding:0;overflow:hidden;text-overflow:ellipsis}
.hash-copy{display:flex;align-items:center;gap:4px;background:none;border:1px solid var(--border);color:var(--text2);padding:5px 10px;border-radius:6px;cursor:pointer;font-size:.78rem;transition:.2s;white-space:nowrap;flex-shrink:0}
.hash-copy:hover{color:var(--cyan2);border-color:var(--cyan)}

.color-palette-grid{display:grid;grid-template-columns:1fr 1fr;gap:1rem}
@media(max-width:700px){.color-palette-grid{grid-template-columns:1fr}}
.palette-card{background:var(--surface);border:1px solid var(--border);border-radius:8px;padding:.75rem}
.palette-label{font-size:.75rem;color:var(--text2);margin-bottom:.5rem;font-weight:600}
.palette-swatches{display:flex;gap:.5rem}
.palette-swatch{flex:1;height:50px;border-radius:6px;border:1px solid var(--border);position:relative;cursor:pointer;transition:transform .15s}
.palette-swatch:hover{transform:scale(1.05)}
.palette-swatch-tip{position:absolute;bottom:4px;left:50%;transform:translateX(-50%);font-size:.65rem;color:#fff;background:rgba(0,0,0,.6);padding:1px 5px;border-radius:3px;white-space:nowrap;pointer-events:none}

.contrast-grid{display:grid;grid-template-columns:1fr 1fr;gap:1rem}
@media(max-width:700px){.contrast-grid{grid-template-columns:1fr}}
.contrast-card{background:var(--surface);border:1px solid var(--border);border-radius:8px;overflow:hidden}
.contrast-swatch{padding:1.25rem;text-align:center;font-size:1.5rem;font-weight:700;font-family:serif}
.contrast-info{padding:.6rem .75rem;display:flex;justify-content:space-between;align-items:center}
.contrast-ratio{font-weight:700;font-size:.95rem;color:var(--text)}
.contrast-grade{font-size:.75rem;padding:2px 8px;border-radius:4px;font-weight:600}
.cg-pass{background:var(--green-dim);color:var(--green)}
.cg-warn{background:var(--amber-dim);color:var(--amber)}
.cg-fail{background:var(--rose-dim);color:var(--rose)}
</style>

<script>
// CSS named colors (subset of 148)
const CSS_COLORS={aliceblue:[240,248,255],antiquewhite:[250,235,215],aqua:[0,255,255],aquamarine:[127,255,212],azure:[240,255,255],beige:[245,245,220],bisque:[255,228,196],black:[0,0,0],blanchedalmond:[255,235,205],blue:[0,0,255],blueviolet:[138,43,226],brown:[165,42,42],burlywood:[222,184,135],cadetblue:[95,158,160],chartreuse:[127,255,0],chocolate:[210,105,30],coral:[255,127,80],cornflowerblue:[100,149,237],cornsilk:[255,248,220],crimson:[220,20,60],cyan:[0,255,255],darkblue:[0,0,139],darkcyan:[0,139,139],darkgoldenrod:[184,134,11],darkgray:[169,169,169],darkgreen:[0,100,0],darkgrey:[169,169,169],darkkhaki:[189,183,107],darkmagenta:[139,0,139],darkolivegreen:[85,107,47],darkorange:[255,140,0],darkorchid:[153,50,204],darkred:[139,0,0],darksalmon:[233,150,122],darkseagreen:[143,188,143],darkslateblue:[72,61,139],darkslategray:[47,79,79],darkslategrey:[47,79,79],darkturquoise:[0,206,209],darkviolet:[148,0,211],deeppink:[255,20,147],deepskyblue:[0,191,255],dimgray:[105,105,105],dimgrey:[105,105,105],dodgerblue:[30,144,255],firebrick:[178,34,34],floralwhite:[255,250,240],forestgreen:[34,139,34],fuchsia:[255,0,255],gainsboro:[220,220,220],ghostwhite:[248,248,255],gold:[255,215,0],goldenrod:[218,165,32],gray:[128,128,128],green:[0,128,0],greenyellow:[173,255,47],grey:[128,128,128],honeydew:[240,255,240],hotpink:[255,105,180],indianred:[205,92,92],indigo:[75,0,130],ivory:[255,255,240],khaki:[240,230,140],lavender:[230,230,250],lavenderblush:[255,240,245],lawngreen:[124,252,0],lemonchiffon:[255,250,205],lightblue:[173,216,230],lightcoral:[240,128,128],lightcyan:[224,255,255],lightgoldenrodyellow:[250,250,210],lightgray:[211,211,211],lightgreen:[144,238,144],lightgrey:[211,211,211],lightpink:[255,182,193],lightsalmon:[255,160,122],lightseagreen:[32,178,170],lightskyblue:[135,206,250],lightslategray:[119,136,153],lightslategrey:[119,136,153],lightsteelblue:[176,196,222],lightyellow:[255,255,224],lime:[0,255,0],limegreen:[50,205,50],linen:[250,240,230],magenta:[255,0,255],maroon:[128,0,0],mediumaquamarine:[102,205,170],mediumblue:[0,0,205],mediumorchid:[186,85,211],mediumpurple:[147,112,219],mediumseagreen:[60,179,113],mediumslateblue:[123,104,238],mediumspringgreen:[0,250,154],mediumturquoise:[72,209,204],mediumvioletred:[199,21,133],midnightblue:[25,25,112],mintcream:[245,255,250],mistyrose:[255,228,225],moccasin:[255,228,181],navajowhite:[255,222,173],navy:[0,0,128],oldlace:[253,245,230],olive:[128,128,0],olivedrab:[107,142,35],orange:[255,165,0],orangered:[255,69,0],orchid:[218,112,214],palegoldenrod:[238,232,170],palegreen:[152,251,152],paleturquoise:[175,238,238],palevioletred:[219,112,147],papayawhip:[255,239,213],peachpuff:[255,218,185],peru:[205,133,63],pink:[255,192,203],plum:[221,160,221],powderblue:[176,224,230],purple:[128,0,128],rebeccapurple:[102,51,153],red:[255,0,0],rosybrown:[188,143,143],royalblue:[65,105,225],saddlebrown:[139,69,19],salmon:[250,128,114],sandybrown:[244,164,96],seagreen:[46,139,87],seashell:[255,245,238],sienna:[160,82,45],silver:[192,192,192],skyblue:[135,206,235],slateblue:[106,90,205],slategray:[112,128,144],slategrey:[112,128,144],snow:[255,250,250],springgreen:[0,255,127],steelblue:[70,130,180],tan:[210,180,140],teal:[0,128,128],thistle:[216,191,216],tomato:[255,99,71],turquoise:[64,224,208],violet:[238,130,238],wheat:[245,222,179],white:[255,255,255],whitesmoke:[245,245,245],yellow:[255,255,0],yellowgreen:[154,205,50]};

const $ = id => document.getElementById(id);

function hexToRgb(hex) {
  hex = hex.replace(/^#/,'');
  if (hex.length === 3) hex = hex.split('').map(c => c+c).join('');
  if (hex.length !== 6 || !/^[0-9a-fA-F]{6}$/.test(hex)) return null;
  return { r: parseInt(hex.slice(0,2),16), g: parseInt(hex.slice(2,4),16), b: parseInt(hex.slice(4,6),16) };
}

function rgbToHex(r,g,b) {
  return [r,g,b].map(c => Math.max(0,Math.min(255,Math.round(c))).toString(16).padStart(2,'0')).join('');
}

function rgbToHsl(r,g,b) {
  r/=255; g/=255; b/=255;
  const max=Math.max(r,g,b), min=Math.min(r,g,b), l=(max+min)/2;
  let h,s;
  if(max===min){h=s=0}else{
    const d=max-min;
    s=l>.5?d/(2-max-min):d/(max+min);
    switch(max){case r:h=((g-b)/d+(g<b?6:0))/6;break;case g:h=((b-r)/d+2)/6;break;case b:h=((r-g)/d+4)/6;break}
  }
  return {h:Math.round(h*360),s:Math.round(s*100),l:Math.round(l*100)};
}

function hslToRgb(h,s,l) {
  h/=360; s/=100; l/=100;
  let r,g,b;
  if(s===0){r=g=b=l}else{
    const hue2rgb=(p,q,t)=>{if(t<0)t+=1;if(t>1)t-=1;if(t<1/6)return p+(q-p)*6*t;if(t<1/2)return q;if(t<2/3)return p+(q-p)*(2/3-t)*6;return p};
    const q=l<.5?l*(1+s):l+s-l*s, p=2*l-q;
    r=hue2rgb(p,q,h+1/3);g=hue2rgb(p,q,h);b=hue2rgb(p,q,h-1/3);
  }
  return {r:Math.round(r*255),g:Math.round(g*255),b:Math.round(b*255)};
}

function rgbToHwb(r,g,b) {
  const hsl = rgbToHsl(r,g,b);
  const w = Math.min(r,g,b)/255;
  const bk = 1 - Math.max(r,g,b)/255;
  return {h:hsl.h, w:Math.round(w*100), b:Math.round(bk*100)};
}

function relativeLuminance(r,g,b) {
  const srgb = [r,g,b].map(c => { c/=255; return c<=.03928 ? c/12.92 : Math.pow((c+.055)/1.055, 2.4); });
  return .2126*srgb[0] + .7152*srgb[1] + .0722*srgb[2];
}

function contrastRatio(l1,l2) {
  const lighter = Math.max(l1,l2), darker = Math.min(l1,l2);
  return (lighter+.05)/(darker+.05);
}

function closestNamedColor(r,g,b) {
  let minDist = Infinity, closest = '';
  for (const [name, [cr,cg,cb]] of Object.entries(CSS_COLORS)) {
    const d = (r-cr)**2 + (g-cg)**2 + (b-cb)**2;
    if (d < minDist) { minDist = d; closest = name; }
  }
  return closest;
}

function getContrastGrade(ratio) {
  if (ratio >= 7) return {text:'AAA',cls:'cg-pass'};
  if (ratio >= 4.5) return {text:'AA',cls:'cg-pass'};
  if (ratio >= 3) return {text:'AA Large',cls:'cg-warn'};
  return {text:'Fail',cls:'cg-fail'};
}

let updating = false;

function updateFromHex(source) {
  if (updating) return;
  updating = true;
  const hex = $('hex-input').value.replace(/^#/,'');
  const rgb = hexToRgb(hex);
  if (!rgb) { updating = false; return; }
  $('rgb-r').value = rgb.r;
  $('rgb-g').value = rgb.g;
  $('rgb-b').value = rgb.b;
  const hsl = rgbToHsl(rgb.r, rgb.g, rgb.b);
  $('hsl-h').value = hsl.h;
  $('hsl-s').value = hsl.s;
  $('hsl-l').value = hsl.l;
  updateDisplay(rgb);
  updating = false;
}

function updateFromRgb(source) {
  if (updating) return;
  updating = true;
  const r = Math.max(0,Math.min(255,parseInt($('rgb-r').value)||0));
  const g = Math.max(0,Math.min(255,parseInt($('rgb-g').value)||0));
  const b = Math.max(0,Math.min(255,parseInt($('rgb-b').value)||0));
  $('hex-input').value = rgbToHex(r,g,b);
  const hsl = rgbToHsl(r,g,b);
  $('hsl-h').value = hsl.h;
  $('hsl-s').value = hsl.s;
  $('hsl-l').value = hsl.l;
  updateDisplay({r,g,b});
  updating = false;
}

function updateFromHsl(source) {
  if (updating) return;
  updating = true;
  const h = Math.max(0,Math.min(360,parseInt($('hsl-h').value)||0));
  const s = Math.max(0,Math.min(100,parseInt($('hsl-s').value)||0));
  const l = Math.max(0,Math.min(100,parseInt($('hsl-l').value)||0));
  const rgb = hslToRgb(h,s,l);
  $('rgb-r').value = rgb.r;
  $('rgb-g').value = rgb.g;
  $('rgb-b').value = rgb.b;
  $('hex-input').value = rgbToHex(rgb.r,rgb.g,rgb.b);
  updateDisplay(rgb);
  updating = false;
}

function updateDisplay(rgb) {
  const hex = '#' + rgbToHex(rgb.r, rgb.g, rgb.b);
  const hsl = rgbToHsl(rgb.r, rgb.g, rgb.b);
  const hwb = rgbToHwb(rgb.r, rgb.g, rgb.b);
  const named = closestNamedColor(rgb.r, rgb.g, rgb.b);

  $('color-preview').style.background = hex;
  $('color-picker').value = hex.length === 7 ? hex : '#000000';
  $('color-named').textContent = named;

  $('out-hex').textContent = hex;
  $('out-rgb').textContent = `rgb(${rgb.r}, ${rgb.g}, ${rgb.b})`;
  $('out-hsl').textContent = `hsl(${hsl.h}, ${hsl.s}%, ${hsl.l}%)`;
  $('out-hwb').textContent = `hwb(${hwb.h} ${hwb.w}% ${hwb.b}%)`;

  // Complementary
  const compRgb = hslToRgb((hsl.h+180)%360, hsl.s, hsl.l);
  const compHex = '#' + rgbToHex(compRgb.r, compRgb.g, compRgb.b);
  $('complementary').innerHTML = buildSwatch(hex, hex) + buildSwatch(compHex, compHex);

  // Analogous (+/-30°)
  const a1 = hslToRgb((hsl.h-30+360)%360, hsl.s, hsl.l);
  const a2 = hslToRgb((hsl.h+30)%360, hsl.s, hsl.l);
  const a1hex = '#' + rgbToHex(a1.r, a1.g, a1.b);
  const a2hex = '#' + rgbToHex(a2.r, a2.g, a2.b);
  $('analogous').innerHTML = buildSwatch(a1hex, a1hex) + buildSwatch(hex, hex) + buildSwatch(a2hex, a2hex);

  // Contrast
  const lum = relativeLuminance(rgb.r, rgb.g, rgb.b);
  const lumW = relativeLuminance(255,255,255);
  const lumB = relativeLuminance(0,0,0);
  const crW = contrastRatio(lum, lumW);
  const crB = contrastRatio(lum, lumB);

  $('contrast-white').style.background = hex;
  $('contrast-black').style.background = hex;
  $('cr-white').textContent = crW.toFixed(2) + ':1';
  $('cr-black').textContent = crB.toFixed(2) + ':1';

  const gW = getContrastGrade(crW), gB = getContrastGrade(crB);
  $('cg-white').textContent = gW.text;
  $('cg-white').className = 'contrast-grade ' + gW.cls;
  $('cg-black').textContent = gB.text;
  $('cg-black').className = 'contrast-grade ' + gB.cls;
}

function buildSwatch(color, label) {
  return '<div class="palette-swatch" style="background:'+color+'" onclick="navigator.clipboard.writeText(\''+color+'\')" title="'+label+'"><span class="palette-swatch-tip">'+label+'</span></div>';
}

$('hex-input').addEventListener('input', updateFromHex);
['rgb-r','rgb-g','rgb-b'].forEach(id => $(id).addEventListener('input', updateFromRgb));
['hsl-h','hsl-s','hsl-l'].forEach(id => $(id).addEventListener('input', updateFromHsl));

$('color-picker').addEventListener('input', function() {
  const hex = this.value.replace('#','');
  $('hex-input').value = hex;
  updateFromHex();
});

function copyVal(id, btn) {
  const val = $(id).textContent;
  navigator.clipboard.writeText(val).then(() => {
    const label = btn.querySelector('.copy-label');
    label.textContent = 'Copied!';
    setTimeout(() => label.textContent = 'Copy', 1500);
  });
}

// Init
updateFromHex();
</script>

<?php $share_tool_name = 'Color Converter'; ?>
<?php include "../_includes/share-button.php"; ?>
</div>
<?php include "../_includes/tool-sidebar.php"; ?>
</div><!-- /tool-content-wrapper -->

<?php include "../_includes/footer.php"; ?>
