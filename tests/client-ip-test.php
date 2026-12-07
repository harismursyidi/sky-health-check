<?php
/**
 * Checks how the visitor IP is chosen. Forwarded headers must only count
 * when the request came through a trusted proxy. No network.
 * Usage: php tests/client-ip-test.php
 */

require __DIR__ . '/../html/api/lib/client-ip.php';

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

function ipWith(array $server, string $trusted = ''): string {
    putenv('SKYAI_TRUSTED_PROXIES=' . $trusted);
    $_SERVER = $server;
    return getClientIp();
}

// No proxy configured: headers are ignored, so they cannot be faked.
check(ipWith(['REMOTE_ADDR' => '203.0.113.9', 'HTTP_CF_CONNECTING_IP' => '198.51.100.1']) === '203.0.113.9',
    'spoofed CF-Connecting-IP ignored when no proxy is trusted');
check(ipWith(['REMOTE_ADDR' => '203.0.113.9', 'HTTP_X_FORWARDED_FOR' => '198.51.100.2']) === '203.0.113.9',
    'spoofed X-Forwarded-For ignored when no proxy is trusted');

// Request comes from a listed proxy: the forwarded header is used.
check(ipWith(['REMOTE_ADDR' => '172.18.0.4', 'HTTP_CF_CONNECTING_IP' => '198.51.100.1'], '172.18.0.4') === '198.51.100.1',
    'CF-Connecting-IP used when the proxy is trusted');
check(ipWith(['REMOTE_ADDR' => '172.18.0.4', 'HTTP_X_FORWARDED_FOR' => '198.51.100.2, 172.18.0.4'], '172.18.0.4') === '198.51.100.2',
    'first X-Forwarded-For entry used when the proxy is trusted');

// A proxy that sends a garbage header must not leak a bad value.
check(ipWith(['REMOTE_ADDR' => '172.18.0.4', 'HTTP_CF_CONNECTING_IP' => 'not-an-ip'], '172.18.0.4') === '172.18.0.4',
    'invalid forwarded header falls back to REMOTE_ADDR');

// CIDR ranges.
check(ipWith(['REMOTE_ADDR' => '172.18.200.7', 'HTTP_X_FORWARDED_FOR' => '198.51.100.3'], '172.18.0.0/16') === '198.51.100.3',
    'IPv4 CIDR match trusts the proxy');
check(ipWith(['REMOTE_ADDR' => '172.19.0.1', 'HTTP_X_FORWARDED_FOR' => '198.51.100.3'], '172.18.0.0/16') === '172.19.0.1',
    'address outside the CIDR is not trusted');
check(ipWith(['REMOTE_ADDR' => '10.0.0.130', 'HTTP_X_FORWARDED_FOR' => '198.51.100.3'], '10.0.0.128/25') === '198.51.100.3',
    'partial-byte CIDR match (/25) works');
check(ipWith(['REMOTE_ADDR' => '10.0.0.5', 'HTTP_X_FORWARDED_FOR' => '198.51.100.3'], '10.0.0.128/25') === '10.0.0.5',
    'partial-byte CIDR does not match outside the range');

// IPv6.
check(ipWith(['REMOTE_ADDR' => '2001:db8::5', 'HTTP_CF_CONNECTING_IP' => '198.51.100.4'], '2001:db8::/32') === '198.51.100.4',
    'IPv6 CIDR match trusts the proxy');
check(ipWith(['REMOTE_ADDR' => '2001:db8:1::5', 'HTTP_CF_CONNECTING_IP' => '198.51.100.4'], '2001:db8::5') === '2001:db8:1::5',
    'exact IPv6 entry does not match a different address');

// Missing or bad REMOTE_ADDR.
check(ipWith([]) === '0.0.0.0', 'missing REMOTE_ADDR gives 0.0.0.0');
check(ipWith(['REMOTE_ADDR' => 'garbage']) === '0.0.0.0', 'invalid REMOTE_ADDR gives 0.0.0.0');

putenv('SKYAI_TRUSTED_PROXIES');
echo $fail === 0 ? "\nALL CLIENT IP TESTS PASSED\n" : "\n$fail FAILED\n";
exit($fail === 0 ? 0 : 1);
