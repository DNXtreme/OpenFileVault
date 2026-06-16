<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="OpenFileVault - Self-hosted, secure, lightweight file sharing platform. No dependencies. No frameworks. Just PHP.">
    <title>OpenFileVault - Secure File Sharing Without Complexity</title>
    <link rel="stylesheet" href="<?= asset('css/landing.css') ?>">
</head>
<body>
<div class="lp">
<!-- Nav -->
<nav class="lp-nav" id="topnav">
    <div class="container">
        <a href="/" class="lp-logo">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
            OpenFileVault
        </a>
        <div class="lp-nav-links" id="navLinks">
            <a href="#features">Features</a>
            <a href="#security">Security</a>
            <a href="#compare">Compare</a>
            <span class="lp-nav-sep"></span>
            <a href="/login">Sign in</a>
            <a href="/register" class="lp-nav-cta">Get Started</a>
        </div>
        <button class="lp-nav-mobile" id="navToggle" aria-label="Menu">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
        </button>
    </div>
</nav>

<!-- Hero -->
<section class="lp-hero">
    <div class="container lp-hero-inner">
        <div>
            <div class="lp-hero-tag reveal"><span class="dot"></span> Open source &middot; Self hosted</div>
            <h1 class="reveal reveal-delay-1">File sharing<br>that <span>stays yours.</span></h1>
            <p class="lp-hero-sub reveal reveal-delay-2">Upload, encrypt, and share files through a self-hosted platform you actually control. No vendor lock-in. No third-party servers. Just your files on your box.</p>
            <div class="lp-hero-btns reveal reveal-delay-3">
                <a href="/register" class="lp-btn lp-btn-primary">Deploy in 5 min</a>
                <a href="#features" class="lp-btn lp-btn-ghost">See how it works</a>
            </div>
        </div>
        <div class="lp-terminal scale-reveal">
            <div class="lp-term-bar">
                <span class="lp-term-dot"></span><span class="lp-term-dot"></span><span class="lp-term-dot"></span>
                <span class="lp-term-title">terminal — deploy.sh</span>
            </div>
            <div class="lp-term-body">
<span class="prompt">$</span> <span class="cmd">git clone https://github.com/openfilevault/openfilevault</span>
<span class="output">Cloning into 'openfilevault'...</span>
<span class="output">done.</span>

<span class="prompt">$</span> <span class="cmd">cp .env.example .env</span>
<span class="prompt">$</span> <span class="cmd">php -S 0.0.0.0:8080 -t public/</span>
<span class="output">Listening on http://0.0.0.0:8080</span>

<span class="prompt">$</span> <span class="cmd">curl -s localhost:8080</span>
<span class="hl">{"status":"ok","version":"1.0.0"}</span>
<span class="prompt">$</span> <span class="blink">_</span>
            </div>
        </div>
    </div>
</section>

<!-- Stats -->
<section class="lp-stats">
    <div class="container">
        <div class="lp-stats-grid">
            <div class="lp-stat reveal">
                <div class="lp-stat-val" data-count="0" data-prefix="">0</div>
                <div class="lp-stat-lbl">Dependencies</div>
            </div>
            <div class="lp-stat reveal reveal-delay-1">
                <div class="lp-stat-val">&lt;2s</div>
                <div class="lp-stat-lbl">Cold start</div>
            </div>
            <div class="lp-stat reveal reveal-delay-2">
                <div class="lp-stat-val" data-count="100" data-suffix="MB">0MB</div>
                <div class="lp-stat-lbl">Max upload</div>
            </div>
            <div class="lp-stat reveal reveal-delay-3">
                <div class="lp-stat-val" data-count="1">0</div>
                <div class="lp-stat-lbl">File: index.php</div>
            </div>
        </div>
    </div>
</section>

<!-- Features -->
<section class="lp-section" id="features">
    <div class="container">
        <span class="lp-section-label reveal">What it does</span>
        <div class="text-reveal"><div class="lp-section-title text-reveal-inner">Dead simple file sharing.</div></div>
        <p class="lp-section-desc reveal">No bloat. No frameworks. No Node.js. A single PHP application that handles uploads, sharing, and access control.</p>

        <div class="lp-feat-grid stagger-children">
            <div class="lp-feat reveal">
                <span class="lp-feat-num">01</span>
                <div class="lp-feat-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg></div>
                <h3>Secure Uploads</h3>
                <p>MIME validation, extension whitelisting, magic byte verification. Files stored with randomized names outside the public root.</p>
            </div>
            <div class="lp-feat reveal">
                <span class="lp-feat-num">02</span>
                <div class="lp-feat-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg></div>
                <h3>Share Links</h3>
                <p>Cryptographic tokens, bcrypt password protection, expiry dates, download limits. Every link is audited.</p>
            </div>
            <div class="lp-feat reveal">
                <span class="lp-feat-num">03</span>
                <div class="lp-feat-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg></div>
                <h3>Security Built In</h3>
                <p>CSRF tokens on every form. SQL injection prevention. XSS filtering. Rate limiting. All baked in from day one.</p>
            </div>
            <div class="lp-feat reveal">
                <span class="lp-feat-num">04</span>
                <div class="lp-feat-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg></div>
                <h3>Audit Trail</h3>
                <p>Every login, upload, share, and admin action logged with IP, user agent, and timestamp. Full accountability.</p>
            </div>
        </div>

        <div class="lp-code scale-reveal">
            <div class="lp-code-head">
                <span class="file">app/Helpers/Upload.php</span>
                <span>Upload validation pipeline</span>
            </div>
            <pre><span class="ln">1</span><span class="cm">// MIME detection + extension whitelist</span>
