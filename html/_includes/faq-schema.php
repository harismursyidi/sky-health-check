<?php if (!empty($faq_data)): ?>
<script type="application/ld+json"><?php
$items = [];
foreach ($faq_data as $i => $faq) {
  $items[] = '{"@type":"Question","name":'.json_encode($faq['q']).',"acceptedAnswer":{"@type":"Answer","text":'.json_encode($faq['a']).'}}';
}
echo '{"@context":"https://schema.org","@type":"FAQPage","mainEntity":['.implode(',',$items).']}';
?></script>
<?php endif; ?>
