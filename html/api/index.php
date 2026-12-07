<?php
/**
 * sky-health-check Tools API
 * Lightweight proxy — runs lookups server-side to avoid CORS.
 */

if (!defined('SKYAI_SURFACE_WORKER')) {
    header('Content-Type: application/json');
    $allowedOrigin = getenv('SKYAI_SITE_URL') ?: 'https://www.example.com';
    header('Access-Control-Allow-Origin: ' . rtrim($allowedOrigin, '/'));
    header('Access-Control-Allow-Methods: GET');
}

require_once __DIR__ . '/lib/public-dns.php';

// ── IP helper — use CF-Connecting-IP behind Cloudflare, fallback to REMOTE_ADDR ──
function getClientIp() {
    $cf = $_SERVER['HTTP_CF_CONNECTING_IP'] ?? null;
    if ($cf && filter_var($cf, FILTER_VALIDATE_IP)) return $cf;
    $xff = $_SERVER['HTTP_X_FORWARDED_FOR'] ?? null;
    if ($xff) {
        $ips = explode(',', $xff);
        $first = trim($ips[0]);
        if (filter_var($first, FILTER_VALIDATE_IP)) return $first;
    }
    return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
}

// Sanitize input — allow domain chars too (for geo/reverse that now accept domains)
$domain = preg_replace('/[^a-zA-Z0-9.\-]/', '', $_GET['domain'] ?? '');
$url = filter_var($_GET['url'] ?? '', FILTER_VALIDATE_URL);
$ipInput = preg_replace('/[^a-zA-Z0-9.\-:]/', '', $_GET['ip'] ?? '');
$tool = preg_replace('/[^a-z\-]/', '', $_GET['tool'] ?? '');
$hostInput = preg_replace('/[^a-zA-Z0-9.\-]/', '', $_GET['host'] ?? '');
$dnsType = preg_replace('/[^A-Z0-9]/', '', strtoupper($_GET['type'] ?? 'A'));

// Rate limiting (simple file-based, 20 req/min per IP). The background
// surface worker includes this file and must not consume that budget.
// Surface status polls are also exempt: one map polls every couple of
// seconds and would otherwise trip the limit before the list can render.
$ip = getClientIp();
if (!defined('SKYAI_SURFACE_WORKER') && $tool !== 'surface-status') {
$rateDir = sys_get_temp_dir() . '/skyai-rate';
if (!is_dir($rateDir)) @mkdir($rateDir, 0755, true);
$rateFile = $rateDir . '/' . md5($ip);
$now = time();
$rate = @file_get_contents($rateFile);
if ($rate) {
    list($count, $ts) = explode(':', $rate);
    if ($now - $ts < 60 && $count >= 20) {
        http_response_code(429);
        echo json_encode(['error' => 'Rate limit exceeded. Try again in a minute.']);
        exit;
    }
    if ($now - $ts >= 60) $count = 0;
    file_put_contents($rateFile, (++$count) . ':' . $now);
} else {
    file_put_contents($rateFile, '1:' . $now);
}
}

// ── Private IP blocklist (SSRF prevention) ──
function isPrivateIp($ip) {
    if (!filter_var($ip, FILTER_VALIDATE_IP)) return true; // reject unresolvable
    // IPv4 private ranges
    $private = [
        ['0.0.0.0/8'],
        ['10.0.0.0/8'],
        ['100.64.0.0/10'],    // carrier-grade NAT
        ['127.0.0.0/8'],     // loopback
        ['169.254.0.0/16'],  // link-local / cloud metadata
        ['172.16.0.0/12'],   // private
        ['192.0.0.0/24'],
        ['192.168.0.0/16'],  // private
        ['198.18.0.0/15'],
        ['198.51.100.0/24'], // documentation
        ['203.0.113.0/24'],  // documentation
    ];
    $addr = ip2long($ip);
    foreach ($private as $range) {
        list($network, $mask) = explode('/', $range[0]);
        $net = ip2long($network);
        $bits = 32 - (int)$mask;
        if (($addr >> $bits) === ($net >> $bits)) return true;
    }
    return false;
}

function resolveAndBlockPrivate($target) {
    // If it's already an IP, check directly
    if (filter_var($target, FILTER_VALIDATE_IP)) {
        if (isPrivateIp($target)) return null;
        return $target;
    }
    // Resolve domain, check all A records
    $records = @dns_get_record(dnsAbsolute($target), DNS_A);
    if (empty($records)) return null;
    foreach ($records as $r) {
        if (isPrivateIp($r['ip'])) return null;
    }
    return $records[0]['ip'];
}

// Emit a lookup result as JSON. If the result carries an 'error' key, set 400
// so the client's !r.ok branch reports it cleanly instead of rendering "undefined".
function emit($result) {
    if (is_array($result) && isset($result['error'])) http_response_code(400);
    echo json_encode($result);
}

require_once __DIR__ . '/lib/investigation-engine.php';

// The surface worker includes this file only for the lookup functions below.
if (defined('SKYAI_SURFACE_WORKER')) {
    return;
}

switch ($tool) {
    case 'ssl':
        if (!$domain) { http_response_code(400); echo json_encode(['error' => 'Invalid domain.']); exit; }
        emit(sslCheck($domain));
        break;
    case 'dns':
        if (!$domain) { http_response_code(400); echo json_encode(['error' => 'Invalid domain.']); exit; }
        emit(dnsLookup($domain));
        break;
    case 'headers':
        if (!$url && $domain) $url = 'https://' . $domain;
        if (!$url) { http_response_code(400); echo json_encode(['error' => 'Invalid URL.']); exit; }
        emit(httpHeaders($url));
        break;
    case 'whois':
        if (!$domain) { http_response_code(400); echo json_encode(['error' => 'Invalid domain.']); exit; }
        emit(whoisLookup($domain));
        break;
    case 'geo':
        if (!$ipInput) { http_response_code(400); echo json_encode(['error' => 'Enter an IP or domain.']); exit; }
        // Auto-resolve domain to IP
        if (!filter_var($ipInput, FILTER_VALIDATE_IP)) {
            $resolved = resolveAndBlockPrivate($ipInput);
            if ($resolved === null) { http_response_code(400); echo json_encode(['error' => 'Could not resolve domain.']); exit; }
            $ipInput = $resolved;
        } else {
            if (isPrivateIp($ipInput)) { http_response_code(400); echo json_encode(['error' => 'Private/internal IPs are not allowed.']); exit; }
        }
        emit(ipGeo($ipInput));
        break;
    case 'speed':
        if (!$url && $domain) $url = 'https://' . $domain;
        if (!$url) { http_response_code(400); echo json_encode(['error' => 'Invalid URL.']); exit; }
        emit(speedTest($url));
        break;
    case 'ports':
        if (!$domain && !$ipInput) { http_response_code(400); echo json_encode(['error' => 'Invalid domain or IP.']); exit; }
        $target = $domain ?: $ipInput;
        if (!reserveTargetCheck($target)) {
            http_response_code(429);
            echo json_encode(['error' => 'That host was just checked. Wait about half a minute and try again.']);
            break;
        }
        emit(portScan($target));
        break;
    case 'reverse':
        if (!$ipInput) { http_response_code(400); echo json_encode(['error' => 'Enter an IP or domain.']); exit; }
        // Auto-resolve domain to IP
        if (!filter_var($ipInput, FILTER_VALIDATE_IP)) {
            $resolved = resolveAndBlockPrivate($ipInput);
            if ($resolved === null) { http_response_code(400); echo json_encode(['error' => 'Could not resolve domain.']); exit; }
            $ipInput = $resolved;
        } else {
            if (isPrivateIp($ipInput)) { http_response_code(400); echo json_encode(['error' => 'Private/internal IPs are not allowed.']); exit; }
        }
        emit(reverseIp($ipInput));
        break;
    case 'subdomains':
        if (!$domain) { http_response_code(400); echo json_encode(['error' => 'Invalid domain.']); exit; }
        if (!reserveTargetCheck($domain)) {
            http_response_code(429);
            echo json_encode(['error' => 'That domain was just checked. Wait about half a minute and try again.']);
            break;
        }
        emit(subdomainFinder($domain));
        break;
    case 'ip':
        emit(['ip' => getClientIp()]);
        break;
    case 'ping':
        if (!$domain && !$hostInput) { http_response_code(400); echo json_encode(['error' => 'Enter a hostname or IP.']); exit; }
        emit(pingTest($domain ?: $hostInput));
        break;
    case 'traceroute':
        $traceHost = $hostInput ?: $domain;
        if (!$traceHost) { http_response_code(400); echo json_encode(['error' => 'Enter a hostname or IP.']); exit; }
        emit(tracerouteTest($traceHost));
        break;
    case 'dns-propagation':
        if (!$domain) { http_response_code(400); echo json_encode(['error' => 'Invalid domain.']); exit; }
        emit(dnsPropagation($domain, $dnsType ?: 'A'));
        break;
    case 'robots-checker':
        if (!$domain) { http_response_code(400); echo json_encode(['error' => 'Invalid domain.']); exit; }
        emit(robotsChecker($domain));
        break;
    case 'security-headers':
        if (!$domain) { http_response_code(400); echo json_encode(['error' => 'Invalid domain.']); exit; }
        emit(securityHeaders($domain));
        break;
    case 'mx':
        if (!$domain) { http_response_code(400); echo json_encode(['error' => 'Invalid domain.']); exit; }
        emit(mxValidator($domain));
        break;
    case 'investigate':
        set_time_limit(120);
        $invType = preg_replace('/[^a-z0-9_\-]/', '', strtolower($_GET['type'] ?? 'website')) ?: 'website';
        $typeDef = loadInvestigationType($invType);
        if (!$typeDef) { http_response_code(400); echo json_encode(['error' => 'Unknown investigation type.']); break; }
        $ctx = normalizeInvestigationTarget($_GET['domain'] ?? '', $_GET['url'] ?? '');
        if (isset($ctx['error'])) { http_response_code(400); echo json_encode($ctx); break; }
        $profile = (($_GET['profile'] ?? 'standard') === 'full') ? 'full' : 'standard';
        $modules = isset($_GET['modules']) ? array_values(array_filter(array_map('trim', explode(',', $_GET['modules'])))) : null;
        // Security Intelligence Engine (Version 2) — additive, opt-in during
        // rollout. Omitted entirely unless explicitly requested, so Version 1
        // clients are unaffected. See docs/14-SECURITY_INTELLIGENCE_ENGINE.md.
        $includeIntelligence = ($_GET['intel'] ?? '') === '1';
        if (!reserveTargetCheck($ctx['domain'])) {
            http_response_code(429);
            echo json_encode(['error' => 'That website was just checked. Wait about half a minute and try again.']);
            break;
        }
        // Investigation fans out to many upstream calls — charge extra rate credits.
        @file_put_contents($rateFile, (($count ?? 1) + 4) . ':' . $now);
        emit(runInvestigation($typeDef, $ctx, $profile, $modules, $includeIntelligence));
        break;
    case 'surface':
        require_once __DIR__ . '/lib/surface-store.php';
        $ctx = normalizeInvestigationTarget($_GET['domain'] ?? '', '');
        if (isset($ctx['error'])) { http_response_code(400); echo json_encode($ctx); break; }
        if (!reserveTargetCheck($ctx['domain'])) {
            http_response_code(429);
            echo json_encode(['error' => 'That domain was just mapped. Wait about half a minute and try again.']);
            break;
        }
        $ipHash = surfaceIpHash($ip);
        surfacePurgeExpired();
        if (surfaceRecentCount($ipHash, 3600) >= 4) {
            http_response_code(429);
            echo json_encode(['error' => 'Too many surface maps from this network. Try again in about an hour.']);
            break;
        }
        $active = surfaceActiveJob($ipHash);
        if ($active) {
            $active = surfaceFailIfStale($active);
        }
        if ($active && in_array($active['status'] ?? '', ['queued', 'running'], true)) {
            echo json_encode(surfacePublicJob($active));
            break;
        }
        $job = surfaceCreateJob($ctx['domain'], $ipHash);
        surfaceSpawnWorker($job['id']);
        echo json_encode(surfacePublicJob($job));
        break;
    case 'surface-status':
        require_once __DIR__ . '/lib/surface-store.php';
        $jobId = strtolower(preg_replace('/[^a-f0-9]/', '', $_GET['id'] ?? ''));
        if (strlen($jobId) !== 32) { http_response_code(400); echo json_encode(['error' => 'Unknown surface map.']); break; }
        surfacePurgeExpired();
        $job = surfaceJob($jobId);
        if (!$job) { http_response_code(404); echo json_encode(['error' => 'That surface map has expired. Run it again.']); break; }
        $job = surfaceFailIfStale($job);
        surfaceMaybeRespawn($job);
        $job = surfaceJob($jobId) ?: $job;
        echo json_encode(surfacePublicJob($job, true));
        break;
    default:
        http_response_code(400);
        echo json_encode(['error' => 'Unknown tool.']);
        break;
}

