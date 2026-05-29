<?php

declare(strict_types=1);

const CYBERHUB_ROOT = __DIR__ . '/..';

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

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function redirect(string $path): never
{
    header('Location: ' . $path);
    exit;
}

function forbidden_chars_present(string $value): bool
{
    return preg_match('/[;&|`$><]/', $value) === 1;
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
    file_put_contents($path, json_encode($items, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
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
            if (!is_file($file)) {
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
