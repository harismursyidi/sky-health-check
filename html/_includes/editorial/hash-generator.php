<h3>What hashing is for</h3>
<p>A cryptographic hash turns arbitrary input into a fixed-length digest. Small input changes produce very different outputs. This client-side tool generates common digests (such as MD5, SHA-1, SHA-256, SHA-512) so you can verify file integrity, compare secrets without displaying them, or learn how algorithms differ — without uploading data to a server.</p>

<h3>When to generate a hash</h3>
<ul>
  <li>Verifying a downloaded file against a published checksum</li>
  <li>Comparing two strings quickly during debugging</li>
  <li>Demonstrating why passwords must be salted and stretched server-side</li>
  <li>Building deterministic cache keys from stable input (non-security uses)</li>
</ul>

<h3>How to choose an algorithm</h3>
<p>Prefer SHA-256 or stronger for integrity checks. MD5 and SHA-1 remain common in legacy checksums but are not appropriate for password storage or collision-resistant security designs. Password hashing belongs in dedicated KDFs (bcrypt, scrypt, Argon2) on the server — not a raw SHA of the password.</p>

<h3>Common mistakes</h3>
<ul>
  <li>Storing raw SHA-256(password) as a “secure” password database</li>
  <li>Comparing hashes across different encodings (UTF-8 vs UTF-16) and assuming a bug in the tool</li>
  <li>Publishing hashes of secrets that are short enough to brute-force</li>
</ul>

<h3>Example scenario</h3>
<p>A release manager suspected a corrupted artifact mirror. Hashing the local build and the mirror copy showed mismatched SHA-256 digests; re-uploading from the CI artifact store restored a matching checksum and unblocked installers.</p>

<h3>Limitations</h3>
<p>All hashing runs in your browser. We do not implement HMAC key management or password KDFs here. For password quality estimation, use <a href="/password-strength/">Password Strength Checker</a>.</p>

<h3>Related resources</h3>
<p><a href="/learn/what-is-hashing/">What Is Hashing?</a> · <a href="/password-generator/">Password Generator</a> · <a href="/password-strength/">Password Strength Checker</a> · <a href="/tools/">All tools</a></p>
