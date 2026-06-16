<div class="container page-content">
    <div class="page-header">
        <h1>Dashboard</h1>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon"><?= icon('file') ?></div>
            <div class="stat-body">
                <span class="stat-value"><?= $totalFiles ?></span>
                <span class="stat-label">Files</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon"><?= icon('credit-card') ?></div>
            <div class="stat-body">
                <span class="stat-value"><?= format_size($storage['used']) ?></span>
                <span class="stat-label">Storage Used</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon"><?= icon('download') ?></div>
            <div class="stat-body">
                <span class="stat-value"><?= $totalDownloads ?></span>
                <span class="stat-label">Downloads</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon"><?= icon('activity') ?></div>
            <div class="stat-body">
                <span class="stat-value"><?= number_format($storage['percentage'], 1) ?>%</span>
                <span class="stat-label">Quota</span>
            </div>
        </div>
    </div>

    <div class="storage-section">
        <div class="storage-header">
            <span>Storage</span>
            <span><?= format_size($storage['used']) ?> / <?= format_size($storage['limit']) ?></span>
        </div>
        <div class="storage-bar">
            <div class="storage-fill" style="width: <?= min($storage['percentage'], 100) ?>%"></div>
        </div>
    </div>

    <div class="upload-zone" id="uploadZone">
        <div class="upload-inner">
            <div class="upload-icon"><?= icon('upload') ?></div>
            <p>Drag files here or <button type="button" class="link-btn" onclick="document.getElementById('fileInput').click()">browse your computer</button></p>
            <span class="upload-hint">Maximum file size: 100 MB</span>
        </div>
        <input type="file" id="fileInput" multiple hidden>
        <form id="uploadForm" method="POST" action="/upload" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <input type="hidden" name="MAX_FILE_SIZE" value="104857600">
        </form>
    </div>

    <div class="upload-progress" id="uploadProgress" style="display:none">
        <div class="progress-bar">
            <div class="progress-fill" id="progressFill"></div>
        </div>
        <span class="progress-label" id="progressLabel">Uploading...</span>
    </div>

<?php if (!empty($recentFiles)): ?>
    <div class="section">
        <div class="section-head">
            <h2>Recent Files</h2>
            <a href="/files" class="btn btn-sm btn-ghost">View all</a>
        </div>
        <div class="file-grid">
<?php foreach ($recentFiles as $file): ?>
            <div class="file-card">
                <div class="file-card-icon"><?= file_icon($file['mime_type']) ?></div>
                <div class="file-card-body">
                    <span class="file-card-name" title="<?= e($file['original_name']) ?>"><?= e(truncate($file['original_name'], 32)) ?></span>
                    <span class="file-card-meta"><?= format_size((int) $file['file_size']) ?> &middot; <?= time_ago($file['created_at']) ?></span>
                </div>
                <div class="file-card-actions">
                    <button class="btn btn-icon" onclick="openShareModal(<?= (int) $file['id'] ?>, <?= json_encode($file['original_name']) ?>)" title="Create share link">
                        <?= icon('link') ?>
                    </button>
                    <a href="/file/<?= $file['id'] ?>/download" class="btn btn-icon" title="Download">
                        <?= icon('download') ?>
                    </a>
                </div>
            </div>
<?php endforeach; ?>
        </div>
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
