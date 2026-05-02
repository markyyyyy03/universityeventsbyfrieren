<?php require_once __DIR__ . '/config.php'; ?>
<?php require_once __DIR__ . '/functions.php'; ?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle ?? APP_NAME) ?></title>
    <script>
        (() => {
            const savedTheme = localStorage.getItem('theme');
            const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            document.documentElement.dataset.theme = savedTheme || (prefersDark ? 'dark' : 'light');
        })();
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= url('assets/css/style.css') ?>">
</head>
<body>
<header class="topbar glass">
    <a class="brand" href="<?= url('index.php') ?>">
        <span class="brand-mark"></span>
        <span><?= APP_NAME ?></span>
    </a>
    <button class="nav-toggle" type="button" aria-label="Toggle navigation">Menu</button>
    <nav class="nav">
        <a href="<?= url('index.php') ?>">Events</a>
        <a href="<?= url('gallery.php') ?>">Gallery</a>
        <button class="theme-toggle" type="button" aria-label="Switch to dark mode" title="Toggle theme">
            <span class="theme-toggle-icon" aria-hidden="true"></span>
        </button>
        <?php if (is_logged_in()): ?>
            <a href="<?= url('dashboard.php') ?>">Dashboard</a>
            <a class="pill-link" href="<?= url('logout.php') ?>">Logout</a>
        <?php else: ?>
            <a class="pill-link" href="<?= url('login.php') ?>">Login</a>
        <?php endif; ?>
    </nav>
</header>
<main class="page-shell">
