<?php

declare(strict_types=1);

const CYBERHUB_ROOT = __DIR__ . '/..';

/**
 * Charge la configuration applicative depuis data/config.json.
 * Les valeurs par défaut gardent CyberHub en mode local-only si le fichier est absent ou invalide.
 */
function load_config(): array
{
    $defaults = [
        'app_name' => 'CyberHub',
        'password_hash' => '',
        'local_only' => true,
        'allowed_domains' => ['localhost'],
        'scan_timeout' => 60,
    ];

    $path = CYBERHUB_ROOT . '/data/config.json';
    if (!is_file($path)) {
        return $defaults;
    }

    $json = file_get_contents($path);
    $config = json_decode($json ?: '', true);

    if (!is_array($config)) {
        return $defaults;
    }

    return array_replace($defaults, $config);
}

/** Échappement HTML systématique pour tout contenu dynamique affiché. */
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}


function start_secure_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Strict',
    ]);

    session_start();
}


function csrf_token(): string
{
    start_secure_session();

    if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function verify_csrf_token(string $token): bool
{
    start_secure_session();

    return isset($_SESSION['csrf_token'])
        && is_string($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}

function redirect(string $path): never
{
    header('Location: ' . $path);
    exit;
}

function json_response(array $payload, int $status = 200): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    exit;
}

function forbidden_chars_present(string $value): bool
{
    return preg_match('/[;&|`$><]/', $value) === 1;
}

function command_exists(string $command): bool
{
    if (!preg_match('/^[a-zA-Z0-9._-]+$/', $command)) {
        return false;
    }

    return trim((string) shell_exec('command -v ' . escapeshellarg($command) . ' 2>/dev/null')) !== '';
}

function is_private_ip(string $ip): bool
{
    if (!filter_var($ip, FILTER_VALIDATE_IP)) {
        return false;
    }

    if ($ip === '127.0.0.1' || $ip === '::1') {
        return true;
    }

    return filter_var(
        $ip,
        FILTER_VALIDATE_IP,
        FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE
    ) === false;
}

function cidr_to_range(string $cidr): ?array
{
    if (!preg_match('/^([0-9]{1,3}(?:\.[0-9]{1,3}){3})\/(\d{1,2})$/', $cidr, $matches)) {
        return null;
    }

    $ip = $matches[1];
    $prefix = (int) $matches[2];

    if (!filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4) || $prefix < 0 || $prefix > 32) {
        return null;
    }

    $ipLong = ip2long($ip);
    if ($ipLong === false) {
        return null;
    }

    $mask = $prefix === 0 ? 0 : ((-1 << (32 - $prefix)) & 0xffffffff);
    $network = $ipLong & $mask;
    $broadcast = $network | (~$mask & 0xffffffff);

    return [long2ip($network), long2ip($broadcast), $prefix];
}

function is_local_cidr(string $target): bool
{
    $range = cidr_to_range($target);
    if ($range === null) {
        return false;
    }

    [$network, $broadcast, $prefix] = $range;

    // Garde-fou volontaire : pas de réseau plus large qu'un /24 en v1.
    if ($prefix < 24) {
        return false;
    }

    return is_private_ip($network) && is_private_ip($broadcast);
}

function is_allowed_domain(string $target, array $config): bool
{
    $host = strtolower(rtrim($target, '.'));
    $allowed = array_map(static fn ($domain) => strtolower((string) $domain), $config['allowed_domains'] ?? []);

    return in_array($host, $allowed, true);
}

/**
 * Valide une cible de scan sans jamais accepter de commande libre.
 * En mode local_only, seules les IP privées/locales, CIDR privés /24+ ou domaines explicitement listés sont acceptés.
 */
function validate_scan_target(string $target, array $config): array
{
    $target = trim($target);

    if ($target === '') {
        return [false, 'La cible est obligatoire.'];
    }

    if (strlen($target) > 253) {
        return [false, 'La cible est trop longue.'];
    }

    if (forbidden_chars_present($target)) {
        return [false, 'Caractères interdits détectés.'];
    }

    if (preg_match('/\s/', $target)) {
        return [false, 'Les espaces ne sont pas autorisés dans la cible.'];
    }

    if (filter_var($target, FILTER_VALIDATE_IP)) {
        if (($config['local_only'] ?? true) && !is_private_ip($target)) {
            return [false, 'Mode local only : seules les adresses privées/locales sont autorisées.'];
        }

        return [true, $target];
    }

    if (str_contains($target, '/')) {
        if (is_local_cidr($target)) {
            return [true, $target];
        }

        return [false, 'CIDR refusé : utilisez un réseau local privé en /24 ou plus petit.'];
    }

    if (!preg_match('/^(?=.{1,253}$)([a-zA-Z0-9](?:[a-zA-Z0-9-]{0,61}[a-zA-Z0-9])?\.)*[a-zA-Z0-9](?:[a-zA-Z0-9-]{0,61}[a-zA-Z0-9])?$/', $target)) {
        return [false, 'Format de domaine invalide.'];
    }

    if (($config['local_only'] ?? true) && !is_allowed_domain($target, $config)) {
        return [false, 'Domaine refusé en mode local only. Ajoutez-le dans data/config.json si vous êtes autorisé.'];
    }

    return [true, strtolower($target)];
}

