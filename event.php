<?php
require_once __DIR__ . '/includes/header.php';

$id = (int) ($_GET['id'] ?? 0);
$stmt = $pdo->prepare(
    "SELECT events.*, categories.name AS category_name, categories.color
     FROM events
     LEFT JOIN categories ON categories.id = events.category_id
     WHERE events.id = ? AND events.status = 'published'"
);
$stmt->execute([$id]);
$event = $stmt->fetch();

if (!$event) {
    http_response_code(404);
    exit('Event not found.');
}

$galleryStmt = $pdo->prepare('SELECT * FROM event_gallery WHERE event_id = ? ORDER BY created_at DESC');
$galleryStmt->execute([$id]);
$photos = $galleryStmt->fetchAll();
?>

<section class="detail-hero">
    <img src="<?= e(event_image($event['cover_image'])) ?>" alt="" loading="lazy">
    <div class="detail-card glass">
        <span class="tag" style="--tag-color: <?= e($event['color'] ?? '#7c9cff') ?>"><?= e($event['category_name'] ?? 'General') ?></span>
        <h1><?= e($event['title']) ?></h1>
        <div class="meta-row">
            <span><?= e(date('F d, Y', strtotime($event['event_date']))) ?></span>
            <span><?= e(date('g:i A', strtotime($event['event_time']))) ?></span>
            <span><?= e($event['venue']) ?></span>
        </div>
    </div>
</section>

<section class="content-panel">
    <h2>About this event</h2>
    <p><?= nl2br(e($event['description'])) ?></p>
</section>

<section class="section-heading">
    <div>
        <span class="eyebrow">Photos</span>
        <h2>Event Gallery</h2>
    </div>
</section>

<div class="photo-grid">
    <?php foreach ($photos as $photo): ?>
        <button class="photo-tile" type="button" data-lightbox="<?= e(UPLOAD_URL . '/' . rawurlencode($photo['image_path'])) ?>">
            <img src="<?= e(UPLOAD_URL . '/' . rawurlencode($photo['image_path'])) ?>" alt="<?= e($photo['caption'] ?? $event['title']) ?>" loading="lazy">
        </button>
    <?php endforeach; ?>
    <?php if (!$photos): ?>
        <p class="empty-state">No gallery photos yet.</p>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

