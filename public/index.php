<?php

require_once __DIR__ . '/../app/core/autoload.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../app/routes.php';

exit;
