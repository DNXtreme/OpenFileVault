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
    <title><?= e($title ?? 'Admin') ?> - OpenFileVault</title>
    <link rel="stylesheet" href="<?= asset('css/app.css') ?>">
    <style>
    .admin-layout{display:grid;grid-template-columns:240px 1fr;min-height:100vh}
    .admin-sidebar{background:var(--bg-2);border-right:1px solid var(--border);padding:20px 0;display:flex;flex-direction:column}
    .admin-sidebar-brand{padding:0 20px 16px;border-bottom:1px solid var(--border);margin-bottom:12px;display:flex;align-items:center;gap:8px;font-weight:700;font-size:.95rem;color:var(--fg-0)}
    .admin-sidebar-brand .icon{color:var(--accent)}
    .admin-sidebar-nav{flex:1;overflow-y:auto}
    .admin-sidebar a{display:flex;align-items:center;gap:8px;padding:10px 20px;font-size:.85rem;color:var(--fg-1);transition:var(--tr)}
    .admin-sidebar a:hover,.admin-sidebar a.active{background:var(--accent-l);color:var(--accent)}
    .admin-sidebar a .icon{width:16px;height:16px}
    .admin-sidebar-footer{border-top:1px solid var(--border);padding-top:12px;margin-top:12px}
    .admin-main{padding:24px;overflow-y:auto}
    .admin-topbar{display:flex;align-items:center;justify-content:space-between;margin-bottom:24px}
    .admin-topbar h1{font-size:1.35rem;font-weight:700}
    .admin-section-label{font-size:.7rem;text-transform:uppercase;letter-spacing:.08em;color:var(--fg-2);padding:16px 20px 6px;font-weight:600}
    @media(max-width:768px){.admin-layout{grid-template-columns:1fr}.admin-sidebar{display:none}}
    </style>
</head>
<body>
<div class="admin-layout">
    <aside class="admin-sidebar">
        <div class="admin-sidebar-brand">
            <?= icon('lock') ?> Admin Panel
        </div>
        <div class="admin-sidebar-nav">
            <div class="admin-section-label">Overview</div>
            <a href="/admin" class="<?= $requestUri === '/admin' ? 'active' : '' ?>"><?= icon('dashboard') ?> Dashboard</a>

            <div class="admin-section-label">Management</div>
            <a href="/admin/users" class="<?= str_starts_with($requestUri, '/admin/users') ? 'active' : '' ?>"><?= icon('user') ?> Users</a>
            <a href="/admin/files" class="<?= str_starts_with($requestUri, '/admin/files') ? 'active' : '' ?>"><?= icon('file') ?> Files</a>
            <a href="/admin/shares" class="<?= str_starts_with($requestUri, '/admin/shares') ? 'active' : '' ?>"><?= icon('link') ?> Shares</a>

            <div class="admin-section-label">System</div>
            <a href="/admin/audit" class="<?= str_starts_with($requestUri, '/admin/audit') ? 'active' : '' ?>"><?= icon('activity') ?> Audit Log</a>
            <a href="/admin/settings" class="<?= str_starts_with($requestUri, '/admin/settings') ? 'active' : '' ?>"><?= icon('settings') ?> Settings</a>
        </div>
        <div class="admin-sidebar-footer">
            <a href="/dashboard"><?= icon('log-out') ?> Back to Dashboard</a>
            <a href="/" style="margin-top:4px"><?= icon('home') ?> View Site</a>
        </div>
    </aside>
    <main class="admin-main">
<?php if ($success = flash('success')): ?>
        <div class="alert alert-success"><?= icon('check') ?> <span><?= e((string) $success) ?></span> <button class="alert-close" onclick="this.parentElement.remove()"><?= icon('x') ?></button></div>
<?php endif; ?>
<?php if ($error = flash('error')): ?>
        <div class="alert alert-error"><?= icon('alert') ?> <span><?= e((string) $error) ?></span> <button class="alert-close" onclick="this.parentElement.remove()"><?= icon('x') ?></button></div>
<?php endif; ?>
        <?= $__content ?>
    </main>
</div>
<script src="<?= asset('js/app.js') ?>"></script>
</body>
</html>
