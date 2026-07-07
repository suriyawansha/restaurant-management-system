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
<nav class="navbar navbar-expand-lg navbar-dark bg-restaurant sticky-top shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= BASE_URL ?>/index.php">
            <i class="bi bi-cup-hot-fill me-1"></i> Smart Restaurant
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMain">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/menu.php">Menu</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/search.php">Search</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/queue-status.php">Order Status</a></li>
            </ul>
            <ul class="navbar-nav align-items-lg-center gap-1">
                <li class="nav-item">
                    <a class="nav-link position-relative" href="<?= BASE_URL ?>/cart.php">
                        <i class="bi bi-cart3 fs-5"></i>
                        <?php if (cartCount() > 0): ?>
                        <span class="cart-badge"><?= cartCount() ?></span>
                        <?php endif; ?>
                    </a>
                </li>
                <?php if (isLoggedIn()): ?>
                    <?php $u = currentUser(); ?>
                    <?php if ($u['role'] === 'admin'): ?>
                    <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/admin/dashboard.php">Admin</a></li>
                    <?php endif; ?>
                    <?php if (in_array($u['role'], ['staff', 'admin'])): ?>
                    <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/staff/dashboard.php">Staff</a></li>
                    <?php endif; ?>
                    <li class="nav-item"><span class="nav-link text-warning"><?= e($u['full_name']) ?></span></li>
                    <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/logout.php">Logout</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/login.php">Login</a></li>
                    <li class="nav-item"><a class="btn btn-outline-light btn-sm ms-1" href="<?= BASE_URL ?>/register.php">Register</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
<?php if ($msg = flash('success')): ?>
<div class="alert alert-success alert-dismissible fade show m-0 rounded-0 text-center" role="alert">
    <?= e($msg) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>
<?php if ($msg = flash('error')): ?>
<div class="alert alert-danger alert-dismissible fade show m-0 rounded-0 text-center" role="alert">
    <?= e($msg) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>
<main class="page-content">
