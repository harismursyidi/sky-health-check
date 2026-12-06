<?php if (!empty($faq_data)): ?>
<section class="tool-faq" aria-labelledby="tool-faq-title">
  <h3 id="tool-faq-title" class="tool-faq-title">Common questions</h3>
  <div class="faq-list">
    <?php foreach ($faq_data as $faq): ?>
    <div class="faq-item">
      <button type="button" class="faq-q" aria-expanded="false" onclick="toggleFaq(this)">
        <?php echo htmlspecialchars($faq['q']); ?>
        <svg class="ico" aria-hidden="true" focusable="false"><use href="#i-chevron-down"/></svg>
      </button>
      <div class="faq-a"><p><?php echo $faq['a']; ?></p></div>
    </div>
    <?php endforeach; ?>
  </div>
</section>
<?php endif; ?>