// ── SSL Check ──
function sslInspectHost(string $domain, string $ip, int $timeout = 8): array {
    $unverifiedCtx = stream_context_create([
        'ssl' => [
            'capture_peer_cert' => true,
            'capture_peer_cert_chain' => true,
            'verify_peer' => false,
            'verify_peer_name' => false,
            'SNI_enabled' => true,
            'peer_name' => $domain,
        ],
    ]);
    // Connect over IPv4 while still sending $domain via SNI so dual-stack hosts
    // work even on servers without an outbound IPv6 route.
    $socket = @stream_socket_client('ssl://' . $ip . ':443', $errno, $errstr, $timeout, STREAM_CLIENT_CONNECT, $unverifiedCtx);
    if (!$socket) {
        return ['valid' => false, 'error' => "Could not connect to $domain:443 — $errstr", 'invalid_reason' => "Port 443 did not accept a TLS connection ($errstr)."];
    }
    $meta = stream_get_meta_data($socket);
    $crypto = is_array($meta['crypto'] ?? null) ? $meta['crypto'] : [];
    $params = stream_context_get_params($socket);
    $cert = $params['options']['ssl']['peer_certificate'] ?? null;
    $chain = $params['options']['ssl']['peer_certificate_chain'] ?? [];
    fclose($socket);

    if (!$cert) {
        return ['valid' => false, 'error' => 'No certificate returned.', 'invalid_reason' => 'Server completed TCP connection on 443 without presenting a TLS certificate.'];
    }
    $parsed = openssl_x509_parse($cert);
    if (!$parsed) {
        return ['valid' => false, 'error' => 'Failed to parse certificate.', 'invalid_reason' => 'Certificate could not be parsed as valid X.509 data.'];
    }

    $now = time();
    $validFrom = (int) ($parsed['validFrom_time_t'] ?? 0);
    $validTo = (int) ($parsed['validTo_time_t'] ?? 0);
    $daysLeft = (int) ceil(($validTo - $now) / 86400);
    $inDateWindow = ($now >= $validFrom && $now <= $validTo);
    $hostCheck = passiveCertMatchesHost($domain, $parsed);

    // Real CA chain + hostname verification handshake
    $verifiedCtx = stream_context_create([
        'ssl' => [
            'verify_peer' => true,
            'verify_peer_name' => true,
            'verify_depth' => 7,
            'SNI_enabled' => true,
            'peer_name' => $domain,
        ],
    ]);
    $verifiedSock = @stream_socket_client('ssl://' . $ip . ':443', $vErrno, $vErrstr, min(5, $timeout), STREAM_CLIENT_CONNECT, $verifiedCtx);
    $chainTrusted = false;
    if ($verifiedSock) {
        $chainTrusted = true;
        fclose($verifiedSock);
    }

    $protocolRaw = (string) ($crypto['protocol'] ?? '');
    $protocolMap = [
        'TLSv1.3' => 'TLS 1.3',
        'TLSv1.2' => 'TLS 1.2',
        'TLSv1.1' => 'TLS 1.1',
        'TLSv1'   => 'TLS 1.0',
        'TLSv1.0' => 'TLS 1.0',
        'SSLv3'   => 'SSL 3.0',
    ];
    $protocolDisplay = $protocolMap[$protocolRaw] ?? ($protocolRaw !== '' ? $protocolRaw : 'TLS 1.2+');
    $sigAlg = (string) ($parsed['signatureTypeSN'] ?? '—');
    $weakProtocol = passiveTlsWeakProtocol($protocolRaw);
    $weakSig = passiveTlsWeakSignature($sigAlg);

    $invalidReason = null;
    if ($now > $validTo) {
        $invalidReason = 'Certificate expired on ' . gmdate('Y-m-d', $validTo) . '.';
    } elseif ($now < $validFrom) {
        $invalidReason = 'Certificate is not valid until ' . gmdate('Y-m-d', $validFrom) . '.';
    } elseif (!$hostCheck['matches']) {
        $sampleNames = array_slice($hostCheck['sans'], 0, 3);
        $issuedFor = $sampleNames ? implode(', ', $sampleNames) : ($parsed['subject']['CN'] ?? 'another host');
        $invalidReason = "Certificate does not cover $domain (issued for $issuedFor).";
    } elseif (!$chainTrusted) {
        $invalidReason = 'Certificate is self-signed, issued by an untrusted authority, or missing an intermediate CA chain.';
    }

    $isValid = $inDateWindow && $hostCheck['matches'] && $chainTrusted;

    return [
        'valid' => $isValid,
        'chain_trusted' => $chainTrusted,
        'hostname_match' => $hostCheck['matches'],
        'invalid_reason' => $invalidReason,
        'subject' => $parsed['subject']['CN'] ?? '—',
        'sans' => array_slice($hostCheck['sans'], 0, 25),
        'issuer' => $parsed['issuer']['O'] ?? $parsed['issuer']['CN'] ?? '—',
        'chain_length' => is_array($chain) ? count($chain) : 1,
        'valid_from' => gmdate('Y-m-d H:i:s', $validFrom) . ' UTC',
        'valid_to' => gmdate('Y-m-d H:i:s', $validTo) . ' UTC',
        'days_remaining' => max(0, $daysLeft),
        'raw_days_remaining' => $daysLeft,
        'serial' => strtoupper(substr($parsed['serialNumberHex'] ?? '', -16)),
        'signature_algorithm' => $sigAlg,
        'protocol' => $protocolDisplay,
        'cipher' => $crypto['cipher_name'] ?? null,
        'weak_protocol' => $weakProtocol,
        'weak_signature' => $weakSig,
    ];
}

