<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';

$file = rawurldecode((string) ($_GET['file'] ?? ''));
$path = safe_download_path($file);

if ($path === null) {
    http_response_code(404);
    echo 'Fichier introuvable.';
    exit;
}

header('Content-Type: text/plain; charset=utf-8');
header('Content-Disposition: inline; filename="' . basename($path) . '"');
header('Content-Length: ' . filesize($path));
readfile($path);
