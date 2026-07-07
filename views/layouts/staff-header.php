<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#0F172A">
    <title><?= e($pageTitle ?? 'Staff') ?> — Smart Restaurant</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= BASE_URL ?>/css/style.css?v=6" rel="stylesheet">
</head>
<body class="bg-light staff-body">
<nav class="navbar navbar-expand-lg navbar-dark bg-staff shadow-sm sticky-top">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="<?= BASE_URL ?>/staff/dashboard.php"><i class="bi bi-clipboard-check"></i> Kitchen Staff</a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#staffNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="staffNav">
            <div class="d-flex gap-1 flex-wrap align-items-center ms-lg-auto py-2 py-lg-0">
                <a class="btn btn-outline-light btn-sm <?= navActive('dashboard.php') ?>" href="<?= BASE_URL ?>/staff/dashboard.php">Dashboard</a>
                <a class="btn btn-outline-light btn-sm <?= navActive('order-queue.php') ?>" href="<?= BASE_URL ?>/staff/order-queue.php">Order Queue</a>
                <a class="btn btn-outline-light btn-sm <?= navActive('tables.php') ?>" href="<?= BASE_URL ?>/staff/tables.php">Table Status</a>
                <span class="btn btn-outline-light btn-sm disabled opacity-75"><?= e(currentUser()['full_name'] ?? '') ?></span>
                <a class="btn btn-outline-light btn-sm" href="<?= BASE_URL ?>/logout.php">Logout</a>
            </div>
        </div>
    </div>
</nav>
<div class="container-fluid py-4">
<?php if ($msg = flash('success')): ?><div class="alert alert-success alert-dismissible fade show"><?= e($msg) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>
<?php if ($msg = flash('error')): ?><div class="alert alert-danger alert-dismissible fade show"><?= e($msg) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>
