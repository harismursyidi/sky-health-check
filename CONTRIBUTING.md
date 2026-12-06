# Contributing

Contributions that improve passive domain checks, remediation accuracy, plain-English explanations, or accessibility are welcome!

## Design Principles

1. **Strictly passive / non-intrusive** — Only query public DNS/WHOIS/RDAP records, Certificate Transparency logs, and normal HTTP/HTTPS requests on ports 80/443. Do not add port scanners beyond 80/443, directory fuzzers, or active exploit probes.
2. **Actionable & plain-English** — Every rule in `html/api/lib/types/website.php` should link to a Knowledge Base concept in `html/api/lib/sie/knowledge/concepts/` with clear explanations, step-by-step actions, and copyable config/DNS examples.
3. **Zero build step** — Vanilla PHP 8.2+, HTML, CSS, and JS. Keep dependencies minimal so anyone can run or audit the code in minutes.
4. **No secrets in git** — Never commit API tokens, private keys, server IPs, or personal environment files.

## Local Development

```bash
cp .env.example .env
docker compose up -d --build
```

Open `http://localhost` and edit files under `html/`. Before opening a pull request, run:

```bash
php tests/public-dns-test.php
php tests/sie/check-integrity.php
php tests/sie/run.php
php tests/sie/integration.php
php tests/surface-map-test.php
```
