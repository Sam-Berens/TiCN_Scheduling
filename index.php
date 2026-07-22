<?php
declare(strict_types=1);
require __DIR__ . '/bootstrap.php';

if (isLoggedIn()) {
    redirect('availability.php');
}

$error = null;
$lockedUntil = (int)($_SESSION['login_locked_until'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {
        $error = 'Your session expired. Please refresh the page and try again.';
    } elseif ($lockedUntil > time()) {
        $error = 'Too many unsuccessful attempts. Please try again shortly.';
    } else {
        require __DIR__ . '/Credentials.php';
        $password = (string)($_POST['password'] ?? '');

        if (password_verify($password, $AppPasswordHash)) {
            session_regenerate_id(true);
            $_SESSION['authenticated'] = true;
            $_SESSION['login_failures'] = 0;
            unset($_SESSION['login_locked_until']);
            redirect('availability.php');
        }

        $failures = (int)($_SESSION['login_failures'] ?? 0) + 1;
        $_SESSION['login_failures'] = $failures;
        if ($failures >= 5) {
            $_SESSION['login_locked_until'] = time() + 30;
        }
        $error = 'The password was not recognised.';
    }
}
?>
<!doctype html>
<html lang="en-GB">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h(APP_NAME) ?></title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body class="login-page">
<main class="login-card">
    <div class="eyebrow">Topics in Cognitive Neuroscience</div>
    <h1>Lecturer availability</h1>
    <p class="lede">Enter the shared password from Sam's email to continue.</p>

    <?php if ($error !== null): ?>
        <div class="alert alert-error" role="alert"><?= h($error) ?></div>
    <?php endif; ?>

    <form method="post" class="stacked-form">
        <input type="hidden" name="csrf_token" value="<?= h(csrfToken()) ?>">
        <label for="password">Shared password</label>
        <input id="password" name="password" type="password" required autocomplete="current-password" autofocus>
        <button type="submit" class="button button-primary">Log in</button>
    </form>
</main>
</body>
</html>
