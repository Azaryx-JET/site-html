<?php

declare(strict_types=1);

require_once __DIR__ . '/helpers.php';

start_secure_session();

function is_authenticated(): bool
{
    return !empty($_SESSION['auth']);
}

function require_auth(bool $json = false): void
{
    if (is_authenticated()) {
        return;
    }

    if ($json) {
        json_response(['success' => false, 'error' => 'Authentification requise.'], 401);
    }

    redirect('/index.php');
}

$isApiRequest = str_contains((string) ($_SERVER['SCRIPT_NAME'] ?? ''), '/api/');
require_auth($isApiRequest);
