<?php
$pageTitle = 'Review Proposals - University Events';
require_once __DIR__ . '/../includes/header.php';
require_role(['staff']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $proposalId = (int) $_POST['proposal_id'];
    $decision = $_POST['decision'] === 'approved' ? 'approved' : 'rejected';
    $remarks = trim($_POST['remarks'] ?? '');

    $stmt = $pdo->prepare('SELECT * FROM event_proposals WHERE id = ?');
    $stmt->execute([$proposalId]);
    $proposal = $stmt->fetch();

    if ($proposal) {
        $stmt = $pdo->prepare('UPDATE event_proposals SET status = ?, remarks = ?, reviewed_by = ?, reviewed_at = NOW() WHERE id = ?');
        $stmt->execute([$decision, $remarks, current_user()['id'], $proposalId]);

        if ($decision === 'approved') {
            $eventStmt = $pdo->prepare(
                'INSERT INTO events (category_id, title, description, venue, event_date, event_time, status, created_by)
                 VALUES (?, ?, ?, ?, ?, ?, "published", ?)'
            );
            $eventStmt->execute([
                $proposal['category_id'],
                $proposal['title'],
                $proposal['description'],
                $proposal['venue'],
                $proposal['proposed_date'],
                $proposal['proposed_time'],
                current_user()['id'],
            ]);
        }

        log_action($pdo, 'review_proposal', $decision . ': ' . $proposal['title']);
    }

    redirect('staff/review_proposals.php');
}

$proposals = $pdo->query(
    'SELECT event_proposals.*, users.name AS officer_name, categories.name AS category_name
     FROM event_proposals
     JOIN users ON users.id = event_proposals.officer_id
     LEFT JOIN categories ON categories.id = event_proposals.category_id
     ORDER BY event_proposals.created_at DESC'
)->fetchAll();
?>

<div class="dashboard-layout">
    <?php require_once __DIR__ . '/../includes/sidebar.php'; ?>
    <section class="dashboard-main">
        <div class="section-heading">
            <div>
                <span class="eyebrow">OSA / IT Office</span>
                <h1>Review Event Proposals</h1>
            </div>
        </div>
        <div class="table-card">
            <table>
                <thead><tr><th>Event</th><th>Officer</th><th>Date</th><th>Status</th><th>Action</th></tr></thead>
                <tbody>
                <?php foreach ($proposals as $proposal): ?>
                    <tr>
                        <td><strong><?= e($proposal['title']) ?></strong><small><?= e($proposal['category_name'] ?? 'General') ?></small></td>
                        <td><?= e($proposal['officer_name']) ?></td>
                        <td><?= e(date('M d, Y', strtotime($proposal['proposed_date']))) ?></td>
                        <td><span class="status <?= e($proposal['status']) ?>"><?= e($proposal['status']) ?></span></td>
                        <td>
                            <?php if ($proposal['status'] === 'pending'): ?>
                                <form class="inline-form" method="post">
                                    <input type="hidden" name="proposal_id" value="<?= $proposal['id'] ?>">
                                    <input name="remarks" placeholder="Remarks">
                                    <button class="mini approve" name="decision" value="approved">Approve</button>
                                    <button class="mini reject" name="decision" value="rejected">Reject</button>
                                </form>
                            <?php else: ?>
                                <small><?= e($proposal['remarks'] ?: 'Reviewed') ?></small>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

