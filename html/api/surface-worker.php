<?php
/**
 * CLI worker for one attack-surface map. Not a web endpoint.
 */
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$jobId = strtolower($argv[1] ?? '');
if (!preg_match('/^[a-f0-9]{32}$/', $jobId)) {
    fwrite(STDERR, "usage: surface-worker.php <job-id>\n");
    exit(1);
}

define('SKYAI_SURFACE_WORKER', true);
require __DIR__ . '/index.php';
require __DIR__ . '/lib/surface-store.php';
require __DIR__ . '/lib/surface-scan.php';

$job = surfaceJob($jobId);
if (!$job || ($job['status'] ?? '') !== 'queued') {
    exit(0);
}
if (!surfaceClaim($jobId)) {
    exit(0);
}

try {
    $result = runSurfaceScan($job['domain'], function (string $step, string $message) use ($jobId) {
        surfaceUpdate($jobId, 'running', $step, $message);
    });
    surfaceFinish($jobId, $result);
} catch (Throwable $e) {
    $message = $e->getMessage();
    if ($message === '' || strlen($message) > 240) {
        $message = 'The surface map did not finish.';
    }
    surfaceFail($jobId, $message);
}
