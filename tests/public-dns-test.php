<?php
require __DIR__ . '/../html/api/lib/public-dns.php';

$fail = 0;
function check(bool $cond, string $msg): void {
    global $fail;
    if ($cond) { echo "ok  $msg\n"; return; }
    echo "FAIL $msg\n";
    $fail++;
}

check(dnsAbsolute('sky-health-check') === 'sky-health-check.', 'hostname is queried as an absolute name');
check(dnsAbsolute('1.1.1.1') === '1.1.1.1', 'an IP is left unchanged');

$dmarc = 'v=DMARC1;p=quarantine;pct=0;rua=mailto:a@example.com';
check(!mailIsDkim($dmarc), 'a DMARC record is not DKIM');
check(mailIsDkim('v=DKIM1; k=rsa; p=abc'), 'a real DKIM record is accepted');

$weak = mailDmarcState($dmarc);
check($weak['found'] && $weak['policy'] === 'quarantine' && $weak['pct'] === 0 && !$weak['enforced'], 'pct=0 is not enforced');
$none = mailDmarcState('v=DMARC1; p=none; rua=mailto:a@example.com');
check($none['found'] && !$none['enforced'], 'p=none is not enforced');
$strong = mailDmarcState('v=DMARC1; p=reject; sp=none');
check($strong['enforced'] && $strong['policy'] === 'reject', 'p=reject is enforced and sp= is not read as p=');
check(!mailDmarcState(null)['found'], 'a missing record is not DMARC');

$kept = namesBesideWildcard([
    'www.example.com' => '1.2.3.4',
    'mail.example.com' => '9.9.9.9',
    'shop.example.com' => '5.5.5.5',
], ['1.2.3.4', '5.5.5.5']);
check(count($kept) === 1 && $kept[0]['subdomain'] === 'mail.example.com', 'every wildcard address is dropped and a distinct address is kept');
check(namesBesideWildcard(['www.example.com' => '9.9.9.9'], [])[0]['subdomain'] === 'www.example.com', 'without a wildcard every name is kept');

$soon = passiveWhoisExpiry(['Registry Expiry Date' => gmdate('c', time() + 10 * 86400)]);
check($soon['days_remaining'] === 10 && preg_match('/^\d{4}-\d{2}-\d{2}$/', $soon['expiry_date']), 'WHOIS expiry becomes a date and a day count');
$expired = passiveWhoisExpiry(['Registrar Registration Expiration Date' => gmdate('c', time() - 3 * 86400)]);
check($expired['days_remaining'] < 0, 'a past expiry is negative');
check(passiveWhoisExpiry([])['expiry_date'] === null, 'missing WHOIS dates stay empty');

$announced = passiveAnnouncedSoftware(['Server' => 'nginx', 'X-Powered-By' => 'PHP/8.2', 'Content-Type' => 'text/html']);
check(count($announced) === 2 && $announced[0]['value'] === 'nginx', 'only software headers are kept');

$dangling = danglingFromLookups([
    'shop.example.com' => 'gone.example.net.',
    'www.example.com' => 'edge.example.net',
    'mail.example.com' => '',
], ['edge.example.net' => true]);
check(count($dangling) === 1 && $dangling[0]['name'] === 'shop.example.com' && $dangling[0]['target'] === 'gone.example.net', 'a CNAME with no address is dangling');

$merged = passiveMergeNames(['www.example.com', 'example.com'], ['WWW.example.com', 'api.example.com'], 'example.com');
check($merged === ['api.example.com', 'www.example.com'], 'public names drop the apex and duplicates');

check(passiveDnssecState(true, true) === 'on', 'a DS record means DNSSEC is on');
check(passiveDnssecState(false, true) === 'signed_only', 'keys without a DS are only signed locally');
check(passiveDnssecState(false, false) === 'off', 'no DNSSEC records means off');
check(passiveCaaLines([['tag' => 'issue', 'value' => 'letsencrypt.org']]) === ['issue letsencrypt.org'], 'CAA lines keep the tag and value');

