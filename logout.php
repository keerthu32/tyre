<?php

declare(strict_types=1);

require_once __DIR__ . '/functions.php';

start_session();
session_unset();
session_destroy();
redirect('login.php');