function sslCheck($domain) {
    $ip = resolveAndBlockPrivate($domain);
    if ($ip === null) return ['error' => 'Private/internal IPs are not allowed.'];
    $result = sslInspectHost($domain, $ip, 8);

    // Passive companion check for www.<domain> when inspecting a root domain
    $cleanDomain = strtolower(rtrim(trim($domain), '.'));
    $wwwCandidates = passiveRegistrableCandidates('www.' . $cleanDomain);
    $isRootInput = strpos($cleanDomain, 'www.') !== 0
        && count($wwwCandidates) === 2
        && $wwwCandidates[1] === $cleanDomain;

    if ($isRootInput) {
        $wwwHost = 'www.' . $cleanDomain;
        $wwwIp = resolveAndBlockPrivate($wwwHost);
        if ($wwwIp === null) {
            $result['www'] = ['host' => $wwwHost, 'resolves' => false, 'valid' => null, 'reason' => null];
        } else {
            $wwwSsl = sslInspectHost($wwwHost, $wwwIp, 4);
            $result['www'] = [
                'host' => $wwwHost,
                'resolves' => true,
                'valid' => (bool) ($wwwSsl['valid'] ?? false),
                'reason' => $wwwSsl['invalid_reason'] ?? ($wwwSsl['error'] ?? null),
            ];
        }
    }

    return $result;
}

/**
 * AAAA / NS values via DNS-over-HTTPS, falling back to the system resolver on Linux only.
 *
 * @return list<string>
 */
function dnsAnswersDohFirst(string $domain, string $type): array {
    $apex = rtrim(strtolower($domain), '.');
    $doh = dohAnswers([$apex], $type);
    if ($doh !== null) {
        return array_values(array_filter($doh[$apex] ?? [], 'strlen'));
    }
    if (PHP_OS_FAMILY !== 'Linux' || !in_array($type, ['AAAA', 'NS'], true)) {
        return [];
    }
    $rows = @dns_get_record(dnsAbsolute($domain), $type === 'AAAA' ? DNS_AAAA : DNS_NS) ?: [];
    $field = $type === 'AAAA' ? 'ipv6' : 'target';
    return array_values(array_filter(array_map(fn($r) => (string) ($r[$field] ?? ''), $rows), 'strlen'));
}

// ── DNS Lookup ──
function dnsLookup($domain) {
    $records = [];
    foreach (['A','MX','TXT','CNAME'] as $type) {
        $result = @dns_get_record(dnsAbsolute($domain), constant('DNS_' . $type));
        if ($result) {
            $records[$type] = [];
            foreach ($result as $r) {
                switch ($type) {
                    case 'A': $records[$type][] = $r['ip']; break;
                    case 'MX': $records[$type][] = ($r['pri']??0).' '.$r['target']; break;
                    case 'TXT': $records[$type][] = $r['txt']; break;
                    case 'CNAME': $records[$type][] = $r['target']; break;
                }
            }
        }
    }
    $apex = rtrim(strtolower($domain), '.');
    // AAAA, NS and CAA go through DNS-over-HTTPS. PHP's dns_get_record() can stall for 30s on
    // some macOS and Windows resolvers when a name has no record of these types (every subdomain
    // has no NS, most hosts have no AAAA or CAA). The system resolver is only a fallback on
    // Linux, where it answers immediately.
    $v6 = dnsAnswersDohFirst($domain, 'AAAA');
    if ($v6 !== []) $records['AAAA'] = $v6;
    $nsTargets = dnsAnswersDohFirst($domain, 'NS');
    if ($nsTargets !== []) $records['NS'] = $nsTargets;
    $caaDoh = dohAnswers([$apex], 'CAA');
    if ($caaDoh !== null) {
        $caaRows = passiveCaaRowsFromDoh($caaDoh[$apex] ?? []);
    } elseif (defined('DNS_CAA') && PHP_OS_FAMILY === 'Linux') {
        $caaRows = @dns_get_record(dnsAbsolute($domain), DNS_CAA) ?: [];
    } else {
        $caaRows = [];
    }
    $dsAnswers = dohAnswers([$apex], 'DS');
    $keyAnswers = dohAnswers([$apex], 'DNSKEY');
    if ($dsAnswers === null && $keyAnswers === null) {
        $dnssec = 'unknown';
    } else {
        $dnssec = passiveDnssecState(!empty($dsAnswers[$apex]), !empty($keyAnswers[$apex]));
    }
    $nameservers = [];
    foreach ($records['NS'] ?? [] as $ns) {
        $ns = rtrim(strtolower((string) $ns), '.');
        if ($ns !== '') $nameservers[] = $ns;
    }
    return [
        'records' => $records,
        'caa' => passiveCaaLines($caaRows),
        'dnssec' => $dnssec,
        'nameservers' => $nameservers,
    ];
}

// ── HTTP Headers (SSRF-protected) ──
function httpHeaders($url) {
    $fetched = skyaiFetchUrl($url, 'HEAD', 10);
    if (isset($fetched['error'])) return $fetched;
    if (empty($fetched['headers'])) return ['error' => 'Could not fetch headers. Domain may be unreachable.'];
    return ['headers' => $fetched['headers']];
}

/**
 * Fetch a public http(s) URL over IPv4. Each redirect is resolved again and
 * refused if it points at a private address.
 *
 * @return array{code?:int,headers?:array<string,string>,body?:string,error?:string}
 */
function skyaiFetchUrl(string $url, string $method = 'GET', int $timeout = 10, bool $follow = true, array $extraHeaders = []): array {
    if (!filter_var($url, FILTER_VALIDATE_URL)) return ['error' => 'Invalid URL.'];
    if (!function_exists('curl_init')) return ['error' => 'Could not connect. The URL may be unreachable.'];

    $current = $url;
    for ($hop = 0; $hop < 4; $hop++) {
        $parts = parse_url($current);
        $scheme = strtolower((string) ($parts['scheme'] ?? ''));
        $host = (string) ($parts['host'] ?? '');
        if (!in_array($scheme, ['http', 'https'], true) || $host === '') {
            return ['error' => 'Invalid URL.'];
        }
        $port = (int) ($parts['port'] ?? ($scheme === 'http' ? 80 : 443));
        $ip = resolveAndBlockPrivate($host);
        if ($ip === null) return ['error' => 'Private/internal IPs are not allowed.'];

        $ch = curl_init($current);
        $opts = [
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HEADER => true,
            CURLOPT_TIMEOUT => $timeout,
            CURLOPT_CONNECTTIMEOUT => min(8, $timeout),
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_USERAGENT => 'sky-health-check/1.0 Tools Bot',
            CURLOPT_RESOLVE => [$host . ':' . $port . ':' . $ip],
            CURLOPT_PROTOCOLS => CURLPROTO_HTTP | CURLPROTO_HTTPS,
        ];
        if (!empty($extraHeaders)) {
            $opts[CURLOPT_HTTPHEADER] = $extraHeaders;
        }
        curl_setopt_array($ch, $opts);
        $raw = curl_exec($ch);
        $code = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
        $headerSize = (int) curl_getinfo($ch, CURLINFO_HEADER_SIZE);
        unset($ch);
        if ($raw === false || $code === 0) {
            return ['error' => 'Could not connect. The URL may be unreachable.'];
        }

        $headerText = substr($raw, 0, $headerSize);
        $body = substr($raw, $headerSize);
        $headers = [];
        $setCookies = [];
        foreach (preg_split("/\r\n|\n|\r/", $headerText) as $line) {
            if (strpos($line, ':') === false) continue;
            [$key, $value] = explode(':', $line, 2);
            if (strcasecmp(trim($key), 'Set-Cookie') === 0) {
                $setCookies[] = trim($value);
                continue;
            }
            $headers[trim($key)] = trim($value);
        }

        if ($follow && $code >= 300 && $code < 400) {
            $location = '';
            foreach ($headers as $key => $value) {
                if (strcasecmp($key, 'Location') === 0) { $location = $value; break; }
            }
            if ($location !== '' && $hop < 3) {
                if (!preg_match('#^https?://#i', $location)) {
                    $location = $scheme . '://' . $host . '/' . ltrim($location, '/');
                }
                $current = $location;
                $method = 'GET';
                continue;
            }
        }

        $location = '';
        foreach ($headers as $key => $value) {
            if (strcasecmp($key, 'Location') === 0) { $location = $value; break; }
        }
        return ['code' => $code, 'headers' => $headers, 'body' => $body, 'location' => $location, 'set_cookie' => $setCookies];
    }

    return ['error' => 'Could not connect. The URL may be unreachable.'];
}

// ── WHOIS Lookup ──
function whoisTcpQuery(string $query, string $host, int $timeout = 15): ?string
{
    $fp = @fsockopen($host, 43, $errno, $errstr, $timeout);
    if (!$fp) {
        return null;
    }

    stream_set_timeout($fp, $timeout);
    fwrite($fp, $query . "\r\n");
    $out = '';
    while (!feof($fp)) {
        $chunk = fread($fp, 8192);
        if ($chunk === false || $chunk === '') {
            break;
        }
        $out .= $chunk;
    }
    fclose($fp);

    return $out !== '' ? $out : null;
}

