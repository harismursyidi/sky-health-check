<?php if (!empty($related_learn)): ?>
<div class="related-guide" style="margin:1.5rem 0;padding:1.2rem 1.4rem;background:var(--surface2);border:1px solid var(--border);border-radius:10px;border-left:4px solid var(--cyan);">
  <div style="font-size:0.8rem;text-transform:uppercase;letter-spacing:0.05em;color:var(--text2);margin-bottom:0.4rem;">Related Guide</div>
  <a href="<?= htmlspecialchars($related_learn) ?>" style="color:var(--cyan2);font-weight:600;font-size:1rem;text-decoration:none;display:block;"><?= htmlspecialchars($related_learn_title ?: 'Learn More') ?> →</a>
</div>
<?php endif; ?>
