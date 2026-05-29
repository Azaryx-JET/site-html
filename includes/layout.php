<?php

declare(strict_types=1);

require_once __DIR__ . '/helpers.php';

function cyberhub_icon(string $key): string
{
    $icons = [
        'menu' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5h7v7H4V5Zm9 0h7v4h-7V5ZM4 14h7v5H4v-5Zm9-3h7v8h-7v-8Z"/></svg>',
        'recon' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2 4 6v6c0 5 3.4 8.7 8 10 4.6-1.3 8-5 8-10V6l-8-4Zm0 4 4 2v4c0 2.7-1.5 4.8-4 6-2.5-1.2-4-3.3-4-6V8l4-2Zm-1 3h2v3h3v2h-3v3h-2v-3H8v-2h3V9Z"/></svg>',
        'web' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 5h18v14H3V5Zm2 2v3h14V7H5Zm0 5v5h14v-5H5Zm2-4h2v1H7V8Zm3 0h2v1h-2V8Zm3 0h2v1h-2V8Z"/></svg>',
        'osint' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M10 3a7 7 0 0 1 5.6 11.2l4.1 4.1-1.4 1.4-4.1-4.1A7 7 0 1 1 10 3Zm0 2a5 5 0 1 0 0 10 5 5 0 0 0 0-10Zm-1 2h2v2h2v2h-2v2H9v-2H7V9h2V7Z"/></svg>',
        'blue' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2 3 6v6c0 5 3.8 8.8 9 10 5.2-1.2 9-5 9-10V6l-9-4Zm0 3.2 6 2.6V12c0 3.4-2.3 6-6 7.3V5.2ZM7 10h4v2H7v-2Zm0 4h4v2H7v-2Z"/></svg>',
        'reports' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 2h9l5 5v15H6V2Zm8 2v4h4l-4-4ZM8 11h8v2H8v-2Zm0 4h8v2H8v-2Zm0 4h5v1H8v-1Z"/></svg>',
        'system' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M8 2h8v3h3v3h3v8h-3v3h-3v3H8v-3H5v-3H2V8h3V5h3V2Zm2 2v3H7v3H4v4h3v3h3v3h4v-3h3v-3h3v-4h-3V7h-3V4h-4Zm2 5a3 3 0 1 1 0 6 3 3 0 0 1 0-6Z"/></svg>',
    ];

    return $icons[$key] ?? $icons['menu'];
}

function render_header(string $title, string $active = ''): void
{
    $config = load_config();
    $appName = (string) ($config['app_name'] ?? 'CyberHub');
    $items = [
        'menu.php' => ['Dashboard', 'menu', 'CONTROL'],
        'recon.php' => ['Recon', 'recon', 'SCAN'],
        'web.php' => ['Web Scan', 'web', 'HTTP'],
        'osint.php' => ['OSINT', 'osint', 'INTEL'],
        'blue.php' => ['Blue Team', 'blue', 'DEFENSE'],
        'system.php' => ['System', 'system', 'NOC'],
        'reports.php' => ['Reports', 'reports', 'LOGS'],
    ];
    $metrics = get_system_metrics();
    $hostname = gethostname() ?: php_uname('n');
    $ip = gethostbyname($hostname);
    $uptime = $metrics['uptime_seconds'] !== null ? format_duration((int) $metrics['uptime_seconds']) : 'n/a';
    $criticalServices = array_filter($metrics['services'], static fn ($status) => $status !== 'active');
    $systemState = $criticalServices === [] ? 'ONLINE' : 'WARNING';
    ?>
    <!doctype html>
    <html lang="fr">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title><?= e($title . ' · ' . $appName) ?></title>
        <link rel="stylesheet" href="assets/css/style.css">
    </head>
    <body>
        <div class="cyber-backdrop" aria-hidden="true"></div>
        <div class="app-shell">
            <aside class="sidebar">
                <a class="brand" href="menu.php" aria-label="CyberHub dashboard">
                    <span class="brand-mark">CH</span>
                    <span class="brand-copy">
                        <strong><?= e($appName) ?></strong>
                        <small>LOCAL SOC // RED+BLUE</small>
                    </span>
                </a>
                <nav class="nav" aria-label="Navigation principale">
                    <?php foreach ($items as $href => [$label, $key, $tag]): ?>
                        <a class="nav-link <?= $active === $key ? 'active' : '' ?>" href="<?= e($href) ?>">
                            <span class="nav-icon"><?= cyberhub_icon($key) ?></span>
                            <span class="nav-text">
                                <span><?= e($label) ?></span>
                                <small><?= e($tag) ?></small>
                            </span>
                        </a>
                    <?php endforeach; ?>
                </nav>
                <div class="sidebar-footer">
                    <span class="session-pill"><span class="pulse-dot"></span>AUTH SESSION</span>
                    <a class="logout" href="logout.php">LOGOUT</a>
                </div>
            </aside>
            <main class="content">
                <header class="topbar">
                    <div class="topbar-title">
                        <p class="eyebrow">COMMAND NODE / <?= e(strtoupper($active !== '' ? $active : 'CORE')) ?></p>
                        <h1><?= e($title) ?></h1>
                    </div>
                    <div class="topbar-grid" aria-label="État système">
                        <span><small>HOST</small><strong><?= e($hostname) ?></strong></span>
                        <span><small>IP</small><strong><?= e($ip) ?></strong></span>
                        <span><small>UPTIME</small><strong><?= e($uptime) ?></strong></span>
                        <span class="badge <?= $systemState === 'ONLINE' ? 'badge-online' : 'badge-warning' ?>"><small>SYS</small><strong><?= e($systemState) ?></strong></span>
                    </div>
                </header>
    <?php
}

function render_footer(): void
{
    ?>
            </main>
        </div>
        <script src="assets/js/app.js"></script>
    </body>
    </html>
    <?php
}
