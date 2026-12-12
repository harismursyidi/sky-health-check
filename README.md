# sky-health-check

Type in a domain name. Get back a report that tells you, in plain English, what is wrong with that website's setup and exactly how to fix it.

It looks at the things most people forget about: the SSL certificate, DNS, email authentication (SPF, DKIM, DMARC), security headers, and how fast the site answers. It does this without scanning or attacking anything. Every request it makes is one a normal browser or a normal DNS lookup would make.

![The home page, with a box to type a domain into](screenshots/01-home.png)

## Hi, I'm Haris

This is my first open source project, so thanks for stopping by.

I made it because I want to help people who run a website but don't have a security background. Most of the problems it finds take a few minutes to fix once someone tells you what they are and where to click. That's all this tries to do.

If it helped you, I'd really like to hear about it. If something is wrong, confusing or broken, please [open an issue](https://github.com/harismursyidi/sky-health-check/issues). Small questions are welcome too. I read everything.

## Who this is for

- **Site owners and freelancers** who want to know if their website is set up properly, but don't have a security background.
- **Developers and sysadmins** who want a quick check after a launch, a DNS change or a hosting move.
- **Agencies and consultants** who need something they can hand a client or a hosting company, with evidence attached.
- **Anyone who wants to run their own copy** instead of pasting domain names into someone else's website.

