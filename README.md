# sky-health-check

A free, self-hostable, **passive-first website & domain security checker** built in zero-build PHP 8.2.

Give it a domain name and get one plain-English security and configuration report — with exact failure reasons, platform-aware fix steps (Cloudflare, Nginx, Apache, WordPress), and ready-to-copy DNS/header snippets.


---

## Why passive-first (non-intrusive)?

Unlike vulnerability scanners (`nmap`, `nuclei`, directory fuzzers) that actively probe thousands of ports or send exploit payloads — often triggering IDS alerts, WAF blocks, or cloud provider abuse complaints — `sky-health-check` strictly inspects **publicly announced configuration** plus standard browser HTTP/HTTPS responses:

- **No port scanning beyond 80/443**, no brute-forcing, no payload injection.
- **Built-in SSRF protection** (`resolveAndBlockPrivate` on every connection and redirect hop) so internal/RFC1918/link-local addresses can never be queried.
- **Built-in rate limiting & per-target cooldown** so a self-hosted instance cannot be abused to hammer third-party sites.

---

## What it checks

### 1. Domain Registration & DNS Foundation
- **WHOIS + HTTPS RDAP fallback** — domain expiration countdown (works even when TCP port 43 is blocked or on modern TLDs like `.dev` / `.app`).
- **Registrar Transfer Lock** — checks whether `clientTransferProhibited` is enabled to prevent unauthorized domain transfers.
- **DNSSEC** — verifies both DNSKEY signing and parent DS delegation via DNS-over-HTTPS, catching half-configured `signed_only` zones.
- **CAA Records** — checks whether Certificate Authority Authorization restricts who can issue TLS certificates.
- **IPv4 / IPv6 & Nameserver delegation**.

### 2. Transport & Certificate Security (SSL/TLS)
- **Real CA chain + hostname SAN validation** — detects expired certificates, wrong-hostname certificates (wildcard-aware per RFC 6125), self-signed/untrusted issuers, and missing intermediate CA chains.
- **Negotiated TLS version & signature check** — verifies live TLS 1.2 / TLS 1.3 negotiation and flags deprecated TLS 1.0/1.1 or SHA-1 signatures.
- **`www` companion consistency check** — when checking a root domain (`example.com`), automatically verifies whether `www.example.com` resolves in DNS and serves a valid HTTPS certificate.
- **HTTP → HTTPS redirect verification** on port 80.

### 3. Email Authentication & Deliverability
- **MX resolution & Null MX (`RFC 7505`)** — verifies every MX mail host actually resolves to an IP address (catching broken or hijackable MX targets).
- **Deep SPF inspection (`RFC 7208`)** — checks `-all` / `~all` / `+all` policy strength, detects **duplicate `v=spf1` records** (`permerror`), counts **top-level + nested `include:` DNS lookups against the 10-lookup limit**, and flags deprecated `ptr` mechanisms.
- **DMARC policy & reporting (`RFC 7489`)** — checks `p=reject` / `quarantine` / `none`, `pct=`, and whether `rua=` aggregate reporting is configured.
- **DKIM common selector check**, plus **MTA-STS**, **SMTP TLS-RPT**, and **BIMI** indicators.

### 4. Browser Protections, Exposure & Hygiene
- **HTTP Security Headers** — `Strict-Transport-Security` (HSTS), `Content-Security-Policy` (CSP), `X-Frame-Options`, `X-Content-Type-Options`, `Referrer-Policy`, `Permissions-Policy`, and `Cross-Origin-Opener-Policy`.
- **Cookie Security Flags** — inspects `Set-Cookie` headers for missing `Secure`, `HttpOnly`, and `SameSite` attributes.
- **Software Version Disclosure** — flags verbose `X-Powered-By` or versioned `Server` headers (`Apache/2.4.x`, `PHP/8.x`).
- **Dangling Subdomain CNAME Detection** — flags public subdomains whose CNAME target no longer resolves (**subdomain takeover risk**), plus a dedicated `/surface-map/` tool backed by Certificate Transparency logs.
- **`/.well-known/security.txt`**, **`/robots.txt`**, and **TTFB / response speed**.

### 5. Deterministic Security Intelligence Engine (SIE)
Every rule links to a curated 30-concept Knowledge Base (`html/api/lib/sie/`) that:
- Combines related findings (e.g. missing HSTS + CSP + X-Frame-Options → *Browser hardening incomplete*; unlocked domain + unsigned DNS → *Domain & DNS protection*).
- Tailors remediation steps and copyable config snippets to the detected stack (**Cloudflare**, **Nginx**, **Apache**, **WordPress**).
- Exports the full report and interactive checklist to **Markdown** in one click.

---

## Quick Start (Docker)

```bash
cp .env.example .env
docker compose up -d --build
```

Open **[http://localhost](http://localhost)** (or `http://localhost/website-investigation/`).

> **HTTPS in production:** Put your own reverse proxy (Caddy, Traefik, Nginx + Certbot, or Cloudflare Tunnel) in front of port 80, and set `SKYAI_SITE_URL=https://yourdomain.example` in `.env`. No TLS private keys or production credentials are included in this repository.

> **Running your own public instance:** Set `SKYAI_SITE_URL`, `SKYAI_SITE_HOST`, `SKYAI_CONTACT_EMAIL`, `SKYAI_LEGAL_EMAIL`, and `SKYAI_PRIVACY_EMAIL` in `.env`, and replace the Privacy Policy and Terms wording with your own before publishing.

---

## Command-Line Usage (CLI)

You can also run a complete passive health check directly from a terminal (PHP 8.2+ with `curl` and `openssl`):

```bash
# Human-readable report with step-by-step fix instructions
php scripts/check-domain.php example.com

# Full 14-module check (adds multi-resolver DNS propagation & traceroute)
php scripts/check-domain.php example.com --full

# Machine-readable JSON output (exits 0 on ok/warn, 2 on critical findings)
php scripts/check-domain.php example.com --json
```

---

## Running Tests

Zero external test runners or Composer dependencies are required for the core test suites:

```bash
php tests/public-dns-test.php
php tests/sie/check-integrity.php
php tests/sie/run.php
php tests/sie/integration.php
php tests/surface-map-test.php
```

---

## License

[MIT](LICENSE) © 2026 Haris Mursyidi
