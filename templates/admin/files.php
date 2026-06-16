<div class="admin-topbar">
    <h1>File Management</h1>
    <span style="color:var(--fg-2);font-size:.85rem"><?= count($files) ?> file(s)</span>
</div>

<div class="search-bar">
    <form method="GET" action="/admin/files" class="search-form">
        <div class="search-input-wrap">
            <?= icon('search') ?>
            <input type="text" name="search" value="<?= e($search) ?>" placeholder="Search files..." class="search-input">
        </div>
        <button type="submit" class="btn btn-primary">Search</button>
<?php if ($search): ?>
        <a href="/admin/files" class="btn btn-ghost">Clear</a>
<?php endif; ?>
    </form>
</div>

<div class="file-list">
<?php foreach ($files as $f): ?>
    <div class="file-row">
        <div class="file-row-icon"><?= file_icon($f['mime_type']) ?></div>
        <div class="file-row-body">
            <span class="file-row-name"><?= e($f['original_name']) ?></span>
            <span class="file-row-meta">
                Owner: <?= e($f['username']) ?>
                &middot; <?= format_size((int) $f['file_size']) ?>
                &middot; <?= e($f['mime_type']) ?>
                &middot; Uploaded <?= time_ago($f['created_at']) ?>
            </span>
        </div>
        <div class="file-row-actions">
            <a href="/admin/file/download?id=<?= (int) $f['id'] ?>" class="btn btn-sm btn-ghost" title="Download">
                <?= icon('download') ?> Download
            </a>
            <form method="POST" action="/admin/file/delete" class="inline-form"
                  onsubmit="return confirm('Delete this file permanently?')">
                <?= csrf_field() ?>
                <input type="hidden" name="file_id" value="<?= (int) $f['id'] ?>">
                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
            </form>
        </div>
    </div>
<?php endforeach; ?>
</div>
