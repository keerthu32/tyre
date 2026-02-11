<?php

declare(strict_types=1);

require_once __DIR__ . '/functions.php';

$user = current_user();
if ($user) {
    redirect('dashboard.php');
}

redirect('login.php');
