<?php
/**
 * Single source of truth for all tools — sidebar, /tools/ page, homepage counts, sitemap.
 * Verify a domain is a step after the health check, not a catalog entry.
 * Subdomain Finder and Security Headers stay reachable by their old URLs, which redirect.
 */
$tool_categories = [
  [
    'id' => 'check', 'label' => 'Check a domain', 'icon' => 'lock-closed',
    'tools' => [
      ['slug' => 'website-investigation', 'href' => '/website-investigation/', 'icon' => 'lock-closed', 'color' => 'tc1', 'name' => 'Website Health Check', 'desc' => 'One free report on security, email, DNS, and speed. Start here.', 'flagship' => true],
      ['slug' => 'ssl-checker',       'href' => '/ssl-checker/',       'icon' => 'ssl',         'color' => 'tc1', 'name' => 'SSL Checker',              'desc' => 'Inspect the certificate — issuer, expiry, and protocol.'],
      ['slug' => 'header-inspector',  'href' => '/header-inspector/',  'icon' => 'headers',     'color' => 'tc3', 'name' => 'Header Inspector',         'desc' => 'Every response header, plus a letter grade for the security ones.'],
      ['slug' => 'surface-map',       'href' => '/surface-map/',       'icon' => 'subdomains',  'color' => 'tc5', 'name' => 'Public Name Map',          'desc' => 'The public names under a domain and the addresses they use.'],
      ['slug' => 'mx-validator',      'href' => '/mx-validator/',      'icon' => 'dns',         'color' => 'tc2', 'name' => 'MX Validator',             'desc' => 'Mail routing plus SPF, DKIM, and DMARC.'],
      ['slug' => 'whois-lookup',      'href' => '/whois-lookup/',      'icon' => 'whois',       'color' => 'tc4', 'name' => 'WHOIS Lookup',             'desc' => 'Registrar, dates, name servers, and DNSSEC.'],
      ['slug' => 'robots-checker',    'href' => '/robots-checker/',    'icon' => 'headers',     'color' => 'tc4', 'name' => 'Robots.txt Checker',       'desc' => 'What a site asks crawlers to skip.'],
    ],
  ],
  [
    'id' => 'dns', 'label' => 'DNS and email', 'icon' => 'dns',
    'tools' => [
      ['slug' => 'dns-lookup',      'href' => '/dns-lookup/',      'icon' => 'dns', 'color' => 'tc2', 'name' => 'DNS Lookup',      'desc' => 'A, AAAA, MX, TXT, CNAME, and NS records.'],
      ['slug' => 'dns-propagation', 'href' => '/dns-propagation/', 'icon' => 'dns', 'color' => 'tc3', 'name' => 'DNS Propagation', 'desc' => 'Whether the same record has reached resolvers around the world.'],
    ],
  ],
  [
    'id' => 'network', 'label' => 'Network', 'icon' => 'geo',
    'tools' => [
      ['slug' => 'port-scanner',   'href' => '/port-scanner/',   'icon' => 'ports',   'color' => 'tc7', 'name' => 'Website Reachability', 'desc' => 'Whether a site answers on HTTP and HTTPS.'],
      ['slug' => 'speed-test',     'href' => '/speed-test/',     'icon' => 'speed',   'color' => 'tc10','name' => 'Speed Test',           'desc' => 'Time to first byte, load time, and page size.'],
      ['slug' => 'ping-test',      'href' => '/ping-test/',      'icon' => 'speed',   'color' => 'tc10','name' => 'Ping Test',            'desc' => 'Round-trip time from our server.'],
      ['slug' => 'traceroute',     'href' => '/traceroute/',     'icon' => 'reverse', 'color' => 'tc8', 'name' => 'Traceroute',           'desc' => 'The network path, hop by hop.'],
      ['slug' => 'reverse-ip',     'href' => '/reverse-ip/',     'icon' => 'reverse', 'color' => 'tc8', 'name' => 'Reverse IP',           'desc' => 'The name behind an address, and who hosts it.'],
      ['slug' => 'ip-geolocation', 'href' => '/ip-geolocation/', 'icon' => 'geo',     'color' => 'tc6', 'name' => 'IP Geolocation',       'desc' => 'Country, city, ISP, ASN, and timezone.'],
      ['slug' => 'my-ip',          'href' => '/my-ip/',          'icon' => 'geo',     'color' => 'tc7', 'name' => "What's My IP",         'desc' => 'Your public address and a rough location.', 'noindex' => true],
    ],
  ],
  [
    'id' => 'dev', 'label' => 'Developer utilities', 'icon' => 'headers',
    'tools' => [
      ['slug' => 'jwt-decoder',        'href' => '/jwt-decoder/',        'icon' => 'lock-closed', 'color' => 'tc6', 'name' => 'JWT Decoder',              'desc' => 'Read a token header and payload in the browser.', 'noindex' => true],
      ['slug' => 'json-formatter',     'href' => '/json-formatter/',     'icon' => 'headers',     'color' => 'tc3', 'name' => 'JSON Formatter',           'desc' => 'Format, check, and minify JSON in the browser.', 'noindex' => true],
      ['slug' => 'base64',             'href' => '/base64/',             'icon' => 'copy',        'color' => 'tc2', 'name' => 'Base64 Encoder/Decoder',  'desc' => 'Encode or decode text. Nothing is uploaded.', 'noindex' => true],
      ['slug' => 'url-encoder',        'href' => '/url-encoder/',        'icon' => 'copy',        'color' => 'tc4', 'name' => 'URL Encoder/Decoder',     'desc' => 'Encode and decode URLs and query strings.', 'noindex' => true],
      ['slug' => 'diff-checker',       'href' => '/diff-checker/',       'icon' => 'copy',        'color' => 'tc5', 'name' => 'Diff Checker',             'desc' => 'Compare two texts side by side.', 'noindex' => true],
      ['slug' => 'markdown-preview',   'href' => '/markdown-preview/',   'icon' => 'headers',     'color' => 'tc6', 'name' => 'Markdown Preview',         'desc' => 'Write on the left, see the result on the right.', 'noindex' => true],
      ['slug' => 'color-converter',    'href' => '/color-converter/',    'icon' => 'search',      'color' => 'tc7', 'name' => 'Color Converter',          'desc' => 'HEX, RGB, HSL, and HWB, with a contrast check.', 'noindex' => true],
      ['slug' => 'lorem-ipsum',        'href' => '/lorem-ipsum/',        'icon' => 'headers',     'color' => 'tc8', 'name' => 'Lorem Ipsum Generator',    'desc' => 'Placeholder text for a layout.', 'noindex' => true],
      ['slug' => 'password-generator', 'href' => '/password-generator/', 'icon' => 'password',    'color' => 'tc3', 'name' => 'Password Generator',       'desc' => 'A random password with the length and symbols you pick.', 'noindex' => true],
      ['slug' => 'password-strength',  'href' => '/password-strength/',  'icon' => 'lock-closed', 'color' => 'tc1', 'name' => 'Password Strength Checker','desc' => 'Strength and entropy. The password stays in the browser.', 'noindex' => true],
      ['slug' => 'hash-generator',     'href' => '/hash-generator/',     'icon' => 'lock-closed', 'color' => 'tc2', 'name' => 'Hash Generator',           'desc' => 'MD5, SHA-1, SHA-256, and SHA-512 in the browser.', 'noindex' => true],
      ['slug' => 'timestamp-converter','href' => '/timestamp-converter/','icon' => 'status',      'color' => 'tc4', 'name' => 'Timestamp Converter',      'desc' => 'Unix time and calendar dates, any timezone.', 'noindex' => true],
      ['slug' => 'qr-generator',       'href' => '/qr-generator/',       'icon' => 'search',      'color' => 'tc5', 'name' => 'QR Code Generator',        'desc' => 'A code for a URL, a note, Wi-Fi, or an email.', 'noindex' => true],
      ['slug' => 'http-status-codes',  'href' => '/http-status-codes/',  'icon' => 'status',      'color' => 'tc9', 'name' => 'HTTP Status Codes',        'desc' => 'What 1xx through 5xx codes mean.', 'noindex' => true],
      ['slug' => 'website-screenshot', 'href' => '/website-screenshot/', 'icon' => 'screenshot',  'color' => 'tc11','name' => 'Website Screenshot',      'desc' => 'A picture of a page at desktop, tablet, or phone width.', 'noindex' => true],
      ['slug' => 'regex-tester',       'href' => '/regex-tester/',       'icon' => 'search',      'color' => 'tc1', 'name' => 'Regex Tester',            'desc' => 'Try a pattern and see the matches. Runs in the browser.', 'noindex' => true],
    ],
  ],
];

function skyai_tool_count(array $categories): int {
  $n = 0;
  foreach ($categories as $cat) {
    $n += count($cat['tools']);
  }
  return $n;
}
