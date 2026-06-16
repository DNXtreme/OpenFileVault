<div class="admin-topbar">
    <h1>Share Links</h1>
    <span style="color:var(--fg-2);font-size:.85rem"><?= count($shares) ?> share(s)</span>
</div>

<div class="file-list">
<?php foreach ($shares as $s): ?>
    <div class="file-row">
        <div class="file-row-icon"><?= icon('link') ?></div>
        <div class="file-row-body">
            <span class="file-row-name"><?= e($s['original_name']) ?></span>
            <span class="file-row-meta">
                By: <?= e($s['username']) ?>
                &middot; Downloads: <?= $s['download_count'] ?>/<?= $s['download_limit'] ?? 'unlimited' ?>
                <?= $s['expires_at'] ? ' &middot; Expires: ' . e($s['expires_at']) : '' ?>
                &middot; <?= $s['is_active'] ? 'Active' : 'Disabled' ?>
                <?= $s['password_hash'] ? ' &middot; Password protected' : '' ?>
            </span>
            <span class="file-row-meta" style="margin-top:4px">
                <a href="<?= e(url('/s/' . $s['token'])) ?>" target="_blank" style="color:var(--accent);font-family:monospace;font-size:.78rem;word-break:break-all">
                    <?= e(url('/s/' . $s['token'])) ?>
                </a>
            </span>
        </div>
        <div class="file-row-actions">
            <?php if ($s['is_active']): ?>
                <form method="POST" action="/admin/share/disable" class="inline-form">
                    <?= csrf_field() ?>
                    <input type="hidden" name="share_id" value="<?= (int) $s['id'] ?>">
                    <button type="submit" class="btn btn-sm btn-ghost">Disable</button>
                </form>
            <?php else: ?>
                <span style="font-size:.75rem;color:var(--fg-2)">Disabled</span>
            <?php endif; ?>
        </div>
    </div>
<?php endforeach; ?>
</div>
