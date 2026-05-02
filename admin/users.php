<?php
$pageTitle = 'Manage Users - University Events';
require_once __DIR__ . '/../includes/header.php';
require_role(['admin']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($_POST['id'])) {
        $params = [trim($_POST['name']), trim($_POST['email']), $_POST['role'], trim($_POST['organization']), $_POST['status']];
        $sql = 'UPDATE users SET name = ?, email = ?, role = ?, organization = ?, status = ?';
        if (!empty($_POST['password'])) {
            $sql .= ', password = ?';
            $params[] = password_hash($_POST['password'], PASSWORD_DEFAULT);
        }
        $sql .= ' WHERE id = ?';
        $params[] = (int) $_POST['id'];
        $pdo->prepare($sql)->execute($params);
        log_action($pdo, 'update_user', $_POST['email']);
    } else {
        $stmt = $pdo->prepare('INSERT INTO users (name, email, password, role, organization, status) VALUES (?, ?, ?, ?, ?, ?)');
        $stmt->execute([
            trim($_POST['name']),
            trim($_POST['email']),
            password_hash($_POST['password'], PASSWORD_DEFAULT),
            $_POST['role'],
            trim($_POST['organization']),
            $_POST['status'],
        ]);
        log_action($pdo, 'create_user', $_POST['email']);
    }
    redirect('admin/users.php');
}

$editing = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM users WHERE id = ?');
    $stmt->execute([(int) $_GET['edit']]);
    $editing = $stmt->fetch();
}
$users = $pdo->query('SELECT * FROM users ORDER BY created_at DESC')->fetchAll();
?>

<div class="dashboard-layout">
    <?php require_once __DIR__ . '/../includes/sidebar.php'; ?>
    <section class="dashboard-main two-column">
        <form class="content-panel form-panel" method="post">
            <span class="eyebrow">Admin</span>
            <h1><?= $editing ? 'Edit User' : 'Add User' ?></h1>
            <input type="hidden" name="id" value="<?= e($editing['id'] ?? '') ?>">
            <label>Name <input name="name" required value="<?= e($editing['name'] ?? '') ?>"></label>
            <label>Email <input type="email" name="email" required value="<?= e($editing['email'] ?? '') ?>"></label>
            <label>Password <input type="password" name="password" <?= $editing ? '' : 'required' ?> placeholder="<?= $editing ? 'Leave blank to keep current' : '' ?>"></label>
            <label>Organization <input name="organization" value="<?= e($editing['organization'] ?? '') ?>"></label>
            <div class="form-grid">
                <label>Role
                    <select name="role">
                        <?php foreach (['officer', 'staff', 'admin'] as $role): ?>
                            <option value="<?= $role ?>" <?= ($editing['role'] ?? 'officer') === $role ? 'selected' : '' ?>><?= ucfirst($role) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label>Status
                    <select name="status">
                        <?php foreach (['active', 'disabled'] as $status): ?>
                            <option value="<?= $status ?>" <?= ($editing['status'] ?? 'active') === $status ? 'selected' : '' ?>><?= ucfirst($status) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
            </div>
            <button class="button" type="submit"><?= $editing ? 'Save User' : 'Create User' ?></button>
        </form>

        <section class="table-card">
            <table>
                <thead><tr><th>Name</th><th>Role</th><th>Status</th><th></th></tr></thead>
                <tbody>
                <?php foreach ($users as $user): ?>
                    <tr>
                        <td><strong><?= e($user['name']) ?></strong><small><?= e($user['email']) ?></small></td>
                        <td><?= e(ucfirst($user['role'])) ?></td>
                        <td><span class="status <?= e($user['status']) ?>"><?= e($user['status']) ?></span></td>
                        <td><a class="text-link" href="<?= url('admin/users.php?edit=' . $user['id']) ?>">Edit</a></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </section>
    </section>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

