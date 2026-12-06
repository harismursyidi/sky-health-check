<?php
/**
 * Checks name-map storage and certificate-log parsing. No network.
 * Usage: php tests/surface-map-test.php
 */

$root = sys_get_temp_dir() . '/skyai-surface-test-' . getmypid();
mkdir($root . '/storage', 0755, true);
putenv('INSIGHT_ROOT=' . $root);

require __DIR__ . '/../html/api/lib/surface-store.php';
require __DIR__ . '/../html/api/lib/surface-scan.php';

$fail = 0;

function check(bool $cond, string $msg): void {
    global $fail;
    if ($cond) {
        echo "ok  $msg\n";
        return;
    }
    echo "FAIL $msg\n";
    $fail++;
}

$names = surfaceNamesFromLogPayload([
    ['name_value' => "*.example.com\nwww.example.com\nother.test"],
    ['dns_names' => ['api.example.com', '*.example.com', 'evil.com']],
], 'example.com');
check($names === ['api.example.com', 'www.example.com'], 'parsed certificate names: ' . json_encode($names));

surfaceCtRemember('example.com', ['www.example.com']);
check(surfaceCtRecall('example.com', 86400) === ['www.example.com'], 'cache hit within 24 hours');
check(surfaceCtRecall('example.com', -1) === null, 'cache older than the window is ignored');

$job = surfaceCreateJob('example.com', 'hash');
surfaceDb()->prepare('UPDATE surface_jobs SET status = :status, updated_at = :updated WHERE id = :id')
    ->execute([':status' => 'running', ':updated' => time() - 120, ':id' => $job['id']]);
$stale = surfaceFailIfStale(surfaceJob($job['id']));
check(($stale['status'] ?? '') === 'error', 'a job with no progress for 90 seconds is marked failed');

$fresh = surfaceCreateJob('example.org', 'hash2');
surfaceDb()->prepare('UPDATE surface_jobs SET status = :status, updated_at = :updated WHERE id = :id')
    ->execute([':status' => 'running', ':updated' => time(), ':id' => $fresh['id']]);
$kept = surfaceFailIfStale(surfaceJob($fresh['id']));
check(($kept['status'] ?? '') === 'running', 'a job that just updated is left running');

exit($fail === 0 ? 0 : 1);
