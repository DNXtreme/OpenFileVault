<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title) ?> - OpenFileVault</title>
    <link rel="stylesheet" href="<?= asset('css/landing.css') ?>">
    <style>
        .legal-page{padding:140px 0 80px}
        .legal-page .container{max-width:720px}
        .legal-page h1{font-family:'Space Mono',monospace;font-size:clamp(1.6rem,3vw,2.4rem);font-weight:700;margin-bottom:12px;letter-spacing:-.02em}
        .legal-page .subtitle{color:#52525b;font-size:.85rem;margin-bottom:48px;font-family:'Space Mono',monospace}
        .legal-page h2{font-family:'Space Mono',monospace;font-size:1.1rem;font-weight:700;margin:40px 0 16px;color:#fafafa}
        .legal-page h3{font-family:'Space Mono',monospace;font-size:.92rem;font-weight:700;margin:28px 0 10px;color:#a1a1aa}
        .legal-page p{color:#71717a;font-size:.9rem;line-height:1.8;margin-bottom:16px}
        .legal-page ul{color:#71717a;font-size:.9rem;line-height:1.8;margin:0 0 16px 20px}
        .legal-page li{margin-bottom:8px}
        .legal-page code{color:#22c55e;background:rgba(34,197,94,.08);padding:2px 6px;border-radius:3px;font-family:'Space Mono',monospace;font-size:.82rem}
        .legal-page a{color:#22c55e;text-decoration:underline;text-underline-offset:2px}
        .legal-page a:hover{color:#16a34a}
        .legal-page hr{border:none;border-top:1px solid #1a1a1f;margin:40px 0}
        .legal-back{display:inline-flex;align-items:center;gap:6px;font-family:'Space Mono',monospace;font-size:.8rem;color:#52525b;margin-bottom:32px;transition:color .2s}
        .legal-back:hover{color:#22c55e}
        .legal-back svg{width:14px;height:14px}
    </style>
</head>
<body>
<div class="lp">
<nav class="lp-nav scrolled">
    <div class="container">
        <a href="/" class="lp-logo">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
            OpenFileVault
        </a>
        <div class="lp-nav-links">
            <a href="/">Home</a>
            <a href="/login">Sign in</a>
            <a href="/register" class="lp-nav-cta">Get Started</a>
        </div>
    </div>
</nav>

<section class="legal-page">
    <div class="container">
        <a href="/" class="legal-back">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
            Back to home
        </a>

        <h1>Privacy Policy</h1>
        <p class="subtitle">Last updated: June 2026</p>

        <h2>Overview</h2>
        <p>OpenFileVault is a self-hosted application. When you deploy it on your own server, <strong>you own your data</strong>. This policy describes what data the application collects and how it is used.</p>

        <h2>Data We Collect</h2>

        <h3>Account Information</h3>
        <ul>
            <li>Username</li>
            <li>Email address</li>
            <li>Password (stored as a bcrypt hash, never plaintext)</li>
        </ul>

        <h3>File Data</h3>
        <ul>
            <li>Uploaded files (stored on your server)</li>
            <li>File metadata (name, size, type, upload date)</li>
            <li>SHA-256 hashes for deduplication</li>
        </ul>

        <h3>Usage Data</h3>
        <ul>
            <li>IP addresses (logged on login, upload, share download)</li>
            <li>User agent strings (logged on authentication events)</li>
            <li>Session identifiers</li>
            <li>Timestamps of all actions</li>
        </ul>

        <h2>How Data Is Used</h2>
        <ul>
            <li><strong>Authentication:</strong> To verify your identity and maintain sessions</li>
            <li><strong>File sharing:</strong> To generate share links and track download counts</li>
            <li><strong>Security:</strong> To detect abuse, rate limit requests, and audit access</li>
            <li><strong>Administration:</strong> To manage users and system configuration</li>
        </ul>

        <h2>Data Storage</h2>
        <p>All data is stored locally on your server. OpenFileVault does not send data to external services, analytics providers, or third parties. There are no phone-home mechanisms, telemetry, or tracking.</p>

        <h2>Data Retention</h2>
        <ul>
            <li>Account data is retained until you delete your account</li>
            <li>Files are retained until you delete them</li>
            <li>Audit logs are retained indefinitely (configurable by admin)</li>
            <li>Session data expires after 2 hours of inactivity</li>
        </ul>

        <h2>Your Rights</h2>
        <p>Since you self-host OpenFileVault, you have full control over your data:</p>
        <ul>
            <li>Export your data at any time via the admin panel</li>
            <li>Delete your account and all associated data</li>
            <li>Modify your profile information</li>
            <li>Revoke all active sessions</li>
        </ul>

        <h2>Third-Party Services</h2>
        <p>OpenFileVault has no dependencies on external services. The only external resource loaded is Google Fonts (Space Mono, Inter) for typography. No user data is sent to Google.</p>

        <h2>Changes to This Policy</h2>
        <p>If this policy is updated, the changes will be reflected on this page with an updated &ldquo;Last updated&rdquo; date.</p>

        <hr>
        <p>For questions about this policy, contact <a href="mailto:privacy@openfilevault.dev">privacy@openfilevault.dev</a>.</p>
    </div>
</section>
</div>
</body>
</html>
