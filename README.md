# sky-health-check

`sky-health-check` is a tool you can run on your laptop to check a public website you manage. It looks at HTTPS, DNS, email settings, security headers and response time, then explains what might need fixing.

**One copy works for all your sites, one domain at a time.** Nothing goes on the sites themselves. You don't need to move them, point DNS at the checker or put another website on the internet.

[Try it on your laptop](#try-it-on-your-laptop) · [Use Docker](#docker) · [See a sample report](#what-a-report-looks-like) · [Open the sample PDF](screenshots/sample-report.pdf)

![A white-label PDF report: a cover page and a one-page summary with a chart of checks passed](screenshots/pdf-cover-summary.png)

*The PDF from a Full check of `example.com`, with a made-up company name and logo added.*

## Hi, I'm Haris

This is my first open source project. I built it for people who look after a website and sometimes need a hand figuring out what to ask their host.

Say you've just moved a shop to a new host. The homepage loads, but the shop has stopped receiving email. Did the mail records move over too? The report shows which servers are listed to receive mail (the MX records), so you can compare them with your email provider's instructions.

If a result leaves you thinking “OK, but what do I do now?”, please [open an issue](https://github.com/harismursyidi/sky-health-check/issues). That's the part I'd most like to get right.

## Do I need to host it?

No. The [command line](#command-line) prints one report and exits. If you'd rather see the report in a browser, run the web app locally.

If you're only checking one certificate, an online checker may be quicker. Where this helps is when you're responsible for several sites. For example, you can save a report before a hosting move, run the same check afterwards and compare the two files. You can send the results to a client without giving them access to the app.

If colleagues want to run checks themselves, you can [share one copy with your team](#sharing-the-checker-with-your-team).

**The checker can be private. The sites you check must be public.** You can open the app at `localhost`, but you can't use it to check `localhost`, a home router or a staging site on a private IP. It needs internet access and [uses outside services](#outside-services-it-talks-to).

Each run is a snapshot. The checker doesn't watch your sites in the background, send alerts or change their settings.

## Try it on your laptop

If you have Git and PHP 8.2 or newer with `curl`, `openssl` and `sockets`, run:

```bash
git clone https://github.com/harismursyidi/sky-health-check.git
cd sky-health-check
php -S 127.0.0.1:8080 -t html
```

No PHP installed? [Use Docker instead](#docker).

1. Open <http://127.0.0.1:8080> on the same computer. That's the checker.
   ![The home page, with a box to type a domain into](screenshots/01-home.png)
2. Enter the public domain you manage, or use `example.com` for a demo. Leave **Quick check** selected and click **Check this website**.
3. Read **Open findings** for the highest confirmed items, then the detailed findings below it. The report uses the time the check ran, not when you export it.
4. Optional: under **White-label this report**, add your company name and a PNG/JPEG logo. Branding stays in this browser only.
5. Click **Open PDF** to build a client-ready PDF and open it in a new browser tab. You can also copy or download Markdown.
6. To check another site, replace the domain and run the check again. Press `Ctrl+C` in the terminal when you're done.

## What a report looks like

These screenshots come from one Full check of `example.com`. Your results will differ.

The top of the report gives the overall verdict and a snapshot of what is public about the domain: when it expires, whether the certificate is valid, and where it receives mail.

![The verdict and a snapshot of the domain](screenshots/02-report-summary.png)

**Open findings** lists the highest confirmed items. Each one says what was found, what to change, and a command to confirm the fix. If the evidence is only partial, it stays out of this list.

![The open findings list](screenshots/03-open-findings.png)

Further down, each issue opens into step by step instructions. Here the checker detected Cloudflare, so the steps mention its dashboard. Check that the advice fits your setup before you apply it.

![Step by step fix instructions with a copyable header snippet](screenshots/04-fix-steps.png)

The action checklist turns the same advice into a list you can tick off or copy for your team.

![The action checklist](screenshots/05-action-checklist.png)

### Sending the result to someone

Use **Open PDF**, **Copy Markdown** or **Download .md**.

![The export buttons under the check summary](screenshots/06-export-pdf.png)

To put your own name on the PDF, fill in **White-label this report**. The company name and logo stay in your browser and are never uploaded.

![The white-label panel with a company name and logo](screenshots/07-white-label.png)

Open PDF builds an A4 report and opens it in a new tab. [This is a sample](screenshots/sample-report.pdf). It has:

- a cover page with your name or logo, the domain and the date;
- a one-page summary with a chart of checks passed, findings by severity, and a short line on what each category covers;
- an index of findings with the page each one is on;
- each finding on a short card: what was found, how to fix it, an example where one helps, and a `curl` or `dig` command to recheck;
- every check that ran, grouped by category, with the value it returned;
- the severity levels and the limits of a passive check.

![A finding card and the table of every check](screenshots/pdf-findings-checks.png)

Every page after the cover carries your branding, the domain and page numbers. It is a point-in-time passive check, not a security certification.

**Share Result** shares a link to the checker, not a saved report. A `localhost` link points to the recipient's own computer, so send the PDF or Markdown file instead if you're running it locally.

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

The checks use live data, so results can change between runs. The explanations come from [written guides](html/api/lib/sie/knowledge/concepts/) and [rules](html/api/lib/sie/), not an AI service.

## Quick check vs Full check

Start with **Quick check** for the usual 11 checks. **Full check** adds three more: DNS propagation, traceroute and HTTP/HTTPS reachability. Those results are turned into findings when they matter, for example when some public resolvers return no address, or HTTPS does not answer. Resolvers the checker could not reach are ignored rather than counted against the domain. Traceroute loss is only reported when public hops answered, and even then it is marked informational because many networks block ICMP.

## Other ways to run it

### Docker

Use Docker with Compose if you want the browser version without installing PHP. If you already cloned the repo, start in the `sky-health-check` folder and skip the first two commands.

```bash
git clone https://github.com/harismursyidi/sky-health-check.git
cd sky-health-check
cp .env.example .env
```

The supplied `docker-compose.yml` publishes port 80 on all network interfaces. **For laptop-only use**, change `"80:80"` to `"127.0.0.1:8080:80"` under `nginx` before starting it. Set `SKYAI_SITE_URL=http://127.0.0.1:8080` and `SKYAI_SITE_HOST=127.0.0.1` in `.env`.

```bash
docker compose up -d --build
```

Open <http://127.0.0.1:8080> with the laptop settings above, or <http://localhost> with the original mapping. Run `docker compose down` to stop it.

### Command line

With the [same PHP requirements](#try-it-on-your-laptop), run these from the cloned folder. You don't need Docker or a running web server.

```bash
# Readable report with fix steps
php scripts/check-domain.php example.com

# Full check (14 modules)
php scripts/check-domain.php example.com --full

# JSON, for scripts
php scripts/check-domain.php example.com --json
```

The exit code is `0` for a report without critical findings, `2` for a critical result and `1` for missing or invalid input. If you're using this in CI, check the individual results too. A `0` doesn't guarantee every check finished.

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

These settings describe **your copy of the checker**, not the sites you check. You don't need to edit them for each domain. Docker Compose reads `.env`. If you're running PHP directly, set the variables in your shell instead.

| Variable | What it is for |
|---|---|
| `SKYAI_SITE_URL` | The address where you open the checker, like `https://checks.example.com`. |
| `SKYAI_SITE_HOST` | The same thing, without `https://`. |
| `SKYAI_CONTACT_EMAIL` | Shown in the footer as the contact link. |
| `SKYAI_LEGAL_EMAIL` | Shown on the Terms page. |
| `SKYAI_PRIVACY_EMAIL` | Shown on the Privacy Policy page. |
| `SKYAI_TRUSTED_PROXIES` | Comma-separated IPs or CIDR ranges of proxies that connect to PHP directly. Leave empty for the Docker setup. |

## Sharing the checker with your team

Skip this section if you're using the checker on your own computer. For a team, use a web server such as the Docker setup above, not PHP's development server. Restrict access through your VPN or a sign-in proxy. The checker has no built-in login.

- **Add HTTPS.** The Docker setup only listens on port 80. Put Caddy, Traefik, Nginx with Certbot, or a Cloudflare Tunnel in front of it. No certificates or keys are included in this repo.
- **Rate limiting counts the connection address.** In the Docker setup, nginx passes the visitor's address to PHP, so nothing else is needed. If you put a proxy in front of nginx, nginx will see that proxy's address for every visitor, and everyone would share one limit. Fix that in nginx with the real IP module (`set_real_ip_from` for the proxy and `real_ip_header X-Forwarded-For`). Only set `SKYAI_TRUSTED_PROXIES` when PHP itself is reached through a proxy, for example with `php -S` behind a reverse proxy.
- **Write your own Privacy Policy and Terms.** The pages in `html/privacy-policy/` and `html/terms/` are generic. They describe what this code does, but you are the one running it, so read them and change them to fit.
- **Keep the rate limits.** Each visitor gets 20 requests per minute, and a domain that was just checked has a short cooldown. This stops your server being used to hammer someone else's website.

## What gets stored

- The app doesn't keep a history of health reports. Save a copy yourself if you want to compare results later. Browser history and web server logs may include the domain you entered.
- The Public Name Map (a list of a domain's hostnames, built from DNS and certificate transparency logs) keeps its result in a SQLite file in the server's temp folder for about two hours, then deletes it.
- The rate limiter keeps a counter per visitor in the temp folder. The file is named after a hash of the address.
- There is no analytics or ad code in this repo.

## Outside services it talks to

Your copy is not fully self contained. It needs the internet, and some of that traffic goes to third parties:

- **DNS over HTTPS:** `cloudflare-dns.com` and `dns.google`, for DNSSEC, CAA and a few record types.
- **RDAP:** `rdap.org`, as the fallback when WHOIS is not available.
- **Certificate transparency logs:** `crt.sh` and `api.certspotter.com`, for the Public Name Map.
- **IP geolocation:** `ip-api.com`, for the server location check.
- **Fonts:** every page loads Inter and JetBrains Mono from Google Fonts.

The PDF report is built in the visitor's browser with a bundled copy of [jsPDF](https://github.com/parallax/jsPDF) (MIT), so neither the report nor the logo leaves the browser. It embeds small Latin subsets of [Inter](https://rsms.me/inter/) and [JetBrains Mono](https://www.jetbrains.com/lp/mono/), served from `html/assets/fonts` under the SIL Open Font License (the licence files sit next to the fonts). If the fonts can't load, the PDF falls back to Helvetica.

Running the checker locally doesn't keep lookups offline. Only check public sites you own or have permission to manage.

## What it won't do

- It will not find bugs in your application code, SQL injection, weak passwords or anything behind a login.
- It does not scan ports beyond 80 and 443, and it does not brute force or fuzz anything.
- It can only see what is public. If a record is hidden, filtered or only visible from inside your network, it won't show up.
- Some domain endings don't publish WHOIS or RDAP data, so the expiry date can be missing.
- The advice is generic for the stack it detects. Check it against your own setup before you change production.

## What is where

```
html/                      the website (PHP, HTML, CSS, JS, no build step)
html/api/index.php         the API the checker talks to
html/api/lib/              checks, rules and helpers
html/api/lib/sie/          the explanation engine and knowledge entries
html/assets/health-report.js the branded report model and PDF builder
html/assets/jspdf.umd.min.js bundled jsPDF 2.5.2 (MIT)
html/assets/fonts/         Inter and JetBrains Mono subsets for the PDF (OFL)
scripts/check-domain.php   the command line runner
tests/                     test scripts, no test framework needed
nginx/                     the Nginx config used by Docker
```

## Tests

No Composer and no test framework. Each PHP file exits with an error if something fails. The branded report has two Node tests: one for the report model, and one that builds the PDF from the fixtures with the bundled jsPDF, exactly as the browser does.

```bash
php tests/public-dns-test.php
php tests/sie/check-integrity.php
php tests/sie/run.php
php tests/sie/integration.php
php tests/client-ip-test.php
node tests/health-report-model-test.mjs
node tests/health-report-pdf-test.mjs
```

To look at the PDFs yourself, add `--out /tmp/reports`. You can also pass `--report saved-run.json`, `--logo logo.png` and `--company "Your Company"`.

## Contributing

Bug reports and pull requests are welcome. Read [CONTRIBUTING.md](CONTRIBUTING.md) first. The main rule is that checks have to stay passive. See [CHANGELOG.md](CHANGELOG.md) for what has changed between versions.

## License

[MIT](LICENSE). Copyright 2026 Haris Mursyidi.

If this saved you some time, a star helps other people find it. Thanks for reading.
