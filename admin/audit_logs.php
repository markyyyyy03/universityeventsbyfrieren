<?php
$pageTitle = 'Audit Logs - University Events';
require_once __DIR__ . '/../includes/header.php';
require_role(['admin']);

$logs = $pdo->query(
    'SELECT audit_logs.*, users.name AS user_name
     FROM audit_logs
     LEFT JOIN users ON users.id = audit_logs.user_id
     ORDER BY audit_logs.created_at DESC
     LIMIT 150'
)->fetchAll();
?>

<div class="dashboard-layout">
    <?php require_once __DIR__ . '/../includes/sidebar.php'; ?>
    <section class="dashboard-main">
        <div class="section-heading">
            <div>
                <span class="eyebrow">Admin</span>
                <h1>Audit Logs</h1>
            </div>
        </div>
        <section class="table-card">
            <table>
                <thead><tr><th>User</th><th>Action</th><th>Details</th><th>IP</th><th>Date</th></tr></thead>
                <tbody>
                <?php foreach ($logs as $log): ?>
                    <tr>
                        <td><?= e($log['user_name'] ?? 'System') ?></td>
                        <td><strong><?= e($log['action']) ?></strong></td>
                        <td><?= e($log['details']) ?></td>
                        <td><?= e($log['ip_address']) ?></td>
                        <td><?= e(date('M d, Y g:i A', strtotime($log['created_at']))) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </section>
    </section>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