// CAA over DNS-over-HTTPS (dns_get_record(DNS_CAA) hangs 30s on macOS/Windows resolvers).
check(passiveCaaLines(passiveCaaRowsFromDoh(['0 issue "pki.goog"'])) === ['issue pki.goog'], 'DoH CAA presentation format is parsed');
check(passiveCaaLines(passiveCaaRowsFromDoh(['0 issuewild ";"', '128 issue "letsencrypt.org"'])) === ['issuewild ;', 'issue letsencrypt.org'], 'DoH CAA keeps every record, including the critical flag');
$hex = '\# 22 00 05 69 73 73 75 65 6c 65 74 73 65 6e 63 72 79 70 74 2e 6f 72 67';
check(passiveCaaLines(passiveCaaRowsFromDoh([$hex])) === ['issue letsencrypt.org'], 'DoH CAA generic (RFC 3597) format is parsed');
check(passiveCaaRowsFromDoh([]) === [], 'no CAA answer gives no rows');
check(passiveCaaRowsFromDoh(['garbage', '\# 2 0005']) === [], 'malformed CAA data is ignored, not trusted');
check(passiveSpfStrength('v=spf1 include:_spf.google.com -all') === 'strict', 'SPF -all is strict');
check(passiveSpfStrength('v=spf1 +all') === 'open', 'SPF +all accepts anyone');
check(passiveSpfStrength('v=spf1 ~all') === 'soft', 'SPF ~all is a soft fail');
$hosts = passiveMailHosts(
    [['pri' => 10, 'target' => 'mail.example.com.'], ['pri' => 0, 'target' => '.']],
    ['mail.example.com' => false]
);
check($hosts[0]['resolves'] === false && $hosts[1]['null_mx'] === true, 'an MX with no address is kept and a dot target is null MX');
check(passiveHttpsRedirect(301, 'https://example.com/') === 'https', 'a redirect to HTTPS counts');
check(passiveHttpsRedirect(200, '') === 'stays', 'an HTTP page that stays put is recorded');
check(passiveHttpsRedirect(0, '') === 'closed', 'no HTTP answer is closed');
check(passiveTxtStartsWith(['"v=STSv1; id=1"'], 'v=STSv1'), 'quotes around a TXT value are ignored');
check(passiveTxtStartsWith(['v=STSv1; id=1'], 'v=STSv1'), 'an MTA-STS record is recognized');
$cookies = passiveCookieFlags(['a=1; Secure; HttpOnly; SameSite=Lax', 'b=2']);
check($cookies['count'] === 2 && $cookies['missing_secure'] === 1 && $cookies['missing_httponly'] === 1, 'cookie flags count what is missing');

// Wildcard + SAN matching
check(passiveDnsPatternMatches('*.example.com', 'www.example.com'), 'wildcard matches single subdomain label');
check(!passiveDnsPatternMatches('*.example.com', 'example.com'), 'wildcard never matches apex');
check(!passiveDnsPatternMatches('*.example.com', 'a.b.example.com'), 'wildcard never matches nested subdomain');
$certMatch = passiveCertMatchesHost('www.example.com', [
    'subject' => ['CN' => 'other.org'],
    'extensions' => ['subjectAltName' => 'DNS:example.com, DNS:*.example.com, IP Address:1.2.3.4'],
]);
check($certMatch['matches'] && $certMatch['sans'] === ['example.com', '*.example.com'], 'SAN list matches www and strips non-DNS entries');
$certMismatch = passiveCertMatchesHost('shop.other.com', [
    'subject' => ['CN' => 'example.com'],
    'extensions' => ['subjectAltName' => 'DNS:example.com'],
]);
check(!$certMismatch['matches'], 'wrong hostname fails SAN check');

// TLS weak protocol & signature
check(passiveTlsWeakProtocol('TLSv1.0') && passiveTlsWeakProtocol('TLSv1.1'), 'TLS 1.0 and 1.1 are flagged weak');
check(!passiveTlsWeakProtocol('TLSv1.2') && !passiveTlsWeakProtocol('TLSv1.3'), 'TLS 1.2 and 1.3 are accepted');
check(passiveTlsWeakSignature('RSA-SHA1') && !passiveTlsWeakSignature('RSA-SHA256'), 'SHA-1 signature is flagged weak while SHA-256 passes');

