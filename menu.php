<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/layout.php';

render_header('Dashboard', 'menu');
$cards = [
    ['Recon', 'Scans réseau locaux avec Nmap et inventaire des services.', 'recon.php'],
    ['Web Scan', 'Détection HTTP, nuclei et fuzzing à ajouter progressivement.', 'web.php'],
    ['OSINT', 'Recherche pseudo, email et domaine via outils spécialisés.', 'osint.php'],
    ['Blue Team', 'État des services, journaux et signaux système.', 'blue.php'],
    ['Reports', 'Historique des scans et rapports sauvegardés.', 'reports.php'],
    ['System', 'Configuration locale, outils installés et garde-fous.', 'blue.php'],
];
?>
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
    <h2>Mode de sécurité actuel</h2>
    <p>CyberHub est configuré pour un usage local. Les modules actifs refusent les caractères shell dangereux et limitent Nmap aux cibles privées/locales ou explicitement autorisées.</p>
</section>
<?php render_footer(); ?>
