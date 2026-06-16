<div class="auth-page">
    <div class="auth-card">
        <div class="auth-header">
            <div class="auth-icon"><?= icon('lock') ?></div>
            <h1>Sign In</h1>
            <p>Access your OpenFileVault account</p>
        </div>
        <form method="POST" action="/login" class="auth-form" novalidate>
            <?= csrf_field() ?>
            <div class="form-group">
                <label for="email">Email address</label>
                <input type="email" id="email" name="email" required
                       value="<?= e(old('email')) ?>"
                       placeholder="you@example.com" autocomplete="email">
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required
                       placeholder="Your password" autocomplete="current-password">
            </div>
            <button type="submit" class="btn btn-primary btn-block">
                <?= icon('log-in') ?> Sign In
            </button>
        </form>
        <div class="auth-footer">
            Don't have an account? <a href="/register">Create one</a>
        </div>
    </div>
</div>
