<?php

declare(strict_types=1);

require_once __DIR__ . '/functions.php';

require_login();

$vehicleType = (string) ($_GET['vehicle_type'] ?? 'car');
$latitude = (string) ($_GET['latitude'] ?? '');
$longitude = (string) ($_GET['longitude'] ?? '');
$radius = (float) ($_GET['radius_km'] ?? 20);
$results = [];
$error = '';

if ($latitude !== '' && $longitude !== '') {
    if (!is_numeric($latitude) || !is_numeric($longitude)) {
        $error = 'Latitude and longitude must be numeric.';
    } else {
        $lat = (float) $latitude;
        $lng = (float) $longitude;

        $stmt = db()->prepare('SELECT id, name, vehicle_type, phone, address, latitude, longitude FROM service_centers WHERE vehicle_type = ? OR vehicle_type = "both"');
        $stmt->execute([$vehicleType]);
        $centers = $stmt->fetchAll();

        foreach ($centers as $center) {
            $distance = haversine_km($lat, $lng, (float) $center['latitude'], (float) $center['longitude']);
            if ($distance <= $radius) {
                $center['distance_km'] = round($distance, 2);
                $results[] = $center;
            }
        }

        usort($results, static fn(array $a, array $b): int => $a['distance_km'] <=> $b['distance_km']);
    }
}

page_header('Service Search');
?>
<div class="card nav">
    <a class="btn btn-secondary" href="dashboard.php">Back to Dashboard</a>
</div>

<div class="card">
    <h2>Location-Based Service Search</h2>
    <p>Enter your coordinates and vehicle type. Distances are calculated in pure PHP using Haversine formula.</p>
    <?php if ($error): ?><p class="error"><?= e($error) ?></p><?php endif; ?>
    <form method="get">
        <label>Vehicle Type</label>
        <select name="vehicle_type" required>
            <option value="car" <?= $vehicleType === 'car' ? 'selected' : '' ?>>Car</option>
            <option value="bike" <?= $vehicleType === 'bike' ? 'selected' : '' ?>>Bike</option>
        </select>

        <div class="row">
            <div style="flex:1;min-width:180px;">
                <label>Latitude</label>
                <input type="text" name="latitude" value="<?= e($latitude) ?>" required>
            </div>
            <div style="flex:1;min-width:180px;">
                <label>Longitude</label>
                <input type="text" name="longitude" value="<?= e($longitude) ?>" required>
            </div>
            <div style="flex:1;min-width:180px;">
                <label>Radius (KM)</label>
                <input type="number" name="radius_km" min="1" step="1" value="<?= e((string) $radius) ?>" required>
            </div>
        </div>

        <p><button type="submit">Search</button></p>
    </form>
</div>

<?php if ($results): ?>
<div class="card">
    <h3>Nearby Service Centers</h3>
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Type</th>
                <th>Phone</th>
                <th>Distance (KM)</th>
                <th>Action</th>
                <th>Map</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($results as $center): ?>
            <tr>
                <td><?= e((string) $center['name']) ?></td>
                <td><?= e((string) $center['vehicle_type']) ?></td>
                <td><?= e((string) $center['phone']) ?></td>
                <td><?= e((string) $center['distance_km']) ?></td>
                <td><a href="service_detail.php?id=<?= (int) $center['id'] ?>">View</a></td>
                <td><a target="_blank" rel="noopener" href="<?= e(google_maps_url((float) $center['latitude'], (float) $center['longitude'])) ?>">Open Map</a></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php elseif ($latitude !== '' && $longitude !== '' && !$error): ?>
<div class="card"><p>No centers found in selected range.</p></div>
<?php endif; ?>
<?php page_footer(); ?>
