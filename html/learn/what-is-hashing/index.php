<?php
$noindex = true;
$current_slug = 'learn';
$page_title = 'What Is Hashing? — sky-health-check';
$page_desc = 'Learn what hashing is, how one-way hash functions like SHA-256 work, why passwords are hashed, salting, collision resistance, and common use cases.';
$page_url = 'https://www.example.com/learn/what-is-hashing/';
$canonical = 'https://www.example.com/learn/what-is-hashing/';
$jsonld = '{"@context":"https://schema.org","@type":"Article","headline":"What Is Hashing? One-Way Functions, Salting, and Collision Resistance","url":"https://www.example.com/learn/what-is-hashing/","description":"Learn what hashing is and why it matters for security, passwords, and data integrity.","publisher":{"@type":"Organization","name":"sky-health-check","url":"https://www.example.com"}}';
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
  <div class="breadcrumb"><a href="/">Home</a><span>›</span> <a href="/learn/">Learn</a><span>›</span> What Is Hashing?</div>

  <h1>What Is Hashing? One-Way Functions, Salting, and Collision Resistance</h1>

  <div class="learn-section">
    <h3>How Hash Functions Work</h3>
    <p>A hash function takes an input of any size and produces a fixed-size output called a hash digest. No matter whether you hash a single character or an entire database, the output length stays the same. The same input always produces the same output, but even a tiny change in the input — flipping one bit — produces a completely different hash.</p>
    <p>This property, called the avalanche effect, is crucial for security. It means attackers cannot predict how a small modification to input will affect the output, making brute-force attempts far less efficient. Cryptographic hash functions are designed to be one-way: given a hash, it should be computationally infeasible to reconstruct the original input.</p>
    <p>The three fundamental properties every cryptographic hash function must satisfy:</p>
    <ul>
      <li><strong>Pre-image resistance:</strong> Given a hash <code>h</code>, it should be impractical to find any input <code>m</code> such that <code>hash(m) = h</code>.</li>
      <li><strong>Second pre-image resistance:</strong> Given an input <code>m1</code>, it should be impractical to find a different <code>m2</code> with the same hash.</li>
      <li><strong>Collision resistance:</strong> It should be impractical to find any two different inputs that produce the same hash output.</li>
    </ul>
  </div>

  <div class="learn-section">
    <h3>Common Hash Algorithms: SHA-256 vs MD5</h3>
    <p>MD5 produces a 128-bit digest and was widely used for years, but it is now considered broken for security purposes. In 2004, researchers demonstrated practical collision attacks against MD5, and in 2008 they used MD5 collisions to create a rogue CA certificate. MD5 is still useful for non-security tasks like checksumming file downloads, but should never be used for passwords or digital signatures.</p>
    <p>SHA-256 is part of the SHA-2 family and produces a 256-bit digest. It is currently the standard for most security applications — TLS certificates, code signing, blockchain mining, and password hashing all rely on SHA-2 variants. As of 2025, no practical collision attacks exist against SHA-256.</p>
    <p>SHA-3 (Keccak) was introduced as an alternative to SHA-2 with a fundamentally different internal structure. While not yet as widely deployed, it provides a hedge against any future breakthrough in SHA-2 cryptanalysis. For most applications today, SHA-256 remains the go-to choice.</p>
  </div>

  <div class="learn-section">
    <h3>Why Passwords Must Be Hashed</h3>
    <p>Storing passwords in plaintext is one of the most dangerous practices in computing. If a database is compromised, attackers immediately have every user's password. Hashing transforms each password into a fixed-length digest — the original password never needs to be stored at all.</p>
    <p>When a user logs in, the system hashes their submitted password and compares it against the stored hash. If the hashes match, the password is correct. The system never sees or stores the actual password at any point after the initial hash computation.</p>
    <p>However, simple hashing isn't enough. Attackers use pre-computed tables called rainbow tables that contain billions of hash-to-password mappings. Even GPU-based brute force can crack common hash algorithms at staggering speeds — MD5 at billions per second, SHA-256 at hundreds of millions per second. This is where salting comes in.</p>
  </div>

  <div class="learn-section">
    <h3>Salting and Key Derivation</h3>
    <p>A salt is a unique random value generated for each password. Instead of hashing <code>hash(password)</code>, the system stores <code>hash(salt + password)</code>. The salt is stored alongside the hash — it doesn't need to be secret. Its purpose is to ensure that two identical passwords produce different hashes, rendering rainbow tables and pre-computed attacks useless.</p>
    <p>Modern password hashing goes further with key derivation functions (KDFs) designed to be deliberately slow:</p>
    <ul>
      <li><strong>bcrypt:</strong> Incorporates a work factor (cost) that can be increased as hardware gets faster. Each hash requires multiple rounds of Blowfish encryption.</li>
      <li><strong>scrypt:</strong> Adds memory-hardness — it requires large amounts of RAM, making GPU and ASIC attacks far more expensive.</li>
      <li><strong>Argon2:</strong> The winner of the 2015 Password Hashing Competition. Available in Argon2i (side-channel resistant), Argon2d (GPU-resistant), and Argon2id (hybrid). It is the current recommended standard.</li>
    </ul>
    <p>Never roll your own password hashing. Use established libraries (like <code>password_hash()</code> in PHP or <code>bcrypt</code> in Node.js) that handle salting, cost factors, and algorithm selection automatically.</p>
  </div>

  <div class="learn-section">
    <h3>Common Use Cases Beyond Passwords</h3>
    <p>Hashing has many applications beyond authentication:</p>
    <ul>
      <li><strong>Data Integrity:</strong> Downloading a file and comparing its hash against a published value confirms it wasn't tampered with in transit. Git uses SHA-1 (historically) and SHA-256 to identify every commit and object.</li>
      <li><strong>Digital Signatures:</strong> Instead of signing an entire large document, the signer hashes the document and signs the hash. This is how code signing, TLS certificates, and S/MIME email work.</li>
      <li><strong>Blockchain:</strong> Each block contains the hash of the previous block, creating an immutable chain. Mining involves finding a hash that meets a difficulty target.</li>
      <li><strong>Fingerprinting:</strong> Content-addressable storage systems use hashes as identifiers. If two files have the same hash, they are identical — enabling deduplication.</li>
    </ul>
    <p>Whether you're verifying a download, securing a login, or building a blockchain, hashing is the invisible mechanism that makes integrity and authenticity possible.</p>
  </div>

  <a href="/hash-generator/" class="cta-link">Generate SHA-256, MD5, and other hashes →</a>
</div>


<?php include '../../_includes/footer.php'; ?>
