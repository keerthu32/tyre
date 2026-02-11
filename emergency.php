<?php

declare(strict_types=1);

require_once __DIR__ . '/functions.php';

require_login();

$vehicleType = (string) ($_POST['vehicle_type'] ?? 'car');
$latitude = (string) ($_POST['latitude'] ?? '');
$longitude = (string) ($_POST['longitude'] ?? '');
$nearest = null;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!is_numeric($latitude) || !is_numeric($longitude)) {
        $error = 'Latitude and longitude must be numeric.';
    } else {
        $lat = (float) $latitude;
        $lng = (float) $longitude;

        $stmt = db()->prepare('SELECT id, name, vehicle_type, phone, address, latitude, longitude FROM service_centers WHERE vehicle_type = ? OR vehicle_type = "both"');
        $stmt->execute([$vehicleType]);

        foreach ($stmt->fetchAll() as $center) {
            $distance = haversine_km($lat, $lng, (float) $center['latitude'], (float) $center['longitude']);
            if ($nearest === null || $distance < $nearest['distance_km']) {
                $center['distance_km'] = round($distance, 2);
                $nearest = $center;
            }
        }
    }
}

page_header('Emergency Assistance');
?>
<div class="card nav">
    <a class="btn btn-secondary" href="dashboard.php">Back to Dashboard</a>
</div>

<div class="card">
    <h2>Emergency Assistance Button</h2>
    <p>Submit your location to get the nearest matching service center immediately.</p>
    <?php if ($error): ?><p class="error"><?= e($error) ?></p><?php endif; ?>
    <form method="post">
        <label>Vehicle Type</label>
        <select name="vehicle_type" required>
            <option value="car" <?= $vehicleType === 'car' ? 'selected' : '' ?>>Car</option>
            <option value="bike" <?= $vehicleType === 'bike' ? 'selected' : '' ?>>Bike</option>
        </select>

        <label>Latitude</label>
        <input type="text" name="latitude" value="<?= e($latitude) ?>" required>

        <label>Longitude</label>
        <input type="text" name="longitude" value="<?= e($longitude) ?>" required>

        <p><button type="submit" class="btn-danger">Find Nearest Now</button></p>
    </form>
</div>

<?php if ($nearest): ?>
<div class="card">
    <h3>Nearest Service Center</h3>
    <p><strong>Name:</strong> <?= e((string) $nearest['name']) ?></p>
    <p><strong>Phone:</strong> <?= e((string) $nearest['phone']) ?></p>
    <p><strong>Address:</strong> <?= e((string) $nearest['address']) ?></p>
    <p><strong>Distance:</strong> <?= e((string) $nearest['distance_km']) ?> KM</p>
    <p><a class="btn" target="_blank" rel="noopener" href="<?= e(google_maps_url((float) $nearest['latitude'], (float) $nearest['longitude'])) ?>">Navigate with Google Maps</a></p>
</div>
<?php endif; ?>
<?php page_footer(); ?>
