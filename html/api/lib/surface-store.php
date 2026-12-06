<?php
/**
 * Short-lived storage for attack-surface map jobs.
 * Rows are deleted after two hours. The health check does not use this.
 */

function surfaceDbPath(): string {
    $roots = [];
    $env = getenv('INSIGHT_ROOT');
    if (is_string($env) && $env !== '') $roots[] = $env;
    $roots[] = '/var/www/insight';
    $roots[] = sys_get_temp_dir();

    foreach ($roots as $root) {
        $dir = rtrim($root, '/') . '/storage';
        if (!is_dir($dir) && !@mkdir($dir, 0755, true) && !is_dir($dir)) continue;
        if (!is_writable($dir)) continue;
        return $dir . '/surface.db';
    }

    return sys_get_temp_dir() . '/skyai-surface.db';
}

function surfaceDb(): PDO {
    static $pdo = null;
    if ($pdo instanceof PDO) return $pdo;

    $pdo = new PDO('sqlite:' . surfaceDbPath(), null, null, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    $pdo->exec('PRAGMA journal_mode=WAL');
    $pdo->exec('PRAGMA busy_timeout=3000');
    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS surface_jobs (
            id TEXT PRIMARY KEY,
            domain TEXT NOT NULL,
            ip_hash TEXT NOT NULL,
            status TEXT NOT NULL,
            step TEXT,
            message TEXT,
            result_json TEXT,
            error TEXT,
            attempts INTEGER NOT NULL DEFAULT 0,
            created_at INTEGER NOT NULL,
            updated_at INTEGER NOT NULL
        )'
    );
    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS surface_ct_cache (
            domain TEXT PRIMARY KEY,
            names_json TEXT NOT NULL,
            fetched_at INTEGER NOT NULL
        )'
    );
    return $pdo;
}

function surfaceIpHash(string $ip): string {
    return hash('sha256', 'skyai-surface-v1|' . $ip);
}

function surfacePurgeExpired(): void {
    $cutoff = time() - 7200;
    surfaceDb()->prepare('DELETE FROM surface_jobs WHERE created_at < :cutoff')->execute([':cutoff' => $cutoff]);
}

function surfaceRecentCount(string $ipHash, int $windowSeconds): int {
    $since = time() - $windowSeconds;
    $stmt = surfaceDb()->prepare('SELECT COUNT(*) FROM surface_jobs WHERE ip_hash = :ip AND created_at >= :since');
    $stmt->execute([':ip' => $ipHash, ':since' => $since]);
    return (int) $stmt->fetchColumn();
}

function surfaceActiveJob(string $ipHash): ?array {
    $stmt = surfaceDb()->prepare(
        "SELECT * FROM surface_jobs WHERE ip_hash = :ip AND status IN ('queued', 'running') ORDER BY created_at DESC LIMIT 1"
    );
    $stmt->execute([':ip' => $ipHash]);
    $row = $stmt->fetch();
    return $row ?: null;
}

function surfaceCreateJob(string $domain, string $ipHash): array {
    $now = time();
    $id = bin2hex(random_bytes(16));
    surfaceDb()->prepare(
        'INSERT INTO surface_jobs (id, domain, ip_hash, status, step, message, attempts, created_at, updated_at)
         VALUES (:id, :domain, :ip, :status, :step, :message, 1, :created, :updated)'
    )->execute([
        ':id' => $id,
        ':domain' => $domain,
        ':ip' => $ipHash,
        ':status' => 'queued',
        ':step' => 'queued',
        ':message' => 'Waiting to start',
        ':created' => $now,
        ':updated' => $now,
    ]);
    return surfaceJob($id);
}

