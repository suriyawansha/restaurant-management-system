<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? 'Smart Restaurant') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= BASE_URL ?>/css/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark bg-restaurant sticky-top shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= BASE_URL ?>/index.php"><i class="bi bi-cup-hot-fill me-1"></i> Smart Restaurant</a>
        <div>
            <?php if (isLoggedIn()): ?>
            <a class="btn btn-outline-light btn-sm" href="<?= BASE_URL ?>/index.php">Dashboard</a>
            <a class="btn btn-outline-light btn-sm" href="<?= BASE_URL ?>/logout.php">Logout</a>
            <?php else: ?>
            <a class="btn btn-outline-light btn-sm" href="<?= BASE_URL ?>/login.php">Login</a>
            <?php endif; ?>
        </div>
    </div>
</nav>
<main class="page-content bg-light">
