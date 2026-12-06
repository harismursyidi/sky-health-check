<?php
/**
 * Helpers for public DNS answers. Hostnames passed to dns_get_record()
 * must be absolute, or a resolver search domain can answer for a name
 * the user did not ask about.
 */

function dnsAbsolute(string $name): string {
    $name = rtrim(strtolower(trim($name)), '.');
    if ($name === '' || filter_var($name, FILTER_VALIDATE_IP)) return $name;
    return $name . '.';
}

function mailIsDkim(?string $txt): bool {
    if ($txt === null || $txt === '') return false;
    return stripos($txt, 'v=DKIM1') !== false;
}

/** @return array{found:bool,policy:?string,pct:?int,enforced:bool,rua:?string,sp:?string} */
function mailDmarcState(?string $txt): array {
    $empty = ['found' => false, 'policy' => null, 'pct' => null, 'enforced' => false, 'rua' => null, 'sp' => null];
    if ($txt === null || stripos($txt, 'v=DMARC1') === false) return $empty;

    $policy = null;
    if (preg_match('/(?:^|;)\s*p\s*=\s*([a-z]+)/i', $txt, $m)) {
        $policy = strtolower($m[1]);
    }
    $pct = null;
    if (preg_match('/(?:^|;)\s*pct\s*=\s*(\d+)/i', $txt, $m)) {
        $pct = (int) $m[1];
    }
    $rua = null;
    if (preg_match('/(?:^|;)\s*rua\s*=\s*([^;]+)/i', $txt, $m)) {
        $val = trim($m[1]);
        if ($val !== '') $rua = $val;
    }
    $sp = null;
    if (preg_match('/(?:^|;)\s*sp\s*=\s*([a-z]+)/i', $txt, $m)) {
        $sp = strtolower($m[1]);
    }
    $enforced = in_array($policy, ['quarantine', 'reject'], true) && ($pct === null || $pct > 0);
    return ['found' => true, 'policy' => $policy, 'pct' => $pct, 'enforced' => $enforced, 'rua' => $rua, 'sp' => $sp];
}

/**
 * Drop names whose address is one of the wildcard answers. A wildcard can
 * return more than one address, so every one of them has to be ignored.
 *
 * @param array<string,string> $nameToIp
 * @return list<array{subdomain:string,ip:string}>
 */
/**
 * Days until a WHOIS-style expiry string. Negative when the date has passed.
 *
 * @return array{expiry_date:?string,days_remaining:?int}
 */
function passiveWhoisExpiry(array $whois): array {
    $empty = ['expiry_date' => null, 'days_remaining' => null];
    $labels = [
        'Registry Expiry Date',
        'Registrar Registration Expiration Date',
        'Expiry Date',
        'Expiration Date',
        'paid-till',
    ];
    $raw = null;
    foreach ($labels as $label) {
        $value = $whois[$label] ?? null;
        if (is_array($value)) $value = $value[0] ?? null;
        if (is_string($value) && strtotime($value) !== false) {
            $raw = $value;
            break;
        }
    }
    if ($raw === null) return $empty;
    $ts = strtotime($raw);
    return [
        'expiry_date' => gmdate('Y-m-d', $ts),
        'days_remaining' => (int) ceil(($ts - time()) / 86400),
    ];
}

/**
 * @param list<array{tag?:string,value?:string}> $rows
 * @return list<string>
 */
function passiveCaaLines(array $rows): array {
    $lines = [];
    foreach ($rows as $row) {
        $tag = strtolower(trim((string) ($row['tag'] ?? '')));
        $value = trim((string) ($row['value'] ?? ''));
        if ($tag === '' || $value === '') continue;
        $lines[] = $tag . ' ' . $value;
    }
    return $lines;
}

