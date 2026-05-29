<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/layout.php';

render_header('Reports', 'reports');
$history = get_scan_history();
?>
<section class="panel">
    <h2>Historique</h2>
    <p>Chaque scan indexé contient une date, un outil, un type, une cible et un fichier de résultat.</p>
    <?php if ($history === []): ?>
        <p>Aucun résultat enregistré pour le moment.</p>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Date</th><th>Outil</th><th>Type</th><th>Cible</th><th>Fichier</th><th>Taille</th><th>Action</th></tr></thead>
                <tbody>
                    <?php foreach ($history as $entry): ?>
                        <tr>
                            <td><?= e($entry['timestamp'] ? date('Y-m-d H:i:s', $entry['timestamp']) : 'inconnue') ?></td>
                            <td><?= e($entry['tool']) ?></td>
                            <td><?= e($entry['mode']) ?></td>
                            <td><?= e($entry['target']) ?></td>
                            <td><?= e(basename($entry['file'])) ?></td>
                            <td><?= e(format_bytes((int) $entry['size'])) ?></td>
                            <td>
                                <?php if ($entry['file'] !== ''): ?>
                                    <a class="button-small" href="download.php?file=<?= e(rawurlencode($entry['file'])) ?>">Voir / télécharger</a>
                                <?php else: ?>
                                    n/a
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
<?php render_footer(); ?>
