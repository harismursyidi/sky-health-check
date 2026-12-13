<?php
/**
 * Website Investigation — type definition
 *
 * Declarative module list + ruleset for the generic investigation engine.
 * Handlers are existing functions in html/api/index.php — not duplicated here.
 */

if (!function_exists('securityHeaderStatus')) {
    /**
     * Look up the pass/weak/fail status of one named header from the
     * `security_headers` module's structured `headers` list (see
     * securityHeaders() in html/api/index.php). Returns null if the header
     * name is not present in the check list at all.
     */
    function securityHeaderStatus(array $data, string $headerName): ?string {
        foreach ($data['headers'] ?? [] as $entry) {
            if (($entry['name'] ?? '') === $headerName) {
                return $entry['status'] ?? null;
            }
        }
        return null;
    }
}

if (!function_exists('websitePropagationSummary')) {
    /**
     * Summarise dnsPropagation() results, ignoring resolvers whose query
     * failed. distinct_sets counts unique sorted A-record sets among
     * resolvers that returned records.
     *
     * @return array{answered:int,with_records:int,empty:int,distinct_sets:int}
     */
    function websitePropagationSummary(array $data): array {
        $answered = 0;
        $withRecords = 0;
        $sets = [];
        foreach ($data['results'] ?? [] as $r) {
            if (!empty($r['error'])) {
                continue;
            }
            $answered++;
            $records = array_values(array_filter((array) ($r['records'] ?? []), 'strlen'));
            if ($records) {
                $withRecords++;
                sort($records);
                $sets[implode(',', $records)] = true;
            }
        }
        return [
            'answered' => $answered,
            'with_records' => $withRecords,
            'empty' => $answered - $withRecords,
            'distinct_sets' => count($sets),
        ];
    }
}