If you want a deep penetration test, this is not that. See [What it won't do](#what-it-wont-do).

## What a report looks like

Here is a real run against `example.com`. That domain is a bare placeholder page, so it has no security headers at all, which makes it a good demo of what the report finds.

The top of the report gives you one overall verdict, then a snapshot of everything that is publicly visible about the domain: when it expires, whether the transfer lock is on, whether the certificate is valid, whether DNSSEC is signed, which mail servers it uses, and what the SPF and DMARC records say.

![The top of a report, with the overall verdict and a snapshot of the domain](screenshots/02-report-summary.png)

Below that, the problems are split into **Priority issues** (fix these first) and **Other findings**. Related problems are grouped together. Missing HSTS, CSP and X-Frame-Options all show up as one item called "Browser hardening", because you fix them in the same place.

![Priority issues and other findings, each with a one line explanation and an effort label](screenshots/03-priority-issues.png)

Click **Fix this** on any item and you get numbered steps. The steps change depending on what the tool detected. This site is behind Cloudflare, so the steps point at the Cloudflare dashboard. If it had been plain Nginx, Apache or WordPress, you would get those instructions instead. Config snippets have a copy button.

![Step by step fix instructions with a copyable header snippet](screenshots/04-fix-steps.png)

At the bottom is a checklist you can tick off. **Copy action plan** and **Download .md** turn the whole report into Markdown, which is handy for a ticket or an email to your host.

![The action checklist with copy and download buttons](screenshots/05-action-checklist.png)

## What it checks

**Domain and DNS**
- Expiry date. It tries WHOIS first and falls back to RDAP, so it still works on newer domain endings like `.dev` and `.app`.
- Registrar transfer lock (`clientTransferProhibited`).
- DNSSEC. It checks both the signing keys and the DS record at the parent, so a half finished setup gets caught.
- CAA records (which certificate authorities may issue certificates for you).
- IPv4, IPv6 and nameservers.

**SSL/TLS**
- The certificate chain, expiry date and hostname match (wildcards handled the way RFC 6125 says).
- Which TLS version was actually negotiated. It flags TLS 1.0, 1.1 and SHA-1 signatures.
- Whether `www.yourdomain` also resolves and has a valid certificate.
- Whether plain `http://` redirects to HTTPS.

**Email**
- MX records, including whether every mail host actually resolves. Null MX is understood.
- SPF: how strict it is, duplicate records, how many DNS lookups it uses against the limit of 10, and the old `ptr` mechanism.
- DMARC: the policy, the `pct` value, and whether a reporting address (`rua`) is set.
- DKIM on common selectors, plus MTA-STS, TLS-RPT and BIMI.

**Browser protections and leaks**
- Security headers: HSTS, CSP, X-Frame-Options, X-Content-Type-Options, Referrer-Policy, Permissions-Policy, Cross-Origin-Opener-Policy.
- Cookie flags (`Secure`, `HttpOnly`, `SameSite`).
- Version numbers leaking through `Server` or `X-Powered-By`.
- Subdomains with a CNAME that points at something that no longer exists (a subdomain takeover risk).
- `security.txt`, `robots.txt` and response time.

### How the advice is produced

There is no AI model and no outside API call behind the explanations. Each finding maps to one of 30 hand written entries in `html/api/lib/sie/knowledge/concepts/`, and a small rules engine (`html/api/lib/sie/`) decides which ones to group and which advice fits the detected stack. That means the same input always gives the same report, and you can read every rule.

## Quick check vs Full check

| | Quick (default) | Full |
|---|---|---|
| Checks | 11 | 14 |
| Time | about 5 seconds | about 18 seconds |
| Adds | | DNS propagation across public resolvers, traceroute, and a reachability check on ports 80 and 443 |

## Getting it running

### Option 1: Docker (easiest)

You need Docker with Compose.

```bash
git clone https://github.com/harismursyidi/sky-health-check.git
cd sky-health-check
cp .env.example .env
docker compose up -d --build
```

Open <http://localhost> and type a domain. To stop it, run `docker compose down`.

Port 80 has to be free. If something else is using it, change `"80:80"` in `docker-compose.yml` to something like `"8080:80"` and open <http://localhost:8080>.

### Option 2: PHP only, no Docker

You need PHP 8.2 or newer with the `curl`, `openssl` and `sockets` extensions. (It also runs on PHP 8.5.) The Public Name Map keeps its list in SQLite, so that page also needs `pdo_sqlite`. The health check itself does not.

```bash
git clone https://github.com/harismursyidi/sky-health-check.git
cd sky-health-check
php -S 127.0.0.1:8080 -t html
```

Open <http://127.0.0.1:8080>. This is fine for trying it out on your own machine. For anything public, use Docker or put it behind a proper web server.

### Option 3: Command line only

No web server needed. This is the one to use in scripts and CI.

```bash
# Readable report with fix steps
php scripts/check-domain.php example.com

# Full check (14 modules)
php scripts/check-domain.php example.com --full

# JSON, for scripts
php scripts/check-domain.php example.com --json
```

The exit code is `0` when the result is OK or only warnings, `2` when something critical was found, and `1` if you used it wrong. So you can fail a pipeline on a critical result:

```bash
php scripts/check-domain.php yourdomain.com --json > report.json || echo "needs attention"
```

This is what the readable output looks like (shortened):

```
============================================================
 Passive Website Health Check: example.com
 Status: CRITICAL   |   Profile: standard   |   Time: 4.3s
============================================================

This check found 11 issues, including 1 related group of issues worth addressing together.

COMBINED ISSUES:
  [HIGH] Browser hardening
    Browser security hardening appears incomplete. Several independent protections
    that work together are all missing at once.
    -> HTTP Strict Transport Security: Enable "Always Use HTTPS" and the HSTS toggle ...
    -> Content-Security-Policy: CSP is set by your origin server, not Cloudflare ...
    -> X-Frame-Options: Add the header at the origin server ...

INDIVIDUAL FINDINGS & ACTIONS:
  [MEDIUM] Plain HTTP (port 80) serves content without redirecting visitors to HTTPS.
    Action: Enable "Always Use HTTPS" under SSL/TLS > Edge Certificates.
      1. In Cloudflare Dashboard, go to SSL/TLS > Edge Certificates.
      2. Enable "Always Use HTTPS" so every http:// request is redirected at the edge.
```

## Using the web page

1. Open the home page and type a domain, like `yourdomain.com`. You can paste a full URL too.
2. Pick **Quick check** or **Full check**.
3. Wait a few seconds while the progress list ticks through each check.
4. Read the verdict at the top, then go through **Priority issues** first.
5. Open **Fix this** on each item and follow the steps.
6. Use **Copy action plan** or **Download .md** if you need to pass it on to someone else.

## How to read the result

| Label | What it means |
|---|---|
| Serious issues / critical | Something that can break the site, break email, or leave visitors exposed. Fix it soon. |
| Needs attention | Not an emergency, but a real gap. |
| Information | Good practice. Nice to have, no rush. |
| Quick fix / Takes some effort | A rough guide to how long the fix takes, shown on each finding. |

The verdict is based on impact. There is no letter grade or score out of 100, because a number hides the one problem that actually matters.

If a check could not run (for example the site refused the connection), the report says so. It will not pretend the check passed.

## Settings

Everything works with the defaults on localhost. When you put it on a real domain, edit `.env`:

| Variable | What it is for |
|---|---|
| `SKYAI_SITE_URL` | The public address of your copy, like `https://checks.yourcompany.com`. Used for canonical links and the sitemap. |
| `SKYAI_SITE_HOST` | The same thing, without `https://`. |
| `SKYAI_CONTACT_EMAIL` | Shown in the footer as the contact link. |
| `SKYAI_LEGAL_EMAIL` | Shown on the Terms page. |
| `SKYAI_PRIVACY_EMAIL` | Shown on the Privacy Policy page. |
| `SKYAI_TRUSTED_PROXIES` | Comma-separated IPs or CIDR ranges of proxies that connect to PHP directly. Leave empty for the Docker setup. |

## Putting it on the internet

A few things to do before you share your copy with other people:

- **Add HTTPS.** The Docker setup only listens on port 80. Put Caddy, Traefik, Nginx with Certbot, or a Cloudflare Tunnel in front of it. No certificates or keys are included in this repo.
- **Rate limiting counts the connection address.** In the Docker setup, nginx passes the visitor's address to PHP, so nothing else is needed. If you put a proxy in front of nginx, nginx will see that proxy's address for every visitor, and everyone would share one limit. Fix that in nginx with the real IP module (`set_real_ip_from` for the proxy and `real_ip_header X-Forwarded-For`). Only set `SKYAI_TRUSTED_PROXIES` when PHP itself is reached through a proxy, for example with `php -S` behind a reverse proxy.
- **Write your own Privacy Policy and Terms.** The pages in `html/privacy-policy/` and `html/terms/` are generic. They describe what this code does, but you are the one running it, so read them and change them to fit.
- **Keep the rate limits.** Each visitor gets 20 requests per minute, and a domain that was just checked has a short cooldown. This stops your server being used to hammer someone else's website.

### What gets stored

- Health checks are not stored.
- The Public Name Map (a list of a domain's hostnames, built from DNS and certificate transparency logs) keeps its result in a SQLite file in the server's temp folder for about two hours, then deletes it.
- The rate limiter keeps a counter per visitor in the temp folder. The file is named after a hash of the address.
- There is no analytics or ad code in this repo.

### Outside services it talks to

Your copy is not fully self contained. It needs the internet, and some of that traffic goes to third parties:

- **DNS over HTTPS:** `cloudflare-dns.com` and `dns.google`, for DNSSEC, CAA and a few record types.
- **RDAP:** `rdap.org`, as the fallback when WHOIS is not available.
- **Certificate transparency logs:** `crt.sh` and `api.certspotter.com`, for the Public Name Map.
- **IP geolocation:** `ip-api.com`, for the IP Geolocation tool.
- **Screenshots:** `image.thum.io`, for the Website Screenshot tool. Your visitor's browser loads the image from there.
- **Fonts:** every page loads Inter and JetBrains Mono from Google Fonts. Two small tools (Markdown Preview and QR Generator) load a script from `cdn.jsdelivr.net`.

If you need zero third party requests for visitors, download the fonts and those two scripts and serve them yourself.

## What it won't do

- It will not find bugs in your application code, SQL injection, weak passwords or anything behind a login.
- It does not scan ports beyond 80 and 443, and it does not brute force or fuzz anything.
- It can only see what is public. If a record is hidden, filtered or only visible from inside your network, it won't show up.
- Some domain endings don't publish WHOIS or RDAP data, so the expiry date can be missing.
- The advice is generic for the stack it detects. Check it against your own setup before you change production.

It only makes ordinary requests, but you should still only check sites you own or have permission to look at.

## Safety built in

- **SSRF protection.** Every connection and every redirect hop is checked, and private, internal and link-local addresses (`127.0.0.1`, `10.x`, `192.168.x`, `169.254.169.254` and so on) are refused. Someone can't use your copy to poke at your internal network.
- **Rate limiting** per visitor, and a short cooldown per domain.
- **No secrets in the repo.** Settings come from environment variables.

## Other tools in here

The site also includes about 30 small standalone tools that share the same code: DNS lookup, WHOIS, header inspector, SSL checker, MX validator, reverse IP, traceroute, a JWT decoder, a JSON formatter, a regex tester, a password generator and more. They are under `html/` in folders named after the tool, and the home page has a list.

## What is where

```
html/                      the whole website (PHP, HTML, CSS, JS, no build step)
html/api/index.php         the API every tool talks to
html/api/lib/              checks, rules and helpers
html/api/lib/sie/          the explanation engine and its 30 knowledge entries
scripts/check-domain.php   the command line runner
tests/                     test scripts, no test framework needed
nginx/                     the Nginx config used by Docker
```

## Tests

No Composer and no test framework. Each file is a plain PHP script that exits with an error if something fails.

```bash
php tests/public-dns-test.php
php tests/sie/check-integrity.php
php tests/sie/run.php
php tests/sie/integration.php
php tests/surface-map-test.php
php tests/client-ip-test.php
```

## Contributing

Bug reports and pull requests are welcome. Read [CONTRIBUTING.md](CONTRIBUTING.md) first. The main rule is that checks have to stay passive. See [CHANGELOG.md](CHANGELOG.md) for what has changed between versions.

## License

[MIT](LICENSE). Copyright 2026 Haris Mursyidi.

If this saved you some time, a star helps other people find it. Thanks for reading.
