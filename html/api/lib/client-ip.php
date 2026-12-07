<?php
/**
 * Works out the visitor's IP address for rate limiting and the "my IP" tool.
 *
 * Forwarded headers (CF-Connecting-IP, X-Forwarded-For) are easy to fake, so
 * they are only read when the request reached PHP through a proxy you listed
 * in SKYAI_TRUSTED_PROXIES. Otherwise REMOTE_ADDR is used.
 *
 * SKYAI_TRUSTED_PROXIES is a comma-separated list of IPs or CIDR ranges, e.g.
 *   SKYAI_TRUSTED_PROXIES=172.18.0.0/16,10.0.0.5
 *
 * The production nginx config restores the visitor address into REMOTE_ADDR
 * itself (set_real_ip_from for Cloudflare ranges), so it needs no list.
 */

function skyaiIpInList(string $ip, array $list): bool {
    $ipBin = @inet_pton($ip);
    if ($ipBin === false) {
        return false;
    }
    foreach ($list as $entry) {
        if ($entry === '') {
            continue;
        }
        if (strpos($entry, '/') === false) {
            if ($ip === $entry) {
                return true;
            }
            continue;
        }
        [$net, $bits] = explode('/', $entry, 2);
        $netBin = @inet_pton($net);
        $bits = (int) $bits;
        if ($netBin === false || strlen($netBin) !== strlen($ipBin)) {
            continue;
        }
        if ($bits < 0 || $bits > strlen($ipBin) * 8) {
            continue;
        }
        $fullBytes = intdiv($bits, 8);
        $remBits = $bits % 8;
        if (strncmp($ipBin, $netBin, $fullBytes) !== 0) {
            continue;
        }
        if ($remBits === 0) {
            return true;
        }
        $mask = (0xFF << (8 - $remBits)) & 0xFF;
        if ((ord($ipBin[$fullBytes]) & $mask) === (ord($netBin[$fullBytes]) & $mask)) {
            return true;
        }
    }
    return false;
}

function skyaiTrustedProxies(): array {
    $raw = (string) getenv('SKYAI_TRUSTED_PROXIES');
    return array_values(array_filter(array_map('trim', explode(',', $raw)), 'strlen'));
}

function getClientIp(): string {
    $remote = $_SERVER['REMOTE_ADDR'] ?? '';
    $remote = filter_var($remote, FILTER_VALIDATE_IP) ? $remote : '0.0.0.0';

    $trusted = skyaiTrustedProxies();
    if (!$trusted || !skyaiIpInList($remote, $trusted)) {
        return $remote;
    }

    $cf = $_SERVER['HTTP_CF_CONNECTING_IP'] ?? '';
    if ($cf !== '' && filter_var($cf, FILTER_VALIDATE_IP)) {
        return $cf;
    }
    $xff = $_SERVER['HTTP_X_FORWARDED_FOR'] ?? '';
    if ($xff !== '') {
        $first = trim(explode(',', $xff)[0]);
        if (filter_var($first, FILTER_VALIDATE_IP)) {
            return $first;
        }
    }
    return $remote;
}