return [
    'type' => 'website',
    'title' => 'Website Investigation',
    'target' => 'domain',

    'modules' => [
        // ── Phase 1 (standard) ──
        [
            'id' => 'whois',
            'phase' => 1,
            'profile' => 'standard',
            'callable' => 'whoisLookup',
            'args' => ['domain'],
            'tool_slug' => 'whois-lookup',
            'tool_href' => '/whois-lookup/',
        ],
        [
            'id' => 'dns',
            'phase' => 1,
            'profile' => 'standard',
            'callable' => 'dnsLookup',
            'args' => ['domain'],
            'tool_slug' => 'dns-lookup',
            'tool_href' => '/dns-lookup/',
        ],
        [
            'id' => 'ssl',
            'phase' => 1,
            'profile' => 'standard',
            'callable' => 'sslCheck',
            'args' => ['domain'],
            'tool_slug' => 'ssl-checker',
            'tool_href' => '/ssl-checker/',
        ],
        [
            'id' => 'security_headers',
            'phase' => 1,
            'profile' => 'standard',
            'callable' => 'securityHeaders',
            'args' => ['domain'],
            'tool_slug' => 'header-inspector',
            'tool_href' => '/header-inspector/',
        ],
        [
            'id' => 'robots',
            'phase' => 1,
            'profile' => 'standard',
            'callable' => 'robotsChecker',
            'args' => ['domain'],
            'tool_slug' => 'robots-checker',
            'tool_href' => '/robots-checker/',
        ],
        [
            'id' => 'mx',
            'phase' => 1,
            'profile' => 'standard',
            'callable' => 'mxValidator',
            'args' => ['domain'],
            'tool_slug' => 'mx-validator',
            'tool_href' => '/mx-validator/',
        ],
        [
            'id' => 'speed',
            'phase' => 1,
            'profile' => 'standard',
            'callable' => 'speedTest',
            'args' => ['url_https'],
            'tool_slug' => 'speed-test',
            'tool_href' => '/speed-test/',
        ],
        [
            'id' => 'subdomains',
            'phase' => 1,
            'profile' => 'standard',
            'callable' => 'subdomainFinder',
            'args' => ['domain'],
            'tool_slug' => 'surface-map',
            'tool_href' => '/surface-map/',
        ],

        // ── Phase 2 (depends on DNS A record) ──
        [
            'id' => 'reverse_ip',
            'phase' => 2,
            'profile' => 'standard',
            'callable' => 'reverseIp',
            'args' => ['primary_ip'],
            'tool_slug' => 'reverse-ip',
            'tool_href' => '/reverse-ip/',
        ],
        [
            'id' => 'geo',
            'phase' => 2,
            'profile' => 'standard',
            'callable' => 'ipGeo',
            'args' => ['primary_ip'],
            'tool_slug' => 'ip-geolocation',
            'tool_href' => '/ip-geolocation/',
        ],
        [
            'id' => 'ping',
            'phase' => 2,
            'profile' => 'standard',
            'callable' => 'pingTest',
            'args' => ['domain'],
            'tool_slug' => 'ping-test',
            'tool_href' => '/ping-test/',
        ],

        // ── Phase 3 (full profile only) ──
        [
            'id' => 'dns_propagation',
            'phase' => 3,
            'profile' => 'full',
            'callable' => 'dnsPropagation',
            'args' => ['domain', 'A'],
            'tool_slug' => 'dns-propagation',
            'tool_href' => '/dns-propagation/',
        ],
        [
            'id' => 'traceroute',
            'phase' => 3,
            'profile' => 'full',
            'callable' => 'tracerouteTest',
            'args' => ['domain'],
            'tool_slug' => 'traceroute',
            'tool_href' => '/traceroute/',
        ],
        [
            'id' => 'ports',
            'phase' => 3,
            'profile' => 'full',
            'callable' => 'portScan',
            'args' => ['domain'],
            'tool_slug' => 'port-scanner',
            'tool_href' => '/port-scanner/',
        ],
    ],

    'rules' => [
        [
            'id' => 'ssl_invalid',
            'module' => 'ssl',
            'severity' => 'critical',
            'concept' => 'ssl_certificate',
            'check' => fn($data) => ($data['valid'] ?? true) === false,
            'finding' => function ($data) {
                $reason = trim((string) ($data['invalid_reason'] ?? ''));
                return $reason !== ''
                    ? ('SSL/TLS validation failed: ' . $reason)
                    : 'SSL certificate is invalid or the TLS handshake failed.';
            },
            'recommend' => 'Install a valid TLS certificate covering this hostname and verify the full intermediate CA chain.',
        ],
        [
            'id' => 'domain_expired',
            'module' => 'whois',
            'severity' => 'critical',
            'concept' => 'domain_expiry',
            'check' => fn($data) => isset($data['days_remaining']) && $data['days_remaining'] !== null && (int) $data['days_remaining'] < 0,
            'finding' => function ($data) {
                $exp = $data['expiry_date'] ?? null;
                return $exp ? "The domain registration expired on $exp." : 'The domain registration has expired.';
            },
            'recommend' => 'Renew the domain with the registrar immediately if it should stay online.',
        ],
        [
            'id' => 'domain_expiring_soon',
            'module' => 'whois',
            'severity' => 'high',
            'concept' => 'domain_expiry',
            'check' => fn($data) => isset($data['days_remaining']) && $data['days_remaining'] !== null
                && (int) $data['days_remaining'] >= 0
                && (int) $data['days_remaining'] < 30,
            'finding' => function ($data) {
                $days = (int) ($data['days_remaining'] ?? 0);
                $exp = $data['expiry_date'] ?? null;
                return $exp
                    ? "Domain registration expires in $days day(s) ($exp)."
                    : "The domain registration expires in $days day(s).";
            },
            'recommend' => 'Renew the domain at your registrar and verify auto-renew is turned on.',
        ],
        [
            'id' => 'domain_unlocked',
            'module' => 'whois',
            'severity' => 'medium',
            'concept' => 'domain_transfer_lock',
            'check' => fn($data) => ($data['transfer_lock']['known'] ?? false) === true
                && ($data['transfer_lock']['locked'] ?? true) === false,
            'finding' => 'Domain transfer lock (clientTransferProhibited) is not enabled at the registrar.',
            'recommend' => 'Enable Registrar Lock / Transfer Lock at your domain registrar to prevent unauthorized domain transfers.',
        ],
        [
            'id' => 'ssl_expiring_soon',
            'module' => 'ssl',
            'severity' => 'high',
            'concept' => 'ssl_certificate_expiry',
            'check' => fn($data) => ($data['valid'] ?? false) === true
                && isset($data['days_remaining'])
                && (int) $data['days_remaining'] < 30,
            'finding' => fn($data) => 'SSL certificate expires in ' . (int) ($data['days_remaining'] ?? 0) . ' day(s).',
            'recommend' => 'Renew the TLS certificate before it expires to avoid browser security warnings.',
        ],
        [
            'id' => 'tls_weak_crypto',
            'module' => 'ssl',
            'severity' => 'high',
            'concept' => 'tls_protocol',
            'check' => fn($data) => ($data['weak_protocol'] ?? false) === true || ($data['weak_signature'] ?? false) === true,
            'finding' => function ($data) {
                if (!empty($data['weak_protocol'])) {
                    return 'Server negotiated an obsolete TLS protocol (' . ($data['protocol'] ?? 'TLS 1.0/1.1') . ').';
                }
                return 'Certificate uses a deprecated signature algorithm (' . ($data['signature_algorithm'] ?? 'SHA-1/MD5') . ').';
            },
            'recommend' => 'Disable TLS 1.0/1.1 so only TLS 1.2 and TLS 1.3 are accepted, and use SHA-256 or ECDSA certificates.',
        ],
        [
            'id' => 'www_ssl_invalid',
            'module' => 'ssl',
            'severity' => 'medium',
            'concept' => 'www_consistency',
            'check' => fn($data) => ($data['www']['resolves'] ?? false) === true
                && ($data['www']['valid'] ?? true) === false,
            'finding' => function ($data) {
                $wwwHost = $data['www']['host'] ?? 'www subdomain';
                $reason = trim((string) ($data['www']['reason'] ?? ''));
                return $reason !== ''
                    ? "$wwwHost resolves in DNS, but HTTPS failed ($reason)"
                    : "$wwwHost resolves in DNS, but its HTTPS certificate is invalid.";
            },
            'recommend' => 'Include both the root domain and www.<domain> on your TLS certificate, then 301-redirect one to the other.',
        ],
        [
            'id' => 'security_grade_low',
            'module' => 'security_headers',
            'severity' => 'high',
            'check' => fn($data) => in_array($data['grade'] ?? '', ['F', 'D'], true),
            'finding' => 'HTTP security header grade is low (F or D).',
            'recommend' => 'Add missing security headers such as CSP, HSTS, and X-Frame-Options.',
        ],

        // ── Atomic header rules (Version 2 / SIE Phase 0) ──
        // Additive alongside `security_grade_low` above — do not replace it.
        // Each rule maps 1:1 to a Knowledge Base concept via `concept`, so
        // the Security Intelligence Engine can reason about them individually
        // and in combination. See docs/14-SECURITY_INTELLIGENCE_ENGINE.md §16.
        [
            'id' => 'hsts_missing',
            'module' => 'security_headers',
            'severity' => 'medium',
            'concept' => 'hsts',
            'check' => fn($data) => (securityHeaderStatus($data, 'Strict-Transport-Security') ?? 'fail') !== 'pass',
            'finding' => 'No valid Strict-Transport-Security (HSTS) header found.',
            'recommend' => 'Add a Strict-Transport-Security header with a max-age of at least 31536000 seconds.',
        ],
        [
            'id' => 'csp_missing',
            'module' => 'security_headers',
            'severity' => 'medium',
            'concept' => 'csp',
            'check' => fn($data) => (securityHeaderStatus($data, 'Content-Security-Policy') ?? 'fail') !== 'pass',
            'finding' => 'No Content-Security-Policy (CSP) header found.',
            'recommend' => 'Add a Content-Security-Policy header to reduce the impact of cross-site scripting.',
        ],
        [
            'id' => 'x_frame_options_missing',
            'module' => 'security_headers',
            'severity' => 'medium',
            'concept' => 'x_frame_options',
            'check' => fn($data) => (securityHeaderStatus($data, 'X-Frame-Options') ?? 'fail') !== 'pass',
            'finding' => 'No X-Frame-Options header found.',
            'recommend' => 'Set X-Frame-Options to DENY or SAMEORIGIN to prevent clickjacking.',
        ],
        [
            'id' => 'x_content_type_options_missing',
            'module' => 'security_headers',
            'severity' => 'low',
            'concept' => 'x_content_type_options',
            'check' => fn($data) => (securityHeaderStatus($data, 'X-Content-Type-Options') ?? 'fail') !== 'pass',
            'finding' => 'No X-Content-Type-Options: nosniff header found.',
            'recommend' => 'Set X-Content-Type-Options to nosniff to prevent MIME-type sniffing.',
        ],
        [
            'id' => 'referrer_policy_missing',
            'module' => 'security_headers',
            'severity' => 'low',
            'concept' => 'referrer_policy',
            'check' => fn($data) => (securityHeaderStatus($data, 'Referrer-Policy') ?? 'fail') !== 'pass',
            'finding' => 'No Referrer-Policy header found.',
            'recommend' => 'Set a Referrer-Policy such as strict-origin-when-cross-origin.',
        ],
        [
            'id' => 'permissions_policy_missing',
            'module' => 'security_headers',
            'severity' => 'low',
            'concept' => 'permissions_policy',
            'check' => fn($data) => securityHeaderStatus($data, 'Permissions-Policy') === 'fail',
            'finding' => 'No Permissions-Policy header restricts browser hardware features (camera, microphone, geolocation).',
            'recommend' => 'Add Permissions-Policy: camera=(), microphone=(), geolocation=() to disable unused browser APIs.',
        ],
        [
            'id' => 'version_disclosed',
            'module' => 'security_headers',
            'severity' => 'low',
            'concept' => 'version_disclosure',
            'check' => fn($data) => !empty($data['version_disclosure'] ?? []),
            'finding' => fn($data) => 'Response headers expose backend software versions (' . implode(', ', array_slice($data['version_disclosure'] ?? [], 0, 2)) . ').',
            'recommend' => 'Keep backend software patched and disable version headers (server_tokens off / expose_php = Off).',
        ],

        [
            'id' => 'dns_no_a_record',
            'module' => 'dns',
            'severity' => 'medium',
            'concept' => 'dns_a_record',
            'check' => fn($data) => empty($data['records']['A'] ?? []),
            'finding' => 'No IPv4 A record found for this domain.',
            'recommend' => 'Configure a public A record so the site is reachable over IPv4.',
        ],
        [
            'id' => 'mx_missing',
            'module' => 'mx',
            'severity' => 'medium',
            'concept' => 'mx_records',
            'check' => fn($data) => !($data['mx']['pass'] ?? false),
            'finding' => 'No MX records found for this domain.',
            'recommend' => 'Add MX records if this domain receives email, or publish a Null MX record (0 .) if it never sends or receives email.',
        ],
        [
            'id' => 'spf_missing',
            'module' => 'mx',
            'severity' => 'medium',
            'concept' => 'spf',
            'check' => fn($data) => !($data['spf']['pass'] ?? false),
            'finding' => 'No SPF record found.',
            'recommend' => 'Publish an SPF TXT record authorizing legitimate mail senders (or v=spf1 -all if this domain sends no mail).',
        ],
        [
            'id' => 'spf_multiple',
            'module' => 'mx',
            'severity' => 'high',
            'concept' => 'spf_hygiene',
            'check' => fn($data) => (int) ($data['spf']['count'] ?? 0) > 1,
            'finding' => fn($data) => 'Domain publishes ' . (int) ($data['spf']['count'] ?? 2) . ' separate v=spf1 TXT records — RFC 7208 allows only one, causing SPF permerror.',
            'recommend' => 'Merge all authorized mail senders into a single v=spf1 TXT record and delete the duplicate record.',
        ],
        [
            'id' => 'spf_lookup_limit',
            'module' => 'mx',
            'severity' => 'medium',
            'concept' => 'spf_hygiene',
            'check' => fn($data) => (int) ($data['spf']['dns_lookups'] ?? 0) > 10,
            'finding' => fn($data) => 'SPF record triggers at least ' . (int) ($data['spf']['dns_lookups'] ?? 11) . ' DNS lookups, exceeding the RFC 7208 maximum of 10.',
            'recommend' => 'Remove unused include: providers or move secondary mail streams to a subdomain so SPF stays at 10 DNS lookups or fewer.',
        ],
        [
            'id' => 'spf_deprecated_ptr',
            'module' => 'mx',
            'severity' => 'low',
            'concept' => 'spf_hygiene',
            'check' => fn($data) => !empty($data['spf']['uses_ptr'] ?? false),
            'finding' => 'SPF record uses the deprecated ptr mechanism (RFC 7208 §5.5).',
            'recommend' => 'Replace ptr in your SPF record with explicit ip4:, ip6:, a, or include: mechanisms.',
        ],
        [
            'id' => 'dkim_missing',
            'module' => 'mx',
            'severity' => 'low',
            'concept' => 'dkim',
            'check' => fn($data) => !($data['dkim']['found'] ?? false),
            'finding' => 'No DKIM record found across common public selectors (your mail provider may still use a custom selector).',
            'recommend' => 'Confirm DKIM signing is enabled in your email provider and that its selector._domainkey TXT/CNAME record is published.',
        ],
        [
            'id' => 'dmarc_missing',
            'module' => 'mx',
            'severity' => 'medium',
            'concept' => 'dmarc',
            'check' => fn($data) => !($data['dmarc']['found'] ?? false),
            'finding' => 'No DMARC record found at _dmarc.',
            'recommend' => 'Publish a DMARC policy at _dmarc.<domain> to tell receivers how to handle unauthenticated mail.',
        ],
        [
            'id' => 'dmarc_not_enforced',
            'module' => 'mx',
            'severity' => 'medium',
            'concept' => 'dmarc',
            'check' => fn($data) => ($data['dmarc']['found'] ?? false) && !($data['dmarc']['enforced'] ?? false),
            'finding' => function ($data) {
                $pol = $data['dmarc']['policy'] ?? 'none';
                $pct = $data['dmarc']['pct'] ?? null;
                return $pct === 0
                    ? "DMARC policy ($pol) has pct=0, so receivers enforce it on 0% of messages."
                    : "DMARC is set to monitor-only (p=$pol), so forged emails are not quarantined or rejected.";
            },
            'recommend' => 'Move the DMARC policy to p=quarantine or p=reject once legitimate senders pass SPF and DKIM.',
        ],
        [
            'id' => 'dmarc_no_rua',
            'module' => 'mx',
            'severity' => 'low',
            'concept' => 'dmarc_reporting',
            'check' => fn($data) => ($data['dmarc']['found'] ?? false) === true && empty($data['dmarc']['rua'] ?? null),
            'finding' => 'DMARC record has no rua= reporting address, so aggregate spoofing reports are not sent anywhere.',
            'recommend' => 'Add rua=mailto:dmarc-reports@<domain> to your _dmarc TXT record to receive daily DMARC summaries.',
        ],
        [
            'id' => 'speed_slow',
            'module' => 'speed',
            'severity' => 'medium',
            'concept' => 'page_speed',
            'check' => fn($data) => ($data['rating'] ?? '') === 'Slow',
            'finding' => fn($data) => 'Initial page fetch was slow (' . ($data['total'] ?? 'over 1000ms') . ').',
            'recommend' => 'Optimize server response time (TTFB), page caching, and asset compression.',
        ],
        [
            'id' => 'robots_missing',
            'module' => 'robots',
            'severity' => 'low',
            'concept' => 'robots_txt',
            'check' => fn($data) => ($data['found'] ?? true) === false,
            'finding' => 'No robots.txt file found at /robots.txt.',
            'recommend' => 'Add a robots.txt at /robots.txt to guide search engine crawlers and declare your sitemap.',
        ],
        [
            'id' => 'caa_missing',
            'module' => 'dns',
            'severity' => 'low',
            'concept' => 'caa',
            'check' => fn($data) => ($data['caa'] ?? null) !== null && $data['caa'] === [],
            'finding' => 'No CAA record restricts which Certificate Authorities may issue TLS certificates for this domain.',
            'recommend' => 'Publish a CAA DNS record naming the Certificate Authorities you authorize.',
        ],
        [
            'id' => 'dnssec_incomplete',
            'module' => 'dns',
            'severity' => 'medium',
            'concept' => 'dnssec',
            'check' => fn($data) => ($data['dnssec'] ?? '') === 'signed_only',
            'finding' => 'DNS zone publishes DNSKEY records, but no matching DS record exists at the parent registry — DNSSEC chain of trust is incomplete.',
            'recommend' => 'Add the DS record provided by your DNS host into your domain registrar\'s DNSSEC settings.',
        ],
        [
            'id' => 'dnssec_off',
            'module' => 'dns',
            'severity' => 'low',
            'concept' => 'dnssec',
            'check' => fn($data) => ($data['dnssec'] ?? '') === 'off',
            'finding' => 'DNSSEC is not enabled, so DNS resolvers cannot cryptographically verify DNS answers.',
            'recommend' => 'Enable DNSSEC at your DNS provider and publish the DS record at your domain registrar.',
        ],
        [
            'id' => 'mx_host_dangling',
            'module' => 'mx',
            'severity' => 'high',
            'concept' => 'dangling_mail_host',
            'check' => function ($data) {
                if (!($data['mail_hosts_checked'] ?? false)) return false;
                foreach ($data['mail_hosts'] ?? [] as $host) {
                    if (empty($host['null_mx']) && empty($host['resolves'])) return true;
                }
                return false;
            },
            'finding' => function ($data) {
                $bad = [];
                foreach ($data['mail_hosts'] ?? [] as $host) {
                    if (empty($host['null_mx']) && empty($host['resolves'])) {
                        $bad[] = $host['host'] ?? 'unknown';
                    }
                }
                return 'Mail server MX record points to a hostname with no IP address (' . implode(', ', array_slice($bad, 0, 3)) . ').';
            },
            'recommend' => 'Update or delete the MX record whose target hostname no longer resolves.',
        ],
        [
            'id' => 'spf_permissive',
            'module' => 'mx',
            'severity' => 'medium',
            'concept' => 'spf',
            'check' => fn($data) => in_array($data['spf']['strength'] ?? '', ['open', 'neutral'], true),
            'finding' => function ($data) {
                return ($data['spf']['strength'] ?? '') === 'open'
                    ? 'SPF record ends with +all, authorizing every server on the internet to send email as this domain.'
                    : 'SPF record uses neutral policy (?all or missing qualifier), so unauthorized senders are not rejected.';
            },
            'recommend' => 'End your SPF record with ~all or -all once every legitimate mail sender is included.',
        ],
        [
            'id' => 'https_not_redirected',
            'module' => 'security_headers',
            'severity' => 'medium',
            'concept' => 'https_redirect',
            'check' => fn($data) => ($data['https_redirect'] ?? '') === 'stays',
            'finding' => 'Plain HTTP (port 80) serves content without redirecting visitors to HTTPS.',
            'recommend' => 'Configure a permanent 301 redirect from all http:// URLs to https://.',
        ],
        [
            'id' => 'cookie_flags_missing',
            'module' => 'security_headers',
            'severity' => 'low',
            'concept' => 'cookie_security',
            'check' => fn($data) => (int) (($data['cookies']['missing_secure'] ?? 0) + ($data['cookies']['missing_httponly'] ?? 0)) > 0,
            'finding' => function ($data) {
                $c = $data['cookies'] ?? [];
                $parts = [];
                if (!empty($c['missing_secure'])) $parts[] = $c['missing_secure'] . ' missing Secure';
                if (!empty($c['missing_httponly'])) $parts[] = $c['missing_httponly'] . ' missing HttpOnly';
                if (!empty($c['missing_samesite'])) $parts[] = $c['missing_samesite'] . ' missing SameSite';
                return 'Response cookies lack hardening flags (' . implode(', ', $parts) . ').';
            },
            'recommend' => 'Add Secure, HttpOnly, and SameSite=Lax to session and authentication cookies.',
        ],
        [
            'id' => 'dangling_cname',
            'module' => 'subdomains',
            'severity' => 'high',
            'concept' => 'dangling_dns',
            'check' => fn($data) => count($data['dangling'] ?? []) > 0,
            'finding' => function ($data) {
                $first = $data['dangling'][0] ?? null;
                if (is_array($first) && !empty($first['name'])) {
                    $extra = count($data['dangling']) > 1 ? (' (+' . (count($data['dangling']) - 1) . ' more)') : '';
                    return 'Dangling DNS CNAME: ' . $first['name'] . ' points to ' . ($first['target'] ?? 'an unresolvable host') . ', which has no IP address' . $extra . '.';
                }
                return 'A public subdomain CNAME points to a hostname that no longer resolves (subdomain takeover risk).';
            },
            'recommend' => 'Delete the stale CNAME record in DNS immediately, or re-provision the target host if still needed.',
        ],
        [
            'id' => 'subdomains_exposed',
            'module' => 'subdomains',
            'severity' => 'low',
            'concept' => 'subdomain_exposure',
            'check' => fn($data) => (int) ($data['total'] ?? count($data['subdomains'] ?? [])) >= 5,
            'finding' => fn($data) => (int) ($data['total'] ?? count($data['subdomains'] ?? [])) . ' common public subdomains resolved in DNS.',
            'recommend' => 'Review public subdomains periodically and remove DNS records for any retired services.',
        ],

        // ── Full-profile interpretations of existing module data (no new probes) ──
        [
            'id' => 'website_unreachable',
            'module' => 'ports',
            'severity' => 'critical',
            'concept' => 'open_ports',
            'check' => function ($data) {
                $open = [];
                foreach ($data['open_ports'] ?? [] as $row) {
                    if (isset($row['port'])) {
                        $open[(int) $row['port']] = true;
                    }
                }
                return empty($open[80]) && empty($open[443]);
            },
            'finding' => 'Neither HTTP (port 80) nor HTTPS (port 443) answered from this checker, so the website looks unreachable on the public web.',
            'recommend' => 'Confirm DNS points at the live host and that ports 80/443 are open on the firewall, load balancer, or CDN.',
        ],
        [
            'id' => 'https_unreachable',
            'module' => 'ports',
            'severity' => 'high',
            'concept' => 'open_ports',
            'check' => function ($data) {
                $open = [];
                foreach ($data['open_ports'] ?? [] as $row) {
                    if (isset($row['port'])) {
                        $open[(int) $row['port']] = true;
                    }
                }
                // Only raise when HTTP still answers — otherwise website_unreachable covers it.
                return !empty($open[80]) && empty($open[443]);
            },
            'finding' => 'HTTP (port 80) answered, but HTTPS (port 443) did not. Visitors expecting a secure connection may be blocked.',
            'recommend' => 'Open port 443 on the host or CDN, install a TLS certificate, and redirect HTTP to HTTPS once HTTPS works.',
        ],
        // Resolver query failures are the checker's problem, not the domain's, so
        // only resolvers that actually answered are compared.
        [
            'id' => 'dns_propagation_inconsistent',
            'module' => 'dns_propagation',
            'severity' => 'medium',
            'concept' => 'dns_propagation',
            'check' => function ($data) {
                $s = websitePropagationSummary($data);
                return $s['answered'] >= 2 && $s['with_records'] > 0 && $s['empty'] > 0;
            },
            'finding' => function ($data) {
                $s = websitePropagationSummary($data);
                return "{$s['with_records']} of {$s['answered']} public resolvers returned an A record and {$s['empty']} returned none, so some visitors may not reach the site yet.";
            },
            'recommend' => 'Confirm the authoritative DNS record, wait for the previous TTL to expire, then re-check until every resolver returns it.',
        ],
        [
            'id' => 'dns_answers_vary',
            'module' => 'dns_propagation',
            'severity' => 'low',
            'concept' => 'dns_propagation',
            'check' => function ($data) {
                $s = websitePropagationSummary($data);
                return $s['answered'] >= 2 && $s['empty'] === 0 && $s['distinct_sets'] > 1;
            },
            'finding' => function ($data) {
                $s = websitePropagationSummary($data);
                return "Public resolvers returned {$s['distinct_sets']} different sets of A records. This is normal for CDNs and geo DNS, and only a concern right after moving hosts.";
            },
            'recommend' => 'If you recently changed hosts, confirm every returned address belongs to the new host. Otherwise no action is needed.',
        ],
        [
            'id' => 'dns_propagation_incomplete',
            'module' => 'dns_propagation',
            'severity' => 'low',
            'concept' => 'dns_propagation',
            'check' => function ($data) {
                $s = websitePropagationSummary($data);
                return $s['answered'] >= 2 && $s['with_records'] === 0;
            },
            'finding' => 'Public resolvers answered but none returned an A record, so the name may not be published yet.',
            'recommend' => 'Verify the A/AAAA record exists at your DNS host. If you just published it, wait for TTL expiry and re-run a Full check.',
        ],
        [
            'id' => 'network_path_high_loss',
            'module' => 'traceroute',
            'severity' => 'low',
            'concept' => 'network_path',
            'check' => function ($data) {
                $loss = (int) ($data['packet_loss'] ?? 0);
                // A trace where no public hop answered means the checker's own network
                // blocks traceroute, which says nothing about the site. High * rates
                // are also often ICMP filtering, so this stays low and inconclusive.
                $publicHops = 0;
                foreach ($data['hops'] ?? [] as $hop) {
                    $ip = (string) ($hop['ip'] ?? '');
                    if ($ip !== '' && $ip !== '*' && filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
                        $publicHops++;
                    }
                }
                return $publicHops >= 2 && $loss >= 40;
            },
            'finding' => function ($data) {
                $loss = (int) ($data['packet_loss'] ?? 0);
                $hops = (int) ($data['total_hops'] ?? 0);
                return "Traceroute reported about {$loss}% non-responding hops out of {$hops}. Many networks block ICMP, so this alone does not prove the site is down.";
            },
            'recommend' => 'If HTTPS loads normally, treat this as inconclusive. If the site is also unreachable, share the traceroute with your host.',
        ],
    ],
];
