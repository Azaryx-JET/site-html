<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';

header('Content-Type: application/json; charset=utf-8');
http_response_code(501);
echo json_encode([
    'success' => false,
    'error' => 'Module OSINT à venir pour Sherlock, Maigret, Holehe et theHarvester.',
], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
