<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? 'Admin') ?> — Smart Restaurant</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= BASE_URL ?>/css/style.css?v=6" rel="stylesheet">
</head>
<body class="dashboard-body">
<div class="d-flex">
    <aside class="sidebar-admin p-3">
        <a href="<?= BASE_URL ?>/admin/dashboard.php" class="d-block text-white fw-bold mb-4 text-decoration-none">
            <i class="bi bi-shield-lock"></i> Admin Panel
        </a>
        <nav class="nav flex-column gap-1">
            <a class="nav-link" href="<?= BASE_URL ?>/admin/dashboard.php"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a>
            <a class="nav-link" href="<?= BASE_URL ?>/admin/menu.php"><i class="bi bi-list-ul me-2"></i>Menu</a>
            <a class="nav-link" href="<?= BASE_URL ?>/admin/tables.php"><i class="bi bi-table me-2"></i>Table Management</a>
            <a class="nav-link" href="<?= BASE_URL ?>/admin/cashiers.php"><i class="bi bi-cash-coin me-2"></i>Cashier Management</a>
            <a class="nav-link" href="<?= BASE_URL ?>/admin/customers.php"><i class="bi bi-people me-2"></i>Customers</a>
            <a class="nav-link" href="<?= BASE_URL ?>/admin/vip.php"><i class="bi bi-star me-2"></i>VIP Management</a>
            <a class="nav-link" href="<?= BASE_URL ?>/admin/popular.php"><i class="bi bi-bar-chart me-2"></i>Popular Items</a>
            <a class="nav-link" href="<?= BASE_URL ?>/admin/reports.php"><i class="bi bi-file-earmark-bar-graph me-2"></i>Reports</a>
            <hr class="border-secondary">
            <a class="nav-link" href="<?= BASE_URL ?>/logout.php"><i class="bi bi-box-arrow-right me-2"></i>Logout</a>
        </nav>
    </aside>
    <div class="flex-grow-1 dashboard-main">
        <?php if ($msg = flash('success')): ?><div class="alert alert-success m-3 mb-0"><?= e($msg) ?></div><?php endif; ?>
        <?php if ($msg = flash('error')): ?><div class="alert alert-danger m-3 mb-0"><?= e($msg) ?></div><?php endif; ?>
