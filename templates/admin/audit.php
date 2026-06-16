<div class="admin-topbar">
    <h1>Audit Log</h1>
</div>

<div class="file-list">
<?php if (!empty($logs)): ?>
<?php foreach ($logs as $log): ?>
    <div class="file-row">
        <div class="file-row-icon"><?= icon('activity') ?></div>
        <div class="file-row-body">
            <span class="file-row-name"><?= e($log['action']) ?> <?= $log['resource'] ? 'on ' . e($log['resource']) . ($log['resource_id'] ? '#' . (int) $log['resource_id'] : '') : '' ?></span>
            <span class="file-row-meta">
                <?= e($log['username'] ?? 'System') ?>
                &middot; IP: <?= e($log['ip_address'] ?? '') ?>
                &middot; <?= time_ago($log['created_at']) ?>
                <?php if ($log['details']): ?>
                    <br><?= e(truncate($log['details'], 120)) ?>
                <?php endif; ?>
            </span>
        </div>
    </div>
<?php endforeach; ?>
<?php else: ?>
    <p style="color:var(--fg-2);padding:20px">No audit entries found.</p>
<?php endif; ?>
</div>
