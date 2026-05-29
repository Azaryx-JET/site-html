<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/layout.php';

render_header('Incident Reports', 'reports');
$history = get_scan_history();
?>
<section class="panel terminal-panel reports-console">
    <div class="section-heading">
        <div>
            <p class="eyebrow">FORENSIC INDEX</p>
            <h2>Historique des scans</h2>
            <p>Chaque scan indexé contient une date, un outil, un type, une cible et un fichier de résultat.</p>
        </div>
        <span class="badge badge-online"><?= e((string) count($history)) ?> EVENTS</span>
    </div>
    <?php if ($history === []): ?>
        <div class="empty-state">$ no incident artifact found in scans/ or reports/</div>
    <?php else: ?>
        <div class="incident-list">
            <?php foreach ($history as $entry): ?>
                <article class="incident-row">
                    <div>
                        <time><?= e($entry['timestamp'] ? date('Y-m-d H:i:s', $entry['timestamp']) : 'inconnue') ?></time>
                        <strong><?= e(strtoupper($entry['tool'])) ?> / <?= e($entry['mode']) ?></strong>
                        <span><?= e($entry['target']) ?></span>
                    </div>
                    <div>
                        <code><?= e(basename($entry['file'])) ?></code>
                        <small><?= e(format_bytes((int) $entry['size'])) ?></small>
                    </div>
                    <div>
                        <?php if ($entry['file'] !== ''): ?>
                            <a class="button-small" href="download.php?file=<?= e(rawurlencode($entry['file'])) ?>">EXPORT</a>
                        <?php else: ?>
                            <span class="badge badge-critical">MISSING</span>
                        <?php endif; ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
<?php render_footer(); ?>
