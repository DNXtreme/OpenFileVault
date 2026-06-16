<?php
$user = auth_user();
$theme = $user['theme'] ?? ($_SESSION['theme'] ?? 'light');
if (!in_array($theme, ['light', 'dark'], true)) {
    $theme = 'light';
}
$requestUri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
?>
<!DOCTYPE html>
<html lang="en" data-theme="<?= e($theme) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?= csrf_meta() ?>
    <title><?= e($title ?? 'OpenFileVault') ?></title>
    <link rel="stylesheet" href="<?= asset('css/app.css') ?>">
</head>
<body>
<?php if ($user): ?>
    <nav class="navbar">
        <div class="container nav-inner">
            <a href="/dashboard" class="nav-brand">
                <?= icon('lock', 'nav-brand-icon') ?>
                <span>OpenFileVault</span>
            </a>
            <div class="nav-links" id="navLinks">
                <a href="/dashboard" class="nav-link <?= $requestUri === '/dashboard' ? 'active' : '' ?>">
                    <?= icon('dashboard') ?> Dashboard
                </a>
                <a href="/files" class="nav-link <?= str_starts_with($requestUri, '/files') ? 'active' : '' ?>">
                    <?= icon('file') ?> Files
                </a>
                <a href="/settings" class="nav-link <?= $requestUri === '/settings' ? 'active' : '' ?>">
                    <?= icon('settings') ?> Settings
                </a>
                <span class="nav-sep"></span>
                <span class="nav-user"><?= e($user['username']) ?></span>
                <form method="POST" action="/logout" class="nav-form">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-sm btn-ghost">
                        <?= icon('log-out') ?> Logout
                    </button>
                </form>
            </div>
            <button class="nav-toggle" id="navToggle" aria-label="Toggle navigation">
                <?= icon('menu') ?>
            </button>
        </div>
    </nav>
<?php endif; ?>

    <main class="<?= $user ? 'main-content' : '' ?>">
<?php if ($success = flash('success')): ?>
        <div class="alert alert-success">
            <?= icon('check') ?>
            <span><?= e((string) $success) ?></span>
            <button class="alert-close" onclick="this.parentElement.remove()"><?= icon('x') ?></button>
        </div>
<?php endif; ?>
<?php if ($error = flash('error')): ?>
        <div class="alert alert-error">
            <?= icon('alert') ?>
            <span><?= e((string) $error) ?></span>
            <button class="alert-close" onclick="this.parentElement.remove()"><?= icon('x') ?></button>
        </div>
<?php endif; ?>

        <?= $__content ?>
    </main>

    <script src="<?= asset('js/app.js') ?>"></script>
</body>
</html>
