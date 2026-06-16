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

        <h1>MIT License</h1>
        <p class="subtitle">Copyright &copy; 2026 OpenFileVault Contributors</p>

        <p>Permission is hereby granted, free of charge, to any person obtaining a copy of this software and associated documentation files (the &ldquo;Software&rdquo;), to deal in the Software without restriction, including without limitation the rights to use, copy, modify, merge, publish, distribute, sublicense, and/or sell copies of the Software, and to permit persons to whom the Software is furnished to do so, subject to the following conditions:</p>

        <p>The above copyright notice and this permission notice shall be included in all copies or substantial portions of the Software.</p>

        <p><strong>THE SOFTWARE IS PROVIDED &ldquo;AS IS&rdquo;, WITHOUT WARRANTY OF ANY KIND, EXPRESS OR IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY, FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM, OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE SOFTWARE.</strong></p>
    </div>
</section>
</div>
</body>
</html>
