<div class="container page-content">
    <div class="page-header">
        <h1>Settings</h1>
    </div>

    <div class="settings-grid">
        <div class="settings-card">
            <div class="settings-card-head">
                <?= icon('user') ?>
                <h2>Profile</h2>
            </div>
            <form method="POST" action="/settings/profile" class="settings-form">
                <?= csrf_field() ?>
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" required
                           value="<?= e($user['username']) ?>" minlength="3" maxlength="50"
                           pattern="[a-zA-Z0-9_]+">
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required
                           value="<?= e($user['email']) ?>">
                </div>
                <button type="submit" class="btn btn-primary">Update Profile</button>
            </form>
        </div>

        <div class="settings-card">
            <div class="settings-card-head">
                <?= icon('shield') ?>
                <h2>Change Password</h2>
            </div>
            <form method="POST" action="/settings/password" class="settings-form">
                <?= csrf_field() ?>
                <div class="form-group">
                    <label for="current_password">Current password</label>
                    <input type="password" id="current_password" name="current_password" required>
                </div>
                <div class="form-group">
                    <label for="new_password">New password</label>
                    <input type="password" id="new_password" name="new_password" required
                           minlength="8" placeholder="At least 8 characters">
                    <span class="form-hint">Must include uppercase, lowercase, and a number</span>
                </div>
                <div class="form-group">
                    <label for="password_confirmation">Confirm new password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required>
                </div>
                <button type="submit" class="btn btn-primary">Update Password</button>
            </form>
        </div>

        <div class="settings-card">
            <div class="settings-card-head">
                <?= icon('settings') ?>
                <h2>Appearance</h2>
            </div>
            <div class="form-group">
                <label>Theme</label>
                <div class="theme-switcher">
                    <button class="btn <?= ($user['theme'] ?? 'light') === 'light' ? 'btn-primary' : 'btn-ghost' ?>"
                            onclick="setTheme('light')">Light</button>
                    <button class="btn <?= ($user['theme'] ?? 'light') === 'dark' ? 'btn-primary' : 'btn-ghost' ?>"
                            onclick="setTheme('dark')">Dark</button>
                </div>
            </div>
        </div>

        <div class="settings-card">
            <div class="settings-card-head">
                <?= icon('credit-card') ?>
                <h2>Storage</h2>
            </div>
            <div class="storage-detail">
                <p>Used: <strong><?= format_size($storage['used']) ?></strong></p>
                <p>Limit: <strong><?= format_size($storage['limit']) ?></strong></p>
                <div class="storage-bar">
                    <div class="storage-fill" style="width: <?= min($storage['percentage'], 100) ?>%"></div>
                </div>
            </div>
        </div>
    </div>
</div>
