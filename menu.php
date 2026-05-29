<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/layout.php';

render_header('Command Center', 'menu');
$history = get_scan_history();
$latestScans = array_slice($history, 0, 5);
$metrics = get_system_metrics();
$uptime = $metrics['uptime_seconds'] !== null ? format_duration((int) $metrics['uptime_seconds']) : 'indisponible';
$cards = [
    ['Recon', 'recon', 'Scans réseau locaux avec Nmap et inventaire des services.', 'recon.php', 'ONLINE'],
    ['Web Scan', 'web', 'Détection HTTP, nuclei et fuzzing à activer en v2.', 'web.php', 'STAGED'],
    ['OSINT', 'osint', 'Recherche pseudo, email et domaine à intégrer progressivement.', 'osint.php', 'STAGED'],
    ['Blue Team', 'blue', 'État des services et signaux défensifs du homelab.', 'blue.php', 'ONLINE'],
    ['Reports', 'reports', 'Historique des scans et artefacts sauvegardés.', 'reports.php', 'ONLINE'],
    ['System', 'system', 'CPU, RAM, disque, uptime et services essentiels.', 'system.php', 'ONLINE'],
];
?>
<section class="hero-panel">
    <div class="hero-copy">
        <p class="eyebrow">TACTICAL OVERVIEW</p>
        <h2>CyberHub local operations console</h2>
        <p>Un centre de contrôle sobre pour piloter les modules Red Team, Blue Team, OSINT et homelab sans exposer de commande libre.</p>
        <div class="hero-actions">
            <a class="button-small" href="recon.php">RUN SCAN</a>
            <a class="button-small secondary" href="reports.php">OPEN REPORTS</a>
        </div>
    </div>
    <div class="topology-card" aria-label="Topologie abstraite CyberHub">
        <span class="node node-a"></span>
        <span class="node node-b"></span>
        <span class="node node-c"></span>
        <span class="node node-d"></span>
        <span class="node node-e"></span>
        <span class="link link-1"></span>
        <span class="link link-2"></span>
        <span class="link link-3"></span>
        <span class="link link-4"></span>
        <strong>LOCAL NET</strong>
    </div>
</section>

<section class="grid stat-grid">
    <article class="stat-card">
        <span>SCANS</span>
        <strong><?= e((string) count($history)) ?></strong>
    </article>
    <article class="stat-card">
        <span>UPTIME</span>
        <strong><?= e($uptime) ?></strong>
    </article>
    <?php foreach ($metrics['services'] as $service => $status): ?>
        <article class="stat-card">
            <span><?= e(strtoupper($service)) ?></span>
            <strong class="status status-<?= e($status) ?>"><?= e(strtoupper($status)) ?></strong>
        </article>
    <?php endforeach; ?>
</section>

<section class="grid cards-grid module-grid">
    <?php foreach ($cards as [$title, $key, $description, $href, $status]): ?>
        <a class="card card-link module-card" href="<?= e($href) ?>">
            <span class="module-icon"><?= cyberhub_icon($key) ?></span>
            <span class="badge <?= $status === 'ONLINE' ? 'badge-online' : 'badge-warning' ?>"><?= e($status) ?></span>
            <h2><?= e($title) ?></h2>
            <p><?= e($description) ?></p>
            <span class="module-cta">OPEN MODULE →</span>
        </a>
    <?php endforeach; ?>
</section>

<section class="panel terminal-panel">
    <div class="section-heading">
        <div>
            <p class="eyebrow">INCIDENT / SCAN TIMELINE</p>
            <h2>Derniers scans</h2>
            <p>Les scans Nmap sauvegardés apparaissent automatiquement ici et dans Reports.</p>
        </div>
        <a class="button-small secondary" href="reports.php">EXPORT</a>
    </div>
    <?php if ($latestScans === []): ?>
        <div class="empty-state">$ aucune trace de scan enregistrée</div>
    <?php else: ?>
        <div class="timeline">
            <?php foreach ($latestScans as $scan): ?>
                <article class="timeline-item">
                    <time><?= e($scan['timestamp'] ? date('Y-m-d H:i:s', $scan['timestamp']) : 'inconnue') ?></time>
                    <strong><?= e(strtoupper($scan['tool'])) ?> / <?= e($scan['mode']) ?></strong>
                    <span><?= e($scan['target']) ?></span>
                    <em>RC <?= e((string) ($scan['return_code'] ?? 'n/a')) ?></em>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<section class="panel security-panel">
    <p class="eyebrow">SECURITY POSTURE</p>
    <h2>Garde-fous v1</h2>
    <ul class="check-list">
        <li>Pages et API protégées par session PHP.</li>
        <li>Nmap limité à des modes prédéfinis et à des cibles locales/autorisées.</li>
        <li>Résultats stockés avec noms de fichiers sûrs dans <code>scans/</code>.</li>
        <li>Pas de sudo ni de commande libre depuis PHP.</li>
    </ul>
</section>
<?php render_footer(); ?>
