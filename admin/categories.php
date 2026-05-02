<?php
$pageTitle = 'Manage Categories - University Events';
require_once __DIR__ . '/../includes/header.php';
require_role(['admin']);

if (isset($_GET['delete'])) {
    $pdo->prepare('DELETE FROM categories WHERE id = ?')->execute([(int) $_GET['delete']]);
    log_action($pdo, 'delete_category', 'Category #' . (int) $_GET['delete']);
    redirect('admin/categories.php');
}

$editing = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM categories WHERE id = ?');
    $stmt->execute([(int) $_GET['edit']]);
    $editing = $stmt->fetch();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($_POST['id'])) {
        $stmt = $pdo->prepare('UPDATE categories SET name = ?, description = ?, color = ? WHERE id = ?');
        $stmt->execute([trim($_POST['name']), trim($_POST['description']), $_POST['color'], (int) $_POST['id']]);
        log_action($pdo, 'update_category', $_POST['name']);
    } else {
        $stmt = $pdo->prepare('INSERT INTO categories (name, description, color) VALUES (?, ?, ?)');
        $stmt->execute([trim($_POST['name']), trim($_POST['description']), $_POST['color']]);
        log_action($pdo, 'create_category', $_POST['name']);
    }
    redirect('admin/categories.php');
}

$categories = $pdo->query('SELECT * FROM categories ORDER BY name')->fetchAll();
?>

<div class="dashboard-layout">
    <?php require_once __DIR__ . '/../includes/sidebar.php'; ?>
    <section class="dashboard-main two-column">
        <form class="content-panel form-panel" method="post">
            <span class="eyebrow">Admin</span>
            <h1><?= $editing ? 'Edit Category' : 'Add Category' ?></h1>
            <input type="hidden" name="id" value="<?= e($editing['id'] ?? '') ?>">
            <label>Name <input name="name" required value="<?= e($editing['name'] ?? '') ?>"></label>
            <label>Description <textarea name="description" rows="4"><?= e($editing['description'] ?? '') ?></textarea></label>
            <label>Accent Color <input type="color" name="color" value="<?= e($editing['color'] ?? '#7c9cff') ?>"></label>
            <button class="button" type="submit"><?= $editing ? 'Save Category' : 'Create Category' ?></button>
        </form>

        <section class="content-panel">
            <h2>Categories</h2>
            <div class="stack-list">
                <?php foreach ($categories as $category): ?>
                    <article class="list-card">
                        <span class="color-dot" style="background: <?= e($category['color']) ?>"></span>
                        <strong><?= e($category['name']) ?></strong>
                        <p><?= e($category['description']) ?></p>
                        <div class="action-row tight">
                            <a class="text-link" href="<?= url('admin/categories.php?edit=' . $category['id']) ?>">Edit</a>
                            <a class="text-link danger" href="<?= url('admin/categories.php?delete=' . $category['id']) ?>" data-confirm="Delete this category?">Delete</a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>
    </section>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

