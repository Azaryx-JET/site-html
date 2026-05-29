<?php

declare(strict_types=1);

require_once __DIR__ . '/helpers.php';

function render_header(string $title, string $active = ''): void
{
    $config = load_config();
    $appName = (string) ($config['app_name'] ?? 'CyberHub');
    $items = [
        'menu.php' => ['Dashboard', 'menu'],
        'recon.php' => ['Recon', 'recon'],
        'web.php' => ['Web Scan', 'web'],
        'osint.php' => ['OSINT', 'osint'],
        'blue.php' => ['Blue Team', 'blue'],
        'system.php' => ['System', 'system'],
        'reports.php' => ['Reports', 'reports'],
    ];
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
        <div class="app-shell">
            <aside class="sidebar">
                <a class="brand" href="menu.php">
                    <span class="brand-mark">CH</span>
                    <span>
                        <strong><?= e($appName) ?></strong>
                        <small>Local cyber hub</small>
                    </span>
                </a>
                <nav class="nav">
                    <?php foreach ($items as $href => [$label, $key]): ?>
                        <a class="nav-link <?= $active === $key ? 'active' : '' ?>" href="<?= e($href) ?>"><?= e($label) ?></a>
                    <?php endforeach; ?>
                </nav>
                <div class="sidebar-footer">
                    <span><span class="status-dot"></span>Session active</span>
                    <a class="logout" href="logout.php">Déconnexion</a>
                </div>
            </aside>
            <main class="content">
                <header class="topbar">
                    <div>
                        <p class="eyebrow">Homelab · Red Team · Blue Team</p>
                        <h1><?= e($title) ?></h1>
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
