<?php

declare(strict_types=1);

require_once __DIR__ . '/functions.php';

$user = require_login();
$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $subject = trim((string) ($_POST['subject'] ?? ''));
    $details = trim((string) ($_POST['details'] ?? ''));
    $serviceCenterId = (int) ($_POST['service_center_id'] ?? 0);

    if ($subject === '') {
        $errors[] = 'Subject is required.';
    }

    if (strlen($details) < 10) {
        $errors[] = 'Details must be at least 10 characters.';
    }

    if (!$errors) {
        $stmt = db()->prepare('INSERT INTO complaints (user_id, service_center_id, subject, details) VALUES (?, ?, ?, ?)');
        $stmt->execute([(int) $user['id'], $serviceCenterId ?: null, $subject, $details]);
        $success = 'Complaint submitted successfully.';
    }
}

$centers = db()->query('SELECT id, name FROM service_centers ORDER BY name')->fetchAll();
$listStmt = db()->prepare('SELECT c.id, c.subject, c.status, c.created_at, s.name AS center_name FROM complaints c LEFT JOIN service_centers s ON s.id = c.service_center_id WHERE c.user_id = ? ORDER BY c.id DESC');
$listStmt->execute([(int) $user['id']]);
$complaints = $listStmt->fetchAll();

page_header('Complaint Management');
?>
<div class="card nav">
    <a class="btn btn-secondary" href="dashboard.php">Back to Dashboard</a>
</div>

<div class="card">
    <h2>Submit Complaint</h2>
    <?php foreach ($errors as $error): ?>
        <p class="error"><?= e($error) ?></p>
    <?php endforeach; ?>
    <?php if ($success): ?><p class="success"><?= e($success) ?></p><?php endif; ?>
    <form method="post">
        <label>Service Center (optional)</label>
        <select name="service_center_id">
            <option value="0">Select center</option>
            <?php foreach ($centers as $center): ?>
                <option value="<?= (int) $center['id'] ?>"><?= e((string) $center['name']) ?></option>
            <?php endforeach; ?>
        </select>

        <label>Subject</label>
        <input type="text" name="subject" required>

        <label>Details</label>
        <textarea name="details" rows="4" required></textarea>

        <p><button type="submit">Submit Complaint</button></p>
    </form>
</div>

<div class="card">
    <h3>Your Complaints</h3>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Subject</th>
                <th>Service Center</th>
                <th>Status</th>
                <th>Created</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($complaints as $complaint): ?>
            <tr>
                <td><?= (int) $complaint['id'] ?></td>
                <td><?= e((string) $complaint['subject']) ?></td>
                <td><?= e((string) ($complaint['center_name'] ?? 'N/A')) ?></td>
                <td><?= e((string) $complaint['status']) ?></td>
                <td><?= e((string) $complaint['created_at']) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php page_footer(); ?>
