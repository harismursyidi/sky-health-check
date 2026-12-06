<?php
$target = '/header-inspector/';
$domain = trim((string) ($_GET['domain'] ?? $_GET['url'] ?? ''));
if ($domain !== '') {
    $target .= '?domain=' . rawurlencode($domain);
}
header('Location: ' . $target, true, 301);
exit;