/**
 * Turn DNS-over-HTTPS CAA answers into the same row shape dns_get_record() returns.
 * Accepts presentation format (`0 issue "letsencrypt.org"`) and the RFC 3597
 * generic format (`\# 22 000569737375656c657473656e63727970742e6f7267`).
 *
 * @param list<string> $answers
 * @return list<array{flags:int,tag:string,value:string}>
 */
function passiveCaaRowsFromDoh(array $answers): array {
    $rows = [];
    foreach ($answers as $answer) {
        $answer = trim((string) $answer);
        if (preg_match('/^(\d+)\s+([A-Za-z0-9]+)\s+"?(.*?)"?$/s', $answer, $m)) {
            $rows[] = ['flags' => (int) $m[1], 'tag' => strtolower($m[2]), 'value' => $m[3]];
            continue;
        }
        if (preg_match('/^\\\\#\s+(\d+)\s+([0-9a-fA-F\s]+)$/', $answer, $m)) {
            $bin = @hex2bin(preg_replace('/\s+/', '', $m[2]));
            if ($bin === false || strlen($bin) < 3) continue;
            $tagLen = ord($bin[1]);
            $tag = substr($bin, 2, $tagLen);
            $value = substr($bin, 2 + $tagLen);
            if ($tag === '' || !preg_match('/^[A-Za-z0-9]+$/', $tag)) continue;
            $rows[] = ['flags' => ord($bin[0]), 'tag' => strtolower($tag), 'value' => $value];
        }
    }
    return $rows;
}

/** @return 'on'|'signed_only'|'off' */
function passiveDnssecState(bool $hasDs, bool $hasDnskey): string {
    if ($hasDs) return 'on';
    if ($hasDnskey) return 'signed_only';
    return 'off';
}

/** @return 'strict'|'soft'|'neutral'|'open'|'none' */
function passiveSpfStrength(?string $spf): string {
    if ($spf === null || stripos($spf, 'v=spf1') !== 0) return 'none';
    if (preg_match('/(?:^|\s)\+all\b/i', $spf)) return 'open';
    if (preg_match('/(?:^|\s)-all\b/i', $spf)) return 'strict';
    if (preg_match('/(?:^|\s)~all\b/i', $spf)) return 'soft';
    if (preg_match('/(?:^|\s)\?all\b/i', $spf)) return 'neutral';
    if (preg_match('/(?:^|\s)all\b/i', $spf)) return 'open';
    return 'neutral';
}

/**
 * @param list<array{pri?:int,target?:string}> $mxRecords
 * @param array<string,bool> $targetHasAddress
 * @return list<array{host:string,pri:int,resolves:bool,null_mx:bool}>
 */
function passiveMailHosts(array $mxRecords, array $targetHasAddress): array {
    $hosts = [];
    foreach ($mxRecords as $row) {
        $target = rtrim(strtolower(trim((string) ($row['target'] ?? ''))), '.');
        $null = $target === '' || $target === '.';
        $hosts[] = [
            'host' => $null ? '.' : $target,
            'pri' => (int) ($row['pri'] ?? 0),
            'resolves' => !$null && !empty($targetHasAddress[$target]),
            'null_mx' => $null,
        ];
    }
    return $hosts;
}

function passiveTxtStartsWith(array $values, string $prefix): bool {
    foreach ($values as $value) {
        $value = trim((string) $value, " \t\"'");
        if (stripos($value, $prefix) === 0) return true;
    }
    return false;
}

/**
 * @return 'https'|'stays'|'closed'
 */
function passiveHttpsRedirect(int $status, string $location): string {
    if ($status === 0) return 'closed';
    if ($status >= 300 && $status < 400 && stripos($location, 'https://') === 0) return 'https';
    return 'stays';
}

/**
 * @param list<string> $setCookies
 * @return array{count:int,missing_secure:int,missing_httponly:int,missing_samesite:int}
 */
