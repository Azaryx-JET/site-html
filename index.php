<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/helpers.php';

start_secure_session();

$config = load_config();
$error = '';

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
    <title>Connexion · <?= e((string) ($config['app_name'] ?? 'CyberHub')) ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="login-body">
    <main class="login-panel">
        <div class="login-brand">
            <span class="brand-mark">CH</span>
            <div>
                <h1><?= e((string) ($config['app_name'] ?? 'CyberHub')) ?></h1>
                <p>Portail cyber local sécurisé</p>
            </div>
        </div>

        <?php if ($error !== ''): ?>
            <div class="alert alert-error"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="post" autocomplete="off" class="login-form">
            <label for="password">Mot de passe</label>
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <input id="password" name="password" type="password" required autofocus>
            <button type="submit">Entrer</button>
        </form>

        <p class="hint">Modifiez le hash dans <code>data/config.json</code>. Mot de passe initial : <code>changeme</code>.</p>
    </main>
</body>
</html>
