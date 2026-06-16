<div class="auth-page">
    <div class="auth-card">
        <div class="auth-header">
            <div class="auth-icon"><?= icon('shield') ?></div>
            <h1>Password Required</h1>
            <p>This share link is protected</p>
        </div>
        <form method="POST" action="/s/<?= e($token) ?>" class="auth-form">
            <?= csrf_field() ?>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required
                       placeholder="Enter the share password" autofocus>
            </div>
            <button type="submit" class="btn btn-primary btn-block">
                <?= icon('download') ?> Download
            </button>
        </form>
        <div class="auth-footer">
            <a href="/" class="btn btn-ghost">Back to home</a>
        </div>
    </div>
</div>