function whoisServerForDomain(string $domain): string
{
    static $map = [
        'com' => 'whois.verisign-grs.com',
        'net' => 'whois.verisign-grs.com',
        'org' => 'whois.pir.org',
        'info' => 'whois.afilias.net',
        'io' => 'whois.nic.io',
        'my' => 'whois.mynic.my',
        'co' => 'whois.nic.co',
        'uk' => 'whois.nic.uk',
        'dev' => 'whois.nic.google',
        'app' => 'whois.nic.google',
    ];

    $parts = explode('.', strtolower(trim($domain)));
    $tld = end($parts) ?: '';

    return $map[$tld] ?? ('whois.nic.' . $tld);
}

function whoisLookupRaw(string $domain): ?string
{
    $domain = strtolower(trim($domain));

    $iana = whoisTcpQuery($domain, 'whois.iana.org', 5);
    $server = null;
    if ($iana !== null && preg_match('/^refer:\s*(\S+)/mi', $iana, $m)) {
        $server = trim($m[1]);
    }
    if ($server === null) {
        $server = whoisServerForDomain($domain);
    }

    $response = whoisTcpQuery($domain, $server, 6);
    if ($response === null) {
        return null;
    }

    if (preg_match('/Registrar WHOIS Server:\s*(\S+)/i', $response, $m)) {
        $registrarServer = trim($m[1]);
        if ($registrarServer !== '' && strcasecmp($registrarServer, $server) !== 0) {
            $registrarResponse = whoisTcpQuery($domain, $registrarServer, 6);
            if ($registrarResponse !== null) {
                $response = $registrarResponse;
            }
        }
    }

    return $response;
}

function whoisRdapLookup(string $domain): ?array {
    $fetched = skyaiFetchUrl(
        'https://rdap.org/domain/' . rawurlencode(strtolower(trim($domain))),
        'GET',
        6,
        true,
        ['Accept: application/rdap+json, application/json']
    );
    if (isset($fetched['error']) || (int) ($fetched['code'] ?? 0) !== 200) {
        return null;
    }
    $json = json_decode((string) ($fetched['body'] ?? ''), true);
    if (!is_array($json) || empty($json)) {
        return null;
    }
    $summary = passiveRdapSummary($json);
    return !empty($summary['whois']) ? $summary : null;
}

function whoisParseRawText(string $raw): array {
    $lines = explode("\n", str_replace("\r", '', $raw));
    $result = [];
    $map = [
        'domain_name' => 'Domain Name',
        'registrar' => 'Registrar',
        'registrar_url' => 'Registrar URL',
        'updated_date' => 'Updated Date',
        'creation_date' => 'Creation Date',
        'registry_expiry_date' => 'Registry Expiry Date',
        'registrar_registration_expiration_date' => 'Registrar Registration Expiration Date',
        'expiry_date' => 'Expiry Date',
        'expiration_date' => 'Expiration Date',
        'paid_till' => 'paid-till',
        'registrar_abuse_contact_email' => 'Registrar Abuse Contact Email',
        'registrar_abuse_contact_phone' => 'Registrar Abuse Contact Phone',
        'name_server' => 'Name Server',
        'nserver' => 'Name Server',
        'domain_status' => 'Domain Status',
        'status' => 'Domain Status',
        'dnssec' => 'DNSSEC',
        'registrant_organization' => 'Registrant Organization',
        'registrant_country' => 'Registrant Country',
    ];
    foreach ($lines as $line) {
        $line = trim($line);
        if (strpos($line, '>>> Last update of whois database') === 0) break;
        if (strpos($line, ':') === false) continue;
        [$key, $value] = explode(':', $line, 2);
        $key = preg_replace('/[^a-z0-9]+/', '_', strtolower(trim($key)));
        $value = trim($value);
        if (!$value || $key === '%' || $key === '#') continue;
        if (isset($map[$key])) {
            $label = $map[$key];
            if ($label === 'Name Server' || $label === 'Domain Status') {
                if ($label === 'Domain Status') {
                    $value = trim(preg_replace('/\s*\(?\s*https?:\/\/\S+.*/', '', $value));
                }
                if ($value !== '' && !in_array($value, $result[$label] ?? [], true)) {
                    $result[$label][] = $value;
                }
            } elseif (!isset($result[$label])) {
                $result[$label] = $value;
            }
        }
    }
    return $result;
}

function whoisLookup($domain) {
    $candidates = passiveRegistrableCandidates((string) $domain);
    if (empty($candidates)) {
        $candidates = [strtolower(trim((string) $domain))];
    }

    $bestResult = [];
    $bestExpiry = ['expiry_date' => null, 'days_remaining' => null];
    $bestLock = ['known' => false, 'locked' => false, 'statuses' => []];
    $source = 'whois';
    $queriedDomain = $candidates[0];

    foreach ($candidates as $candidate) {
        $raw = whoisLookupRaw($candidate);
        $parsed = $raw !== null ? whoisParseRawText($raw) : [];
        $expiry = !empty($parsed) ? passiveWhoisExpiry($parsed) : ['expiry_date' => null, 'days_remaining' => null];
        $lock = passiveDomainLock($parsed['Domain Status'] ?? []);

        // Fallback or enrich via HTTPS RDAP when TCP port-43 WHOIS failed or omitted expiry/status
        if (empty($parsed) || $expiry['expiry_date'] === null || !$lock['known']) {
            $rdap = whoisRdapLookup($candidate);
            if ($rdap !== null) {
                if (empty($parsed)) {
                    $parsed = $rdap['whois'];
                    $source = 'rdap';
                } else {
                    foreach ($rdap['whois'] as $k => $v) {
                        if (!isset($parsed[$k])) $parsed[$k] = $v;
                    }
                    $source = 'whois+rdap';
                }
                if ($expiry['expiry_date'] === null) {
                    $expiry = [
                        'expiry_date' => $rdap['expiry_date'],
                        'days_remaining' => $rdap['days_remaining'],
                    ];
                }
                if (!$lock['known']) {
                    $lock = $rdap['transfer_lock'];
                }
            }
        }

        if (!empty($parsed)) {
            $bestResult = $parsed;
            $bestExpiry = $expiry;
            $bestLock = $lock;
            $queriedDomain = $candidate;
            break;
        }
    }

    if (empty($bestResult)) {
        return ['error' => 'No registration data returned via WHOIS or RDAP for this domain.'];
    }

    return [
        'whois' => $bestResult,
        'queried_domain' => $queriedDomain,
        'source' => $source,
        'expiry_date' => $bestExpiry['expiry_date'],
        'days_remaining' => $bestExpiry['days_remaining'],
        'transfer_lock' => $bestLock,
    ];
}

// ── IP Geolocation ──
function ipGeoBatch(array $ips) {
    if (empty($ips)) return [];
    $ips = array_slice(array_values(array_unique($ips)), 0, 100);
    $url = 'http://ip-api.com/batch?fields=status,message,query,country,countryCode,city,isp,org,hosting';
    $ctx = stream_context_create([
        'http' => [
            'method' => 'POST',
            'header' => "Content-Type: application/json\r\nUser-Agent: sky-health-check/1.0 Tools Bot\r\n",
            'content' => json_encode($ips),
            'timeout' => 10,
        ],
        'ssl' => ['verify_peer' => false],
    ]);
    $response = @file_get_contents($url, false, $ctx);
    if (!$response) return [];
    $data = json_decode($response, true);
    if (!is_array($data)) return [];
    $map = [];
    foreach ($data as $row) {
        if (($row['status'] ?? '') !== 'success') continue;
        $map[$row['query']] = [
            'country' => $row['country'] ?? null,
            'countryCode' => $row['countryCode'] ?? null,
            'city' => $row['city'] ?? null,
            'isp' => $row['isp'] ?? null,
            'org' => $row['org'] ?? null,
            'hosting' => $row['hosting'] ?? false,
        ];
    }
    return $map;
}

function ipGeo($ip) {
    if (!filter_var($ip, FILTER_VALIDATE_IP)) return ['error' => 'Invalid IP address.'];
    $url = 'http://ip-api.com/json/' . urlencode($ip) . '?fields=status,message,country,regionName,city,zip,lat,lon,timezone,isp,org,as,query';
    $ctx = stream_context_create(['http'=>['timeout'=>8],'ssl'=>['verify_peer'=>false]]);
    $response = @file_get_contents($url, false, $ctx);
    if (!$response) return ['error' => 'Geolocation lookup failed.'];
    $data = json_decode($response, true);
    if (!$data || ($data['status']??'') !== 'success') return ['error' => $data['message']??'Unknown error.'];
    return [
        'ip' => $data['query'],
        'country' => $data['country'] ?? '—',
        'region' => $data['regionName'] ?? '—',
        'city' => $data['city'] ?? '—',
        'isp' => $data['isp'] ?? '—',
        'asn' => $data['as'] ?? '—',
        'timezone' => $data['timezone'] ?? '—',
        'lat' => $data['lat'] ?? 0,
        'lon' => $data['lon'] ?? 0,
        'location' => ['country'=>$data['country']??'—','region'=>$data['regionName']??'—','city'=>$data['city']??'—','zip'=>$data['zip']??'—','lat'=>$data['lat']??0,'lon'=>$data['lon']??0,'timezone'=>$data['timezone']??'—'],
        'network' => ['isp'=>$data['isp']??'—','org'=>$data['org']??'—','as'=>$data['as']??'—'],
    ];
}

