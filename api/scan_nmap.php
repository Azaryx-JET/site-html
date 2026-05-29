<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';

header('Content-Type: application/json; charset=utf-8');

function json_response(array $payload, int $status = 200): never
{
    http_response_code($status);
    echo json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(['success' => false, 'error' => 'Méthode non autorisée.'], 405);
}

$config = load_config();
$targetInput = (string) ($_POST['target'] ?? '');
$mode = (string) ($_POST['mode'] ?? 'quick');

[$isValid, $targetOrError] = validate_scan_target($targetInput, $config);
if (!$isValid) {
    json_response(['success' => false, 'error' => $targetOrError], 400);
}

$target = $targetOrError;
$allowedModes = [
    'quick' => ['label' => 'quick', 'args' => '-Pn --top-ports 100'],
    'full' => ['label' => 'full', 'args' => '-Pn -sV --top-ports 1000'],
];

if (!array_key_exists($mode, $allowedModes)) {
    json_response(['success' => false, 'error' => 'Mode de scan invalide.'], 400);
}

$nmapPath = trim((string) shell_exec('command -v nmap 2>/dev/null'));
if ($nmapPath === '') {
    json_response(['success' => false, 'error' => 'nmap est introuvable sur le serveur. Installez-le avant de lancer un scan.'], 500);
}

$timeout = max(5, min(300, (int) ($config['scan_timeout'] ?? 60)));
$command = sprintf(
    'timeout %d %s %s %s 2>&1',
    $timeout,
    escapeshellcmd($nmapPath),
    $allowedModes[$mode]['args'],
    escapeshellarg($target)
);

$output = [];
$returnCode = 0;
exec($command, $output, $returnCode);
$textOutput = implode("\n", $output);

$filename = safe_filename('scan', 'nmap_' . $allowedModes[$mode]['label'], $target, 'txt');
$relativeFile = 'scans/' . $filename;
$absoluteFile = CYBERHUB_ROOT . '/' . $relativeFile;
$report = "CyberHub Nmap Scan\n";
$report .= "==================\n";
$report .= 'Date UTC: ' . gmdate('c') . "\n";
$report .= 'Target: ' . $target . "\n";
$report .= 'Mode: ' . $mode . "\n";
$report .= 'Return code: ' . $returnCode . "\n\n";
$report .= $textOutput . "\n";

if (!is_dir(dirname($absoluteFile))) {
    mkdir(dirname($absoluteFile), 0750, true);
}

file_put_contents($absoluteFile, $report);

$entry = [
    'date' => gmdate('c'),
    'tool' => 'nmap',
    'mode' => $mode,
    'target' => $target,
    'file' => $relativeFile,
    'return_code' => $returnCode,
];
append_scan_index($entry);

json_response([
    'success' => $returnCode === 0,
    'tool' => 'nmap',
    'target' => $target,
    'mode' => $mode,
    'output' => $textOutput,
    'file' => $relativeFile,
    'return_code' => $returnCode,
]);
