<?php require_once __DIR__ . '/site-config.php'; ?>
<div class="footer">
  <div class="footer-inner">
    <div class="footer-brand">
      <span class="footer-logo"><svg class="ico ico-logo" aria-hidden="true" focusable="false"><use href="#i-logo"/></svg> sky-health-check</span>
      <span class="footer-tagline">Passive website health checks. Results are not stored.</span>
    </div>
    <div class="footer-cols">
      <div class="footer-col">
        <h4>Navigation</h4>
        <a href="/">Home</a>
        <a href="/website-investigation/">Check a website</a>
        <a href="/about/">About</a>
        <a href="mailto:<?php echo htmlspecialchars(SKYAI_CONTACT_EMAIL, ENT_QUOTES); ?>">Contact</a>
      </div>
      <div class="footer-col">
        <h4>Legal</h4>
        <a href="/privacy-policy/">Privacy Policy</a>
        <a href="/terms/">Terms of Service</a>
      </div>
    </div>
    <div class="footer-bottom">
      <span>© <?php echo date('Y'); ?> sky-health-check — Health checks are not stored. A name map is kept for about two hours.</span>
      <span class="footer-made">Open source website health checker.</span>
    </div>
  </div>
</div>
<script>
function toggleTheme(){const r=document.documentElement;const isLight=r.classList.toggle('light');localStorage.setItem('theme',isLight?'light':'dark');const meta=document.getElementById('theme-color-meta')||document.querySelector('meta[name="theme-color"]');if(meta)meta.setAttribute('content',isLight?'#fafbfc':'#0a0a0c')}
(function(){const isLight=document.documentElement.classList.contains('light');const meta=document.getElementById('theme-color-meta')||document.querySelector('meta[name="theme-color"]');if(meta)meta.setAttribute('content',isLight?'#fafbfc':'#0a0a0c')})();
function toggleMobileMenu(){document.getElementById('mobileMenu').classList.toggle('open');document.getElementById('hamburger').classList.toggle('open')}
function closeMobileMenu(){document.getElementById('mobileMenu').classList.remove('open');document.getElementById('hamburger').classList.remove('open')}
document.addEventListener('click',function(e){const m=document.getElementById('mobileMenu');const h=document.getElementById('hamburger');if(m&&m.classList.contains('open')&&!m.contains(e.target)&&!h.contains(e.target)){closeMobileMenu()}});
function pickExample(inputId,val,runFn){const el=document.getElementById(inputId);if(!el)return;el.value=val;if(typeof runFn==='function')runFn()}
function toggleFaq(el){const open=el.parentElement.classList.toggle('open');el.setAttribute('aria-expanded',open?'true':'false')}
function copyText(text,btn){if(navigator.clipboard&&navigator.clipboard.writeText){navigator.clipboard.writeText(text).then(function(){if(btn){const old=btn.innerHTML;btn.innerHTML='<svg class="ico" aria-hidden="true"><use href="#i-check"/></svg> Copied';setTimeout(function(){btn.innerHTML=old},1500)}})}}
</script>
<!-- Keyboard Shortcuts -->
<script>
(function(){
function findRunButton(){
  var btns=document.querySelectorAll('button, input[type="submit"]');
  var patterns=/(?:check|scan|lookup|generate|test|decode|convert|run|submit|start|calculate|go|inspect|validate|ping|trace|find|lookup|resolve|encode|format|analyze)/i;
  for(var i=0;i<btns.length;i++){
    var b=btns[i];
    if(b.offsetParent===null)continue;
    var txt=(b.textContent||b.value||'').trim();
    if(patterns.test(txt))return b;
  }
  return null;
}

var mainInput=document.querySelector('input[type="text"], input[type="search"], input:not([type])');
if(mainInput){
  mainInput.addEventListener('keydown',function(e){
    if(e.key==='Enter'&&!e.isComposing){
      e.preventDefault();
      var btn=findRunButton();
      if(btn)btn.click();
      else{var form=mainInput.closest('form');if(form)form.submit()}
    }
  });
}

function escHandler(e){
  if(e.key==='Escape'){
    var active=document.activeElement;
    if(active&&(active.tagName==='INPUT'||active.tagName==='TEXTAREA')&&active.type!=='hidden'){
      active.value='';active.dispatchEvent(new Event('input',{bubbles:true}));
      var w=document.getElementById('shareResultWrap');if(w)w.style.display='none';
    }
  }
}
document.addEventListener('keydown',escHandler);
})();
</script>
</body>
</html>