// ── Speed Test (SSRF-protected) ──
function speedTest($url) {
    if (!filter_var($url, FILTER_VALIDATE_URL)) return ['error' => 'Invalid URL.'];
    $host = parse_url($url, PHP_URL_HOST);
    if (!$host) return ['error' => 'Invalid URL.'];
    if (resolveAndBlockPrivate($host) === null) return ['error' => 'Private/internal IPs are not allowed.'];
    $results = ['url' => $url];
    $domain = $host;

    $dnsStart = microtime(true);
    @dns_get_record(dnsAbsolute($domain), DNS_A);
    $results['dns'] = round((microtime(true) - $dnsStart) * 1000) . 'ms';

    $start = microtime(true);
    $fetched = skyaiFetchUrl($url, 'GET', 15);
    $total = round((microtime(true) - $start) * 1000);
    if (isset($fetched['error'])) return ['error' => 'Could not connect. The URL may be unreachable.'];
    $body = (string) ($fetched['body'] ?? '');

    $results['total'] = $total . 'ms';
    $results['size'] = round(strlen($body) / 1024, 1) . ' KB';

    $results['status'] = (int) ($fetched['code'] ?? 0);

    // Rough TTFB estimate
    $sizeKB = strlen($body) / 1024;
    $ttfb = max(1, round($total - ($sizeKB * 0.5)));
    $results['ttfb'] = $ttfb . 'ms';

    if ($total < 300) $results['rating'] = 'Fast';
    elseif ($total < 1000) $results['rating'] = 'Moderate';
    else $results['rating'] = 'Slow';

    return $results;
}

// One check of a host at a time, so this site cannot be used to hammer someone.
function reserveTargetCheck(string $target, int $seconds = 30): bool {
    $target = strtolower(trim($target));
    if ($target === '') return true;
    $dir = sys_get_temp_dir() . '/skyai-target';
    if (!is_dir($dir)) @mkdir($dir, 0755, true);
    $fp = @fopen($dir . '/' . md5($target), 'c+');
    if (!$fp) return true;
    if (!flock($fp, LOCK_EX)) { fclose($fp); return true; }
    $prev = (int) stream_get_contents($fp);
    $now = time();
    if ($prev && ($now - $prev) < $seconds) {
        flock($fp, LOCK_UN);
        fclose($fp);
        return false;
    }
    ftruncate($fp, 0);
    rewind($fp);
    fwrite($fp, (string) $now);
    fflush($fp);
    flock($fp, LOCK_UN);
    fclose($fp);
    return true;
}

// ── Website reachability (HTTP and HTTPS only) ──
// Deliberately not a general port scanner. SSH, databases, remote desktop,
// and other services are not probed.
function portScan($target) {
    $ports = [
        80 => 'HTTP',
        443 => 'HTTPS',
    ];

    // SSRF check — resolve and block private IPs
    $ip = $target;
    if (!filter_var($target, FILTER_VALIDATE_IP)) {
        $dns = @dns_get_record(dnsAbsolute($target), DNS_A);
        if (empty($dns)) return ['error' => 'Could not resolve hostname.'];
        $ip = $dns[0]['ip'];
    }

    if (isPrivateIp($ip)) return ['error' => 'Private/internal IPs are not allowed.'];

    // Async concurrent connects
    $pending = [];
    foreach ($ports as $port => $service) {
        $sock = @stream_socket_client(
            "tcp://$ip:$port", $errno, $errstr, 3.0,
            STREAM_CLIENT_ASYNC_CONNECT | STREAM_CLIENT_CONNECT
        );
        if ($sock !== false) {
            stream_set_blocking($sock, false);
            $pending[(int)$sock] = ['sock'=>$sock, 'port'=>$port, 'service'=>$service];
        }
    }

    $open = [];
    $closed = 0;
    $deadline = microtime(true) + 2.5;
    while (!empty($pending) && microtime(true) < $deadline) {
        $read = $write = $except = [];
        foreach ($pending as $info) { $write[] = $info['sock']; $except[] = $info['sock']; }
        $remaining = max(0, ($deadline - microtime(true)) * 1000000);
        $n = @stream_select($read, $write, $except, (int)floor($remaining / 1000000), (int)$remaining % 1000000);
        if ($n === false) break;
        $resolved = [];
        foreach ($write as $sock) {
            $id = (int)$sock;
            if (isset($resolved[$id]) || !isset($pending[$id])) continue;
            if (@stream_socket_get_name($sock, true) !== false) {
                $open[] = ['port'=>$pending[$id]['port'], 'service'=>$pending[$id]['service']];
            } else {
                $closed++;
            }
            $resolved[$id] = true;
        }
        foreach ($except as $sock) {
            $id = (int)$sock;
            if (isset($resolved[$id]) || !isset($pending[$id])) continue;
            $closed++;
            $resolved[$id] = true;
        }
        foreach ($resolved as $id => $_) { @fclose($pending[$id]['sock']); unset($pending[$id]); }
    }
    foreach ($pending as $info) { $closed++; @fclose($info['sock']); }

    return ['target'=>$ip,'open_ports'=>$open,'closed_count'=>$closed,'total_scanned'=>count($ports)];
}

// ── Reverse IP Lookup ──
function reverseIp($ip) {
    if (!filter_var($ip, FILTER_VALIDATE_IP)) return ['error' => 'Invalid IP address.'];

    $hostname = @gethostbyaddr($ip);
    if ($hostname === $ip || !$hostname) $hostname = null;

    $url = 'http://ip-api.com/json/' . urlencode($ip) . '?fields=status,message,hosting,org,as,query,reverse';
    $ctx = stream_context_create(['http'=>['timeout'=>8],'ssl'=>['verify_peer'=>false]]);
    $resp = @file_get_contents($url, false, $ctx);
    $data = $resp ? json_decode($resp, true) : null;
    $isHosting = $data['hosting'] ?? false;

    return [
        'ip' => $ip,
        'hostname' => $hostname,
        'hosting' => $isHosting ? 'Yes (likely cloud/server)' : 'No (likely residential/business)',
        'org' => $data['org'] ?? '—',
        'as' => $data['as'] ?? '—',
        'reverse_dns' => $data['reverse'] ?? null,
    ];
}

// ── Subdomain Finder (DNS enumeration) ──
// Names are resolved in parallel over DNS-over-HTTPS. A sequential
// dns_get_record() loop takes ~1s per name here (~2 min for this list) and
// the health check dies at nginx's 60s FastCGI timeout before it can answer.
function subdomainFinder($domain) {
    // Names a normal site publishes. Not a hunt for admin panels, databases, or VPNs.
    $prefixes = ['www','mail','api','blog','shop','cdn','app','m','webmail','smtp','imap','autodiscover','ns1','ns2','status'];

    $names = [];
    foreach ($prefixes as $prefix) {
        $names[] = $prefix . '.' . $domain;
    }
    $probe = 'skyai-check-' . bin2hex(random_bytes(3)) . '.' . $domain;

    $all = [];
    $resolved = subdomainLookupMap(array_merge($names, [$probe]), 'A', $all);
    if ($resolved === null) {
        $resolved = subdomainLookupSequential(array_merge($names, [$probe]), 'A', 8.0);
        $all = [];
        foreach ($resolved as $name => $ip) $all[$name] = [$ip];
    }
    $wildcardIps = $all[$probe] ?? [];
    unset($resolved[$probe]);

    $found = namesBesideWildcard($resolved, $wildcardIps);

    $aaaaNames = [];
    foreach (['www','api','mail','app','cdn'] as $prefix) {
        $sub = $prefix . '.' . $domain;
        if (!isset($resolved[$sub])) $aaaaNames[] = $sub;
    }
    if ($aaaaNames) {
        $aaaa = subdomainLookupMap($aaaaNames, 'AAAA');
        if ($aaaa === null) $aaaa = subdomainLookupSequential($aaaaNames, 'AAAA', 3.0);
        foreach ($aaaa as $sub => $ip) {
            $found[] = ['subdomain' => $sub, 'ip' => $ip];
        }
    }

    $resolvedNames = array_column($found, 'subdomain');
    $publicNames = passiveMergeNames($resolvedNames, [], $domain);
    $candidates = array_slice(array_values(array_unique(array_merge([$domain], $resolvedNames))), 0, 25);
    $dangling = danglingNames($candidates);

    return [
        'subdomains' => $found,
        'total' => count($found),
        'wildcard' => $wildcardIps !== [],
        'public_names' => array_slice($publicNames, 0, 40),
        'public_names_total' => count($publicNames),
        'dangling' => $dangling,
    ];
}

/** @return list<array{name:string,target:string}> */
function danglingNames(array $names): array {
    $cnames = dohAnswers($names, 'CNAME');
    if ($cnames === null) return [];
    $pairs = [];
    foreach ($cnames as $name => $values) {
        $target = rtrim(strtolower((string) ($values[0] ?? '')), '.');
        if ($target !== '') $pairs[$name] = $target;
    }
    if ($pairs === []) return [];
    $targets = array_values(array_unique(array_values($pairs)));
    $a = dohAnswers($targets, 'A') ?? [];
    $aaaa = dohAnswers($targets, 'AAAA') ?? [];
    $has = [];
    foreach ($targets as $target) {
        $has[$target] = !empty($a[$target]) || !empty($aaaa[$target]);
    }
    return danglingFromLookups($pairs, $has);
}

