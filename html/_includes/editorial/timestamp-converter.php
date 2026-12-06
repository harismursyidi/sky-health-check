<h3>What Unix timestamps represent</h3>
<p>A Unix timestamp counts seconds (or milliseconds) since 1970-01-01 UTC. Logs, APIs, and databases often store time this way because it is timezone-agnostic. This converter translates between human-readable dates and Unix time so you can debug schedules, expiry claims, and cron windows without mental arithmetic errors.</p>

<h3>When to convert timestamps</h3>
<ul>
  <li>Reading raw <code>exp</code> values in JWTs or signed URLs</li>
  <li>Correlating server logs across regions during an incident</li>
  <li>Checking whether a “ms vs seconds” mismatch broke a comparison</li>
  <li>Building test fixtures with known epoch values</li>
</ul>

<h3>How to avoid timezone confusion</h3>
<p>Always note whether the source is UTC or local. A correct epoch can display as “yesterday” if you render it in the wrong zone. Millisecond timestamps are ~13 digits; second timestamps are ~10 — mixing them shifts dates by decades. Leap seconds rarely matter for app logic but clock skew between hosts does.</p>

<h3>Common mistakes</h3>
<ul>
  <li>Treating millisecond values as seconds (dates jump to the far future)</li>
  <li>Comparing local midnight boundaries across DST changes</li>
  <li>Assuming every system uses UTC in storage when some store local strings</li>
</ul>

<h3>Example scenario</h3>
<p>A partner API rejected webhooks as “expired.” Converting their signature timestamp showed they sent milliseconds while the verifier expected seconds. Normalizing units aligned the five-minute skew window and restored delivery.</p>

<h3>Limitations</h3>
<p>Conversion is mathematical; we do not sync NTP or validate remote clocks. For JWT expiry inspection specifically, see <a href="/jwt-decoder/">JWT Decoder</a>.</p>

<h3>Related resources</h3>
<p><a href="/learn/unix-timestamps-explained/">Unix Timestamps Explained</a> · <a href="/jwt-decoder/">JWT Decoder</a> · <a href="/tools/">All tools</a></p>
