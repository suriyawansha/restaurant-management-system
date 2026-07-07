<?php $pageTitle = 'Order Confirmed'; require BASE_PATH . '/views/layouts/header.php'; ?>
<div class="container py-5 text-center">
    <div class="confirmation-icon mb-3"><i class="bi bi-check-circle-fill text-success display-1"></i></div>
    <h1>Order Placed Successfully!</h1>
    <p class="lead">Order #<?= $order['order_id'] ?> — <?= formatMoney((float)$order['total_amount']) ?></p>
    <?php if ($order['is_vip']): ?><span class="badge bg-warning text-dark mb-3">VIP Priority — Your order will be processed first</span><?php endif; ?>
    <div class="row justify-content-center mt-4">
        <div class="col-md-6">
            <div class="card shadow-sm p-4 text-start">
                <h5><i class="bi bi-hourglass-split"></i> Estimated Wait Time</h5>
                <ul class="list-unstyled mb-0">
                    <li><strong>Position in Line:</strong> <?= $waiting['position'] ?: 'Calculating...' ?></li>
                    <li><strong>Pending Orders:</strong> <?= $waiting['pending_orders'] ?></li>
                    <li><strong>Estimated Waiting Time:</strong> <span class="text-restaurant fw-bold"><?= $waiting['estimated_minutes'] ?> minutes</span></li>
                </ul>
                <p class="small text-muted mt-2 mb-0">Formula: Position × <?= $waiting['avg_prep_minutes'] ?> min avg prep time</p>
            </div>
        </div>
    </div>
    <div class="mt-4">
        <a href="<?= BASE_URL ?>/queue-status.php?order_id=<?= $order['order_id'] ?>" class="btn btn-restaurant">Track Order</a>
        <a href="<?= BASE_URL ?>/menu.php" class="btn btn-outline-secondary">Order More</a>
    </div>
</div>
<?php require BASE_PATH . '/views/layouts/footer.php'; ?>
