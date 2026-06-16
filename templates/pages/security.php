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
        .legal-page h1{font-family:monospace;font-size:clamp(1.6rem,3vw,2.4rem);font-weight:700;margin-bottom:12px;letter-spacing:-.02em}
        .legal-page .subtitle{color:#52525b;font-size:.85rem;margin-bottom:48px;font-family:monospace}
        .legal-page h2{font-family:monospace;font-size:1.1rem;font-weight:700;margin:40px 0 16px;color:#fafafa}
        .legal-page h3{font-family:monospace;font-size:.92rem;font-weight:700;margin:28px 0 10px;color:#a1a1aa}
        .legal-page p{color:#71717a;font-size:.9rem;line-height:1.8;margin-bottom:16px}
        .legal-page ul{color:#71717a;font-size:.9rem;line-height:1.8;margin:0 0 16px 20px}
        .legal-page li{margin-bottom:8px}
        .legal-page code{color:#22c55e;background:rgba(34,197,94,.08);padding:2px 6px;border-radius:3px;font-family:monospace;font-size:.82rem}
        .legal-page a{color:#22c55e;text-decoration:underline;text-underline-offset:2px}
        .legal-page a:hover{color:#16a34a}
        .legal-page hr{border:none;border-top:1px solid #1a1a1f;margin:40px 0}
        .legal-back{display:inline-flex;align-items:center;gap:6px;font-family:monospace;font-size:.8rem;color:#52525b;margin-bottom:32px;transition:color .2s}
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

        <h1>Security Policy</h1>
        <p class="subtitle">Last updated: June 2026</p>

        <h2>Reporting a Vulnerability</h2>
        <p>If you discover a security vulnerability in OpenFileVault, please report it responsibly. Do not open a public GitHub issue for security vulnerabilities.</p>
        <p>Instead, open a pull request with the fix or contact us via GitHub Discussions.</p>

        <h2>Security Measures</h2>

        <h3>Authentication</h3>
        <ul>
            <li>Passwords hashed with bcrypt (cost 12)</li>
            <li>Session regeneration on login/logout</li>
            <li>HttpOnly, SameSite=Lax session cookies</li>
            <li>Rate limiting on login attempts (5 per 15 minutes)</li>
        </ul>

        <h3>Data Protection</h3>
        <ul>
            <li>All queries use PDO prepared statements</li>
            <li>CSRF tokens on every form submission</li>
            <li>XSS filtering on all user output via <code>e()</code></li>
            <li>SQL injection prevention via parameterized queries</li>
        </ul>

        <h3>File Security</h3>
        <ul>
            <li>MIME type verification via <code>finfo</code></li>
            <li>Extension whitelist enforcement</li>
            <li>Files stored outside the public web root</li>
            <li>Randomized filenames to prevent path traversal</li>
            <li>Content-Disposition header sanitization</li>
        </ul>

        <h3>Network Security</h3>
        <ul>
            <li>Content Security Policy headers</li>
            <li>X-Frame-Options: DENY</li>
            <li>X-Content-Type-Options: nosniff</li>
            <li>Referrer-Policy: strict-origin-when-cross-origin</li>
            <li>X-XSS-Protection: 1; mode=block</li>
        </ul>

        <h3>Audit Logging</h3>
        <p>Every login, upload, share creation, and admin action is logged with IP address, user agent, and timestamp. Logs are stored in the database and accessible via the admin panel.</p>

        <h2>Supported Versions</h2>
        <p>Security updates are provided for the latest version only. Always run the most recent release.</p>

        <hr>
        <p>Found a bug? Open a pull request on GitHub or start a discussion.</p>
    </div>
</section>
</div>
</body>
</html>
