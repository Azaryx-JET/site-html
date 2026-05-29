<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/layout.php';

render_header('OSINT', 'osint');
?>
<section class="grid three-grid">
    <article class="panel">
        <h2>Pseudo</h2>
        <input placeholder="username">
        <div class="actions stacked">
            <button disabled>Sherlock pseudo</button>
            <button disabled class="secondary">Maigret pseudo</button>
        </div>
    </article>
    <article class="panel">
        <h2>Email</h2>
        <input placeholder="name@example.local">
        <div class="actions stacked">
            <button disabled>Holehe email</button>
        </div>
    </article>
    <article class="panel">
        <h2>Domaine</h2>
        <input placeholder="exemple.local">
        <div class="actions stacked">
            <button disabled>theHarvester domaine</button>
        </div>
    </article>
</section>
<section class="panel"><pre class="result-box">Connecteurs OSINT à venir. Les résultats seront enregistrés dans reports/.</pre></section>
<?php render_footer(); ?>
