# Contributing

Thanks for taking a look. Bug reports, wording fixes and new checks are all welcome.

## The few rules

1. **Keep every check passive.** The tool may read public DNS, WHOIS and RDAP data, certificate transparency logs, and make normal HTTP and HTTPS requests on ports 80 and 443. It must not scan other ports, guess directory names, send exploit payloads or try passwords. A pull request that does any of that will be declined, even if the idea is good.
2. **Every finding needs advice.** If you add a rule in `html/api/lib/types/website.php`, add or reuse a concept in `html/api/lib/sie/knowledge/concepts/`. It should explain the problem in plain words, give numbered steps, and include a snippet people can copy where that makes sense. A finding with no advice is half a feature.
3. **No build step.** The project is plain PHP 8.2+, HTML, CSS and JavaScript. Please don't add a bundler, a framework or Composer packages unless there is no sensible alternative.
4. **No secrets in git.** No API keys, private keys, server addresses, `.env` files or personal details. If you are not sure, leave it out.

## Writing style for explanations

The people reading the report are usually not security experts. Write like you would explain it to a colleague:

- Say what is wrong, why it matters, and what to do, in that order.
- Short sentences. Skip the jargon, or explain it the first time.
- Don't scare people. "Anyone can send email that looks like it came from you" is better than "critical spoofing vulnerability".
- Give exact steps and values, not "configure it properly".

## Running it locally

```bash
cp .env.example .env
docker compose up -d --build
```

Open <http://localhost>. The files in `html/` are mounted into the container, so edits show up when you reload the page.

Without Docker:

```bash
php -S 127.0.0.1:8080 -t html
```

## Before you open a pull request

Run the tests. They take under a minute and need nothing installed beyond PHP.

```bash
php tests/public-dns-test.php
php tests/sie/check-integrity.php
php tests/sie/run.php
php tests/sie/integration.php
php tests/surface-map-test.php
php tests/client-ip-test.php
```

If you changed a check, try it on a few real domains with the command line runner:

```bash
php scripts/check-domain.php example.com
```

In the pull request, say what you changed and why, and paste the output from one real domain if you can. Please keep each pull request to one thing.

## Reporting a problem

Open an issue with the domain you tested (if it is not private), what you expected, and what you got. For a wrong result, the JSON output helps a lot:

```bash
php scripts/check-domain.php yourdomain.com --json
```

If you think you have found a security problem in the tool itself, please don't post it publicly. Use the **Security** tab on the GitHub repo and choose **Report a vulnerability**, which keeps it private until it is fixed.
