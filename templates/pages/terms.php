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

        <h1>Terms of Use</h1>
        <p class="subtitle">Last updated: June 2026</p>

        <h2>Acceptance of Terms</h2>
        <p>By deploying, accessing, or using OpenFileVault, you agree to these Terms of Use. If you do not agree, do not use the software.</p>

        <h2>Description of Service</h2>
        <p>OpenFileVault is an open-source, self-hosted file sharing platform. It is provided as-is under the MIT License. You are responsible for your own deployment, configuration, and maintenance.</p>

        <h2>Your Responsibilities</h2>
        <ul>
            <li><strong>Deployment:</strong> You are responsible for installing and configuring OpenFileVault on your own infrastructure</li>
            <li><strong>Security:</strong> You are responsible for securing your server, database, and network</li>
            <li><strong>Content:</strong> You are responsible for the files you upload and share</li>
            <li><strong>Compliance:</strong> You must comply with all applicable laws and regulations</li>
            <li><strong>Users:</strong> If you deploy for others, you are responsible for their accounts and actions</li>
        </ul>

        <h2>Prohibited Uses</h2>
        <p>You may not use OpenFileVault to:</p>
        <ul>
            <li>Host or distribute illegal content</li>
            <li>Violate intellectual property rights</li>
            <li>Distribute malware or malicious files</li>
            <li>Perform unauthorized access attempts</li>
            <li>Circumvent security features or rate limits</li>
            <li>Resell or redistribute the service without permission</li>
        </ul>

        <h2>Intellectual Property</h2>
        <p>OpenFileVault is released under the MIT License. You are free to use, modify, and distribute the software in accordance with that license.</p>

        <h2>Disclaimer of Warranty</h2>
        <p><strong>THE SOFTWARE IS PROVIDED &ldquo;AS IS&rdquo;, WITHOUT WARRANTY OF ANY KIND, EXPRESS OR IMPLIED.</strong> The developers and contributors are not responsible for any data loss, security breaches, or damages arising from the use of this software.</p>

        <h2>Limitation of Liability</h2>
        <p>In no event shall the authors or contributors be liable for any indirect, incidental, special, or consequential damages arising out of or in connection with the use of this software.</p>

        <h2>Data Responsibility</h2>
        <p>Since OpenFileVault is self-hosted, all data resides on your infrastructure. We have no access to your data. You are solely responsible for backups, recovery, and data protection.</p>

        <h2>Modifications</h2>
        <p>We reserve the right to modify these terms at any time. Continued use of the software after changes constitutes acceptance of the new terms.</p>

        <h2>Termination</h2>
        <p>You may stop using OpenFileVault at any time. Since it is self-hosted, you can simply remove the software and delete your data.</p>

        <hr>
        <p>For questions about these terms, contact <a href="mailto:legal@openfilevault.dev">legal@openfilevault.dev</a>.</p>
    </div>
</section>
</div>
</body>
</html>