function safe_filename(string $prefix, string $tool, string $target, string $extension = 'txt'): string
{
    $safeTarget = preg_replace('/[^a-zA-Z0-9._-]+/', '_', $target);
    $safeTarget = trim((string) $safeTarget, '._-');
    $safeTarget = $safeTarget !== '' ? substr($safeTarget, 0, 80) : 'target';

    return sprintf(
        '%s_%s_%s_%s.%s',
        $prefix,
        $tool,
        gmdate('Ymd_His'),
        $safeTarget,
        $extension
    );
}

function append_scan_index(array $entry): void
{
    $path = CYBERHUB_ROOT . '/data/scans.json';
    $items = [];

    if (is_file($path)) {
        $decoded = json_decode(file_get_contents($path) ?: '[]', true);
        if (is_array($decoded)) {
            $items = $decoded;
        }
    }

    array_unshift($items, $entry);
    file_put_contents($path, json_encode($items, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE), LOCK_EX);
}

function get_scan_index(): array
{
    $path = CYBERHUB_ROOT . '/data/scans.json';
    if (!is_file($path)) {
        return [];
    }

    $decoded = json_decode(file_get_contents($path) ?: '[]', true);
    if (!is_array($decoded)) {
        return [];
    }

    return array_values(array_filter($decoded, static fn ($entry) => is_array($entry)));
}

function list_result_files(): array
{
    $directories = [
        'scans' => CYBERHUB_ROOT . '/scans',
        'reports' => CYBERHUB_ROOT . '/reports',
    ];
    $files = [];

    foreach ($directories as $type => $directory) {
        if (!is_dir($directory)) {
            continue;
        }

        foreach (glob($directory . '/*') ?: [] as $file) {
            if (!is_file($file) || basename($file) === '.htaccess' || basename($file) === '.gitkeep') {
                continue;
            }

            $relative = $type . '/' . basename($file);
            $files[] = [
                'type' => $type,
                'name' => basename($file),
                'path' => $relative,
                'date' => filemtime($file) ?: 0,
                'size' => filesize($file) ?: 0,
            ];
        }
    }

    usort($files, static fn ($a, $b) => $b['date'] <=> $a['date']);

    return $files;
}

function get_scan_history(): array
{
    $indexed = get_scan_index();
    $byFile = [];

    foreach (list_result_files() as $file) {
        $byFile[$file['path']] = $file;
    }

    $history = [];
    foreach ($indexed as $entry) {
        $file = (string) ($entry['file'] ?? '');
        $fileInfo = $byFile[$file] ?? null;
        $history[] = [
            'date' => (string) ($entry['date'] ?? ''),
            'timestamp' => strtotime((string) ($entry['date'] ?? '')) ?: ($fileInfo['date'] ?? 0),
            'tool' => (string) ($entry['tool'] ?? 'inconnu'),
            'mode' => (string) ($entry['mode'] ?? ''),
            'target' => (string) ($entry['target'] ?? 'inconnue'),
            'file' => $file,
            'size' => $fileInfo['size'] ?? 0,
            'return_code' => $entry['return_code'] ?? null,
        ];
        unset($byFile[$file]);
    }

    foreach ($byFile as $file) {
        $history[] = [
            'date' => date('c', $file['date']),
            'timestamp' => $file['date'],
            'tool' => $file['type'],
            'mode' => '',
            'target' => 'non indexé',
            'file' => $file['path'],
            'size' => $file['size'],
            'return_code' => null,
        ];
    }

    usort($history, static fn ($a, $b) => ($b['timestamp'] ?? 0) <=> ($a['timestamp'] ?? 0));

    return $history;
}

function format_bytes(int|float $bytes): string
{
    $units = ['o', 'Ko', 'Mo', 'Go', 'To'];
    $value = (float) $bytes;
    $index = 0;

    while ($value >= 1024 && $index < count($units) - 1) {
        $value /= 1024;
        $index++;
    }

    return sprintf($index === 0 ? '%.0f %s' : '%.1f %s', $value, $units[$index]);
}

