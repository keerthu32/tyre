<?php

declare(strict_types=1);

require_once __DIR__ . '/functions.php';

require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['complaint_id'], $_POST['status'])) {
    $complaintId = (int) $_POST['complaint_id'];
    $status = (string) $_POST['status'];
    $allowed = ['open', 'in_progress', 'resolved'];

    if (in_array($status, $allowed, true)) {
        $stmt = db()->prepare('UPDATE complaints SET status = ? WHERE id = ?');
        $stmt->execute([$status, $complaintId]);
    }
}

$users = db()->query('SELECT COUNT(*) AS cnt FROM users')->fetch();
$centers = db()->query('SELECT COUNT(*) AS cnt FROM service_centers')->fetch();
$openComplaints = db()->query("SELECT COUNT(*) AS cnt FROM complaints WHERE status != 'resolved'")->fetch();

$list = db()->query('SELECT c.id, u.name AS user_name, c.subject, c.status, c.created_at FROM complaints c INNER JOIN users u ON u.id = c.user_id ORDER BY c.id DESC')->fetchAll();

page_header('Admin Panel');
?>
<div class="card nav">
    <a class="btn btn-secondary" href="dashboard.php">Back to Dashboard</a>
</div>

<div class="card">
    <h2>Admin Dashboard</h2>
    <div class="row">
        <div class="card" style="flex:1;min-width:180px;"><strong>Total Users:</strong> <?= (int) $users['cnt'] ?></div>
        <div class="card" style="flex:1;min-width:180px;"><strong>Service Centers:</strong> <?= (int) $centers['cnt'] ?></div>
        <div class="card" style="flex:1;min-width:180px;"><strong>Open Complaints:</strong> <?= (int) $openComplaints['cnt'] ?></div>
    </div>
</div>

<div class="card">
    <h3>Complaint Monitoring</h3>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>User</th>
                <th>Subject</th>
                <th>Status</th>
                <th>Created</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($list as $row): ?>
            <tr>
                <td><?= (int) $row['id'] ?></td>
                <td><?= e((string) $row['user_name']) ?></td>
                <td><?= e((string) $row['subject']) ?></td>
                <td><?= e((string) $row['status']) ?></td>
                <td><?= e((string) $row['created_at']) ?></td>
                <td>
                    <form method="post">
                        <input type="hidden" name="complaint_id" value="<?= (int) $row['id'] ?>">
                        <select name="status">
                            <option value="open">Open</option>
                            <option value="in_progress">In Progress</option>
                            <option value="resolved">Resolved</option>
                        </select>
                        <button type="submit">Update</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php page_footer(); ?>
