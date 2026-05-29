<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/layout.php';

render_header('System', 'system');
$metrics = get_system_metrics();
$memory = $metrics['memory'];
$disk = $metrics['disk'];
$uptime = $metrics['uptime_seconds'] !== null ? format_duration((int) $metrics['uptime_seconds']) : 'indisponible';
$temp = $metrics['temperature'] !== null ? $metrics['temperature'] . ' °C' : 'indisponible';
?>
<section class="grid cards-grid">
    <article class="card">
        <h2>CPU</h2>
        <p>Load average 1/5/15 min</p>
        <strong><?= e(implode(' / ', array_map(static fn ($v) => $v === null ? 'n/a' : (string) $v, $metrics['cpu_load']))) ?></strong>
    </article>
    <article class="card">
        <h2>RAM</h2>
        <p><?= $memory['percent'] !== null ? e((string) $memory['percent']) . ' % utilisée' : 'indisponible' ?></p>
        <strong><?= $memory['used'] !== null ? e(format_bytes((int) $memory['used']) . ' / ' . format_bytes((int) $memory['total'])) : 'n/a' ?></strong>
    </article>
    <article class="card">
        <h2>Disque</h2>
        <p><?= $disk['percent'] !== null ? e((string) $disk['percent']) . ' % utilisé' : 'indisponible' ?></p>
        <strong><?= $disk['used'] !== null ? e(format_bytes((int) $disk['used']) . ' / ' . format_bytes((int) $disk['total'])) : 'n/a' ?></strong>
    </article>
    <article class="card">
        <h2>Température</h2>
        <p>Premier capteur thermique lisible</p>
        <strong><?= e($temp) ?></strong>
    </article>
    <article class="card">
        <h2>Uptime</h2>
        <p>Depuis /proc/uptime</p>
        <strong><?= e($uptime) ?></strong>
    </article>
    <article class="card">
        <h2>Nmap</h2>
        <p>Disponibilité outil</p>
        <strong><?= $metrics['tools']['nmap'] ? 'installé' : 'absent' ?></strong>
    </article>
</section>

<section class="panel">
    <h2>Services</h2>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Service</th><th>État</th></tr></thead>
            <tbody>
                <?php foreach ($metrics['services'] as $service => $status): ?>
                    <tr><td><?= e($service) ?></td><td><span class="badge status-<?= e($status) ?>"><?= e($status) ?></span></td></tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<section class="panel">
    <h2>Permissions applicatives</h2>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Dossier</th><th>Écriture PHP</th></tr></thead>
            <tbody>
                <?php foreach ($metrics['writable'] as $directory => $isWritable): ?>
                    <tr><td><?= e($directory) ?>/</td><td><?= $isWritable ? 'oui' : 'non' ?></td></tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php render_footer(); ?>
