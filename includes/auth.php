<?php

declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require_once __DIR__ . '/helpers.php';

if (empty($_SESSION['auth'])) {
    redirect('/index.php');
}
