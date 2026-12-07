<?php
$noindex = true;
$current_slug = 'learn';
$page_title = 'Unix Timestamps Explained — sky-health-check';
$page_desc = 'Learn what Unix timestamps are, how epoch time works, how to convert them to human-readable dates, timezone handling, and why they matter in computing.';
$page_url = 'https://www.example.com/learn/unix-timestamps-explained/';
$canonical = 'https://www.example.com/learn/unix-timestamps-explained/';
$jsonld = '{"@context":"https://schema.org","@type":"Article","headline":"Unix Timestamps Explained: Epoch Time and Conversion","url":"https://www.example.com/learn/unix-timestamps-explained/","description":"What Unix timestamps are, epoch time, conversion, timezone handling, and why they matter.","publisher":{"@type":"Organization","name":"sky-health-check","url":"https://www.example.com"}}';
?>
<?php include '../../_includes/head.php'; ?>

<style>
  .tool-content { max-width: 740px; margin: 0 auto; }
  .breadcrumb { margin-bottom: 1.5rem; font-size: 0.85rem; color: var(--text2); }
  .breadcrumb a { color: var(--cyan); text-decoration: none; }
  .breadcrumb a:hover { text-decoration: underline; }
  .breadcrumb span { margin: 0 0.35rem; opacity: 0.5; }
  .learn-section { margin-bottom: 1.8rem; }
  .learn-section h3 { color: var(--text); font-size: 1.2rem; margin-bottom: 0.6rem; }
  .learn-section p { color: var(--text); line-height: 1.7; margin-bottom: 0.8rem; }
  .learn-section ul { color: var(--text); line-height: 1.7; padding-left: 1.4rem; margin-bottom: 0.8rem; }
  .learn-section li { margin-bottom: 0.35rem; }
  .learn-section code { background: rgba(255,255,255,0.08); padding: 0.15rem 0.4rem; border-radius: 4px; font-size: 0.9em; }
  .cta-link { display: inline-block; margin-top: 1.2rem; padding: 0.7rem 1.4rem; background: var(--cyan); color: #fff; border-radius: 8px; text-decoration: none; font-weight: 600; transition: opacity 0.2s; }
  .cta-link:hover { opacity: 0.85; }
</style>

<div class="tool-content">
  <div class="breadcrumb"><a href="/">Home</a><span>›</span> <a href="/learn/">Learn</a><span>›</span> Unix Timestamps Explained</div>

  <h1>Unix Timestamps Explained: Epoch Time and Conversion</h1>

  <div class="learn-section">
    <h3>What Is a Unix Timestamp?</h3>
    <p>A Unix timestamp (also called epoch time or POSIX time) is a single integer representing the number of seconds that have elapsed since 00:00:00 UTC on January 1, 1970 — the Unix epoch. This date was chosen somewhat arbitrarily by early Unix developers as a convenient reference point during the system's development at Bell Labs.</p>
    <p>The Unix timestamp <code>0</code> corresponds to January 1, 1970 at midnight UTC. A timestamp of <code>1</code> is one second later, and so on. As of mid-2025, timestamps are in the range of <code>1750000000</code> — roughly 55 years worth of seconds since the epoch. The integer is stored as a 32-bit signed value in many legacy systems, which will overflow on January 19, 2038 (the Year 2038 problem).</p>
    <p>Because it's a single number, a Unix timestamp is unambiguous, compact, and easy to store, compare, and transmit. Two timestamps can be subtracted to calculate duration. A larger timestamp always represents a later point in time, regardless of timezone or locale.</p>
  </div>

  <div class="learn-section">
    <h3>Converting Timestamps to Human-Readable Dates</h3>
    <p>Converting a Unix timestamp to a human-readable date requires knowing the target timezone, since the timestamp itself is always in UTC. Every programming language provides built-in functions for this conversion:</p>
    <ul>
      <li><strong>JavaScript:</strong> <code>new Date(1750000000 * 1000).toLocaleString()</code> — multiply by 1000 because JavaScript uses milliseconds.</li>
      <li><strong>PHP:</strong> <code>date('Y-m-d H:i:s', 1750000000)</code> — set the default timezone with <code>date_default_timezone_set()</code> first.</li>
      <li><strong>Python:</strong> <code>datetime.fromtimestamp(1750000000, tz=timezone.utc)</code> from the <code>datetime</code> module.</li>
      <li><strong>Bash:</strong> <code>date -d @1750000000</code> on Linux or <code>date -r 1750000000</code> on macOS.</li>
    </ul>
    <p>Reverse conversion — going from a date to a timestamp — is equally straightforward. This is useful when you need to store dates in databases, set cache expiration times, or calculate time differences. Most database systems (MySQL, PostgreSQL, SQLite) include native functions like <code>UNIX_TIMESTAMP()</code> or <code>EXTRACT(EPOCH FROM ...)</code>.</p>
  </div>

  <div class="learn-section">
    <h3>Timezone Handling</h3>
    <p>Unix timestamps are inherently timezone-free — they always represent a moment in UTC. Timezone information only matters when converting to or from human-readable format. This separation is one of the key advantages: you can store a timestamp in a database and let each user's application convert it to their local time.</p>
    <p>Common pitfalls with timestamps and timezones include:</p>
    <ul>
      <li><strong>Server vs Client Time:</strong> If your server is in UTC but your users expect local time, always convert on the client side rather than storing adjusted values.</li>
      <li><strong>Daylight Saving Time:</strong> Converting a timestamp to a local time in a DST-observing timezone automatically accounts for DST transitions. But be careful when scheduling recurring events — "9:00 AM daily" can shift relative to UTC twice a year.</li>
      <li><strong>Leap Seconds:</strong> Unix time ignores leap seconds. It assumes every day has exactly 86,400 seconds. This means the official Unix timestamp may drift by one second after each leap second is added by the IERS.</li>
      <li><strong>Future Timestamps:</strong> When calculating future events, be aware that timezone rules change. Political decisions can alter DST schedules or even timezone offsets with little notice.</li>
    </ul>
  </div>

  <div class="learn-section">
    <h3>The Year 2038 Problem</h3>
    <p>On January 19, 2038 at 03:14:07 UTC, 32-bit signed Unix timestamps will reach their maximum value of <code>2,147,483,647</code> and overflow to <code>-2,147,483,648</code>, which represents December 13, 1901. This affects any system using a signed 32-bit integer to store timestamps — older Linux kernels, embedded devices, legacy database schemas, and many IoT devices.</p>
    <p>Modern 64-bit systems are unaffected because 64-bit signed integers can represent timestamps up to the year <code>292,277,026,596</code> — effectively forever. The fix is straightforward for systems that can be rebuilt: switch to 64-bit time types (<code>time_t</code> on 64-bit platforms). The real risk is in embedded systems and legacy devices that cannot be updated.</p>
  </div>

  <div class="learn-section">
    <h3>Why Unix Timestamps Matter</h3>
    <p>Unix timestamps are everywhere in computing. They power cache expiration headers, API authentication, database indexing, log correlation, and build systems. When you see a <code>Last-Modified</code> HTTP header, a JWT expiration claim, or a git commit timestamp, you're looking at epoch time.</p>
    <p>Their simplicity makes them ideal for machine-to-machine communication. No parsing is needed to compare two timestamps — just integer comparison. No ambiguity about formats (MM/DD vs DD/MM). No timezone guessing required. That's why they remain the standard for programmatic time handling more than 50 years after the epoch began.</p>
  </div>

  <a href="/timestamp-converter/" class="cta-link">Convert Unix timestamps →</a>
</div>


<?php include '../../_includes/footer.php'; ?>
