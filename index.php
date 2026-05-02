<?php
$pageTitle = 'Events - ' . 'Pamantasan ng Lungsod ng Muntinlupa';
require_once __DIR__ . '/includes/header.php';

$stmt = $pdo->query(
    "SELECT events.*, categories.name AS category_name, categories.color
     FROM events
     LEFT JOIN categories ON categories.id = events.category_id
     WHERE events.status = 'published'
     ORDER BY events.event_date ASC, events.event_time ASC"
);
$events = $stmt->fetchAll();

$stmt = $pdo->query(
    "SELECT announcements.*, users.name AS officer_name, users.organization
     FROM announcements
     INNER JOIN users ON users.id = announcements.officer_id
     WHERE announcements.status = 'published'
     ORDER BY announcements.created_at DESC
     LIMIT 3"
);
$announcements = $stmt->fetchAll();
?>

<section class="hero">
    <div class="hero-copy">
        <span class="eyebrow">Centralized Event Hub</span>
        <h1>PLMun Event Hub</h1>
        <p>A centralized platform where users can discover events and announcements efficiently</p>
    </div>
    <div class="hero-panel glass">
        <span class="metric"><?= count($events) ?></span>
        <span>published events</span>
    </div>
</section>

<?php if ($announcements): ?>
    <section class="section-heading">
        <div>
            <span class="eyebrow">Latest</span>
            <h2>Announcements</h2>
        </div>
    </section>

    <div class="announcement-grid">
        <?php foreach ($announcements as $announcement): ?>
            <article class="announcement-card">
                <div>
                    <span class="tag" style="--tag-color: #ffd37c">Announcement</span>
                    <h3><?= e($announcement['title']) ?></h3>
                    <p><?= e(substr($announcement['body'], 0, 160)) ?><?= strlen($announcement['body']) > 160 ? '...' : '' ?></p>
                </div>
                <div class="meta-row">
                    <span><?= e($announcement['organization'] ?: $announcement['officer_name']) ?></span>
                    <span><?= e(date('M d, Y', strtotime($announcement['created_at']))) ?></span>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<section class="section-heading">
    <div>
        <span class="eyebrow">Upcoming</span>
        <h2>Featured Events</h2>
    </div>
    <a class="button secondary" href="<?= url('gallery.php') ?>">View Gallery</a>
</section>

<div class="event-grid">
    <?php foreach ($events as $event): ?>
        <article class="event-card">
            <a href="<?= url('event.php?id=' . $event['id']) ?>">
                <img src="<?= e(event_image($event['cover_image'])) ?>" alt="" loading="lazy">
                <div class="event-card-body">
                    <span class="tag" style="--tag-color: <?= e($event['color'] ?? '#7c9cff') ?>"><?= e($event['category_name'] ?? 'General') ?></span>
                    <h3><?= e($event['title']) ?></h3>
                    <p><?= e(substr($event['description'], 0, 130)) ?>...</p>
                    <div class="meta-row">
                        <span><?= e(date('M d, Y', strtotime($event['event_date']))) ?></span>
                        <span><?= e(date('g:i A', strtotime($event['event_time']))) ?></span>
                    </div>
                </div>
            </a>
        </article>
    <?php endforeach; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
