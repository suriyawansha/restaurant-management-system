<?php $pageTitle = 'Checkout'; require BASE_PATH . '/views/layouts/header.php'; ?>
<div class="container py-4">
    <h1>Checkout</h1>
    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card shadow-sm p-4">
                <h5>Customer Details</h5>
                <?php
                $customer = null;
                if (isLoggedIn()) {
                    $customer = Customer::findByUserId($_SESSION['user_id']);
                    if ($customer) $_SESSION['customer_id'] = $customer['customer_id'];
                }
                ?>
                <form method="post" action="<?= BASE_URL ?>/api/place-order.php">
                    <?php if (!$customer): ?>
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" name="customer_name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Phone</label>
                        <input type="text" name="phone" class="form-control">
                    </div>
                    <?php else: ?>
                    <p><strong><?= e($customer['customer_name']) ?></strong> — <?= e($customer['phone']) ?>
                    <?php if ($customer['is_vip']): ?><span class="badge bg-warning text-dark ms-2">VIP Priority Service</span><?php endif; ?>
                    </p>
                    <?php endif; ?>
                    <h5 class="mt-4">Order Items</h5>
                    <ul class="list-group list-group-flush mb-3">
                        <?php foreach (getCart() as $item): ?>
                        <li class="list-group-item d-flex justify-content-between">
                            <span><?= e($item['item_name']) ?> × <?= $item['quantity'] ?></span>
                            <span><?= formatMoney($item['price'] * $item['quantity']) ?></span>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                    <button type="submit" class="btn btn-restaurant btn-lg w-100">Place Order</button>
                </form>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card bg-light p-4">
                <h5><i class="bi bi-clock"></i> Smart Waiting Time</h5>
                <p class="small text-muted">Estimated Time = Pending Orders × Avg Prep Time (<?= Order::getAvgPrepTime() ?> min)</p>
                <?php $pending = Order::pendingCount(); ?>
                <p class="mb-0">Current queue: <strong><?= $pending ?></strong> orders</p>
                <p>Est. wait for new order: <strong class="text-restaurant"><?= ($pending + 1) * Order::getAvgPrepTime() ?> min</strong></p>
            </div>
        </div>
    </div>
</div>
<?php require BASE_PATH . '/views/layouts/footer.php'; ?>
