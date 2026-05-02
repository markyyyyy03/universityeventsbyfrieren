<?php
$pageTitle = 'Login - University Events';
require_once __DIR__ . '/includes/header.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND status = 'active'");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user'] = [
            'id' => (int) $user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'role' => $user['role'],
        ];
        log_action($pdo, 'login', $email);
        redirect('dashboard.php');
    }

    $error = 'Invalid email or password.';
}
?>

<section class="auth-wrap">
    <form class="auth-card glass" method="post">
        <span class="eyebrow">Secure access</span>
        <h1>Welcome back</h1>
        <?php if ($error): ?><p class="alert"><?= e($error) ?></p><?php endif; ?>
        <label>Email
            <input type="email" name="email" required placeholder="admin@university.test">
        </label>
        <label>Password
            <input type="password" name="password" required placeholder="password">
        </label>
        <button class="button" type="submit">Sign In</button>
    </form>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

