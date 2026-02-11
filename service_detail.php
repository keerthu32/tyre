<?php

declare(strict_types=1);

require_once __DIR__ . '/functions.php';

require_login();
$id = (int) ($_GET['id'] ?? 0);

$stmt = db()->prepare('SELECT id, name, vehicle_type, phone, address, latitude, longitude FROM service_centers WHERE id = ? LIMIT 1');
$stmt->execute([$id]);
$center = $stmt->fetch();

page_header('Service Center Details');
?>
<div class="card nav">
    <a class="btn btn-secondary" href="services.php">Back to Search</a>
</div>

<div class="card">
<?php if (!$center): ?>
    <p class="error">Service center not found.</p>
<?php else: ?>
    <h2><?= e((string) $center['name']) ?></h2>
    <p><strong>Vehicle Type:</strong> <?= e((string) $center['vehicle_type']) ?></p>
    <p><strong>Contact:</strong> <?= e((string) $center['phone']) ?></p>
    <p><strong>Address:</strong> <?= e((string) $center['address']) ?></p>
    <p><strong>Coordinates:</strong> <?= e((string) $center['latitude']) ?>, <?= e((string) $center['longitude']) ?></p>
    <p><a class="btn" target="_blank" rel="noopener" href="<?= e(google_maps_url((float) $center['latitude'], (float) $center['longitude'])) ?>">Open in Google Maps</a></p>
    <iframe
        title="Google Map Location"
        src="https://www.google.com/maps?q=<?= e((string) $center['latitude']) ?>,<?= e((string) $center['longitude']) ?>&output=embed"
        width="100%"
        height="320"
        style="border:0;border-radius:8px;"
        loading="lazy"
        referrerpolicy="no-referrer-when-downgrade"></iframe>
<?php endif; ?>
</div>
<?php page_footer(); ?>
