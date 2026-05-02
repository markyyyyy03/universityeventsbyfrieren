<?php
$pageTitle = 'Gallery - University Events';
require_once __DIR__ . '/includes/header.php';

$stmt = $pdo->query(
    "SELECT event_gallery.*, events.title AS event_title
     FROM event_gallery
     JOIN events ON events.id = event_gallery.event_id
     WHERE events.status = 'published'
     ORDER BY event_gallery.created_at DESC"
);
$photos = $stmt->fetchAll();
?>

<section class="section-heading spacious">
    <div>
        <span class="eyebrow">Apple Photos style</span>
        <h1>Event Gallery</h1>
        <p>Browse campus moments in a clean, responsive image grid.</p>
    </div>
</section>

<div class="photo-grid gallery-grid">
    <?php foreach ($photos as $photo): ?>
        <button class="photo-tile" type="button" data-lightbox="<?= e(UPLOAD_URL . '/' . rawurlencode($photo['image_path'])) ?>">
            <img src="<?= e(UPLOAD_URL . '/' . rawurlencode($photo['image_path'])) ?>" alt="<?= e($photo['event_title']) ?>" loading="lazy">
            <span><?= e($photo['event_title']) ?></span>
        </button>
    <?php endforeach; ?>
    <?php if (!$photos): ?>
        <p class="empty-state">The gallery is ready. Upload photos from the officer dashboard.</p>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

