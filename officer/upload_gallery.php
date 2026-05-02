<?php
$pageTitle = 'Upload Gallery - University Events';
require_once __DIR__ . '/../includes/header.php';
require_role(['officer']);

$message = '';
$events = $pdo->query("SELECT id, title FROM events WHERE status = 'published' ORDER BY event_date DESC")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $eventId = (int) $_POST['event_id'];
    $count = upload_gallery_images($_FILES['images'], $eventId, current_user()['id'], $pdo);
    log_action($pdo, 'upload_gallery', $count . ' photos for event #' . $eventId);
    $message = $count . ' photo(s) uploaded successfully.';
}
?>

<div class="dashboard-layout">
    <?php require_once __DIR__ . '/../includes/sidebar.php'; ?>
    <section class="dashboard-main">
        <form class="content-panel upload-panel" method="post" enctype="multipart/form-data">
            <span class="eyebrow">Gallery</span>
            <h1>Upload Event Photos</h1>
            <?php if ($message): ?><p class="success"><?= e($message) ?></p><?php endif; ?>
            <label>Event
                <select name="event_id" required>
                    <?php foreach ($events as $event): ?>
                        <option value="<?= $event['id'] ?>"><?= e($event['title']) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label class="drop-zone"> 
                <input type="file" name="images[]" accept="image/jpeg,image/png,image/webp" multiple required>
                <span>Drop images here or click to browse</span>
                <small>JPEG, PNG, or WebP. Multiple files supported.</small>
            </label>
            <div class="preview-grid" aria-live="polite"></div>
            <button class="button" type="submit">Upload Photos</button>
        </form>
    </section>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

