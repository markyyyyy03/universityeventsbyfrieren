<?php
$pageTitle = 'Manage Events - University Events';
require_once __DIR__ . '/../includes/header.php';
require_role(['admin']);

$categories = $pdo->query('SELECT * FROM categories ORDER BY name')->fetchAll();
$editing = null;

if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare('DELETE FROM events WHERE id = ?');
    $stmt->execute([(int) $_GET['delete']]);
    log_action($pdo, 'delete_event', 'Event #' . (int) $_GET['delete']);
    redirect('admin/events.php');
}

if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM events WHERE id = ?');
    $stmt->execute([(int) $_GET['edit']]);
    $editing = $stmt->fetch();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($_POST['id'])) {
        $stmt = $pdo->prepare(
            'UPDATE events SET category_id = ?, title = ?, description = ?, venue = ?, event_date = ?, event_time = ?, status = ? WHERE id = ?'
        );
        $stmt->execute([
            $_POST['category_id'] ?: null,
            trim($_POST['title']),
            trim($_POST['description']),
            trim($_POST['venue']),
            $_POST['event_date'],
            $_POST['event_time'],
            $_POST['status'],
            (int) $_POST['id'],
        ]);
        log_action($pdo, 'update_event', $_POST['title']);
    } else {
        $stmt = $pdo->prepare(
            'INSERT INTO events (category_id, title, description, venue, event_date, event_time, status, created_by)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $_POST['category_id'] ?: null,
            trim($_POST['title']),
            trim($_POST['description']),
            trim($_POST['venue']),
            $_POST['event_date'],
            $_POST['event_time'],
            $_POST['status'],
            current_user()['id'],
        ]);
        log_action($pdo, 'create_event', $_POST['title']);
    }
    redirect('admin/events.php');
}

$events = $pdo->query(
    'SELECT events.*, categories.name AS category_name
     FROM events
     LEFT JOIN categories ON categories.id = events.category_id
     ORDER BY event_date DESC'
)->fetchAll();
?>

<div class="dashboard-layout">
    <?php require_once __DIR__ . '/../includes/sidebar.php'; ?>
    <section class="dashboard-main two-column">
        <form class="content-panel form-panel" method="post">
            <span class="eyebrow">Admin</span>
            <h1><?= $editing ? 'Edit Event' : 'Create Event' ?></h1>
            <input type="hidden" name="id" value="<?= e($editing['id'] ?? '') ?>">
            <label>Title <input name="title" required value="<?= e($editing['title'] ?? '') ?>"></label>
            <label>Category
                <select name="category_id">
                    <option value="">General</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?= $category['id'] ?>" <?= (string) ($editing['category_id'] ?? '') === (string) $category['id'] ? 'selected' : '' ?>>
                            <?= e($category['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>Description <textarea name="description" rows="5" required><?= e($editing['description'] ?? '') ?></textarea></label>
            <label>Venue <input name="venue" required value="<?= e($editing['venue'] ?? '') ?>"></label>
            <div class="form-grid">
                <label>Date <input type="date" name="event_date" required value="<?= e($editing['event_date'] ?? '') ?>"></label>
                <label>Time <input type="time" name="event_time" required value="<?= e(substr($editing['event_time'] ?? '', 0, 5)) ?>"></label>
            </div>
            <label>Status
                <select name="status">
                    <?php foreach (['published', 'draft', 'archived'] as $status): ?>
                        <option value="<?= $status ?>" <?= ($editing['status'] ?? 'published') === $status ? 'selected' : '' ?>><?= ucfirst($status) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <button class="button" type="submit"><?= $editing ? 'Save Event' : 'Create Event' ?></button>
        </form>

        <section class="content-panel">
            <h2>Events</h2>
            <div class="stack-list">
                <?php foreach ($events as $event): ?>
                    <article class="list-card">
                        <strong><?= e($event['title']) ?></strong>
                        <small><?= e($event['category_name'] ?? 'General') ?> · <?= e(date('M d, Y', strtotime($event['event_date']))) ?></small>
                        <span class="status <?= e($event['status']) ?>"><?= e($event['status']) ?></span>
                        <div class="action-row tight">
                            <a class="text-link" href="<?= url('admin/events.php?edit=' . $event['id']) ?>">Edit</a>
                            <a class="text-link danger" href="<?= url('admin/events.php?delete=' . $event['id']) ?>" data-confirm="Delete this event?">Delete</a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>
    </section>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

