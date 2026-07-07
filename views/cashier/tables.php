<?php $pageTitle = 'Table Management'; require BASE_PATH . '/views/layouts/cashier-header.php'; ?>
<h2 class="mb-4">Table Management</h2>
<div class="row g-3 mb-4">
    <div class="col-md-4"><div class="stat-card-cashier"><h3><?= RestaurantTable::countByStatus('Available') ?></h3><p>Available</p></div></div>
    <div class="col-md-4"><div class="stat-card-cashier"><h3><?= RestaurantTable::countByStatus('Occupied') ?></h3><p>Occupied</p></div></div>
    <div class="col-md-4"><div class="stat-card-cashier"><h3><?= RestaurantTable::countByStatus('Reserved') ?></h3><p>Reserved</p></div></div>
</div>
<div class="row g-3">
    <?php foreach ($tables as $table):
        $statusClass = match ($table['status']) {
            'Available' => 'table-available',
            'Occupied' => 'table-occupied',
            'Reserved' => 'table-reserved',
            default => '',
        };
    ?>
    <div class="col-md-6 col-lg-3">
        <div class="card table-card <?= $statusClass ?> h-100">
            <div class="card-body text-center">
                <i class="bi bi-table display-6"></i>
                <h5 class="mt-2"><?= e($table['table_number']) ?></h5>
                <p class="text-muted mb-1"><?= $table['capacity'] ?> seats</p>
                <span class="badge mb-3"><?= e($table['status']) ?></span>
                <form method="post" class="d-grid gap-1">
                    <input type="hidden" name="table_id" value="<?= $table['table_id'] ?>">
                    <?php if ($table['status'] === 'Occupied'): ?>
                    <input type="hidden" name="action" value="customer_left">
                    <button class="btn btn-sm btn-success">Customer Left — Free Table</button>
                    <?php else: ?>
                    <input type="hidden" name="action" value="set_status">
                    <select name="status" class="form-select form-select-sm">
                        <option value="Available" <?= $table['status'] === 'Available' ? 'selected' : '' ?>>Available</option>
                        <option value="Occupied" <?= $table['status'] === 'Occupied' ? 'selected' : '' ?>>Occupied</option>
                        <option value="Reserved" <?= $table['status'] === 'Reserved' ? 'selected' : '' ?>>Reserved</option>
                    </select>
                    <button class="btn btn-sm btn-cashier">Update Status</button>
                    <?php endif; ?>
                </form>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?php require BASE_PATH . '/views/layouts/cashier-footer.php'; ?>
