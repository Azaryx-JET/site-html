<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/layout.php';

render_header('Blue Team', 'blue');
$checks = get_service_statuses();
?>
<section class="grid cards-grid">
    <?php foreach ($checks as $service => $status): ?>
        <article class="card">
            <h2><?= e($service) ?></h2>
            <p><span class="badge status-<?= e($status) ?>"><?= e($status) ?></span></p>
        </article>
    <?php endforeach; ?>
</section>
<section class="panel">
    <h2>Monitoring</h2>
    <p>Les métriques système détaillées sont disponibles dans la page dédiée. Les logs Apache/auth.log seront ajoutés uniquement si les permissions Linux permettent une lecture sans sudo.</p>
    <a class="button-small" href="system.php">Ouvrir System</a>
</section>
<?php render_footer(); ?>