function format_duration(int $seconds): string
{
    $days = intdiv($seconds, 86400);
    $seconds %= 86400;
    $hours = intdiv($seconds, 3600);
    $seconds %= 3600;
    $minutes = intdiv($seconds, 60);

    if ($days > 0) {
        return sprintf('%dj %02dh %02dmin', $days, $hours, $minutes);
    }

    return sprintf('%02dh %02dmin', $hours, $minutes);
}

function read_first_line(string $path): ?string
{
    if (!is_readable($path)) {
        return null;
    }

    $line = fgets(fopen($path, 'rb'));
    return $line === false ? null : trim($line);
}

function get_service_status(string $service): string
{
    $allowed = ['apache2', 'ssh', 'docker'];
    if (!in_array($service, $allowed, true) || !command_exists('systemctl')) {
        return 'indisponible';
    }

    $status = trim((string) shell_exec('systemctl is-active ' . escapeshellarg($service) . ' 2>/dev/null'));
    return $status !== '' ? $status : 'indisponible';
}

function get_service_statuses(): array
{
    return [
        'Apache' => get_service_status('apache2'),
        'SSH' => get_service_status('ssh'),
        'Docker' => get_service_status('docker'),
    ];
}

function get_uptime_seconds(): ?int
{
    $line = read_first_line('/proc/uptime');
    if ($line === null) {
        return null;
    }

    $parts = explode(' ', $line);
    return isset($parts[0]) ? (int) floor((float) $parts[0]) : null;
}

function get_memory_info(): array
{
    $info = ['total' => null, 'available' => null, 'used' => null, 'percent' => null];
    if (!is_readable('/proc/meminfo')) {
        return $info;
    }

    $values = [];
    foreach (file('/proc/meminfo', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [] as $line) {
        if (preg_match('/^(MemTotal|MemAvailable):\s+(\d+)\s+kB$/', $line, $matches)) {
            $values[$matches[1]] = (int) $matches[2] * 1024;
        }
    }

    if (isset($values['MemTotal'], $values['MemAvailable']) && $values['MemTotal'] > 0) {
        $info['total'] = $values['MemTotal'];
        $info['available'] = $values['MemAvailable'];
        $info['used'] = $values['MemTotal'] - $values['MemAvailable'];
        $info['percent'] = round(($info['used'] / $values['MemTotal']) * 100, 1);
    }

    return $info;
}

function get_temperature(): ?float
{
    foreach (glob('/sys/class/thermal/thermal_zone*/temp') ?: [] as $path) {
        $raw = read_first_line($path);
        if ($raw !== null && is_numeric($raw)) {
            $value = (float) $raw;
            return $value > 1000 ? round($value / 1000, 1) : round($value, 1);
        }
    }

    return null;
}

function get_system_metrics(): array
{
    $load = sys_getloadavg() ?: [null, null, null];
    $diskTotal = disk_total_space(CYBERHUB_ROOT) ?: null;
    $diskFree = disk_free_space(CYBERHUB_ROOT) ?: null;
    $diskUsed = ($diskTotal !== null && $diskFree !== null) ? $diskTotal - $diskFree : null;

    return [
        'cpu_load' => $load,
        'memory' => get_memory_info(),
        'disk' => [
            'total' => $diskTotal,
            'free' => $diskFree,
            'used' => $diskUsed,
            'percent' => ($diskTotal && $diskUsed !== null) ? round(($diskUsed / $diskTotal) * 100, 1) : null,
        ],
        'temperature' => get_temperature(),
        'uptime_seconds' => get_uptime_seconds(),
        'services' => get_service_statuses(),
        'writable' => [
            'data' => is_writable(CYBERHUB_ROOT . '/data'),
            'scans' => is_writable(CYBERHUB_ROOT . '/scans'),
            'reports' => is_writable(CYBERHUB_ROOT . '/reports'),
        ],
        'tools' => [
            'nmap' => command_exists('nmap'),
        ],
    ];
}

function safe_download_path(string $relativePath): ?string
{
    $relativePath = ltrim($relativePath, '/');
    if (!preg_match('#^(scans|reports)/[a-zA-Z0-9._-]+$#', $relativePath)) {
        return null;
    }

    $absolute = realpath(CYBERHUB_ROOT . '/' . $relativePath);
    if ($absolute === false || !is_file($absolute)) {
        return null;
    }

    $allowedRoots = [realpath(CYBERHUB_ROOT . '/scans'), realpath(CYBERHUB_ROOT . '/reports')];
    foreach ($allowedRoots as $root) {
        if ($root !== false && str_starts_with($absolute, $root . DIRECTORY_SEPARATOR)) {
            return $absolute;
        }
    }

    return null;
}
