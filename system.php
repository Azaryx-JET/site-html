<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/layout.php';

render_header('System NOC', 'system');
$metrics = get_system_metrics();
$memory = $metrics['memory'];
$disk = $metrics['disk'];
$uptime = $metrics['uptime_seconds'] !== null ? format_duration((int) $metrics['uptime_seconds']) : 'indisponible';
$temp = $metrics['temperature'] !== null ? $metrics['temperature'] . ' °C' : 'indisponible';
?>
<section class="grid cards-grid noc-grid">
    <article class="card metric-card">
        <span class="metric-label">CPU LOAD</span>
        <strong><?= e(implode(' / ', array_map(static fn ($v) => $v === null ? 'n/a' : (string) $v, $metrics['cpu_load']))) ?></strong>
        <p>Load average 1/5/15 min</p>
    </article>
    <article class="card metric-card">
        <span class="metric-label">RAM</span>
        <strong><?= $memory['percent'] !== null ? e((string) $memory['percent']) . '%' : 'n/a' ?></strong>
        <p><?= $memory['used'] !== null ? e(format_bytes((int) $memory['used']) . ' / ' . format_bytes((int) $memory['total'])) : 'indisponible' ?></p>
    </article>
    <article class="card metric-card">
        <span class="metric-label">DISK</span>
        <strong><?= $disk['percent'] !== null ? e((string) $disk['percent']) . '%' : 'n/a' ?></strong>
        <p><?= $disk['used'] !== null ? e(format_bytes((int) $disk['used']) . ' / ' . format_bytes((int) $disk['total'])) : 'indisponible' ?></p>
    </article>
    <article class="card metric-card">
        <span class="metric-label">THERMAL</span>
        <strong><?= e($temp) ?></strong>
        <p>Premier capteur thermique lisible</p>
    </article>
    <article class="card metric-card">
        <span class="metric-label">UPTIME</span>
        <strong><?= e($uptime) ?></strong>
        <p>Source /proc/uptime</p>
    </article>
    <article class="card metric-card">
        <span class="metric-label">NMAP</span>
        <strong class="status <?= $metrics['tools']['nmap'] ? 'status-active' : 'status-failed' ?>"><?= $metrics['tools']['nmap'] ? 'INSTALLED' : 'MISSING' ?></strong>
        <p>Outil requis pour Recon</p>
    </article>
</section>

<section class="panel terminal-panel">
    <div class="section-heading">
        <div>
            <p class="eyebrow">SERVICE WATCH</p>
            <h2>Services critiques</h2>
        </div>
        <span class="badge badge-online">NOC</span>
    </div>
    <div class="service-grid">
        <?php foreach ($metrics['services'] as $service => $status): ?>
            <article class="service-row">
                <span><?= e(strtoupper($service)) ?></span>
                <strong class="status status-<?= e($status) ?>"><?= e(strtoupper($status)) ?></strong>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<section class="panel terminal-panel">
    <div class="section-heading">
        <div>
            <p class="eyebrow">FILESYSTEM ACCESS</p>
            <h2>Permissions applicatives</h2>
        </div>
        <span class="badge badge-warning">VERIFY</span>
    </div>
    <div class="service-grid">
        <?php foreach ($metrics['writable'] as $directory => $isWritable): ?>
            <article class="service-row">
                <span><?= e($directory) ?>/</span>
                <strong class="status <?= $isWritable ? 'status-active' : 'status-failed' ?>"><?= $isWritable ? 'WRITABLE' : 'LOCKED' ?></strong>
            </article>
        <?php endforeach; ?>
    </div>
</section>
<?php render_footer(); ?>