/**
 * DNS-over-HTTPS answers. name => list of values. Null when DoH is down.
 *
 * @return ?array<string,list<string>>
 */
function dohAnswers(array $names, string $type): ?array {
    if ($names === [] || !function_exists('curl_multi_init')) return null;
    $rrtypes = ['A' => 1, 'AAAA' => 28, 'CNAME' => 5, 'TXT' => 16, 'NS' => 2, 'DS' => 43, 'DNSKEY' => 48, 'CAA' => 257];
    $rrtype = $rrtypes[$type] ?? 1;
    $found = [];
    $ok = false;
    foreach (array_chunk(array_values($names), 40) as $batch) {
        $mh = curl_multi_init();
        $handles = [];
        foreach ($batch as $name) {
            $url = 'https://cloudflare-dns.com/dns-query?name=' . rawurlencode($name) . '&type=' . rawurlencode($type);
            $ch = curl_init($url);
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT => 4,
                CURLOPT_CONNECTTIMEOUT => 2,
                CURLOPT_HTTPHEADER => ['Accept: application/dns-json'],
                CURLOPT_USERAGENT => 'sky-health-check/1.0 Tools Bot',
            ]);
            curl_multi_add_handle($mh, $ch);
            $handles[$name] = $ch;
        }
        $running = null;
        do {
            $status = curl_multi_exec($mh, $running);
            if ($running) curl_multi_select($mh, 1.0);
        } while ($running && $status === CURLM_OK);
        foreach ($handles as $name => $ch) {
            $body = curl_multi_getcontent($ch);
            $values = [];
            if (curl_getinfo($ch, CURLINFO_HTTP_CODE) === 200 && is_string($body) && $body !== '') {
                $ok = true;
                $json = json_decode($body, true);
                foreach (($json['Answer'] ?? []) as $ans) {
                    if ((int) ($ans['type'] ?? 0) === $rrtype && ($ans['data'] ?? '') !== '') {
                        $data = (string) $ans['data'];
                        $values[] = $type === 'TXT'
                            ? trim($data, '"')
                            : ($type === 'CAA' ? $data : rtrim($data, '.'));
                    }
                }
            }
            $found[strtolower(rtrim($name, '.'))] = $values;
            curl_multi_remove_handle($mh, $ch);
            unset($ch);
        }
        unset($mh);
    }
    return $ok ? $found : null;
}

/**
 * Resolve many names at once via Cloudflare DNS-over-HTTPS.
 * Returns name => address, or null when DoH itself is unreachable
 * (so the caller can fall back to the system resolver).
 */
function subdomainLookupMap(array $names, string $type, ?array &$all = null): ?array {
    if ($names === [] || !function_exists('curl_multi_init')) return null;

    $rrtype = $type === 'AAAA' ? 28 : 1;
    $found = [];
    $ok = false;

    foreach (array_chunk(array_values($names), 40) as $batch) {
        $mh = curl_multi_init();
        $handles = [];
        foreach ($batch as $name) {
            $url = 'https://cloudflare-dns.com/dns-query?name=' . rawurlencode($name) . '&type=' . rawurlencode($type);
            $ch = curl_init($url);
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT => 4,
                CURLOPT_CONNECTTIMEOUT => 2,
                CURLOPT_HTTPHEADER => ['Accept: application/dns-json'],
                CURLOPT_USERAGENT => 'sky-health-check/1.0 Tools Bot',
            ]);
            curl_multi_add_handle($mh, $ch);
            $handles[$name] = $ch;
        }

        $running = null;
        do {
            $status = curl_multi_exec($mh, $running);
            if ($running) curl_multi_select($mh, 1.0);
        } while ($running && $status === CURLM_OK);

        foreach ($handles as $name => $ch) {
            $body = curl_multi_getcontent($ch);
            if (curl_getinfo($ch, CURLINFO_HTTP_CODE) === 200 && is_string($body) && $body !== '') {
                $ok = true;
                $json = json_decode($body, true);
                $ips = [];
                foreach (($json['Answer'] ?? []) as $ans) {
                    if ((int) ($ans['type'] ?? 0) === $rrtype && ($ans['data'] ?? '') !== '') {
                        $ips[] = $ans['data'];
                    }
                }
                if ($ips) {
                    $found[$name] = $ips[0];
                    if ($all !== null) $all[$name] = array_values(array_unique($ips));
                }
            }
            curl_multi_remove_handle($mh, $ch);
            unset($ch);
        }
        unset($mh);
    }

    return $ok ? $found : null;
}

/** Time-boxed system-resolver fallback. Stops when the budget runs out. */
function subdomainLookupSequential(array $names, string $type, float $budgetSeconds): array {
    $const = $type === 'AAAA' ? DNS_AAAA : DNS_A;
    $key = $type === 'AAAA' ? 'ipv6' : 'ip';
    $found = [];
    $deadline = microtime(true) + $budgetSeconds;
    foreach ($names as $name) {
        if (microtime(true) >= $deadline) break;
        $records = @dns_get_record(dnsAbsolute($name), $const);
        if (!empty($records[0][$key])) $found[$name] = $records[0][$key];
    }
    return $found;
}

// ── What's My IP ──
// Returns client IP via getClientIp() in switch case 'ip'

// ── Ping Test (TCP connect — ICMP often unavailable in containers) ──
function pingTest($host) {
    $displayHost = $host;
    $target = $host;
    if (!filter_var($host, FILTER_VALIDATE_IP)) {
        $resolved = resolveAndBlockPrivate($host);
        if ($resolved === null) {
            return ['ping' => ['host' => $displayHost, 'reachable' => false, 'error' => 'Could not resolve host.']];
        }
        $target = $resolved;
    } elseif (isPrivateIp($host)) {
        return ['error' => 'Private/internal IPs are not allowed.'];
    }

    $ports = [443, 80];
    $total = 4;
    $samples = [];
    for ($i = 0; $i < $total; $i++) {
        foreach ($ports as $port) {
            $start = microtime(true);
            $sock = @stream_socket_client("tcp://$target:$port", $errno, $errstr, 2);
            $ms = (int)round((microtime(true) - $start) * 1000);
            if ($sock) {
                fclose($sock);
                $samples[] = $ms;
                break;
            }
        }
        usleep(150000);
    }

    if (empty($samples)) {
        return ['ping' => [
            'host' => $displayHost, 'reachable' => false,
            'loss' => 100, 'min' => 0, 'max' => 0, 'avg' => 0, 'jitter' => 0,
            'received' => 0, 'total' => $total, 'samples' => [],
            'error' => 'Host did not respond on ports 443 or 80.',
        ]];
    }

    $received = count($samples);
    $loss = (int)round((($total - $received) / $total) * 100);
    $min = min($samples);
    $max = max($samples);
    $avg = (int)round(array_sum($samples) / $received);
    $jitter = 0;
    if ($received > 1) {
        $diffs = [];
        for ($i = 1; $i < $received; $i++) $diffs[] = abs($samples[$i] - $samples[$i - 1]);
        $jitter = (int)round(array_sum($diffs) / count($diffs));
    }

    return ['ping' => [
        'host' => $displayHost, 'reachable' => true,
        'loss' => $loss, 'min' => $min, 'max' => $max, 'avg' => $avg, 'jitter' => $jitter,
        'received' => $received, 'total' => $total, 'samples' => $samples,
    ]];
}

