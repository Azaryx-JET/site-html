<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/layout.php';

render_header('Dashboard', 'menu');
$history = get_scan_history();
$latestScans = array_slice($history, 0, 5);
$metrics = get_system_metrics();
$uptime = $metrics['uptime_seconds'] !== null ? format_duration((int) $metrics['uptime_seconds']) : 'indisponible';
$cards = [
    ['Recon', 'Scans réseau locaux avec Nmap et inventaire des services.', 'recon.php'],
    ['Web Scan', 'Détection HTTP, nuclei et fuzzing à ajouter progressivement.', 'web.php'],
    ['OSINT', 'Recherche pseudo, email et domaine via outils spécialisés.', 'osint.php'],
    ['Blue Team', 'État des services et journaux à intégrer.', 'blue.php'],
    ['Reports', 'Historique des scans et rapports sauvegardés.', 'reports.php'],
    ['System', 'CPU, RAM, disque, uptime et services.', 'system.php'],
];
?>
<section class="grid stat-grid">
    <article class="stat-card">
        <span>Scans effectués</span>
        <strong><?= e((string) count($history)) ?></strong>
    </article>
    <article class="stat-card">
        <span>Uptime</span>
        <strong><?= e($uptime) ?></strong>
    </article>
    <?php foreach ($metrics['services'] as $service => $status): ?>
        <article class="stat-card">
            <span><?= e($service) ?></span>
            <strong class="status status-<?= e($status) ?>"><?= e($status) ?></strong>
        </article>
    <?php endforeach; ?>
</section>

<section class="grid cards-grid">
    <?php foreach ($cards as [$title, $description, $href]): ?>
        <a class="card card-link" href="<?= e($href) ?>">
            <h2><?= e($title) ?></h2>
            <p><?= e($description) ?></p>
            <span>Ouvrir →</span>
        </a>
    <?php endforeach; ?>
</section>

<section class="panel">
    <div class="section-heading">
        <div>
            <h2>Derniers scans</h2>
            <p>Les scans Nmap sauvegardés apparaissent automatiquement ici et dans Reports.</p>
        </div>
        <a class="button-small" href="reports.php">Voir tout</a>
    </div>
    <?php if ($latestScans === []): ?>
        <p>Aucun scan enregistré.</p>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Date</th><th>Outil</th><th>Type</th><th>Cible</th><th>Résultat</th></tr></thead>
                <tbody>
                    <?php foreach ($latestScans as $scan): ?>
                        <tr>
                            <td><?= e($scan['timestamp'] ? date('Y-m-d H:i:s', $scan['timestamp']) : 'inconnue') ?></td>
                            <td><?= e($scan['tool']) ?></td>
                            <td><?= e($scan['mode']) ?></td>
                            <td><?= e($scan['target']) ?></td>
                            <td><?= e((string) ($scan['return_code'] ?? 'n/a')) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<section class="panel">
    <h2>Audit sécurité v1</h2>
    <ul class="check-list">
        <li>Pages et API protégées par session PHP.</li>
        <li>Nmap limité à des modes prédéfinis et à des cibles locales/autorisées.</li>
        <li>Résultats stockés avec noms de fichiers sûrs dans <code>scans/</code>.</li>
        <li>Pas de sudo ni de commande libre depuis PHP.</li>
    </ul>
</section>
<?php render_footer(); ?>
