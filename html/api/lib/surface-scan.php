<?php
/**
 * Build a public attack-surface inventory for one domain.
 * Discovers names from certificate logs and the live certificate, resolves
 * them, and checks whether the website answers on HTTP and HTTPS.
 */

function runSurfaceScan(string $domain, callable $progress): array {
    $progress('resolve', 'Checking the domain');
    if (!function_exists('resolveAndBlockPrivate') || resolveAndBlockPrivate($domain) === null) {
        throw new RuntimeException('Could not resolve that domain, or it points at a private address.');
    }

    $notes = [];
    $progress('certificates', 'Reading public certificate logs');
    $logNote = null;
    $fromLogs = surfaceCertificateLogNames($domain, $logNote, $progress);
    if ($logNote) $notes[] = $logNote;

    $progress('certificate', 'Reading the live certificate');
    $certificate = surfaceReadCertificate($domain);

    $names = [$domain => ['dns' => true]];
    foreach ($certificate['names'] ?? [] as $name) {
        if (!surfaceNameBelongs($name, $domain)) continue;
        if (!isset($names[$name])) $names[$name] = [];
        $names[$name]['certificate'] = true;
    }
    $truncated = false;
    foreach ($fromLogs as $name) {
        if (isset($names[$name])) {
            $names[$name]['certificate log'] = true;
            continue;
        }
        if (count($names) >= 41) {
            $truncated = true;
            continue;
        }
        $names[$name] = ['certificate log' => true];
    }
    if ($truncated) {
        $notes[] = 'Showing the first 40 names from certificate logs. There are more.';
    }

    $progress('dns', 'Resolving names');
    $dns = function_exists('dnsLookup') ? dnsLookup($domain) : ['records' => []];
    $records = $dns['records'] ?? [];
    $apexAddresses = array_values(array_unique(array_merge($records['A'] ?? [], $records['AAAA'] ?? [])));
    $apexAddresses = array_values(array_filter($apexAddresses, 'surfacePublicAddress'));

    $toResolve = array_values(array_filter(array_keys($names), fn($name) => $name !== $domain));
    $resolved = [];
    if ($toResolve && function_exists('subdomainLookupMap')) {
        $resolved = subdomainLookupMap($toResolve, 'A') ?? [];
    }

    $addresses = [];
    foreach ($apexAddresses as $ip) {
        $addresses[$ip][] = $domain;
    }
    $nameRows = [];
    foreach ($names as $name => $sources) {
        $ips = $name === $domain ? $apexAddresses : [];
        if ($name !== $domain && !empty($resolved[$name]) && surfacePublicAddress($resolved[$name])) {
            $ips = [$resolved[$name]];
            $addresses[$resolved[$name]][] = $name;
        }
        $nameRows[] = [
            'name' => $name,
            'addresses' => $ips,
            'sources' => array_keys($sources),
        ];
    }
    usort($nameRows, fn($a, $b) => strcmp($a['name'], $b['name']));

    $mail = [];
    foreach ($records['MX'] ?? [] as $mx) {
        if (!preg_match('/^(\d+)\s+(\S+)$/', (string) $mx, $m)) continue;
        $host = strtolower(rtrim($m[2], '.'));
        if ($host === '' || $host === '.') continue;
        $mail[] = ['preference' => (int) $m[1], 'host' => $host];
    }
    usort($mail, fn($a, $b) => $a['preference'] <=> $b['preference']);

    $nameservers = [];
    foreach ($records['NS'] ?? [] as $ns) {
        $host = strtolower(rtrim((string) $ns, '.'));
        if ($host !== '') $nameservers[] = $host;
    }

    $services = [];
    $primary = $apexAddresses[0] ?? null;
    if ($primary && function_exists('portScan')) {
        $progress('services', 'Checking whether the website answers');
        $scan = portScan($primary);
        foreach ($scan['open_ports'] ?? [] as $open) {
            $services[] = [
                'address' => $primary,
                'port' => (int) ($open['port'] ?? 0),
                'service' => (string) ($open['service'] ?? ''),
            ];
        }
        $notes[] = 'Checked whether the website answers on HTTP (80) and HTTPS (443) at ' . $primary . '. Other services are not probed.';
    } else {
        $notes[] = 'No public address was found, so the website ports were not checked.';
    }

    $notes[] = 'This is a map of public setup. It does not look for vulnerabilities.';

    $addressRows = [];
    foreach ($addresses as $ip => $hosts) {
        $addressRows[] = [
            'address' => $ip,
            'names' => array_values(array_unique($hosts)),
        ];
    }
    usort($addressRows, fn($a, $b) => strcmp($a['address'], $b['address']));

    return [
        'domain' => $domain,
        'finished_at' => gmdate('c'),
        'summary' => [
            'names' => count($nameRows),
            'addresses' => count($addressRows),
            'mail_servers' => count($mail),
            'open_services' => count($services),
        ],
        'names' => $nameRows,
        'addresses' => $addressRows,
        'mail' => $mail,
        'nameservers' => $nameservers,
        'certificate' => $certificate,
        'services' => $services,
        'notes' => $notes,
    ];
}

