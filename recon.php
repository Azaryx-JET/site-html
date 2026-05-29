<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/layout.php';

render_header('Recon Scanner', 'recon');
?>
<section class="panel terminal-panel recon-console">
    <div class="section-heading">
        <div>
            <p class="eyebrow">NMAP EXECUTION BAY</p>
            <h2>Module scan réseau</h2>
            <p>IP privée, CIDR local en /24 ou plus petit, ou domaine autorisé dans <code>data/config.json</code>. Aucun scan Internet n'est autorisé en mode local-only.</p>
        </div>
        <span class="badge badge-online">READY</span>
    </div>
    <form class="tool-form scan-form" data-api="api/scan_nmap.php">
        <label for="target">TARGET</label>
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <input id="target" name="target" placeholder="192.168.1.10 // 192.168.1.0/24" required>
        <div class="actions">
            <button type="submit" name="mode" value="quick">RUN SCAN</button>
            <button type="submit" name="mode" value="version" class="secondary">SERVICE/VERSION</button>
        </div>
    </form>
    <div class="terminal-output">
        <div class="terminal-bar"><span></span><span></span><span></span><strong>nmap-output.log</strong></div>
        <pre class="result-box" id="result">$ standby -- waiting for authorized target</pre>
    </div>
</section>
<section class="grid cards-grid">
    <article class="card guard-card">
        <h2>AUTH</h2>
        <p>Session obligatoire avant tout appel API.</p>
    </article>
    <article class="card guard-card">
        <h2>INPUT FILTER</h2>
        <p>Caractères interdits : <code>; &amp; | ` $ &gt; &lt;</code>.</p>
    </article>
    <article class="card guard-card">
        <h2>SHELL SAFETY</h2>
        <p><code>escapeshellarg()</code> appliqué à la cible et modes limités aux boutons.</p>
    </article>
</section>
<?php render_footer(); ?>
