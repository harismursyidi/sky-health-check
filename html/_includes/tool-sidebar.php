<?php
// $active_tool is set by each tool page, e.g. 'ssl-checker'
$active_tool = $active_tool ?? '';
require_once __DIR__ . '/tool-registry.php';
?>
<div class="tool-sidebar" id="toolSidebar">
  <button class="sidebar-toggle" type="button" aria-label="Browse tools" onclick="document.getElementById('toolSidebar').classList.toggle('open')">
    <svg class="ico" aria-hidden="true" focusable="false"><use href="#i-grid"/></svg>
    Browse Tools
  </button>
  <div class="sidebar-content">
    <?php foreach ($tool_categories as $cat): ?>
    <div class="sidebar-cat">
      <div class="sidebar-cat-label"><?php echo htmlspecialchars($cat['label']); ?></div>
      <?php foreach ($cat['tools'] as $t):
        $is_active = ($t['slug'] === $active_tool);
      ?>
      <a href="<?php echo $t['href']; ?>" class="sidebar-link<?php if ($is_active) echo ' active'; ?>">
        <span class="sidebar-link-icon"><svg class="ico" aria-hidden="true" focusable="false"><use href="#i-<?php echo htmlspecialchars($t['icon']); ?>"/></svg></span>
        <span><?php echo htmlspecialchars($t['name']); ?></span>
      </a>
      <?php endforeach; ?>
    </div>
    <?php endforeach; ?>
    <a href="/tools/" class="sidebar-all">View all tools →</a>
  </div>
</div>

<!-- Floating button — visible below 1200px -->
<button class="sidebar-float-btn" type="button" aria-label="Browse tools" onclick="document.getElementById('toolSidebar').classList.toggle('open')">
  <svg class="ico" aria-hidden="true" focusable="false"><use href="#i-grid"/></svg>
</button>
