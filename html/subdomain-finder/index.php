<?php
$target = '/surface-map/';
$domain = trim((string) ($_GET['domain'] ?? ''));
if ($domain !== '') {
    $target .= '?domain=' . rawurlencode($domain);
}
header('Location: ' . $target, true, 301);
exit;
