<?php $role = current_user()['role'] ?? ''; ?>
<aside class="sidebar glass">
    <div class="sidebar-user">
        <span class="avatar"><?= e(strtoupper(substr(current_user()['name'] ?? 'U', 0, 1))) ?></span>
        <div>
            <strong><?= e(current_user()['name'] ?? '') ?></strong>
            <small><?= e(ucfirst($role)) ?></small>
        </div>
    </div>
    <nav class="side-nav">
        <a href="<?= url('dashboard.php') ?>">Overview</a>
        <?php if ($role === 'officer'): ?>
            <a href="<?= url('officer/proposals.php') ?>">Event Proposals</a>
            <a href="<?= url('officer/announcements.php') ?>">Announcements</a>
            <a href="<?= url('officer/upload_gallery.php') ?>">Upload Photos</a>
        <?php endif; ?>
        <?php if ($role === 'staff'): ?>
            <a href="<?= url('staff/review_proposals.php') ?>">Review Proposals</a>
        <?php endif; ?>
        <?php if ($role === 'admin'): ?>
            <a href="<?= url('admin/events.php') ?>">Events</a>
            <a href="<?= url('admin/users.php') ?>">Users</a>
            <a href="<?= url('admin/categories.php') ?>">Categories</a>
            <a href="<?= url('admin/audit_logs.php') ?>">Audit Logs</a>
        <?php endif; ?>
    </nav>
</aside>