function passiveCookieFlags(array $setCookies): array {
    $count = 0;
    $secure = 0;
    $httpOnly = 0;
    $sameSite = 0;
    foreach ($setCookies as $cookie) {
        $cookie = trim((string) $cookie);
        if ($cookie === '') continue;
        $count++;
        if (!preg_match('/(?:^|;)\s*secure\s*(?:;|$)/i', $cookie)) $secure++;
        if (!preg_match('/(?:^|;)\s*httponly\s*(?:;|$)/i', $cookie)) $httpOnly++;
        if (!preg_match('/(?:^|;)\s*samesite\s*=/i', $cookie)) $sameSite++;
    }
    return [
        'count' => $count,
        'missing_secure' => $secure,
        'missing_httponly' => $httpOnly,
        'missing_samesite' => $sameSite,
    ];
}

/** @return list<array{name:string,value:string}> */
function passiveAnnouncedSoftware(array $headers): array {
    $want = [
        'server' => 'Server',
        'x-powered-by' => 'X-Powered-By',
        'x-generator' => 'X-Generator',
    ];
    $out = [];
    foreach ($headers as $key => $value) {
        $label = $want[strtolower((string) $key)] ?? null;
        $value = trim((string) $value);
        if ($label === null || $value === '') continue;
        $out[] = ['name' => $label, 'value' => $value];
    }
    return $out;
}

/**
 * A name is dangling when it has a CNAME and that target has no address.
 *
 * @param array<string,string> $cnameByName name => target (empty string means no CNAME)
 * @param array<string,bool> $targetHasAddress
 * @return list<array{name:string,target:string}>
 */
function danglingFromLookups(array $cnameByName, array $targetHasAddress): array {
    $out = [];
    foreach ($cnameByName as $name => $target) {
        $target = rtrim(strtolower(trim((string) $target)), '.');
        if ($target === '') continue;
        if (!empty($targetHasAddress[$target])) continue;
        $out[] = ['name' => strtolower((string) $name), 'target' => $target];
    }
    usort($out, fn($a, $b) => strcmp($a['name'], $b['name']));
    return $out;
}

/** @return list<string> */
function passiveMergeNames(array $resolvedNames, array $logNames, string $apex): array {
    $apex = strtolower(rtrim($apex, '.'));
    $set = [];
    foreach ($resolvedNames as $name) {
        $name = strtolower(rtrim((string) $name, '.'));
        if ($name !== '' && $name !== $apex) $set[$name] = true;
    }
    foreach ($logNames as $name) {
        $name = strtolower(rtrim((string) $name, '.'));
        if ($name !== '' && $name !== $apex) $set[$name] = true;
    }
    $list = array_keys($set);
    sort($list);
    return $list;
}

function namesBesideWildcard(array $nameToIp, array $wildcardIps): array {
    $drop = array_fill_keys($wildcardIps, true);
    $found = [];
    foreach ($nameToIp as $name => $ip) {
        if ($drop && isset($drop[$ip])) continue;
        $found[] = ['subdomain' => $name, 'ip' => $ip];
    }
    usort($found, fn($a, $b) => strcmp($a['subdomain'], $b['subdomain']));
    return $found;
}

function passiveDnsPatternMatches(string $pattern, string $host): bool {
    $pattern = strtolower(rtrim(trim($pattern), '.'));
    $host = strtolower(rtrim(trim($host), '.'));
    if ($pattern === '' || $host === '') return false;
    if ($pattern === $host) return true;
    if (strpos($pattern, '*.') !== 0) return false;
    $suffix = substr($pattern, 2); // e.g. "example.com"
    if ($suffix === '' || strpos($suffix, '.') === false) return false;
    // Wildcard covers exactly one leftmost label (RFC 6125), never apex or deeper levels
    if (strlen($host) <= strlen($suffix) + 1) return false;
    if (substr($host, -strlen('.' . $suffix)) !== '.' . $suffix) return false;
    $leftLabel = substr($host, 0, strlen($host) - strlen('.' . $suffix));
    return $leftLabel !== '' && strpos($leftLabel, '.') === false;
}

