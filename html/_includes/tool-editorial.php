<?php
/**
 * Renders crawlable editorial sections for tool pages.
 * Content lives in _includes/editorial/{active_tool}.php — unique per tool.
 */
if (empty($active_tool)) {
    return;
}
$editorial_file = __DIR__ . '/editorial/' . $active_tool . '.php';
if (!is_readable($editorial_file)) {
    return;
}
?>
<section class="tool-editorial" aria-label="Guide">
<?php include $editorial_file; ?>
</section>
