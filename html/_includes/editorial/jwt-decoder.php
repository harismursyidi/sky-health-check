<h3>What the JWT decoder shows</h3>
<p>JSON Web Tokens carry claims (subject, expiry, roles) in a compact Base64URL payload. This tool decodes the header and payload in your browser so you can inspect claims during debugging — without sending the token to our servers. It does <strong>not</strong> verify signatures; treat decoded contents as untrusted until your app validates them.</p>

<h3>When to decode a JWT</h3>
<ul>
  <li>Debugging “401 unauthorized” after login when claims look wrong</li>
  <li>Confirming <code>exp</code> / <code>nbf</code> timestamps during clock-skew issues</li>
  <li>Checking audience (<code>aud</code>) and issuer (<code>iss</code>) against your API config</li>
  <li>Teaching how JWTs are structured before implementing verification</li>
</ul>

<h3>How to interpret header and payload</h3>
<p>The header usually names the algorithm (<code>alg</code>) and token type. The payload holds claims. Expired <code>exp</code> values explain many sudden logouts. Algorithms like <code>none</code> or unexpected <code>alg</code> changes are red flags in production. Never paste production refresh tokens into untrusted online tools — this page keeps decoding local for that reason.</p>

<h3>Common mistakes</h3>
<ul>
  <li>Assuming a decoded token is authentic because it parses</li>
  <li>Logging full JWTs in analytics or support tickets</li>
  <li>Confusing opaque session IDs with JWTs</li>
  <li>Forgetting that Base64URL decoding is not encryption</li>
</ul>

<h3>Example scenario</h3>
<p>An API rejected tokens right after deploy. Decoding showed <code>aud</code> still pointed at the staging API identifier while the new gateway expected production. Updating the auth client’s audience fixed authorization without rotating every user password.</p>

<h3>Limitations</h3>
<p>No signature verification, key lookup, or JWE decryption. Encrypted tokens will not yield a readable payload here. Pair with your identity provider’s docs for validation rules.</p>

<h3>Related resources</h3>
<p><a href="/learn/jwt-tokens-explained/">JWT Tokens Explained</a> · <a href="/json-formatter/">JSON Formatter</a> · <a href="/base64/">Base64 Encoder</a> · <a href="/tools/">All tools</a></p>