/**
 * Check whether a parsed X.509 certificate covers $host via SANs (or CN fallback).
 *
 * @return array{matches:bool,sans:list<string>}
 */
function passiveCertMatchesHost(string $host, array $parsedCert): array {
    $sans = [];
    $rawSan = (string) ($parsedCert['extensions']['subjectAltName'] ?? '');
    if ($rawSan !== '') {
        foreach ( explode(',', $rawSan) as $part ) {
            $part = trim($part);
            if (stripos($part, 'DNS:') === 0) {
                $dnsName = strtolower(rtrim(trim(substr($part, 4)), '.'));
                if ($dnsName !== '' && !in_array($dnsName, $sans, true)) {
                    $sans[] = $dnsName;
                }
            }
        }
    }
    $candidates = $sans;
    if (empty($candidates)) {
        $cn = strtolower(rtrim(trim((string) ($parsedCert['subject']['CN'] ?? '')), '.'));
        if ($cn !== '') $candidates[] = $cn;
    }
    foreach ($candidates as $pattern) {
        if (passiveDnsPatternMatches($pattern, $host)) {
            return ['matches' => true, 'sans' => $sans];
        }
    }
    return ['matches' => false, 'sans' => $sans];
}

function passiveTlsWeakProtocol(?string $protocol): bool {
    if ($protocol === null || $protocol === '') return false;
    $norm = strtoupper(trim($protocol));
    if (in_array($norm, ['TLSV1.2', 'TLSV1.3', 'TLS 1.2', 'TLS 1.3', 'TLS 1.2+'], true)) {
        return false;
    }
    return in_array($norm, ['SSLV2', 'SSLV3', 'TLSV1', 'TLSV1.0', 'TLSV1.1', 'TLS 1.0', 'TLS 1.1'], true);
}

function passiveTlsWeakSignature(?string $sigAlg): bool {
    if ($sigAlg === null || $sigAlg === '' || $sigAlg === '—') return false;
    return (bool) preg_match('/(?:^|[-_])(md2|md5|sha1)(?:$|[-_]|With)/i', $sigAlg);
}

/**
 * Count DNS-querying mechanisms inside one SPF record per RFC 7208 §4.6.4.
 *
 * @return array{lookups:int,includes:list<string>,uses_ptr:bool}
 */
function passiveSpfCountLookupsInRecord(string $spf): array {
    $tokens = preg_split('/\s+/', trim($spf)) ?: [];
    $lookups = 0;
    $includes = [];
    $usesPtr = false;
    foreach ($tokens as $tok) {
        $tok = trim($tok, "\"'");
        if ($tok === '' || stripos($tok, 'v=spf1') === 0) continue;
        $mech = ltrim($tok, '+-~?');
        if (preg_match('/^include:([^\s\/]+)/i', $mech, $m)) {
            $lookups++;
            $inc = strtolower(rtrim($m[1], '.'));
            if ($inc !== '') $includes[] = $inc;
        } elseif (preg_match('/^redirect=([^\s\/]+)/i', $mech, $m)) {
            $lookups++;
            $inc = strtolower(rtrim($m[1], '.'));
            if ($inc !== '') $includes[] = $inc;
        } elseif (preg_match('/^(?:a|mx)(?:[:\/]|$)/i', $mech)) {
            $lookups++;
        } elseif (preg_match('/^ptr(?:[:\/]|$)/i', $mech)) {
            $lookups++;
            $usesPtr = true;
        } elseif (preg_match('/^exists:/i', $mech)) {
            $lookups++;
        }
    }
    return [
        'lookups' => $lookups,
        'includes' => array_values(array_unique($includes)),
        'uses_ptr' => $usesPtr,
    ];
}

