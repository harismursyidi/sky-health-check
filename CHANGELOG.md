# Changelog

What changed in each version, newest first.

## Unreleased

### Added
- **White-label PDF reports.** After a check, add your company name and logo (stored in this browser only), then click Open PDF. The report reads like a printed assessment: a full cover page, a one-page summary with a ring chart of checks passed, findings by severity and a line on what each category covers, an index of findings with page numbers, one short card per finding (what we found, how to fix it, an example, and a command to check the fix), every check grouped by category, and a closing page on severity levels and limitations. Every page after the cover has a running header and footer with page numbers. It is drawn as vector text in Inter with a bundled copy of jsPDF, so it stays sharp and searchable.
- **Open findings.** The page lists the highest confirmed items as what the check returned and the change to make. Partial evidence stays out of that list.
- **Full-check findings.** DNS propagation problems, HTTP/HTTPS reachability and traceroute loss are now explained as findings (no new network probes).

### Fixed
- The mail hosts row for a domain with a null MX record read "Null MX (0 . — explicitly sends/receives no mail)". It now says "Null MX (0 .): the domain says it accepts no mail".
- Visitors could fake `CF-Connecting-IP` or `X-Forwarded-For` to get around the rate limit when PHP was reached directly (for example with `php -S`). Forwarded headers are now only read when the request comes through a proxy listed in `SKYAI_TRUSTED_PROXIES`. The Docker setup was not affected, because nginx does not pass those headers to PHP.
- FAQ and the guide under the report no longer claim an `ads.txt` check that the tool does not run, and no longer link to pages the public build does not include.
- Resolvers the checker could not reach no longer count as split DNS, and a traceroute blocked by the checker's own network no longer produces a finding.
- The summary "security header grade is low" finding is folded into the matching header issue as evidence instead of appearing as a duplicate.

---

## 2.1.0 (2026-12-06)

### Added
- **Real certificate checks.** The tool now verifies the full certificate chain and the hostname match (wildcards included), reports the TLS version that was actually negotiated, flags TLS 1.0 and 1.1 and SHA-1 signatures, and checks that the `www` version of the domain also works.
- **RDAP fallback and transfer lock.** If WHOIS is not available, the tool falls back to RDAP. It also handles subdomains by looking up their registered domain, and reports whether the registrar transfer lock is on.
- **More DNS and email checks.** DNSSEC (keys and DS record), CAA records, duplicate SPF records, the SPF limit of 10 DNS lookups, the old SPF `ptr` mechanism, DMARC reporting addresses, Null MX, MTA-STS, TLS-RPT and BIMI. It also looks for mail hosts and subdomains that point at something that no longer exists.
- **More browser checks.** Permissions-Policy, cookie flags (`Secure`, `HttpOnly`, `SameSite`), `security.txt`, the HTTP to HTTPS redirect, and version numbers leaking through response headers.
- **30 explanation entries.** Each finding now has a plain-English explanation, numbered steps, snippets you can copy, a tick-off checklist and a one-click Markdown export.
- **Command line runner.** `php scripts/check-domain.php <domain> [--full] [--json]`. It exits with `2` on a critical result, so it works in CI.

### Fixed
- Checks on servers with no outbound IPv6 now fall back to IPv4 properly, including the SNI name.
- Headers and cookies are read from one request instead of two.
- Works on PHP 8.5 (removed the deprecated `curl_close` and `$http_response_header` calls).
- Domain lookups no longer stall for around 30 seconds on some computers. DNS answers that the system resolver is slow to return are now fetched over DNS over HTTPS first.

## 2.0.0 (2026-07-03)

### Added
- **Explanation engine.** A rules engine that works offline and makes no AI or API calls. It groups related findings, picks the advice for the detected stack and builds the report.
- **New report page.** An overall verdict, a grid of security areas, priority issues separated from the rest, and the evidence behind each finding.
- **Public Name Map.** Lists a domain's public hostnames using DNS and certificate transparency logs. Results are deleted after about two hours.

## 1.1.0

First version. A PHP 8.2 and Nginx Docker setup with DNS, SSL, WHOIS, HTTP header, MX/SPF/DKIM/DMARC, speed and reachability tools, plus a set of small developer utilities.
