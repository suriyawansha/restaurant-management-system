<?php $pageTitle = 'Table Status'; require BASE_PATH . '/views/layouts/staff-header.php'; ?>
<h2 class="mb-4">Table Status</h2>
<p class="text-muted">When customers leave, notify the cashier to free the table.</p>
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
                <p class="text-muted"><?= $table['capacity'] ?> seats</p>
                <span class="badge mb-3"><?= e($table['status']) ?></span>
                <?php if ($table['status'] === 'Occupied'): ?>
                <form method="post">
                    <input type="hidden" name="action" value="notify_departure">
                    <input type="hidden" name="table_id" value="<?= $table['table_id'] ?>">
                    <button class="btn btn-staff btn-sm w-100">Notify Cashier — Customer Left</button>
                </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?php require BASE_PATH . '/views/layouts/staff-footer.php'; ?>
