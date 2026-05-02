<?php
$pageTitle = 'Event Proposals - University Events';
require_once __DIR__ . '/../includes/header.php';
require_role(['officer']);

$categories = $pdo->query('SELECT * FROM categories ORDER BY name')->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare(
        'INSERT INTO event_proposals (officer_id, category_id, title, description, venue, proposed_date, proposed_time)
         VALUES (?, ?, ?, ?, ?, ?, ?)'
    );
    $stmt->execute([
        current_user()['id'],
        $_POST['category_id'] ?: null,
        trim($_POST['title']),
        trim($_POST['description']),
        trim($_POST['venue']),
        $_POST['proposed_date'],
        $_POST['proposed_time'],
    ]);
    log_action($pdo, 'submit_proposal', $_POST['title']);
    redirect('officer/proposals.php');
}

$stmt = $pdo->prepare(
    'SELECT event_proposals.*, categories.name AS category_name
     FROM event_proposals
     LEFT JOIN categories ON categories.id = event_proposals.category_id
     WHERE officer_id = ?
     ORDER BY created_at DESC'
);
$stmt->execute([current_user()['id']]);
$proposals = $stmt->fetchAll();
?>

<div class="dashboard-layout">
    <?php require_once __DIR__ . '/../includes/sidebar.php'; ?>
    <section class="dashboard-main officer-workspace">
        <form class="content-panel dashboard-form" method="post">
            <span class="eyebrow">Officer</span>
            <h1>Submit Event Proposal</h1>
            <label>Title <input name="title" required></label>
            <label>Category
                <select name="category_id">
                    <option value="">General</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?= $category['id'] ?>"><?= e($category['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>Description <textarea name="description" required rows="5"></textarea></label>
            <label>Venue <input name="venue" required></label>
            <div class="form-grid">
                <label>Date <input type="date" name="proposed_date" required></label>
                <label>Time <input type="time" name="proposed_time" required></label>
            </div>
            <button class="button" type="submit">Submit Proposal</button>
        </form>

        <section class="content-panel dashboard-list-panel">
            <div class="panel-heading">
                <div>
                    <span class="eyebrow">History</span>
                    <h2>My Proposals</h2>
                </div>
                <span class="status"><?= count($proposals) ?> total</span>
            </div>
            <div class="stack-list">
                <?php if ($proposals): ?>
                    <?php foreach ($proposals as $proposal): ?>
                        <article class="list-card record-card">
                            <div class="record-main">
                                <strong><?= e($proposal['title']) ?></strong>
                                <small><?= e($proposal['category_name'] ?? 'General') ?> &middot; <?= e(date('M d, Y', strtotime($proposal['proposed_date']))) ?></small>
                                <?php if ($proposal['remarks']): ?><p><?= e($proposal['remarks']) ?></p><?php endif; ?>
                            </div>
                            <span class="status <?= e($proposal['status']) ?>"><?= e($proposal['status']) ?></span>
                        </article>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="empty-state">No event proposals yet.</p>
                <?php endif; ?>
            </div>
        </section>
    </section>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
