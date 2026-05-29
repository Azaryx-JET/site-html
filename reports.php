<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/layout.php';

render_header('Reports', 'reports');
$files = list_result_files();
?>
<section class="panel">
    <h2>Historique</h2>
    <?php if ($files === []): ?>
        <p>Aucun résultat enregistré pour le moment.</p>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Date</th><th>Type</th><th>Fichier</th><th>Taille</th><th>Action</th></tr></thead>
                <tbody>
                    <?php foreach ($files as $file): ?>
                        <tr>
                            <td><?= e(date('Y-m-d H:i:s', $file['date'])) ?></td>
                            <td><?= e($file['type']) ?></td>
                            <td><?= e($file['name']) ?></td>
                            <td><?= e((string) $file['size']) ?> o</td>
                            <td><a class="button-small" href="<?= e($file['path']) ?>" target="_blank" rel="noopener">Voir / télécharger</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
<?php render_footer(); ?>
