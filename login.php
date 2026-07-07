<?php
require_once __DIR__ . '/includes/bootstrap.php';

if (isLoggedIn()) {
    redirectByRole();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = User::authenticate($_POST['email'] ?? '', $_POST['password'] ?? '');
    if ($user && in_array($user['role'], ['admin', 'staff', 'cashier'], true)) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user'] = $user;
        redirectByRole();
    }
    flash('error', 'Invalid credentials or access denied.');
}

$pageTitle = 'Staff Login';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> — Smart Restaurant</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= BASE_URL ?>/css/style.css?v=6" rel="stylesheet">
</head>
<body class="login-page">
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="text-center text-white mb-4">
                <i class="bi bi-cup-hot-fill display-4"></i>
                <h1 class="h3 mt-2">Smart Restaurant</h1>
                <p class="text-white-50">Staff &amp; Cashier Portal</p>
            </div>
            <?php if ($msg = flash('error')): ?>
            <div class="alert alert-danger"><?= e($msg) ?></div>
            <?php endif; ?>
            <div class="card shadow p-4">
                <h2 class="text-center mb-4">Login</h2>
                <form method="post">
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" required value="<?= e($_POST['email'] ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <button class="btn btn-restaurant w-100">Sign In</button>
                </form>
                <p class="text-center mt-3 small text-muted mb-0 demo-note">
                    Demo accounts use password: <strong>password</strong><br>
                    admin@restaurant.com · staff@restaurant.com · cashier@restaurant.com
                </p>
            </div>
        </div>
    </div>
</div>
</body>
</html>
