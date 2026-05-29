<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/layout.php';

render_header('Recon', 'recon');
?>
<section class="panel">
    <h2>Scan réseau Nmap</h2>
    <p>Entrez une IP privée, un CIDR local en /24 ou plus petit, ou un domaine autorisé dans <code>data/config.json</code>. Aucun scan Internet n'est autorisé en mode local-only.</p>
    <form class="tool-form" data-api="api/scan_nmap.php">
        <label for="target">Cible</label>
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <input id="target" name="target" placeholder="192.168.1.10 ou 192.168.1.0/24" required>
        <div class="actions">
            <button type="submit" name="mode" value="quick">Scan rapide</button>
            <button type="submit" name="mode" value="version" class="secondary">Scan service/version</button>
        </div>
    </form>
    <pre class="result-box" id="result">Aucun scan lancé.</pre>
</section>
<section class="panel">
    <h2>Garde-fous actifs</h2>
    <ul class="check-list">
        <li>Session obligatoire avant tout appel API.</li>
        <li>Caractères interdits : <code>; &amp; | ` $ &gt; &lt;</code>.</li>
        <li><code>escapeshellarg()</code> appliqué à la cible.</li>
        <li>Modes Nmap limités aux boutons prédéfinis.</li>
    </ul>
</section>
<?php render_footer(); ?>
