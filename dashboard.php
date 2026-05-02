<?php
$pageTitle = 'Dashboard - University Events';
require_once __DIR__ . '/includes/header.php';
require_login();

$role = current_user()['role'];
$stats = [
    'events' => (int) $pdo->query('SELECT COUNT(*) FROM events')->fetchColumn(),
    'proposals' => (int) $pdo->query('SELECT COUNT(*) FROM event_proposals')->fetchColumn(),
    'photos' => (int) $pdo->query('SELECT COUNT(*) FROM event_gallery')->fetchColumn(),
    'users' => (int) $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn(),
];
?>

<div class="dashboard-layout">
    <?php require_once __DIR__ . '/includes/sidebar.php'; ?>
    <section class="dashboard-main">
        <div class="section-heading">
            <div>
                <span class="eyebrow"><?= e(ucfirst($role)) ?> dashboard</span>
                <h1>Hello, <?= e(current_user()['name']) ?></h1>
            </div>
        </div>

        <div class="stat-grid">
            <article class="stat-card"><span><?= $stats['events'] ?></span><small>Events</small></article>
            <article class="stat-card"><span><?= $stats['proposals'] ?></span><small>Proposals</small></article>
            <article class="stat-card"><span><?= $stats['photos'] ?></span><small>Gallery Photos</small></article>
            <article class="stat-card"><span><?= $stats['users'] ?></span><small>Users</small></article>
        </div>

        <div class="content-panel">
            <h2>Quick actions</h2>
            <div class="action-row">
                <?php if ($role === 'officer'): ?>
                    <a class="button" href="<?= url('officer/proposals.php') ?>">Submit Proposal</a>
                    <a class="button secondary" href="<?= url('officer/upload_gallery.php') ?>">Upload Photos</a>
                <?php elseif ($role === 'staff'): ?>
                    <a class="button" href="<?= url('staff/review_proposals.php') ?>">Review Proposals</a>
                <?php else: ?>
                    <a class="button" href="<?= url('admin/users.php') ?>">Manage Users</a>
                    <a class="button secondary" href="<?= url('admin/categories.php') ?>">Manage Categories</a>
                <?php endif; ?>
            </div>
        </div>
    </section>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

