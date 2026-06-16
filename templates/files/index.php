<div class="container page-content">
    <div class="page-header">
        <h1>My Files</h1>
        <span class="page-count"><?= $totalFiles ?> file<?= $totalFiles !== 1 ? 's' : '' ?></span>
    </div>

    <div class="search-bar">
        <form method="GET" action="/files" class="search-form">
            <div class="search-input-wrap">
                <?= icon('search') ?>
                <input type="text" name="search" value="<?= e($search) ?>" placeholder="Search by filename..." class="search-input">
            </div>
            <button type="submit" class="btn btn-primary">Search</button>
<?php if ($search): ?>
            <a href="/files" class="btn btn-ghost">Clear</a>
<?php endif; ?>
        </form>
    </div>

<?php if (!empty($files)): ?>
    <div class="file-list">
<?php foreach ($files as $file): ?>
        <div class="file-row">
            <div class="file-row-icon"><?= file_icon($file['mime_type']) ?></div>
            <div class="file-row-body">
                <span class="file-row-name"><?= e($file['original_name']) ?></span>
                <span class="file-row-meta">
                    <?= format_size((int) $file['file_size']) ?>
                    &middot; <?= time_ago($file['created_at']) ?>
                </span>
            </div>
            <div class="file-row-actions">
                <button class="btn btn-icon" onclick="openShareModal(<?= (int) $file['id'] ?>, <?= json_encode($file['original_name']) ?>)" title="Share">
                    <?= icon('link') ?>
                </button>
                <a href="/file/<?= (int) $file['id'] ?>/download" class="btn btn-icon" title="Download">
                    <?= icon('download') ?>
                </a>
                <form method="POST" action="/file/<?= (int) $file['id'] ?>/delete" class="inline-form"
                      onsubmit="return confirm('Delete this file permanently?')">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-icon btn-danger-icon" title="Delete">
                        <?= icon('trash') ?>
                    </button>
                </form>
            </div>
        </div>
<?php endforeach; ?>
    </div>

<?php if ($totalPages > 1): ?>
    <div class="pagination">
<?php if ($currentPage > 1): ?>
        <a href="?page=<?= $currentPage - 1 ?>&search=<?= e($search) ?>" class="btn btn-sm btn-ghost">Previous</a>
<?php endif; ?>
        <span class="page-info">Page <?= $currentPage ?> of <?= $totalPages ?></span>
<?php if ($currentPage < $totalPages): ?>
        <a href="?page=<?= $currentPage + 1 ?>&search=<?= e($search) ?>" class="btn btn-sm btn-ghost">Next</a>
<?php endif; ?>
    </div>
<?php endif; ?>

<?php else: ?>
    <div class="empty-state">
        <div class="empty-icon"><?= icon('file') ?></div>
        <h3>No files found</h3>
        <p>Upload your first file from the <a href="/dashboard">dashboard</a>.</p>
    </div>
<?php endif; ?>
</div>

<div class="modal" id="shareModal">
    <div class="modal-backdrop" onclick="closeShareModal()"></div>
    <div class="modal-dialog">
        <div class="modal-head">
            <h3>Create Share Link</h3>
            <button class="btn btn-icon" onclick="closeShareModal()"><?= icon('x') ?></button>
        </div>
        <form method="POST" action="" id="shareForm" class="modal-body">
            <?= csrf_field() ?>
            <p class="share-filename" id="shareFileName"></p>
            <div class="form-group">
                <label for="share_password">Password (optional)</label>
                <input type="password" id="share_password" name="share_password"
                       placeholder="Leave blank for no password">
            </div>
            <div class="form-row">
                <div class="form-group form-col">
                    <label for="expiry_days">Expires after</label>
                    <select id="expiry_days" name="expiry_days">
                        <option value="">Never</option>
                        <option value="1">1 day</option>
                        <option value="3">3 days</option>
                        <option value="7">7 days</option>
                        <option value="14">14 days</option>
                        <option value="30">30 days</option>
                    </select>
                </div>
                <div class="form-group form-col">
                    <label for="download_limit">Download limit</label>
                    <input type="number" id="download_limit" name="download_limit"
                           placeholder="Unlimited" min="1">
                </div>
            </div>
            <button type="submit" class="btn btn-primary btn-block">
                <?= icon('link') ?> Generate Link
            </button>
        </form>
        <div class="modal-result" id="shareResult" style="display:none">
            <label>Share URL</label>
            <div class="share-link-row">
                <input type="text" id="shareLink" readonly>
                <button class="btn btn-sm btn-primary" onclick="copyShareLink()">Copy</button>
            </div>
        </div>
    </div>
</div>
