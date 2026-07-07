<?php $pageTitle = 'New Order'; require BASE_PATH . '/views/layouts/cashier-header.php'; ?>
<h2 class="mb-4">New Order</h2>
<div class="row g-4">
    <div class="col-lg-5">
        <div class="card p-4 shadow-sm">
            <form method="post" id="orderForm">
                <input type="hidden" name="action" value="confirm">
                <div class="mb-3">
                    <label class="form-label fw-bold">Order ID (Preview)</label>
                    <input type="text" class="form-control" value="<?= e($nextRef) ?>" readonly>
                    <small class="text-muted">Final ID assigned on confirm</small>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Customer Name</label>
                    <input type="text" name="customer_name" id="customerName" class="form-control" placeholder="Enter customer name" value="<?= e($draft['customer_name']) ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Phone (optional)</label>
                    <input type="text" name="phone" id="customerPhone" class="form-control" placeholder="Phone number" value="<?= e($draft['phone']) ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Select Table</label>
                    <select name="table_id" id="tableId" class="form-select" required>
                        <option value="">Choose available table...</option>
                        <?php foreach ($tables as $t): ?>
                        <option value="<?= $t['table_id'] ?>" <?= (string) $draft['table_id'] === (string) $t['table_id'] ? 'selected' : '' ?>>
                            <?= e($t['table_number']) ?> (<?= $t['capacity'] ?> seats)<?= $t['status'] !== 'Available' ? ' — ' . e($t['status']) : '' ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                    <?php if (empty($tables)): ?>
                    <small class="text-danger">No available tables. Free a table first.</small>
                    <?php endif; ?>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Total Amount</label>
                    <div class="display-6 text-success"><?= formatMoney(cartTotal()) ?></div>
                </div>
                <button type="submit" class="btn btn-cashier btn-lg w-100" <?= empty(getCart()) || empty($tables) ? 'disabled' : '' ?>>Confirm Order</button>
            </form>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card p-4 shadow-sm mb-3">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0">Food Items</h5>
                <a href="<?= BASE_URL ?>/cashier/clear-cart.php" class="btn btn-sm btn-outline-danger">Clear Cart</a>
            </div>
            <?php if (empty(getCart())): ?>
            <p class="text-muted">No items added yet. Select food from the menu below.</p>
            <?php else: ?>
            <table class="table table-sm">
                <thead><tr><th>Item</th><th>Qty</th><th>Price</th><th></th></tr></thead>
                <tbody>
                <?php foreach (getCart() as $item): ?>
                <tr>
                    <td><?= e($item['item_name']) ?></td>
                    <td><?= $item['quantity'] ?></td>
                    <td><?= formatMoney($item['price'] * $item['quantity']) ?></td>
                    <td>
                        <a href="<?= BASE_URL ?>/cashier/remove-item.php?item_id=<?= $item['item_id'] ?>" class="btn btn-sm btn-outline-danger">&times;</a>
                    </td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <?php endif; ?>
        </div>
        <div class="card p-4 shadow-sm">
            <h5 class="mb-3">Add Food</h5>
            <input type="text" id="menuSearch" class="form-control mb-3" placeholder="Search menu items...">
            <div class="row g-2" id="menuGrid">
                <?php foreach ($menu as $item): ?>
                <div class="col-md-6 menu-item" data-name="<?= e(strtolower($item['item_name'])) ?>">
                    <div class="border rounded p-2 d-flex justify-content-between align-items-center">
                        <div>
                            <strong><?= e($item['item_name']) ?></strong>
                            <div class="text-success small"><?= formatMoney((float)$item['price']) ?></div>
                        </div>
                        <form method="post" action="<?= BASE_URL ?>/cashier/add-item.php" class="add-item-form">
                            <input type="hidden" name="item_id" value="<?= $item['item_id'] ?>">
                            <input type="hidden" name="customer_name" class="draft-customer-name">
                            <input type="hidden" name="phone" class="draft-phone">
                            <input type="hidden" name="table_id" class="draft-table-id">
                            <button type="submit" class="btn btn-sm btn-cashier">Add</button>
                        </form>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
<script>
document.getElementById('menuSearch')?.addEventListener('input', (e) => {
    const q = e.target.value.toLowerCase();
    document.querySelectorAll('.menu-item').forEach(el => {
        el.style.display = el.dataset.name.includes(q) ? '' : 'none';
    });
});

document.querySelectorAll('.add-item-form').forEach((form) => {
    form.addEventListener('submit', () => {
        form.querySelector('.draft-customer-name').value = document.getElementById('customerName')?.value || '';
        form.querySelector('.draft-phone').value = document.getElementById('customerPhone')?.value || '';
        form.querySelector('.draft-table-id').value = document.getElementById('tableId')?.value || '';
    });
});
</script>
<?php require BASE_PATH . '/views/layouts/cashier-footer.php'; ?>