/**
 * Full passive SPF inspection across TXT records and optional 1st-level include TXT map.
 *
 * @param list<string> $txtValues
 * @param array<string,list<string>> $includedTxtByDomain
 * @return array{count:int,record:?string,strength:string,dns_lookups:int,uses_ptr:bool,includes:list<string>}
 */
function passiveSpfAnalysis(array $txtValues, array $includedTxtByDomain = []): array {
    $spfRecords = [];
    foreach ($txtValues as $txt) {
        $clean = trim((string) $txt, " \t\"'");
        if (stripos($clean, 'v=spf1') === 0 && (strlen($clean) === 6 || ctype_space($clean[6]))) {
            $spfRecords[] = $clean;
        }
    }
    if (empty($spfRecords)) {
        return [
            'count' => 0,
            'record' => null,
            'strength' => 'none',
            'dns_lookups' => 0,
            'uses_ptr' => false,
            'includes' => [],
        ];
    }
    $primary = $spfRecords[0];
    $top = passiveSpfCountLookupsInRecord($primary);
    $totalLookups = $top['lookups'];
    $usesPtr = $top['uses_ptr'];

    foreach ($top['includes'] as $incDomain) {
        foreach ($includedTxtByDomain[$incDomain] ?? [] as $incTxt) {
            $cleanInc = trim((string) $incTxt, " \t\"'");
            if (stripos($cleanInc, 'v=spf1') === 0) {
                $nested = passiveSpfCountLookupsInRecord($cleanInc);
                $totalLookups += $nested['lookups'];
                if ($nested['uses_ptr']) $usesPtr = true;
                break;
            }
        }
    }

    return [
        'count' => count($spfRecords),
        'record' => $primary,
        'strength' => passiveSpfStrength($primary),
        'dns_lookups' => $totalLookups,
        'uses_ptr' => $usesPtr,
        'includes' => $top['includes'],
    ];
}

/**
 * Check whether WHOIS / RDAP domain status includes a registrar/registry transfer lock.
 *
 * @param list<string> $statuses
 * @return array{known:bool,locked:bool,statuses:list<string>}
 */
function passiveDomainLock(array $statuses): array {
    $clean = [];
    $locked = false;
    foreach ($statuses as $st) {
        $st = trim((string) $st);
        if ($st === '') continue;
        $clean[] = $st;
        $compact = preg_replace('/[^a-z]/', '', strtolower($st));
        if (
            strpos($compact, 'transferprohibited') !== false
            || $compact === 'reserved'
            || strpos($compact, 'registrylock') !== false
        ) {
            $locked = true;
        }
    }
    return [
        'known' => !empty($clean),
        'locked' => $locked,
        'statuses' => array_values(array_unique($clean)),
    ];
}

/**
 * Candidate domain names from most specific down to registrable root,
 * so subdomain checks (e.g. www.example.com) can still retrieve registration info.
 *
 * @return list<string>
 */
function passiveRegistrableCandidates(string $domain): array {
    $domain = strtolower(rtrim(trim($domain), '.'));
    if ($domain === '' || filter_var($domain, FILTER_VALIDATE_IP)) return [];
    $labels = explode('.', $domain);
    $n = count($labels);
    if ($n <= 2) return [$domain];

    static $twoLabelSuffixes = [
        'co.uk', 'org.uk', 'ac.uk', 'gov.uk', 'me.uk',
        'com.my', 'org.my', 'net.my', 'edu.my', 'gov.my',
        'com.au', 'net.au', 'org.au', 'edu.au', 'gov.au',
        'co.nz', 'org.nz', 'com.sg', 'edu.sg', 'gov.sg',
        'co.jp', 'ne.jp', 'or.jp', 'co.id', 'or.id', 'ac.id',
        'com.br', 'org.br', 'co.in', 'org.in', 'co.za',
    ];
    $lastTwo = $labels[$n - 2] . '.' . $labels[$n - 1];
    $minLabels = in_array($lastTwo, $twoLabelSuffixes, true) ? 3 : 2;

    $candidates = [];
    for ($i = 0; $n - $i >= $minLabels; $i++) {
        $candidates[] = implode('.', array_slice($labels, $i));
    }
    return array_values(array_unique($candidates));
}