function surfaceJob(string $id): ?array {
    $stmt = surfaceDb()->prepare('SELECT * FROM surface_jobs WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $row = $stmt->fetch();
    return $row ?: null;
}

function surfaceUpdate(string $id, string $status, string $step, string $message): void {
    surfaceDb()->prepare(
        'UPDATE surface_jobs SET status = :status, step = :step, message = :message, updated_at = :updated WHERE id = :id'
    )->execute([
        ':status' => $status,
        ':step' => $step,
        ':message' => $message,
        ':updated' => time(),
        ':id' => $id,
    ]);
}

function surfaceClaim(string $id): bool {
    $stmt = surfaceDb()->prepare(
        "UPDATE surface_jobs SET status = 'running', step = 'start', message = 'Starting', updated_at = :updated
         WHERE id = :id AND status = 'queued'"
    );
    $stmt->execute([':updated' => time(), ':id' => $id]);
    return $stmt->rowCount() > 0;
}

function surfaceFinish(string $id, array $result): void {
    surfaceDb()->prepare(
        "UPDATE surface_jobs SET status = 'done', step = 'done', message = 'Done', result_json = :result, error = NULL, updated_at = :updated WHERE id = :id"
    )->execute([
        ':result' => json_encode($result, JSON_UNESCAPED_SLASHES),
        ':updated' => time(),
        ':id' => $id,
    ]);
}

function surfaceFail(string $id, string $error): void {
    surfaceDb()->prepare(
        "UPDATE surface_jobs SET status = 'error', step = 'error', message = :message, error = :error, updated_at = :updated WHERE id = :id"
    )->execute([
        ':message' => $error,
        ':error' => $error,
        ':updated' => time(),
        ':id' => $id,
    ]);
}

function surfaceBumpAttempt(string $id): void {
    surfaceDb()->prepare(
        'UPDATE surface_jobs SET attempts = attempts + 1, updated_at = :updated WHERE id = :id'
    )->execute([':updated' => time(), ':id' => $id]);
}

function surfaceSpawnWorker(string $id): void {
    if (!preg_match('/^[a-f0-9]{32}$/', $id)) return;
    $php = is_executable('/usr/local/bin/php') ? '/usr/local/bin/php' : 'php';
    $script = dirname(__DIR__) . '/surface-worker.php';
    $cmd = escapeshellarg($php) . ' ' . escapeshellarg($script) . ' ' . escapeshellarg($id);
    exec($cmd . ' > /dev/null 2>&1 &');
}

function surfaceFailIfStale(array $job, int $seconds = 90): array {
    if (($job['status'] ?? '') !== 'running') return $job;
    $updated = (int) ($job['updated_at'] ?? 0);
    if ($updated <= 0 || (time() - $updated) < $seconds) return $job;
    surfaceFail($job['id'], 'The map stopped responding. Run it again.');
    return surfaceJob($job['id']) ?: $job;
}

function surfaceCtRemember(string $domain, array $names): void {
    surfaceDb()->prepare(
        'INSERT INTO surface_ct_cache (domain, names_json, fetched_at)
         VALUES (:domain, :names, :fetched)
         ON CONFLICT(domain) DO UPDATE SET names_json = excluded.names_json, fetched_at = excluded.fetched_at'
    )->execute([
        ':domain' => $domain,
        ':names' => json_encode(array_values($names), JSON_UNESCAPED_SLASHES),
        ':fetched' => time(),
    ]);
}

function surfaceCtRecall(string $domain, int $maxAge): ?array {
    $stmt = surfaceDb()->prepare('SELECT names_json, fetched_at FROM surface_ct_cache WHERE domain = :domain');
    $stmt->execute([':domain' => $domain]);
    $row = $stmt->fetch();
    if (!$row) return null;
    if ((time() - (int) $row['fetched_at']) > $maxAge) return null;
    $names = json_decode((string) $row['names_json'], true);
    if (!is_array($names)) return null;
    return array_values(array_filter($names, 'is_string'));
}

function surfaceMaybeRespawn(array $job): void {
    if (($job['status'] ?? '') !== 'queued') return;
    $age = time() - (int) ($job['updated_at'] ?? 0);
    if ($age < 8) return;
    if ((int) ($job['attempts'] ?? 0) >= 3) {
        surfaceFail($job['id'], 'The map could not be started. Try again in a moment.');
        return;
    }
    surfaceBumpAttempt($job['id']);
    surfaceSpawnWorker($job['id']);
}

function surfacePublicJob(array $job, bool $includeResult = false): array {
    $out = [
        'job_id' => $job['id'],
        'domain' => $job['domain'],
        'status' => $job['status'],
        'step' => $job['step'] ?? '',
        'message' => $job['message'] ?? '',
        'expires_at' => gmdate('c', ((int) $job['created_at']) + 7200),
    ];
    if (($job['status'] ?? '') === 'error') {
        $out['error'] = $job['error'] ?: 'The surface map did not finish.';
    }
    if ($includeResult && ($job['status'] ?? '') === 'done' && !empty($job['result_json'])) {
        $decoded = json_decode($job['result_json'], true);
        $out['result'] = is_array($decoded) ? $decoded : null;
    }
    return $out;
}
