<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/helpers.php';

start_secure_session();

$config = load_config();
$error = '';
$appName = (string) ($config['app_name'] ?? 'CyberHub');

if (!empty($_SESSION['auth'])) {
    redirect('menu.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token((string) ($_POST['csrf_token'] ?? ''))) {
        $error = 'Session expirée, veuillez réessayer';
    } else {
        $password = (string) ($_POST['password'] ?? '');
        $hash = (string) ($config['password_hash'] ?? '');

        if ($hash !== '' && password_verify($password, $hash)) {
            session_regenerate_id(true);
            $_SESSION['auth'] = true;
            $_SESSION['login_at'] = time();
            redirect('menu.php');
        }

        $error = 'Mot de passe incorrect';
    }
}
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Connexion · <?= e($appName) ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="login-body">
    <div class="cyber-backdrop" aria-hidden="true"></div>
    <main class="login-panel terminal-card">
        <div class="terminal-bar">
            <span></span><span></span><span></span>
            <strong>secure-access.sh</strong>
        </div>
        <div class="login-brand">
            <span class="brand-mark">CH</span>
            <div>
                <p class="eyebrow">LOCAL COMMAND ACCESS</p>
                <h1><?= e($appName) ?></h1>
                <p>Portail cyber personnel · session protégée</p>
            </div>
        </div>

        <div class="access-grid" aria-hidden="true">
            <span></span><span></span><span></span><span></span>
        </div>

        <?php if ($error !== ''): ?>
            <div class="alert alert-error">[DENIED] <?= e($error) ?></div>
        <?php endif; ?>

        <form method="post" autocomplete="off" class="login-form">
            <label for="password">AUTH TOKEN</label>
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <input id="password" name="password" type="password" placeholder="••••••••••••" required autofocus>
            <button type="submit">ENTER COMMAND CENTER</button>
        </form>

        <p class="hint">Mot de passe initial : <code>changeme</code>. Remplacez le hash dans <code>data/config.json</code>.</p>
    </main>
</body>
</html>