// ── Traceroute ──
function tracerouteTest($host) {
    if (filter_var($host, FILTER_VALIDATE_IP)) {
        if (isPrivateIp($host)) return ['error' => 'Private/internal IPs are not allowed.'];
        $target = $host;
    } else {
        $resolved = resolveAndBlockPrivate($host);
        if ($resolved === null) return ['error' => 'Could not resolve host.'];
        $target = $host;
    }

    $tracerouteBin = is_executable('/usr/sbin/traceroute') ? '/usr/sbin/traceroute' : 'traceroute';
    // Cap the run. -m 20 -q 3 -w 2 can sit for about two minutes when hops
    // don't answer, which blows the health-check request past nginx's timeout.
    $limit = is_executable('/usr/bin/timeout') ? 'timeout 20 ' : '';
    $cmd = $limit . $tracerouteBin . ' -m 20 -q 3 -w 2 ' . escapeshellarg($target) . ' 2>&1';
    exec($cmd, $lines, $code);
    if (empty($lines)) return ['error' => 'Traceroute is unavailable on this server.'];

    $hops = [];
    foreach ($lines as $line) {
        if (!preg_match('/^\s*(\d+)\s+(.+)$/', $line, $m)) continue;
        $hopNum = (int)$m[1];
        $rest = trim($m[2]);
        $latencies = [];
        if (preg_match_all('/([\d.]+)\s*ms/', $rest, $ms)) {
            $latencies = array_map('floatval', $ms[1]);
        }
        while (count($latencies) < 3) $latencies[] = null;

        $ip = null;
        $dns = null;
        if (preg_match('/^([\d.]+)/', $rest, $ipm)) {
            $ip = $ipm[1];
        } elseif (strpos($rest, '*') === 0) {
            $ip = '*';
        } else {
            $parts = preg_split('/\s+/', $rest);
            $dns = $parts[0] ?? null;
            if (isset($parts[0]) && filter_var($parts[0], FILTER_VALIDATE_IP)) $ip = $parts[0];
        }

        if ($ip && $ip !== '*' && !filter_var($ip, FILTER_VALIDATE_IP)) {
            $dns = $ip;
            $ip = @gethostbyname($ip);
            if ($ip === $dns) $ip = null;
        }

        $valid = array_filter($latencies, fn($v) => $v !== null);
        $avg = $valid ? (int)round(array_sum($valid) / count($valid)) : 0;

        $hops[] = [
            'hop' => $hopNum,
            'ip' => $ip ?: '*',
            'dns' => $dns,
            'latency' => array_slice($latencies, 0, 3),
            'avg' => $avg,
        ];
    }

    if (empty($hops)) return ['error' => 'No route data returned. The host may block traceroute.'];

    // Enrich hops with geolocation / datacenter info via ip-api.com batch
    $uniqueIps = [];
    foreach ($hops as $hop) {
        $ip = $hop['ip'] ?? '';
        if ($ip && $ip !== '*' && filter_var($ip, FILTER_VALIDATE_IP) && !isPrivateIp($ip)) {
            $uniqueIps[$ip] = true;
        }
    }
    $geoMap = ipGeoBatch(array_keys($uniqueIps));
    foreach ($hops as &$hop) {
        $ip = $hop['ip'] ?? '';
        if (isset($geoMap[$ip])) {
            $g = $geoMap[$ip];
            $hop['country'] = $g['country'] ?? null;
            $hop['countryCode'] = $g['countryCode'] ?? null;
            $hop['city'] = $g['city'] ?? null;
            $hop['isp'] = $g['isp'] ?? null;
            $hop['org'] = $g['org'] ?? null;
            $hop['hosting'] = $g['hosting'] ?? false;
            $hop['datacenter'] = ($g['hosting'] ?? false)
                ? ($g['org'] ?: $g['isp'] ?: null)
                : null;
        }
    }
    unset($hop);

    $allAvg = array_filter(array_column($hops, 'avg'));
    $timeouts = count(array_filter($hops, fn($h) => $h['avg'] === 0));
    return [
        'hops' => $hops,
        'total_hops' => count($hops),
        'avg_latency' => $allAvg ? (int)round(array_sum($allAvg) / count($allAvg)) : 0,
        'packet_loss' => count($hops) ? (int)round(($timeouts / count($hops)) * 100) : 0,
    ];
}

// ── DNS Propagation (DNS-over-HTTPS) ──
function dnsPropagation($domain, $type) {
    $allowed = ['A', 'AAAA', 'MX', 'TXT', 'CNAME', 'NS'];
    if (!in_array($type, $allowed, true)) return ['error' => 'Invalid record type.'];

    $typeMap = ['A' => 1, 'AAAA' => 28, 'MX' => 15, 'TXT' => 16, 'CNAME' => 5, 'NS' => 2];
    $typeCode = $typeMap[$type];

    $resolvers = [
        ['server' => 'Google Public DNS', 'host' => '8.8.8.8', 'location' => 'United States', 'url' => 'https://dns.google/resolve'],
        ['server' => 'Google Public DNS', 'host' => '8.8.4.4', 'location' => 'United States', 'url' => 'https://dns.google/resolve'],
        ['server' => 'Cloudflare DNS', 'host' => '1.1.1.1', 'location' => 'Global Anycast', 'url' => 'https://cloudflare-dns.com/dns-query'],
        ['server' => 'Cloudflare DNS', 'host' => '1.0.0.1', 'location' => 'Global Anycast', 'url' => 'https://cloudflare-dns.com/dns-query'],
        ['server' => 'Quad9', 'host' => '9.9.9.9', 'location' => 'Global Anycast', 'url' => 'https://dns.quad9.net:5053/dns-query'],
        ['server' => 'OpenDNS', 'host' => '208.67.222.222', 'location' => 'United States', 'url' => 'https://doh.opendns.com/dns-query'],
    ];

    $results = [];
    foreach ($resolvers as $r) {
        $records = dnsQueryDoH($r['url'], $domain, $typeCode, $type);
        $results[] = [
            'server' => $r['server'],
            'host' => $r['host'],
            'location' => $r['location'],
            'records' => $records['records'] ?? [],
            'error' => $records['error'] ?? null,
        ];
    }

    $sets = [];
    foreach ($results as $res) {
        if ($res['error'] || empty($res['records'])) continue;
        sort($res['records']);
        $key = implode('|', $res['records']);
        $sets[$key] = ($sets[$key] ?? 0) + 1;
    }

    $responding = count(array_filter($results, fn($r) => !$r['error'] && !empty($r['records'])));
    $total = count($results);
    if ($responding === 0) {
        $status = 'pending';
        $message = 'No resolvers returned records yet — propagation may still be in progress.';
    } elseif ($responding === $total && count($sets) <= 1) {
        $status = 'full';
        $message = "Fully propagated — all $total resolvers agree.";
    } else {
        $status = 'partial';
        $message = "Partial propagation — $responding of $total resolvers agree.";
    }

    return ['propagation' => ['status' => $status, 'message' => $message], 'results' => $results];
}

function dnsQueryDoH($baseUrl, $domain, $typeCode, $typeLabel) {
    $isGoogle = strpos($baseUrl, 'dns.google') !== false;
    $url = $isGoogle
        ? $baseUrl . '?name=' . urlencode($domain) . '&type=' . $typeCode
        : $baseUrl . '?name=' . urlencode($domain) . '&type=' . $typeLabel;

    $headers = $isGoogle ? '' : "Accept: application/dns-json\r\n";
    $ctx = stream_context_create([
        'http' => ['method' => 'GET', 'timeout' => 8, 'header' => $headers . "User-Agent: sky-health-check/1.0 Tools Bot\r\n"],
        'ssl' => ['verify_peer' => true, 'verify_peer_name' => true],
    ]);
    $body = @file_get_contents($url, false, $ctx);
    if ($body === false) return ['error' => 'Query failed', 'records' => []];

    $data = json_decode($body, true);
    if (!$data) return ['error' => 'Invalid response', 'records' => []];

    $answers = $data['Answer'] ?? $data['answer'] ?? [];
    if (empty($answers)) return ['records' => []];

    $records = [];
    foreach ($answers as $ans) {
        $raw = $ans['data'] ?? '';
        if ($typeLabel === 'MX' && isset($ans['data'])) {
            $records[] = trim($ans['data']);
        } elseif ($typeLabel === 'TXT') {
            $records[] = trim($raw, '"');
        } else {
            $records[] = $raw;
        }
    }
    return ['records' => array_values(array_unique($records))];
}

// ── robots.txt Checker ──
function robotsChecker($domain) {
    $ip = resolveAndBlockPrivate($domain);
    if ($ip === null) return ['error' => 'Private/internal IPs are not allowed.'];

    $urls = ['https://' . $domain . '/robots.txt', 'http://' . $domain . '/robots.txt'];
    $body = false;
    $status = 0;
    foreach ($urls as $url) {
        $fetched = skyaiFetchUrl($url, 'GET', 8, true);
        if (!isset($fetched['error'])) {
            $status = (int) ($fetched['code'] ?? 0);
            $candidateBody = (string) ($fetched['body'] ?? '');
            if (trim($candidateBody) !== '' && $status >= 200 && $status < 400) {
                $body = $candidateBody;
                break;
            }
        }
    }

    $found = ($body !== false && trim($body) !== '' && $status >= 200 && $status < 400);
    if (!$found) {
        return [
            'domain' => $domain,
            'found' => false,
            'raw' => '',
            'sitemaps' => [],
            'rules' => [],
            'issues' => [['level' => 'warning', 'message' => 'No robots.txt found at /robots.txt.']],
        ];
    }

    $raw = trim($body);
    $sitemaps = [];
    $groups = [];
    $currentAgent = '*';
    $issues = [];

    foreach (explode("\n", $raw) as $line) {
        $line = trim($line);
        if ($line === '' || $line[0] === '#') continue;
        if (stripos($line, 'sitemap:') === 0) {
            $sitemaps[] = trim(substr($line, 8));
            continue;
        }
        if (strpos($line, ':') === false) continue;
        list($key, $value) = array_map('trim', explode(':', $line, 2));
        $keyLower = strtolower($key);

        if ($keyLower === 'user-agent') {
            $currentAgent = $value ?: '*';
            if (!isset($groups[$currentAgent])) $groups[$currentAgent] = [];
        } elseif ($keyLower === 'disallow') {
            $groups[$currentAgent][] = ['type' => 'Disallow', 'path' => $value === '' ? '/' : $value];
            if ($value === '/' || $value === '/*') {
                $issues[] = ['level' => 'problem', 'message' => "User-agent $currentAgent disallows all crawlers ($value)."];
            }
        } elseif ($keyLower === 'allow') {
            $groups[$currentAgent][] = ['type' => 'Allow', 'path' => $value];
        }
    }

    if (empty($sitemaps)) {
        $issues[] = ['level' => 'warning', 'message' => 'No Sitemap directive found — consider adding one for SEO.'];
    } else {
        $issues[] = ['level' => 'good', 'message' => count($sitemaps) . ' sitemap(s) declared.'];
    }

    $rules = [];
    foreach ($groups as $agent => $agentRules) {
        if (!empty($agentRules)) $rules[] = ['agent' => $agent, 'rules' => $agentRules];
    }

    return [
        'domain' => $domain,
        'found' => true,
        'raw' => $raw,
        'sitemaps' => $sitemaps,
        'rules' => $rules,
        'issues' => $issues,
    ];
}

