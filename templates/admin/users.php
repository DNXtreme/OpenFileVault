<div class="admin-topbar">
    <h1>User Management</h1>
    <span style="color:var(--fg-2);font-size:.85rem"><?= count($users) ?> user(s)</span>
</div>

<div class="search-bar">
    <form method="GET" action="/admin/users" class="search-form">
        <div class="search-input-wrap">
            <?= icon('search') ?>
            <input type="text" name="search" value="<?= e($search) ?>" placeholder="Search by username or email..." class="search-input">
        </div>
        <button type="submit" class="btn btn-primary">Search</button>
<?php if ($search): ?>
        <a href="/admin/users" class="btn btn-ghost">Clear</a>
<?php endif; ?>
    </form>
</div>

<div class="file-list">
<?php foreach ($users as $u): ?>
    <div class="file-row">
        <div class="file-row-icon"><?= icon('user') ?></div>
        <div class="file-row-body">
            <span class="file-row-name">
                <?= e($u['username']) ?>
                <?php if (($u['role'] ?? 'user') === 'admin'): ?>
                    <span style="font-size:.7rem;background:var(--accent);color:var(--bg-0);padding:2px 8px;border-radius:4px;margin-left:8px;font-weight:600">ADMIN</span>
                <?php endif; ?>
                <?php if (!$u['is_verified']): ?>
                    <span style="font-size:.7rem;background:#ef4444;color:#fff;padding:2px 8px;border-radius:4px;margin-left:8px;font-weight:600">SUSPENDED</span>
                <?php endif; ?>
            </span>
            <span class="file-row-meta">
                <?= e($u['email']) ?>
                &middot; <?= format_size((int) $u['storage_used']) ?> used
                &middot; Role: <?= e($u['role'] ?? 'user') ?>
                &middot; Joined <?= time_ago($u['created_at']) ?>
            </span>
        </div>
        <div class="file-row-actions" style="flex-wrap:wrap;gap:4px">
            <?php if ($u['id'] != 1): ?>
                <?php if ($u['is_verified']): ?>
                    <form method="POST" action="/admin/user/update" class="inline-form">
                        <?= csrf_field() ?>
                        <input type="hidden" name="user_id" value="<?= (int) $u['id'] ?>">
                        <input type="hidden" name="admin_action" value="suspend">
                        <button type="submit" class="btn btn-sm btn-ghost" title="Suspend user">Suspend</button>
                    </form>
                <?php else: ?>
                    <form method="POST" action="/admin/user/update" class="inline-form">
                        <?= csrf_field() ?>
                        <input type="hidden" name="user_id" value="<?= (int) $u['id'] ?>">
                        <input type="hidden" name="admin_action" value="activate">
                        <button type="submit" class="btn btn-sm btn-primary" title="Activate user">Activate</button>
                    </form>
                <?php endif; ?>
                <?php if (($u['role'] ?? 'user') !== 'admin'): ?>
                    <form method="POST" action="/admin/user/update" class="inline-form">
                        <?= csrf_field() ?>
                        <input type="hidden" name="user_id" value="<?= (int) $u['id'] ?>">
                        <input type="hidden" name="admin_action" value="make_admin">
                        <button type="submit" class="btn btn-sm btn-ghost" title="Promote to admin"
                                onclick="return confirm('Make this user an admin?')">Make Admin</button>
                    </form>
                <?php else: ?>
                    <form method="POST" action="/admin/user/update" class="inline-form">
                        <?= csrf_field() ?>
                        <input type="hidden" name="user_id" value="<?= (int) $u['id'] ?>">
                        <input type="hidden" name="admin_action" value="remove_admin">
                        <button type="submit" class="btn btn-sm btn-ghost" title="Remove admin role"
                                onclick="return confirm('Remove admin role from this user?')">Remove Admin</button>
                    </form>
                <?php endif; ?>
                <form method="POST" action="/admin/user/update" class="inline-form">
                    <?= csrf_field() ?>
                    <input type="hidden" name="user_id" value="<?= (int) $u['id'] ?>">
                    <input type="hidden" name="admin_action" value="delete">
                    <button type="submit" class="btn btn-sm btn-danger" title="Delete user permanently"
                            onclick="return confirm('Delete this user and ALL their files? This cannot be undone.')">Delete</button>
                </form>
            <?php else: ?>
                <span style="font-size:.75rem;color:var(--fg-2)">Super Admin</span>
            <?php endif; ?>
        </div>
    </div>
<?php endforeach; ?>
</div>
