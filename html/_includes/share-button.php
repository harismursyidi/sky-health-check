<?php
/**
 * Share Result button — appears after tool results.
 * Uses Web Share API on mobile, copies URL to clipboard on desktop.
 */
$share_tool_name = $share_tool_name ?? 'tool';
?>
<div class="share-result-wrap" id="shareResultWrap" style="display:none">
  <button class="share-result-btn" id="shareResultBtn" onclick="shareResult()">
    <svg class="ico" aria-hidden="true" focusable="false"><use href="#i-share"/></svg>
    <span class="share-result-text">Share Result</span>
  </button>
</div>
<script>
(function(){
  // Show the share button when results appear
  function observeResults(){
    var wrap=document.getElementById('shareResultWrap');
    if(!wrap)return;
    var cards=document.querySelectorAll('.results-card, .result-header, .results');
    if(cards.length){
      // Check if any results card has content
      var observer=new MutationObserver(function(){
        cards.forEach(function(c){
          if(c.innerHTML.trim().length>0){
            wrap.style.display='';
            observer.disconnect();
          }
        });
      });
      cards.forEach(function(c){observer.observe(c,{childList:true,subtree:true})});
      // If already populated, show immediately
      cards.forEach(function(c){
        if(c.innerHTML.trim().length>0)wrap.style.display='';
      });
    }
  }
  if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',observeResults);
  else observeResults();

  // Auto-hide when input cleared
  var mainInput=document.querySelector('input[type="text"], input[type="search"], input:not([type])');
  if(mainInput){
    mainInput.addEventListener('input',function(){
      if(!this.value){var w=document.getElementById('shareResultWrap');if(w)w.style.display='none'}
    });
  }
})();

function shareResult(){
  var input=document.querySelector('input[type="text"], input[type="search"], input:not([type])');
  var val=input?input.value.trim():'';
  var toolName=<?php echo json_encode($share_tool_name); ?>;
  var text=val
    ?'Check out my '+toolName+' results for '+val+' on sky-health-check'
    :'Check out sky-health-check '+toolName+' tool';
  var url=location.href;

  if(navigator.share){
    navigator.share({title:document.title,text:text,url:url}).catch(function(){});
  }else if(navigator.clipboard&&navigator.clipboard.writeText){
    navigator.clipboard.writeText(url).then(function(){
      var btn=document.getElementById('shareResultBtn');
      if(btn){
        var t=btn.querySelector('.share-result-text');
        if(t){var old=t.textContent;t.textContent='Link Copied!';setTimeout(function(){t.textContent=old},1500)}
      }
    });
  }
}
</script>
<style>
.share-result-wrap{margin:0.75rem 0 1rem;text-align:center}
.share-result-btn{display:inline-flex;align-items:center;gap:0.35rem;padding:0.35rem 0.75rem;font-size:0.8rem;
  color:var(--text-muted,#888);background:var(--bg-card,#111);border:1px solid var(--border,#222);
  border-radius:6px;cursor:pointer;transition:all .15s ease;font-family:inherit}
.share-result-btn:hover{color:var(--text,#ddd);border-color:var(--border-hover,#444)}
.share-result-btn .ico{width:14px;height:14px;flex-shrink:0}
</style>