<span class="ln">2</span><span class="var">$finfo</span> = <span class="kw">new</span> <span class="fn">finfo</span>(FILEINFO_MIME_TYPE);
<span class="ln">3</span><span class="var">$mimeType</span> = <span class="var">$finfo</span>-><span class="fn">file</span>(<span class="var">$file</span>[<span class="str">'tmp_name'</span>]);
<span class="ln">4</span>
<span class="ln">5</span><span class="kw">if</span> (!<span class="fn">in_array</span>(<span class="var">$mimeType</span>, <span class="var">$config</span>[<span class="str">'allowed_mimes'</span>])) {
<span class="ln">6</span>    <span class="kw">return</span> <span class="fn">error</span>(<span class="str">"Type not allowed"</span>);
<span class="ln">7</span>}
<span class="ln">8</span>
<span class="ln">9</span><span class="cm">// Randomized filename, stored outside public root</span>
<span class="ln">10</span><span class="var">$stored</span> = <span class="fn">bin2hex</span>(<span class="fn">random_bytes</span>(<span class="num">16</span>)) . <span class="str">'.pdf'</span>;
<span class="ln">11</span><span class="fn">move_uploaded_file</span>(<span class="var">$tmp</span>, UPLOAD_PATH . <span class="var">$stored</span>);</pre>
        </div>
    </div>
</section>

<!-- Security -->
<section class="lp-section" id="security" style="border-top:1px solid #141417">
    <div class="container">
        <span class="lp-section-label reveal">Security</span>
        <div class="text-reveal"><div class="lp-section-title text-reveal-inner">Every layer, hardened.</div></div>
        <p class="lp-section-desc reveal">Not an afterthought. Security is the foundation, not a feature list item.</p>

        <div class="lp-pipeline reveal">
            <div class="lp-pipe-stage"><div class="lp-pipe-num">01</div><div class="lp-pipe-label">Rate Limit</div></div>
            <span class="lp-pipe-arrow">&rarr;</span>
            <div class="lp-pipe-stage"><div class="lp-pipe-num">02</div><div class="lp-pipe-label">CSRF Verify</div></div>
            <span class="lp-pipe-arrow">&rarr;</span>
            <div class="lp-pipe-stage"><div class="lp-pipe-num">03</div><div class="lp-pipe-label">Auth Check</div></div>
            <span class="lp-pipe-arrow">&rarr;</span>
            <div class="lp-pipe-stage"><div class="lp-pipe-num">04</div><div class="lp-pipe-label">Input Filter</div></div>
            <span class="lp-pipe-arrow">&rarr;</span>
            <div class="lp-pipe-stage"><div class="lp-pipe-num">05</div><div class="lp-pipe-label">Execute</div></div>
        </div>

        <div class="lp-feat-grid stagger-children" style="margin-top:56px">
            <div class="lp-feat reveal">
                <h3>Bcrypt + Timing-Safe</h3>
                <p>Password hashing with cost 12. Constant-time comparison via <code style="color:#22c55e;background:rgba(34,197,94,.1);padding:2px 6px;border-radius:3px;font-family:monospace;font-size:.78rem">hash_equals</code>. Brute-force resistant by design.</p>
            </div>
            <div class="lp-feat reveal">
                <h3>Prepared Statements</h3>
                <p>All queries use PDO prepared statements. Emulated prepares disabled. Zero string concatenation in SQL. No exceptions.</p>
            </div>
            <div class="lp-feat reveal">
                <h3>Session Security</h3>
                <p>HttpOnly cookies, SameSite=Lax, session regeneration on login. No client-side session data. Tokens are SHA-256 hashed.</p>
            </div>
            <div class="lp-feat reveal">
                <h3>Security Headers</h3>
                <p>CSP, X-Frame-Options DENY, X-Content-Type-Options nosniff, Referrer-Policy. Every response, every time.</p>
            </div>
        </div>
    </div>
</section>

