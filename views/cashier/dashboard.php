<?php $pageTitle = 'Cashier Dashboard'; require BASE_PATH . '/views/layouts/cashier-header.php'; ?>
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <h2 class="mb-0">Cashier Dashboard</h2>
    <a href="<?= BASE_URL ?>/display/index.php" target="_blank" class="btn btn-outline-primary btn-sm">
        <i class="bi bi-display"></i> Open Customer Ordering Screen
    </a>
</div>

<div class="card shadow-sm mb-4" id="incomingOrdersCard">
    <div class="card-header text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="bi bi-bell-fill"></i> Incoming Customer Orders</h5>
        <span class="badge bg-warning text-dark" id="incomingCount"><?= count($incomingOrders) ?> pending</span>
    </div>
    <div class="card-body p-0" id="incomingOrdersList">
        <?php if (empty($incomingOrders)): ?>
        <p class="text-muted text-center py-4 mb-0" id="noOrdersMsg">Waiting for customer orders...</p>
        <?php else: ?>
        <div class="list-group list-group-flush">
            <?php foreach ($incomingOrders as $o): ?>
            <a href="<?= BASE_URL ?>/cashier/review-order.php?id=<?= $o['order_id'] ?>" class="list-group-item list-group-item-action incoming-order-item">
                <div class="d-flex justify-content-between">
                    <strong>Order #<?= $o['order_id'] ?> — <?= e($o['table_number']) ?></strong>
                    <span class="badge bg-<?= $o['order_status'] === 'awaiting_cashier' ? 'danger' : 'info' ?>"><?= customerOrderStatusLabel($o['order_status']) ?></span>
                </div>
                <small class="text-muted"><?= formatMoney((float)$o['total_amount']) ?> · Est. <?= (int)$o['estimated_time'] ?> min · <?= e($o['created_at']) ?></small>
            </a>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4 col-lg"><div class="stat-card-cashier"><h3><?= $stats['orders_today'] ?></h3><p>Total Orders Today</p></div></div>
    <div class="col-md-4 col-lg"><div class="stat-card-cashier"><h3><?= $stats['active_tables'] ?></h3><p>Active Tables</p></div></div>
    <div class="col-md-4 col-lg"><div class="stat-card-cashier"><h3><?= $stats['available_tables'] ?></h3><p>Available Tables</p></div></div>
    <div class="col-md-4 col-lg"><div class="stat-card-cashier"><h3><?= formatMoney($stats['revenue_today']) ?></h3><p>Revenue Today</p></div></div>
    <div class="col-md-4 col-lg"><div class="stat-card-cashier"><h3><?= $stats['pending_orders'] ?></h3><p>Kitchen Queue</p></div></div>
</div>
<div class="card p-4 mb-4 border-warning">
    <h5><i class="bi bi-clock"></i> Smart Waiting Time</h5>
    <p class="mb-0">Kitchen prep load: <strong><?= $stats['estimated_wait'] ?> minutes</strong> <small class="text-muted">(based on items in queue)</small></p>
</div>
<?php if (!empty($departures)): ?>
<div class="card p-4 mb-4 border-info">
    <h5><i class="bi bi-bell"></i> Customer Departure Notifications</h5>
    <?php foreach ($departures as $d): ?>
    <form method="post" action="<?= BASE_URL ?>/cashier/acknowledge-departure.php" class="d-inline">
        <input type="hidden" name="notification_id" value="<?= $d['notification_id'] ?>">
        <button class="btn btn-sm btn-success me-1 mb-1"><?= e($d['table_number']) ?> — Mark Available</button>
    </form>
    <?php endforeach; ?>
</div>
<?php endif; ?>
<div class="d-flex gap-2">
    <a href="<?= BASE_URL ?>/cashier/tables.php" class="btn btn-outline-secondary btn-lg">Manage Tables</a>
    <a href="<?= BASE_URL ?>/cashier/new-order.php" class="btn btn-outline-secondary btn-sm">Manual Order (backup)</a>
</div>
<?php
$pageScripts = ['cashier-sync.js'];
require BASE_PATH . '/views/layouts/cashier-footer.php';
?>
