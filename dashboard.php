<?php

declare(strict_types=1);

require_once __DIR__ . '/functions.php';

$user = require_login();

page_header('Dashboard');
?>
<div class="card nav">
    <strong>Welcome, <?= e((string) $user['name']) ?></strong>
    <div style="margin-top:10px;">
        <a class="btn" href="services.php">Find Service Centers</a>
        <a class="btn" href="emergency.php">Emergency Assistance</a>
        <a class="btn" href="complaints.php">Complaint Management</a>
        <?php if ((int) $user['is_admin'] === 1): ?>
            <a class="btn btn-secondary" href="admin.php">Admin Panel</a>
        <?php endif; ?>
        <a class="btn btn-danger" href="logout.php">Logout</a>
    </div>
</div>

<div class="card">
    <h3>Main Objective</h3>
    <p>Find and contact nearby car and bike service centers quickly, especially during emergencies.</p>
</div>
<?php page_footer(); ?>
