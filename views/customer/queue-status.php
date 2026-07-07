<?php $pageTitle = 'Order Status'; require BASE_PATH . '/views/layouts/header.php'; ?>
<div class="container py-4">
    <h1>Order Status</h1>
    <form method="get" class="row g-2 mb-4">
        <div class="col-auto"><input type="number" name="order_id" class="form-control" placeholder="Order ID" value="<?= e($_GET['order_id'] ?? '') ?>"></div>
        <div class="col-auto"><button class="btn btn-restaurant">Track</button></div>
    </form>
    <?php if ($order && $waiting): ?>
    <div class="card shadow-sm p-4 mb-4 border-start border-5 border-warning">
        <h4>Order #<?= $order['order_id'] ?> — <?= e($order['customer_name']) ?></h4>
        <p>Status: <span class="badge bg-info"><?= e($order['order_status']) ?></span>
        <?php if ($order['is_vip']): ?><span class="badge bg-warning text-dark">VIP</span><?php endif; ?></p>
        <div class="row text-center g-3">
            <div class="col-md-4"><div class="stat-box"><div class="display-6"><?= $waiting['position'] ?></div><small>Queue Position</small></div></div>
            <div class="col-md-4"><div class="stat-box"><div class="display-6"><?= $waiting['estimated_minutes'] ?></div><small>Est. Minutes</small></div></div>
            <div class="col-md-4"><div class="stat-box"><div class="display-6"><?= $waiting['pending_orders'] ?></div><small>Orders Ahead (total pending)</small></div></div>
        </div>
    </div>
    <?php endif; ?>
    <h3>Current Order Queue</h3>
    <p class="text-muted">VIP orders are processed first, followed by regular orders in the order they were placed.</p>
    <?php if (!empty($queue['vip'])): ?>
    <h5 class="text-warning"><i class="bi bi-star-fill"></i> VIP Queue</h5>
    <div class="table-responsive mb-3">
        <table class="table table-sm table-warning">
            <thead><tr><th>#</th><th>Order</th><th>Customer</th><th>Status</th></tr></thead>
            <tbody>
            <?php foreach ($queue['vip'] as $i => $o): ?>
            <tr><td><?= $i+1 ?></td><td>#<?= $o['order_id'] ?></td><td><?= e($o['customer_name']) ?></td><td><?= e($o['order_status']) ?></td></tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
    <h5>Regular Queue</h5>
    <div class="table-responsive">
        <table class="table table-striped">
            <thead><tr><th>Pos</th><th>Order</th><th>Customer</th><th>Status</th><th>Amount</th></tr></thead>
            <tbody>
            <?php $pos = count($queue['vip'] ?? []) + 1; foreach ($queue['regular'] ?? [] as $o): ?>
            <tr><td><?= $pos++ ?></td><td>#<?= $o['order_id'] ?></td><td><?= e($o['customer_name']) ?></td><td><?= e($o['order_status']) ?></td><td><?= formatMoney((float)$o['total_amount']) ?></td></tr>
            <?php endforeach; ?>
            <?php if (empty($queue['vip']) && empty($queue['regular'])): ?>
            <tr><td colspan="5" class="text-center text-muted">Queue is empty</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
    <p><strong>Queue Length:</strong> <?= count($queue['vip'] ?? []) + count($queue['regular'] ?? []) ?></p>
</div>
<?php require BASE_PATH . '/views/layouts/footer.php'; ?>
