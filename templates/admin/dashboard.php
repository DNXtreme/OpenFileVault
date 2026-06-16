<div class="admin-topbar">
    <h1>Admin Dashboard</h1>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon"><?= icon('user') ?></div>
        <div class="stat-body"><span class="stat-value"><?= $totalUsers ?></span><span class="stat-label">Users</span></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon"><?= icon('file') ?></div>
        <div class="stat-body"><span class="stat-value"><?= $totalFiles ?></span><span class="stat-label">Files</span></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon"><?= icon('credit-card') ?></div>
        <div class="stat-body"><span class="stat-value"><?= format_size($totalStorage) ?></span><span class="stat-label">Storage</span></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon"><?= icon('link') ?></div>
        <div class="stat-body"><span class="stat-value"><?= $totalShares ?></span><span class="stat-label">Active Shares</span></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon"><?= icon('download') ?></div>
        <div class="stat-body"><span class="stat-value"><?= $totalDownloads ?></span><span class="stat-label">Downloads</span></div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-top:24px">
    <div class="section">
        <div class="section-head"><h2>Quick Actions</h2></div>
        <div style="display:flex;flex-direction:column;gap:8px;padding:16px">
            <a href="/admin/users" class="btn btn-primary" style="text-align:center">Manage Users</a>
            <a href="/admin/files" class="btn btn-ghost" style="text-align:center">Manage Files</a>
            <a href="/admin/shares" class="btn btn-ghost" style="text-align:center">Manage Shares</a>
            <a href="/admin/audit" class="btn btn-ghost" style="text-align:center">View Audit Log</a>
            <a href="/admin/settings" class="btn btn-ghost" style="text-align:center">Site Settings</a>
        </div>
    </div>

    <div class="section">
        <div class="section-head"><h2>Recent Activity</h2></div>
<?php if (!empty($recentActivity)): ?>
        <div class="file-list">
        <?php foreach (array_slice($recentActivity, 0, 8) as $log): ?>
            <div class="file-row" style="padding:8px 12px">
                <div class="file-row-body">
                    <span class="file-row-name" style="font-size:.82rem"><?= e($log['action']) ?> <?= $log['resource'] ? 'on ' . e($log['resource']) : '' ?></span>
                    <span class="file-row-meta" style="font-size:.72rem"><?= e($log['username'] ?? 'System') ?> &middot; <?= e($log['ip_address'] ?? '') ?> &middot; <?= time_ago($log['created_at']) ?></span>
                </div>
            </div>
        <?php endforeach; ?>
        </div>
<?php else: ?>
        <p style="color:var(--fg-2);padding:16px">No activity recorded yet.</p>
<?php endif; ?>
    </div>
</div>

<?php if (!empty($actionCounts)): ?>
<div class="section" style="margin-top:24px">
    <div class="section-head"><h2>Activity Summary</h2></div>
    <div class="file-list">
    <?php foreach ($actionCounts as $ac): ?>
        <div class="file-row">
            <div class="file-row-body">
                <span class="file-row-name"><?= e($ac['action']) ?></span>
                <span class="file-row-meta"><?= $ac['count'] ?> occurrences</span>
            </div>
        </div>
    <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>
