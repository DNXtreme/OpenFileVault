<div class="auth-page">
    <div class="auth-card">
        <div class="auth-header">
            <div class="auth-icon"><?= icon('user') ?></div>
            <h1>Create Account</h1>
            <p>Start sharing files securely</p>
        </div>
        <form method="POST" action="/register" class="auth-form" novalidate>
            <?= csrf_field() ?>
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" required
                       value="<?= e(old('username')) ?>"
                       placeholder="Choose a username" minlength="3" maxlength="50"
                       pattern="[a-zA-Z0-9_]+" autocomplete="username">
                <span class="form-hint">Letters, numbers, and underscores only</span>
            </div>
            <div class="form-group">
                <label for="email">Email address</label>
                <input type="email" id="email" name="email" required
                       value="<?= e(old('email')) ?>"
                       placeholder="you@example.com" autocomplete="email">
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required
                       placeholder="At least 8 characters" minlength="8" autocomplete="new-password">
                <span class="form-hint">Must include uppercase, lowercase, and a number</span>
            </div>
            <div class="form-group">
                <label for="password_confirmation">Confirm password</label>
                <input type="password" id="password_confirmation" name="password_confirmation"
                       required placeholder="Repeat your password" autocomplete="new-password">
            </div>
            <button type="submit" class="btn btn-primary btn-block">
                <?= icon('user') ?> Create Account
            </button>
        </form>
        <div class="auth-footer">
            Already have an account? <a href="/login">Sign in</a>
        </div>
    </div>
</div>
