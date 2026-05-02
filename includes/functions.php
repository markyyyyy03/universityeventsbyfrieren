<?php
declare(strict_types=1);

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function url(string $path = ''): string
{
    return rtrim(BASE_URL, '/') . '/' . ltrim($path, '/');
}

function redirect(string $path): void
{
    header('Location: ' . url($path));
    exit;
}

function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function is_logged_in(): bool
{
    return current_user() !== null;
}

function require_login(): void
{
    if (!is_logged_in()) {
        redirect('login.php');
    }
}

function require_role(array $roles): void
{
    require_login();
    if (!in_array(current_user()['role'], $roles, true)) {
        http_response_code(403);
        exit('Access denied.');
    }
}

function log_action(PDO $pdo, string $action, ?string $details = null): void
{
    $userId = current_user()['id'] ?? null;
    $ip = $_SERVER['REMOTE_ADDR'] ?? null;
    $stmt = $pdo->prepare('INSERT INTO audit_logs (user_id, action, details, ip_address) VALUES (?, ?, ?, ?)');
    $stmt->execute([$userId, $action, $details, $ip]);
}

function upload_gallery_images(array $files, int $eventId, int $userId, PDO $pdo): int
{
    if (!is_dir(UPLOAD_DIR)) {
        mkdir(UPLOAD_DIR, 0775, true);
    }

    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    $count = 0;

    foreach ($files['tmp_name'] as $index => $tmpName) {
        if (($files['error'][$index] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            continue;
        }

        $mime = mime_content_type($tmpName);
        if (!isset($allowed[$mime])) {
            continue;
        }

        $filename = 'event-' . $eventId . '-' . bin2hex(random_bytes(8)) . '.' . $allowed[$mime];
        $target = UPLOAD_DIR . '/' . $filename;

        if (move_uploaded_file($tmpName, $target)) {
            $stmt = $pdo->prepare('INSERT INTO event_gallery (event_id, uploaded_by, image_path) VALUES (?, ?, ?)');
            $stmt->execute([$eventId, $userId, $filename]);
            $count++;
        }
    }

    return $count;
}

function event_image(?string $filename): string
{
    if ($filename) {
        return UPLOAD_URL . '/' . rawurlencode($filename);
    }

    return url('assets/img/event-placeholder.svg');
}