function surfaceNameBelongs(string $name, string $domain): bool {
    $name = strtolower(rtrim($name, '.'));
    if (str_starts_with($name, '*.')) $name = substr($name, 2);
    return $name === $domain || str_ends_with($name, '.' . $domain);
}

function surfacePublicAddress(string $ip): bool {
    if (!filter_var($ip, FILTER_VALIDATE_IP)) return false;
    if (function_exists('isPrivateIp') && isPrivateIp($ip)) return false;
    return true;
}

/** @return list<string> */
function surfaceCertificateLogNames(string $domain, ?string &$note = null, ?callable $progress = null): array {
    $note = null;
    $sources = [
        'https://crt.sh/?q=' . rawurlencode('%.' . $domain) . '&exclude=expired&output=json',
        'https://crt.sh/?q=' . rawurlencode('%.' . $domain) . '&exclude=expired&output=json',
        'https://api.certspotter.com/v1/issuances?domain=' . rawurlencode($domain)
            . '&include_subdomains=true&expand=dns_names&match_wildcards=true',
    ];
    $sawLarge = false;
    foreach ($sources as $i => $url) {
        if ($i > 0 && $progress) {
            $progress('certificates', $i === 1 ? 'Retrying certificate logs' : 'Trying another certificate log');
        }
        if ($i === 1) usleep(500000);
        $problem = null;
        $rows = surfaceFetchCertificateLog($url, $problem);
        if ($problem === 'large') {
            $sawLarge = true;
            continue;
        }
        if (!is_array($rows)) continue;
        $names = surfaceNamesFromLogPayload($rows, $domain);
        if (function_exists('surfaceCtRemember')) surfaceCtRemember($domain, $names);
        return $names;
    }

    if (function_exists('surfaceCtRecall')) {
        $cached = surfaceCtRecall($domain, 86400);
        if (is_array($cached)) {
            $note = 'Certificate logs did not respond. This list uses names collected in the last 24 hours and may be missing newer names.';
            return $cached;
        }
    }
    if ($sawLarge) {
        $note = 'Certificate logs for this domain are too large to read in one pass, so names come from DNS and the live certificate only.';
        return [];
    }
    $note = 'Certificate logs did not respond, so names come from DNS and the live certificate only.';
    return [];
}

