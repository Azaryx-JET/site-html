<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';

json_response([
    'success' => false,
    'error' => 'Module httpx à venir. La vérification command -v httpx sera ajoutée avant exécution.',
], 501);
