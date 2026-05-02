<?php
$pageTitle = 'Announcements - University Events';
require_once __DIR__ . '/../includes/header.php';
require_role(['officer']);

$editing = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM announcements WHERE id = ? AND officer_id = ?');
    $stmt->execute([(int) $_GET['edit'], current_user()['id']]);
    $editing = $stmt->fetch();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($_POST['id'])) {
        $stmt = $pdo->prepare('UPDATE announcements SET title = ?, body = ?, status = ? WHERE id = ? AND officer_id = ?');
        $stmt->execute([trim($_POST['title']), trim($_POST['body']), $_POST['status'], (int) $_POST['id'], current_user()['id']]);
        log_action($pdo, 'update_announcement', $_POST['title']);
    } else {
        $stmt = $pdo->prepare('INSERT INTO announcements (officer_id, title, body, status) VALUES (?, ?, ?, ?)');
        $stmt->execute([current_user()['id'], trim($_POST['title']), trim($_POST['body']), $_POST['status']]);
        log_action($pdo, 'create_announcement', $_POST['title']);
    }
    redirect('officer/announcements.php');
}

$stmt = $pdo->prepare('SELECT * FROM announcements WHERE officer_id = ? ORDER BY created_at DESC');
$stmt->execute([current_user()['id']]);
$announcements = $stmt->fetchAll();
?>

<div class="dashboard-layout">
    <?php require_once __DIR__ . '/../includes/sidebar.php'; ?>
    <section class="dashboard-main officer-workspace">
        <form class="content-panel dashboard-form" method="post">
            <span class="eyebrow">Officer</span>
            <h1><?= $editing ? 'Edit Announcement' : 'New Announcement' ?></h1>
            <input type="hidden" name="id" value="<?= e($editing['id'] ?? '') ?>">
            <label>Title <input name="title" required value="<?= e($editing['title'] ?? '') ?>"></label>
            <label>Body <textarea name="body" rows="7" required><?= e($editing['body'] ?? '') ?></textarea></label>
            <label>Status
                <select name="status">
                    <option value="published" <?= ($editing['status'] ?? '') === 'published' ? 'selected' : '' ?>>Published</option>
                    <option value="draft" <?= ($editing['status'] ?? '') === 'draft' ? 'selected' : '' ?>>Draft</option>
                </select>
            </label>
            <button class="button" type="submit"><?= $editing ? 'Save Changes' : 'Publish' ?></button>
        </form>

        <section class="content-panel dashboard-list-panel">
            <div class="panel-heading">
                <div>
                    <span class="eyebrow">Published and drafts</span>
                    <h2>My Announcements</h2>
                </div>
                <span class="status"><?= count($announcements) ?> total</span>
            </div>
            <div class="stack-list">
                <?php if ($announcements): ?>
                    <?php foreach ($announcements as $announcement): ?>
                        <article class="list-card record-card">
                            <div class="record-main">
                                <strong><?= e($announcement['title']) ?></strong>
                                <small><?= e(date('M d, Y', strtotime($announcement['created_at']))) ?></small>
                                <p><?= e(substr($announcement['body'], 0, 140)) ?><?= strlen($announcement['body']) > 140 ? '...' : '' ?></p>
                            </div>
                            <div class="record-actions">
                                <span class="status <?= e($announcement['status']) ?>"><?= e($announcement['status']) ?></span>
                                <a class="text-link" href="<?= url('officer/announcements.php?edit=' . $announcement['id']) ?>">Edit</a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="empty-state">No announcements yet.</p>
                <?php endif; ?>
            </div>
        </section>
    </section>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
