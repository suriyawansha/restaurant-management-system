<?php $pageTitle = 'Staff Dashboard'; require BASE_PATH . '/views/layouts/staff-header.php'; ?>
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <h2 class="mb-0">Kitchen Dashboard</h2>
    <a href="<?= BASE_URL ?>/staff/order-queue.php" class="btn btn-staff"><i class="bi bi-list-task"></i> Open Order Queue</a>
</div>
<div class="row g-3 mb-4">
    <div class="col-md-3"><div class="stat-card-staff stat-warning"><h3><?= $stats['pending'] ?></h3><p>Pending Orders</p></div></div>
    <div class="col-md-3"><div class="stat-card-staff stat-success"><h3><?= $stats['completed'] ?></h3><p>Completed Today</p></div></div>
    <div class="col-md-3"><div class="stat-card-staff stat-primary"><h3><?= $stats['queue_length'] ?></h3><p>Queue Length</p></div></div>
    <div class="col-md-3"><div class="stat-card-staff stat-info"><h3><?= $stats['active_tables'] ?></h3><p>Active Tables</p></div></div>
</div>
<div class="card p-4 mb-4 border-warning shadow-sm">
    <h5 class="mb-2"><i class="bi bi-clock"></i> Kitchen Preparation Load</h5>
    <p class="mb-0"><?= Order::kitchenItemCount() ?> items in queue · Estimated prep time: <strong><?= $stats['estimated_wait'] ?> minutes</strong></p>
</div>
<h4 class="mb-3">Active Orders</h4>
<div class="table-responsive mb-4">
    <table class="table table-hover bg-white shadow-sm rounded overflow-hidden">
        <thead class="table-light"><tr><th>Order</th><th>Table</th><th>Customer</th><th>Status</th><th>Total</th></tr></thead>
        <tbody>
        <?php foreach ($orders as $o): ?>
        <tr>
            <td><?= e($o['order_ref'] ?? 'ORD-' . (1000 + $o['order_id'])) ?></td>
            <td><?= e($o['table_number'] ?? '—') ?></td>
            <td><?= e($o['customer_name']) ?><?php if (!empty($o['is_vip'])): ?> <span class="badge bg-warning text-dark">VIP</span><?php endif; ?></td>
            <td><span class="badge bg-info"><?= orderStatusLabel($o['order_status']) ?></span></td>
            <td><?= formatMoney((float)$o['total_amount']) ?></td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($orders)): ?>
        <tr><td colspan="5" class="text-center text-muted py-4">No active orders in the kitchen</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>
<div class="d-flex gap-2">
    <a href="<?= BASE_URL ?>/staff/order-queue.php" class="btn btn-staff btn-lg">View Order Queue</a>
    <a href="<?= BASE_URL ?>/staff/tables.php" class="btn btn-outline-secondary">Table Status</a>
</div>
<?php require BASE_PATH . '/views/layouts/staff-footer.php'; ?>
