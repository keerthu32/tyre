<?php

declare(strict_types=1);

require_once __DIR__ . '/config.php';

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $path): void
{
    header('Location: ' . $path);
    exit;
}

function current_user(): ?array
{
    start_session();

    if (!isset($_SESSION['user_id'])) {
        return null;
    }

    $stmt = db()->prepare('SELECT id, name, email, is_admin FROM users WHERE id = ? LIMIT 1');
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();

    return $user ?: null;
}

function require_login(): array
{
    $user = current_user();
    if (!$user) {
        redirect('login.php');
    }
    return $user;
}

function require_admin(): array
{
    $user = require_login();
    if ((int) $user['is_admin'] !== 1) {
        redirect('dashboard.php');
    }
    return $user;
}

function haversine_km(float $lat1, float $lng1, float $lat2, float $lng2): float
{
    $earthRadius = 6371.0;
    $dLat = deg2rad($lat2 - $lat1);
    $dLng = deg2rad($lng2 - $lng1);

    $a = sin($dLat / 2) ** 2
        + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLng / 2) ** 2;

    $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

    return $earthRadius * $c;
}


function google_maps_url(float $lat, float $lng): string
{
    return 'https://www.google.com/maps?q=' . rawurlencode((string) $lat . ',' . (string) $lng);
}

function page_header(string $title): void
{
    echo '<!DOCTYPE html><html><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">';
    echo '<title>' . e($title) . '</title>';
    echo '<style>';
    echo 'body{font-family:Arial,sans-serif;background:#f6f7fb;margin:0;}';
    echo '.wrap{max-width:960px;margin:24px auto;padding:0 12px;}';
    echo '.card{background:#fff;padding:16px;border-radius:10px;box-shadow:0 1px 3px rgba(0,0,0,.1);margin-bottom:16px;}';
    echo '.row{display:flex;gap:10px;flex-wrap:wrap;}';
    echo 'input,select,textarea{width:100%;padding:8px;border:1px solid #ccc;border-radius:6px;}';
    echo 'label{display:block;margin:8px 0 4px;}';
    echo 'button,.btn{display:inline-block;background:#1e4ed8;color:#fff;padding:8px 12px;border-radius:6px;border:none;text-decoration:none;cursor:pointer;}';
    echo '.btn-secondary{background:#4b5563;}';
    echo '.btn-danger{background:#b91c1c;}';
    echo '.nav a{margin-right:10px;}';
    echo '.error{color:#b91c1c;font-size:14px;}';
    echo '.success{color:#166534;font-size:14px;}';
    echo 'table{width:100%;border-collapse:collapse;}th,td{padding:8px;border-bottom:1px solid #e5e7eb;text-align:left;}';
    echo '</style></head><body><div class="wrap">';
}

function page_footer(): void
{
    echo '</div></body></html>';
}
