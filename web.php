<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/layout.php';

render_header('Web Scan', 'web');
?>
<section class="panel">
    <h2>Outils web</h2>
    <p>Préparation des modules httpx, nuclei et fuzzing. Les appels shell seront ajoutés avec validation stricte des cibles.</p>
    <form class="tool-form placeholder-form">
        <label for="url">URL ou domaine</label>
        <input id="url" name="url" placeholder="https://exemple.local">
        <div class="actions">
            <button type="button" disabled>Détection HTTP</button>
            <button type="button" disabled class="secondary">Scan Nuclei</button>
        </div>
    </form>
    <pre class="result-box">Module à venir.</pre>
</section>
<?php render_footer(); ?>