// SPF duplicate records & nested lookup count
$spfDup = passiveSpfAnalysis([
    'google-site-verification=abc',
    'v=spf1 include:_spf.google.com ~all',
    'v=spf1 include:sendgrid.net ~all',
]);
check($spfDup['count'] === 2, 'multiple v=spf1 records are counted');

$spfLookups = passiveSpfAnalysis(
    ['v=spf1 ip4:198.51.100.0/24 a mx include:mail1.example.net include:mail2.example.net ptr -all'],
    [
        'mail1.example.net' => ['v=spf1 include:sub1.example.net include:sub2.example.net a mx ~all'],
        'mail2.example.net' => ['v=spf1 include:sub3.example.net include:sub4.example.net exists:%{i}.spf.example.net ~all'],
    ]
);
check($spfLookups['dns_lookups'] === 12 && $spfLookups['uses_ptr'], 'SPF counts top-level + nested DNS mechanisms and ignores ip4');

// DMARC rua and sp parsing
check($weak['rua'] === 'mailto:a@example.com', 'DMARC rua address is parsed');
check($strong['rua'] === null && $strong['sp'] === 'none', 'missing DMARC rua stays null and sp is parsed');

// Domain lock + registrable candidates + RDAP summary
$locked = passiveDomainLock(['clientTransferProhibited', 'clientUpdateProhibited']);
check($locked['known'] && $locked['locked'], 'clientTransferProhibited counts as transfer-locked');
$rdapLock = passiveDomainLock(['client transfer prohibited']);
check($rdapLock['locked'], 'space-separated RDAP status counts as transfer-locked');
$unlocked = passiveDomainLock(['ok']);
check($unlocked['known'] && !$unlocked['locked'], 'status ok without transferProhibited is unlocked');

check(passiveRegistrableCandidates('www.blog.example.com') === ['www.blog.example.com', 'blog.example.com', 'example.com'], 'subdomain candidates walk down to registrable apex');
check(passiveRegistrableCandidates('shop.brand.com.my') === ['shop.brand.com.my', 'brand.com.my'], 'two-label ccTLD stops at 3-label registrable domain');

$rdapParsed = passiveRdapSummary([
    'ldhName' => 'EXAMPLE.COM',
    'status' => ['client delete prohibited', 'client transfer prohibited'],
    'events' => [
        ['eventAction' => 'registration', 'eventDate' => '1995-08-14T04:00:00Z'],
        ['eventAction' => 'expiration', 'eventDate' => gmdate('Y-m-d\TH:i:s\Z', time() + 60 * 86400)],
    ],
    'entities' => [[
        'roles' => ['registrar'],
        'vcardArray' => ['vcard', [['fn', new stdClass(), 'text', 'RESERVED-Internet Assigned Numbers Authority']]],
    ]],
    'nameservers' => [['ldhName' => 'A.IANA-SERVERS.NET']],
    'secureDNS' => ['delegationSigned' => true],
]);
check(
    $rdapParsed['whois']['Domain Name'] === 'example.com'
    && $rdapParsed['whois']['Registrar'] === 'RESERVED-Internet Assigned Numbers Authority'
    && $rdapParsed['days_remaining'] === 60
    && $rdapParsed['transfer_lock']['locked'] === true,
    'RDAP JSON summary extracts registrar, expiry, nameservers, and transfer lock'
);

// Version disclosure headers
$disclosed = passiveVersionDisclosure(['Server' => 'Apache/2.4.52 (Ubuntu)', 'X-Powered-By' => 'PHP/8.2.15']);
check(count($disclosed) === 2, 'versioned Server and X-Powered-By are flagged');
check(passiveVersionDisclosure(['Server' => 'cloudflare']) === [], 'unversioned Server name is not flagged as version disclosure');

exit($fail === 0 ? 0 : 1);
