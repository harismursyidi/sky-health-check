# Changelog

All notable changes to `sky-health-check` are documented here.

---

## [2.1.0] — 2026-12-06

### Added
- **Real TLS certificate & cryptographic validation** — CA chain trust, RFC 6125 wildcard/SAN hostname matching, live TLS protocol version (`TLS 1.3` / `TLS 1.2` vs obsolete `TLS 1.0`/`1.1`), SHA-1 signature detection, and automatic `www` companion consistency check.
- **HTTPS RDAP fallback & Registrar Transfer Lock** — falls back to RFC 9083 RDAP when port-43 WHOIS is unavailable, resolves subdomain inputs to their registrable root, and checks `clientTransferProhibited` status.
- **Deep passive DNS & email hygiene** — DNSSEC (`DS` + `DNSKEY` verification), `CAA` record check, duplicate `v=spf1` detection, top-level + nested `include:` SPF DNS-lookup counter (10-lookup RFC 7208 limit), deprecated `ptr` warning, DMARC `rua=` reporting check, `Null MX` (`RFC 7505`), `MTA-STS`, `TLS-RPT`, `BIMI`, and dangling MX / subdomain CNAME takeover detection.
- **Browser & web hygiene** — `Permissions-Policy`, `Set-Cookie` hardening flags (`Secure`, `HttpOnly`, `SameSite`), `/.well-known/security.txt`, HTTP → HTTPS redirect check, and verbose software version disclosure detection.
- **Expanded 30-concept Security Intelligence Engine (SIE)** — plain-English explanations, numbered step-by-step action guides, context-tailored copyable config/DNS snippets, interactive checklist, and 1-click Markdown export.
- **CLI runner** — `php scripts/check-domain.php <domain> [--full] [--json]` for terminal and CI checks.

### Fixed
- Dual-stack IPv4 socket/HTTP routing with SNI on hosts without outbound IPv6 routes.
- Consolidated HTTPS header and cookie inspection into a single request.
- PHP 8.5 compatibility (removed deprecated `curl_close` / `$http_response_header` usage).

---

## [2.0.0] — 2026-07-03

### Added
- **Security Intelligence Engine (SIE)** — deterministic offline reasoning engine (`inference`, `context`, `confidence`, `explanation`, `recommendation`, and `report-composer` layers) with zero external AI calls.
- **Consultant-style Website Health Check UI** — executive summary, security domains grid, priority vs other findings, reasoning chain disclosure, and structured technical evidence.
- **Public Name Map (`/surface-map/`)** — asynchronous public hostname discovery combining DNS lookups and Certificate Transparency logs with automatic 2-hour TTL cleanup.

---

## [1.1.0] — Initial Suite

- Unified zero-build PHP 8.2 + Nginx Docker stack for DNS, SSL, WHOIS, HTTP headers, MX/SPF/DKIM/DMARC, speed, reachability, and developer utilities.
