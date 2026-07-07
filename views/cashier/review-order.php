<?php $pageTitle = 'Review Order'; require BASE_PATH . '/views/layouts/cashier-header.php'; ?>
<?php
$itemCount = Order::countItems($order['items']);
$subtotal = (float) $order['total_amount'];
?>
<div class="row g-4">
    <div class="col-lg-8">
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
            <h2 class="mb-0">Review Order #<?= $order['order_id'] ?></h2>
            <span class="badge bg-secondary"><?= customerOrderStatusLabel($order['order_status']) ?></span>
        </div>

        <div class="card shadow-sm mb-3">
            <div class="card-header bg-white fw-bold">Order from Customer Display</div>
            <div class="card-body">
                <div class="row mb-3 g-3">
                    <div class="col-md-4"><strong>Table:</strong> <?= e($order['table_number']) ?></div>
                    <div class="col-md-4"><strong>Subtotal:</strong> <?= formatMoney($subtotal) ?></div>
                    <div class="col-md-4"><strong>Est. Prep:</strong> <?= (int)$order['estimated_time'] ?> min <small class="text-muted">(<?= $itemCount ?> items)</small></div>
                </div>
                <form method="post">
                    <input type="hidden" name="action" value="update">
                    <input type="hidden" name="customer_order_id" value="<?= $order['order_id'] ?>">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Change Table</label>
                        <select name="table_id" class="form-select" required>
                            <?php foreach ($tables as $t): ?>
                            <option value="<?= $t['table_id'] ?>" <?= (int)$order['table_id'] === (int)$t['table_id'] ? 'selected' : '' ?>
                                <?= !in_array($t['status'], ['Available', 'Reserved']) && (int)$order['table_id'] !== (int)$t['table_id'] ? 'disabled' : '' ?>>
                                <?= e($t['table_number']) ?> (<?= $t['capacity'] ?> seats) — <?= e($t['status']) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <table class="table align-middle">
                        <thead><tr><th>Item</th><th>Price</th><th>Qty</th><th>Subtotal</th></tr></thead>
                        <tbody>
                        <?php foreach ($order['items'] as $item): ?>
                        <tr>
                            <td><?= e($item['item_name']) ?></td>
                            <td><?= formatMoney((float)$item['unit_price']) ?></td>
                            <td><input type="number" name="qty[<?= $item['item_id'] ?>]" value="<?= $item['quantity'] ?>" min="0" class="form-control form-control-sm" style="width:80px"></td>
                            <td><?= formatMoney($item['unit_price'] * $item['quantity']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                    <div class="mb-3">
                        <label class="form-label">Add Item</label>
                        <select name="new_item" class="form-select">
                            <option value="">— Add food item —</option>
                            <?php foreach ($menu as $m): ?>
                            <option value="<?= $m['item_id'] ?>"><?= e($m['item_name']) ?> — <?= formatMoney((float)$m['price']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-outline-secondary"><i class="bi bi-pencil"></i> Save Changes</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card shadow-sm border-success sticky-top">
            <div class="card-header bg-success text-white fw-bold">Payment &amp; Confirm</div>
            <div class="card-body" data-order-subtotal="<?= $subtotal ?>" data-vip-discount="<?= (int)$vipDiscountPercent ?>">
                <form method="post">
                    <input type="hidden" name="action" value="pay">
                    <input type="hidden" name="customer_order_id" value="<?= $order['order_id'] ?>">
                    <div class="mb-3">
                        <label class="form-label fw-bold" for="customerPhone">Customer Phone Number *</label>
                        <input type="tel" id="customerPhone" name="customer_phone" class="form-control form-control-lg" placeholder="07XXXXXXXX" value="<?= e($order['customer_phone'] ?? '') ?>" required autocomplete="tel">
                        <div class="form-text">Enter phone to check VIP membership</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="customerName">Customer Name (optional)</label>
                        <input type="text" id="customerName" name="customer_name" class="form-control" placeholder="Customer name" value="<?= e($order['customer_name'] ?? '') ?>">
                    </div>

                    <div id="vipOfferPanel" class="alert alert-warning border-warning d-none mb-3">
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <i class="bi bi-star-fill text-warning fs-5"></i>
                            <strong>VIP Customer</strong>
                        </div>
                        <p class="mb-0 small vip-discount-label"><?= (int)$vipDiscountPercent ?>% VIP discount applied automatically</p>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Payment Method</label>
                        <select name="payment_method" class="form-select form-select-lg">
                            <option>Cash</option>
                            <option>Card</option>
                            <option>Digital Wallet</option>
                        </select>
                    </div>
                    <div class="payment-summary bg-light rounded p-3 mb-3">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal</span>
                            <span id="paymentSubtotal"><?= formatMoney($subtotal) ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-2 text-success d-none" id="vipDiscountRow">
                            <span>VIP Discount</span>
                            <span id="paymentDiscount">-<?= formatMoney(0) ?></span>
                        </div>
                        <div class="d-flex justify-content-between fs-5 fw-bold border-top pt-2 mt-2">
                            <span>Total Due</span>
                            <span class="text-success" id="paymentTotalDue"><?= formatMoney($subtotal) ?></span>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-cashier btn-lg w-100 mb-2">
                        <i class="bi bi-credit-card"></i> Confirm Payment &amp; Send to Kitchen
                    </button>
                </form>
                <a href="<?= BASE_URL ?>/cashier/dashboard.php" class="btn btn-outline-secondary w-100">Back to Dashboard</a>
            </div>
        </div>
    </div>
</div>
<?php
$pageScripts = ['cashier-review.js'];
require BASE_PATH . '/views/layouts/cashier-footer.php';
?>