// ── Security Headers Analyzer ──
function securityHeaders($domain) {
    $url = 'https://' . $domain . '/';
    $fetched = skyaiFetchUrl($url, 'GET', 10);
    if (isset($fetched['error']) || empty($fetched['headers'])) {
        $fetched = skyaiFetchUrl('https://' . $domain, 'HEAD', 10);
    }
    if (isset($fetched['error'])) return $fetched;
    if (empty($fetched['headers'])) return ['error' => 'Could not fetch headers. Domain may be unreachable.'];

    $headers = [];
    foreach ($fetched['headers'] as $k => $v) {
        $headers[strtolower($k)] = $v;
    }

    $checks = [
        ['name' => 'Content-Security-Policy', 'key' => 'content-security-policy', 'recommendation' => 'Add a CSP header to mitigate XSS attacks.'],
        ['name' => 'Strict-Transport-Security', 'key' => 'strict-transport-security', 'recommendation' => 'Add HSTS with max-age of at least 31536000.'],
        ['name' => 'X-Frame-Options', 'key' => 'x-frame-options', 'recommendation' => 'Set to DENY or SAMEORIGIN to prevent clickjacking.'],
        ['name' => 'X-Content-Type-Options', 'key' => 'x-content-type-options', 'recommendation' => 'Set to nosniff to prevent MIME sniffing.'],
        ['name' => 'Referrer-Policy', 'key' => 'referrer-policy', 'recommendation' => 'Set a referrer policy such as strict-origin-when-cross-origin.'],
        ['name' => 'Permissions-Policy', 'key' => 'permissions-policy', 'recommendation' => 'Restrict browser features like camera and microphone.'],
        ['name' => 'X-XSS-Protection', 'key' => 'x-xss-protection', 'recommendation' => 'Legacy header — CSP is preferred, but 1; mode=block helps older browsers.'],
        ['name' => 'Cross-Origin-Opener-Policy', 'key' => 'cross-origin-opener-policy', 'recommendation' => 'Set COOP to same-origin to isolate browsing context.'],
    ];

    $headerResults = [];
    $score = 0;
    foreach ($checks as $check) {
        $val = $headers[$check['key']] ?? null;
        $status = 'fail';
        if ($val) {
            if ($check['key'] === 'strict-transport-security' && !preg_match('/max-age=\d+/', strtolower($val))) {
                $status = 'weak';
            } elseif ($check['key'] === 'x-content-type-options' && stripos($val, 'nosniff') === false) {
                $status = 'weak';
            } elseif ($check['key'] === 'x-xss-protection') {
                $status = 'weak';
            } else {
                $status = 'pass';
                $score++;
            }
        }
        $headerResults[] = [
            'name' => $check['name'],
            'value' => $val,
            'status' => $status,
            'recommendation' => $check['recommendation'],
        ];
    }

    $total = count($checks);
    if ($score >= 7) $grade = 'A';
    elseif ($score >= 6) $grade = 'B';
    elseif ($score >= 5) $grade = 'C';
    elseif ($score >= 4) $grade = 'D';
    else $grade = 'F';

    return [
        'domain' => $domain,
        'grade' => $grade,
        'score' => $score,
        'total' => $total,
        'headers' => $headerResults,
        'raw_headers' => $fetched['headers'],
        'announced' => passiveAnnouncedSoftware($fetched['headers']),
        'version_disclosure' => passiveVersionDisclosure($fetched['headers']),
        'https_redirect' => passiveHttpsRedirectFrom($domain),
        'security_txt' => passiveSecurityTxt($domain),
        'cookies' => passiveCookieFlags($fetched['set_cookie'] ?? []),
    ];
}

function passiveHttpsRedirectFrom(string $domain): string {
    $fetched = skyaiFetchUrl('http://' . $domain . '/', 'GET', 8, false);
    if (isset($fetched['error'])) return 'closed';
    return passiveHttpsRedirect((int) ($fetched['code'] ?? 0), (string) ($fetched['location'] ?? ''));
}

function passiveSecurityTxt(string $domain): bool {
    $fetched = skyaiFetchUrl('https://' . $domain . '/.well-known/security.txt', 'GET', 8);
    if (isset($fetched['error']) || (int) ($fetched['code'] ?? 0) !== 200) return false;
    return stripos((string) ($fetched['body'] ?? ''), 'Contact:') !== false;
}

// ── MX Validator (MX + SPF + DKIM + DMARC) ──
function mxValidator($domain) {
    $domain = dnsAbsolute($domain);
    $mxRecords = @dns_get_record($domain, DNS_MX);
    $mxList = [];
    if ($mxRecords) {
        usort($mxRecords, fn($a, $b) => ($a['pri'] ?? 0) <=> ($b['pri'] ?? 0));
        foreach ($mxRecords as $r) {
            $mxList[] = ['pri' => $r['pri'] ?? 0, 'target' => rtrim($r['target'] ?? '', '.')];
        }
    }

    $txtRecords = @dns_get_record($domain, DNS_TXT) ?: [];
    $txtValues = [];
    foreach ($txtRecords as $r) {
        $txt = (string) ($r['txt'] ?? '');
        if ($txt !== '') $txtValues[] = $txt;
    }
    $initialSpf = passiveSpfAnalysis($txtValues);
    $includedTxtMap = [];
    if (!empty($initialSpf['includes'])) {
        $incDomains = array_slice($initialSpf['includes'], 0, 10);
        $includedTxtMap = dohAnswers($incDomains, 'TXT') ?? [];
    }
    $spfInfo = passiveSpfAnalysis($txtValues, $includedTxtMap);

    $dmarc = mailDmarcState(null);
    $dmarcRecord = null;
    foreach (@dns_get_record('_dmarc.' . $domain, DNS_TXT) ?: [] as $r) {
        $parsed = mailDmarcState($r['txt'] ?? '');
        if ($parsed['found']) {
            $dmarc = $parsed;
            $dmarcRecord = $r['txt'];
            break;
        }
    }

    $dkimFound = false;
    $dkimSelector = null;
    $dkimRecord = null;
    $selectors = ['default', 'selector1', 'selector2', 'google', 'k1', 's1', 'dkim', 'mail', 'smtp'];
    foreach ($selectors as $sel) {
        $dkimTxt = @dns_get_record($sel . '._domainkey.' . $domain, DNS_TXT) ?: [];
        foreach ($dkimTxt as $r) {
            $txt = $r['txt'] ?? '';
            if (!mailIsDkim($txt)) continue;
            $dkimFound = true;
            $dkimSelector = $sel;
            $dkimRecord = $txt;
            break 2;
        }
    }

    $apex = rtrim($domain, '.');
    $targets = [];
    $nullMx = false;
    foreach ($mxList as $mx) {
        $target = rtrim(strtolower($mx['target']), '.');
        if ($target === '' || $target === '.') {
            $nullMx = true;
        } else {
            $targets[] = $target;
        }
    }
    $addressed = [];
    $a = null;
    $aaaa = null;
    if ($targets !== []) {
        $a = dohAnswers($targets, 'A');
        $aaaa = dohAnswers($targets, 'AAAA');
        foreach ($targets as $target) {
            $addressed[$target] = !empty($a[$target]) || !empty($aaaa[$target]);
        }
    }
    $mailTxt = dohAnswers([
        '_mta-sts.' . $apex,
        '_smtp._tls.' . $apex,
        'default._bimi.' . $apex,
    ], 'TXT') ?? [];

    return [
        'mx' => ['pass' => !empty($mxList), 'null_mx' => $nullMx, 'records' => $mxList],
        'mail_hosts' => passiveMailHosts($mxList, $addressed),
        'spf' => [
            'pass' => $spfInfo['record'] !== null,
            'record' => $spfInfo['record'],
            'count' => $spfInfo['count'],
            'strength' => $spfInfo['strength'],
            'dns_lookups' => $spfInfo['dns_lookups'],
            'uses_ptr' => $spfInfo['uses_ptr'],
            'includes' => $spfInfo['includes'],
        ],
        'mta_sts' => passiveTxtStartsWith($mailTxt['_mta-sts.' . $apex] ?? [], 'v=STSv1'),
        'tls_rpt' => passiveTxtStartsWith($mailTxt['_smtp._tls.' . $apex] ?? [], 'v=TLSRPTv1'),
        'bimi' => passiveTxtStartsWith($mailTxt['default._bimi.' . $apex] ?? [], 'v=BIMI1'),
        'mail_hosts_checked' => $targets === [] || $a !== null || $aaaa !== null,
        'dkim' => ['found' => $dkimFound, 'selector' => $dkimSelector, 'record' => $dkimRecord],
        'dmarc' => [
            'found' => $dmarc['found'],
            'policy' => $dmarc['policy'],
            'pct' => $dmarc['pct'],
            'enforced' => $dmarc['enforced'],
            'rua' => $dmarc['rua'],
            'sp' => $dmarc['sp'],
            'record' => $dmarcRecord,
        ],
    ];
}
