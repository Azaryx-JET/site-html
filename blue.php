<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/layout.php';

render_header('Blue Team', 'blue');
$checks = [
    'Apache' => trim((string) shell_exec('command -v systemctl >/dev/null 2>&1 && systemctl is-active apache2 2>/dev/null')) ?: 'indisponible',
    'SSH' => trim((string) shell_exec('command -v systemctl >/dev/null 2>&1 && systemctl is-active ssh 2>/dev/null')) ?: 'indisponible',
    'Docker' => trim((string) shell_exec('command -v systemctl >/dev/null 2>&1 && systemctl is-active docker 2>/dev/null')) ?: 'indisponible',
];
?>
<section class="grid cards-grid">
    <?php foreach ($checks as $service => $status): ?>
        <article class="card">
            <h2><?= e($service) ?></h2>
            <p><span class="badge"><?= e($status) ?></span></p>
        </article>
    <?php endforeach; ?>
</section>
<section class="panel">
    <h2>Logs</h2>
    <p>Lecture des derniers logs Apache/auth.log à ajouter selon les permissions du serveur web. Aucun sudo ne sera appelé depuis PHP.</p>
</section>
<?php render_footer(); ?>
