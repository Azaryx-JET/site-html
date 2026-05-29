<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/layout.php';

render_header('Recon', 'recon');
?>
<section class="panel">
    <h2>Scan réseau Nmap</h2>
    <p>Entrez une IP privée, un CIDR local en /24 ou plus petit, ou un domaine autorisé dans <code>data/config.json</code>.</p>
    <form class="tool-form" data-api="api/scan_nmap.php">
        <label for="target">Cible</label>
        <input id="target" name="target" placeholder="192.168.1.10 ou 192.168.1.0/24" required>
        <div class="actions">
            <button type="submit" name="mode" value="quick">Scan rapide</button>
            <button type="submit" name="mode" value="full" class="secondary">Scan complet</button>
        </div>
    </form>
    <pre class="result-box" id="result">Aucun scan lancé.</pre>
</section>
<?php render_footer(); ?>