<!-- Compare -->
<section class="lp-section" id="compare" style="border-top:1px solid #141417">
    <div class="container">
        <span class="lp-section-label reveal">Compare</span>
        <div class="text-reveal"><div class="lp-section-title text-reveal-inner">Why self-host?</div></div>

        <div class="lp-table scale-reveal">
            <table>
                <thead>
                    <tr>
                        <th style="text-align:left">Feature</th>
                        <th>OpenFileVault</th>
                        <th>Google Drive</th>
                        <th>Dropbox</th>
                        <th>Nextcloud</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>Self hosted</td><td class="yes">&#10003;</td><td class="no">&#10007;</td><td class="no">&#10007;</td><td class="yes">&#10003;</td></tr>
                    <tr><td>Open source</td><td class="yes">&#10003;</td><td class="no">&#10007;</td><td class="no">&#10007;</td><td class="yes">&#10003;</td></tr>
                    <tr><td>No tracking</td><td class="yes">&#10003;</td><td class="no">&#10007;</td><td class="no">&#10007;</td><td class="yes">&#10003;</td></tr>
                    <tr><td>Shared hosting</td><td class="yes">&#10003;</td><td class="no">&#10007;</td><td class="no">&#10007;</td><td class="no">&#10007;</td></tr>
                    <tr><td>Zero dependencies</td><td class="yes">&#10003;</td><td class="no">&#10007;</td><td class="no">&#10007;</td><td class="no">&#10007;</td></tr>
                    <tr><td>Under 1000 lines</td><td class="yes">&#10003;</td><td class="no">&#10007;</td><td class="no">&#10007;</td><td class="no">&#10007;</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- FAQ -->
<section class="lp-section" style="border-top:1px solid #141417">
    <div class="container">
        <span class="lp-section-label reveal">FAQ</span>
        <div class="text-reveal"><div class="lp-section-title text-reveal-inner">Questions, answered.</div></div>

        <div class="lp-faq reveal">
            <div class="lp-faq-item" onclick="this.classList.toggle('open')">
                <div class="lp-faq-q">Is this actually self-hosted?<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg></div>
                <div class="lp-faq-a"><p>Yes. It runs entirely on your server. No data leaves your infrastructure. No analytics, no telemetry, no phone homes.</p></div>
            </div>
            <div class="lp-faq-item" onclick="this.classList.toggle('open')">
                <div class="lp-faq-q">What are the server requirements?<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg></div>
                <div class="lp-faq-a"><p>PHP 8.0+, MySQL or SQLite, and Apache or Nginx. That's it. Works on shared hosting. No Node.js, no npm, no build step.</p></div>
            </div>
            <div class="lp-faq-item" onclick="this.classList.toggle('open')">
                <div class="lp-faq-q">How is this different from Nextcloud?<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg></div>
                <div class="lp-faq-a"><p>Nextcloud is a full collaboration suite. OpenFileVault is a focused file sharing tool. Fewer features, fewer bugs, fewer attack surfaces. Deploy in 5 minutes, not 50.</p></div>
            </div>
            <div class="lp-faq-item" onclick="this.classList.toggle('open')">
                <div class="lp-faq-q">Can I customize the branding?<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg></div>
                <div class="lp-faq-a"><p>Change the name, logo, and colors in one config file. The codebase is under 1000 lines — you can modify anything.</p></div>
            </div>
            <div class="lp-faq-item" onclick="this.classList.toggle('open')">
                <div class="lp-faq-q">Is it actually secure?<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg></div>
                <div class="lp-faq-a"><p>Bcrypt hashing, CSRF protection, SQL injection prevention, XSS filtering, rate limiting, security headers, and full audit logging. All built in from the first commit.</p></div>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="lp-cta">
    <div class="container">
        <div class="text-reveal"><h2 class="text-reveal-inner">Ship it tonight.</h2></div>
        <p class="reveal">Clone, configure, deploy. No framework overhead. No dependency hell. Just PHP.</p>
        <div class="reveal reveal-delay-1"><a href="/register" class="lp-btn lp-btn-primary">Start building</a></div>
    </div>
</section>

<!-- Footer -->
<footer class="lp-footer">
    <div class="container">
        <div class="lp-footer-grid">
            <div class="lp-footer-brand">
                <div class="lp-logo">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                    OpenFileVault
                </div>
                <p>Self-hosted, secure, lightweight file sharing. Open source under MIT.</p>
            </div>
            <div class="lp-footer-links">
                <h5>Product</h5>
                <a href="#features">Features</a>
                <a href="#security">Security</a>
                <a href="#compare">Compare</a>
                <a href="/login">Sign in</a>
                <a href="/register">Get Started</a>
            </div>
            <div class="lp-footer-links">
                <h5>Developers</h5>
                <a href="/register">Quick Start</a>
                <a href="/admin">Admin Panel</a>
                <a href="/dashboard">Dashboard</a>
                <a href="/files">File Manager</a>
                <a href="/settings">Settings</a>
            </div>
            <div class="lp-footer-links">
                <h5>Documentation</h5>
                <a href="/register">Installation Guide</a>
                <a href="/settings">User Settings</a>
                <a href="/admin">Admin Guide</a>
                <a href="/login">API Access</a>
            </div>
            <div class="lp-footer-links">
                <h5>Legal</h5>
                <a href="/license">MIT License</a>
                <a href="/security">Security Policy</a>
            </div>
        </div>
        <div class="lp-footer-bottom">
            <span>&copy; 2026 OpenFileVault. All rights reserved.</span>
            <span>Built with PHP + SQLite. No frameworks. No trackers.</span>
        </div>
    </div>
</footer>
</div>

<script src="<?= asset('js/landing.js') ?>"></script>
</body>
</html>
