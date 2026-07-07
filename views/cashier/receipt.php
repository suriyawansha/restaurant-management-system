<?php $pageTitle = 'Receipt'; require BASE_PATH . '/views/layouts/cashier-header.php'; ?>
<?php
$itemsSubtotal = 0.0;
foreach ($order['items'] as $item) {
    $itemsSubtotal += (float) $item['unit_price'] * (int) $item['quantity'];
}
$isVip = !empty($order['is_vip']);
$discountPercent = $isVip ? Order::getVipDiscountPercent() : 0;
$discountAmount = $isVip ? round($itemsSubtotal * $discountPercent / 100, 2) : 0.0;
?>
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card p-4 shadow receipt-card" id="receipt">
            <div class="text-center mb-3">
                <h4>Smart Restaurant</h4>
                <p class="text-muted mb-0">Order Receipt</p>
            </div>
            <hr>
            <p><strong>Order ID:</strong> <?= e($order['order_ref']) ?></p>
            <p><strong>Customer Phone:</strong> <?= e($order['phone'] ?? 'N/A') ?></p>
            <p><strong>Customer Name:</strong> <?= e($order['customer_name']) ?>
                <?php if ($isVip): ?><span class="badge bg-warning text-dark ms-1"><i class="bi bi-star-fill"></i> VIP</span><?php endif; ?>
            </p>
            <p><strong>Table:</strong> <?= e($order['table_number'] ?? 'N/A') ?></p>
            <p><strong>Date:</strong> <?= e($order['order_date']) ?></p>
            <p><strong>Cashier:</strong> <?= e($order['cashier_name'] ?? 'N/A') ?></p>
            <hr>
            <table class="table table-sm">
                <thead><tr><th>Item</th><th>Qty</th><th>Amount</th></tr></thead>
                <tbody>
                <?php foreach ($order['items'] as $item): ?>
                <tr>
                    <td><?= e($item['item_name']) ?></td>
                    <td><?= $item['quantity'] ?></td>
                    <td><?= formatMoney($item['unit_price'] * $item['quantity']) ?></td>
                </tr>
                <?php endforeach; ?>
                </tbody>
                <tfoot>
                <tr><th colspan="2">Subtotal</th><th><?= formatMoney($itemsSubtotal) ?></th></tr>
                <?php if ($isVip): ?>
                <tr class="text-success"><th colspan="2">VIP Discount (<?= $discountPercent ?>%)</th><th>-<?= formatMoney($discountAmount) ?></th></tr>
                <?php endif; ?>
                <tr><th colspan="2">Total Paid</th><th><?= formatMoney((float)$order['total_amount']) ?></th></tr>
                </tfoot>
            </table>
            <p>
                <strong>Payment:</strong>
                <span class="badge bg-<?= $order['payment_status'] === 'paid' ? 'success' : 'warning' ?>">
                    <?= ucfirst($order['payment_status']) ?>
                </span>
                <?php if ($order['payment_method']): ?> — <?= e($order['payment_method']) ?><?php endif; ?>
            </p>
            <p><strong>Status:</strong> <span class="badge bg-info"><?= orderStatusLabel($order['order_status']) ?></span></p>
        </div>
        <div class="d-flex gap-2 mt-3 no-print">
            <?php if ($order['payment_status'] !== 'paid'): ?>
            <form method="post" action="<?= BASE_URL ?>/cashier/payment.php" class="flex-grow-1">
                <input type="hidden" name="order_id" value="<?= $order['order_id'] ?>">
                <div class="input-group">
                    <select name="payment_method" class="form-select">
                        <option>Cash</option>
                        <option>Card</option>
                        <option>Digital Wallet</option>
                    </select>
                    <button class="btn btn-cashier">Accept Payment</button>
                </div>
            </form>
            <?php endif; ?>
            <button onclick="window.print()" class="btn btn-outline-secondary"><i class="bi bi-printer"></i> Print Receipt</button>
            <a href="<?= BASE_URL ?>/cashier/dashboard.php" class="btn btn-outline-primary">Back to Dashboard</a>
        </div>
    </div>
</div>
<?php require BASE_PATH . '/views/layouts/cashier-footer.php'; ?>