function surfaceFetchCertificateLog(string $url, ?string &$problem = null, int $timeout = 12): ?array {
    $problem = null;
    if (!function_exists('curl_init')) {
        $problem = 'unavailable';
        return null;
    }
    $body = '';
    $tooBig = false;
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_TIMEOUT => $timeout,
        CURLOPT_CONNECTTIMEOUT => 5,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_USERAGENT => 'sky-health-check/1.0 Tools Bot',
        CURLOPT_HTTPHEADER => ['Accept: application/json'],
        CURLOPT_WRITEFUNCTION => function ($ch, $chunk) use (&$body, &$tooBig) {
            $body .= $chunk;
            if (strlen($body) > 6000000) {
                $tooBig = true;
                return 0;
            }
            return strlen($chunk);
        },
    ]);
    curl_exec($ch);
    $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    unset($ch);
    if ($tooBig) {
        $problem = 'large';
        return null;
    }
    if ($code !== 200 || $body === '') {
        $problem = 'http';
        return null;
    }
    $rows = json_decode($body, true);
    if (!is_array($rows) || !array_is_list($rows)) {
        $problem = 'json';
        return null;
    }
    return $rows;
}

/** @return list<string> */
function surfaceNamesFromLogPayload(array $rows, string $domain): array {
    $found = [];
    foreach ($rows as $row) {
        if (!is_array($row)) continue;
        $parts = [];
        if (isset($row['dns_names']) && is_array($row['dns_names'])) {
            $parts = $row['dns_names'];
        } else {
            $parts = preg_split('/\s+/', (string) ($row['name_value'] ?? '')) ?: [];
        }
        foreach ($parts as $part) {
            $name = strtolower(trim((string) $part));
            if ($name === '' || !surfaceNameBelongs($name, $domain)) continue;
            if (str_starts_with($name, '*.')) $name = substr($name, 2);
            $name = rtrim($name, '.');
            if ($name === $domain) continue;
            if (!preg_match('/^[a-z0-9]([a-z0-9\-]*[a-z0-9])?(\.[a-z0-9]([a-z0-9\-]*[a-z0-9])?)+$/', $name)) continue;
            $found[$name] = true;
        }
    }

    $list = array_keys($found);
    usort($list, fn($a, $b) => substr_count($a, '.') <=> substr_count($b, '.') ?: strcmp($a, $b));
    return $list;
}

function surfaceReadCertificate(string $domain): ?array {
    $ip = function_exists('resolveAndBlockPrivate') ? resolveAndBlockPrivate($domain) : null;
    if ($ip === null) return null;
    $context = stream_context_create([
        'ssl' => [
            'capture_peer_cert' => true,
            'verify_peer' => false,
            'verify_peer_name' => false,
            'SNI_enabled' => true,
            'peer_name' => $domain,
        ],
    ]);
    $socket = @stream_socket_client('ssl://' . $ip . ':443', $errno, $errstr, 8, STREAM_CLIENT_CONNECT, $context);
    if (!$socket) return null;
    $cert = stream_context_get_params($socket)['options']['ssl']['peer_certificate'] ?? null;
    fclose($socket);
    if (!$cert) return null;
    $parsed = openssl_x509_parse($cert);
    if (!$parsed) return null;

    $names = [];
    foreach (explode(',', (string) ($parsed['extensions']['subjectAltName'] ?? '')) as $part) {
        $part = trim($part);
        if (stripos($part, 'DNS:') !== 0) continue;
        $name = strtolower(trim(substr($part, 4)));
        if (str_starts_with($name, '*.')) $name = substr($name, 2);
        $name = rtrim($name, '.');
        if ($name !== '' && surfaceNameBelongs($name, $domain)) $names[$name] = true;
    }

    $validTo = (int) ($parsed['validTo_time_t'] ?? 0);
    return [
        'subject' => $parsed['subject']['CN'] ?? '',
        'issuer' => $parsed['issuer']['O'] ?? ($parsed['issuer']['CN'] ?? ''),
        'valid_to' => $validTo ? gmdate('Y-m-d', $validTo) : '',
        'days_remaining' => $validTo ? max(0, (int) ceil(($validTo - time()) / 86400)) : null,
        'names' => array_keys($names),
    ];
}