/**
 * Parse an RFC 9083 RDAP domain JSON payload into the same structure as whoisLookup().
 *
 * @return array{whois:array<string,mixed>,expiry_date:?string,days_remaining:?int,transfer_lock:array{known:bool,locked:bool,statuses:list<string>}}
 */
function passiveRdapSummary(array $rdap): array {
    $result = [];
    if (!empty($rdap['ldhName']) && is_string($rdap['ldhName'])) {
        $result['Domain Name'] = strtolower(rtrim($rdap['ldhName'], '.'));
    }

    foreach ($rdap['entities'] ?? [] as $entity) {
        $roles = array_map('strtolower', (array) ($entity['roles'] ?? []));
        if (!in_array('registrar', $roles, true)) continue;
        foreach ($entity['vcardArray'][1] ?? [] as $row) {
            if (($row[0] ?? '') === 'fn' && !empty($row[3]) && is_string($row[3])) {
                $result['Registrar'] = trim($row[3]);
                break 2;
            }
        }
    }

    foreach ($rdap['events'] ?? [] as $ev) {
        $action = strtolower((string) ($ev['eventAction'] ?? ''));
        $date = (string) ($ev['eventDate'] ?? '');
        if ($date === '') continue;
        if ($action === 'registration' && !isset($result['Creation Date'])) {
            $result['Creation Date'] = $date;
        } elseif ($action === 'last changed' && !isset($result['Updated Date'])) {
            $result['Updated Date'] = $date;
        } elseif ($action === 'expiration') {
            $result['Registry Expiry Date'] = $date;
        }
    }

    foreach ($rdap['nameservers'] ?? [] as $ns) {
        $name = strtolower(rtrim((string) ($ns['ldhName'] ?? ''), '.'));
        if ($name !== '' && !in_array($name, $result['Name Server'] ?? [], true)) {
            $result['Name Server'][] = $name;
        }
    }

    if (!empty($rdap['status']) && is_array($rdap['status'])) {
        $statuses = [];
        foreach ($rdap['status'] as $st) {
            if (is_string($st) && trim($st) !== '') $statuses[] = trim($st);
        }
        if ($statuses) $result['Domain Status'] = array_values(array_unique($statuses));
    }

    if (isset($rdap['secureDNS']['delegationSigned'])) {
        $result['DNSSEC'] = $rdap['secureDNS']['delegationSigned'] ? 'signedDelegation' : 'unsigned';
    }

    $expiry = passiveWhoisExpiry($result);
    $lock = passiveDomainLock($result['Domain Status'] ?? []);
    return [
        'whois' => $result,
        'expiry_date' => $expiry['expiry_date'],
        'days_remaining' => $expiry['days_remaining'],
        'transfer_lock' => $lock,
    ];
}

/**
 * Detect headers that expose exact runtime or web-server version numbers
 * (e.g. X-Powered-By: PHP/8.2.15, Server: Apache/2.4.52), while ignoring
 * generic unversioned names such as "cloudflare" or "nginx".
 *
 * @return list<string>
 */
function passiveVersionDisclosure(array $headers): array {
    $exposed = [];
    foreach ($headers as $key => $value) {
        $lower = strtolower(trim((string) $key));
        $val = trim((string) $value);
        if ($val === '') continue;
        if (in_array($lower, ['x-powered-by', 'x-aspnet-version', 'x-aspnetmvc-version', 'x-runtime'], true)) {
            $exposed[] = $key . ': ' . $val;
        } elseif ($lower === 'server' && preg_match('#/[v]?\d+\.\d+#i', $val)) {
            $exposed[] = 'Server: ' . $val;
        }
    }
    return $exposed;
}
