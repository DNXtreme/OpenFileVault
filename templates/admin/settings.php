<div class="admin-topbar">
    <h1>Site Settings</h1>
</div>

<div class="settings-grid">
    <div class="settings-card">
        <div class="settings-card-head"><?= icon('settings') ?><h2>General</h2></div>
        <form method="POST" action="/admin/settings/update" class="settings-form">
            <?= csrf_field() ?>
        <?php foreach ($settings as $s): ?>
            <?php if (in_array($s['key'], ['site_name', 'site_description', 'admin_email'])): ?>
            <div class="form-group">
                <label for="<?= e($s['key']) ?>"><?= e(ucwords(str_replace('_', ' ', $s['key']))) ?></label>
                <input type="text" id="<?= e($s['key']) ?>" name="<?= e($s['key']) ?>" value="<?= e($s['value']) ?>">
            </div>
            <?php endif; ?>
        <?php endforeach; ?>
            <button type="submit" class="btn btn-primary">Save General Settings</button>
        </form>
    </div>

    <div class="settings-card">
        <div class="settings-card-head"><?= icon('shield') ?><h2>Security</h2></div>
        <form method="POST" action="/admin/settings/update" class="settings-form">
            <?= csrf_field() ?>
        <?php foreach ($settings as $s): ?>
            <?php if (in_array($s['key'], ['session_timeout', 'password_min_length', 'rate_limit_login', 'rate_limit_upload'])): ?>
            <div class="form-group">
                <label for="<?= e($s['key']) ?>"><?= e(ucwords(str_replace('_', ' ', $s['key']))) ?></label>
                <input type="number" id="<?= e($s['key']) ?>" name="<?= e($s['key']) ?>" value="<?= e($s['value']) ?>">
            </div>
            <?php endif; ?>
        <?php endforeach; ?>
            <button type="submit" class="btn btn-primary">Save Security Settings</button>
        </form>
    </div>

    <div class="settings-card">
        <div class="settings-card-head"><?= icon('upload') ?><h2>Upload</h2></div>
        <form method="POST" action="/admin/settings/update" class="settings-form">
            <?= csrf_field() ?>
        <?php foreach ($settings as $s): ?>
            <?php if (in_array($s['key'], ['upload_max_size', 'default_storage_limit'])): ?>
            <div class="form-group">
                <label for="<?= e($s['key']) ?>"><?= e(ucwords(str_replace('_', ' ', $s['key']))) ?> (bytes)</label>
                <input type="number" id="<?= e($s['key']) ?>" name="<?= e($s['key']) ?>" value="<?= e($s['value']) ?>">
            </div>
            <?php endif; ?>
        <?php endforeach; ?>
            <button type="submit" class="btn btn-primary">Save Upload Settings</button>
        </form>
    </div>
</div>
