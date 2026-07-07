<?php $pageTitle = 'Order Queue'; require BASE_PATH . '/views/layouts/staff-header.php'; ?>
<h2 class="mb-4">Food Preparation Queue</h2>
<p class="text-muted">Queue length: <strong><?= count($queue['vip']) + count($queue['regular']) ?></strong></p>
<form method="post" action="<?= BASE_URL ?>/staff/process-order.php" class="mb-3">
    <button name="process_next" value="1" class="btn btn-staff btn-lg"><i class="bi bi-play-fill"></i> Start Next Order</button>
</form>
<div class="row g-4">
    <div class="col-md-6">
        <h5 class="text-warning">Priority Queue (<?= count($queue['vip']) ?>)</h5>
        <?php foreach ($queue['vip'] as $o): ?>
        <div class="card mb-2 border-warning">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                        <strong><?= e($o['order_ref'] ?? 'ORD-' . (1000 + $o['order_id'])) ?></strong>
                        — <?= e($o['customer_name']) ?>
                        <?php if (!empty($o['table_number'])): ?><span class="badge bg-secondary"><?= e($o['table_number']) ?></span><?php endif; ?>
                        <span class="badge bg-warning text-dark">VIP</span>
                    </div>
                </div>
                <form method="post" action="<?= BASE_URL ?>/staff/process-order.php" class="d-flex gap-1">
                    <input type="hidden" name="order_id" value="<?= $o['order_id'] ?>">
                    <select name="status" class="form-select form-select-sm">
                        <option value="preparing">Preparing</option>
                        <option value="ready">Ready</option>
                        <option value="completed">Completed</option>
                    </select>
                    <button class="btn btn-sm btn-success">Update</button>
                </form>
            </div>
        </div>
        <?php endforeach; ?>
        <?php if (empty($queue['vip'])): ?><p class="text-muted small">No VIP orders in queue</p><?php endif; ?>
    </div>
    <div class="col-md-6">
        <h5>Regular Queue (<?= count($queue['regular']) ?>)</h5>
        <?php foreach ($queue['regular'] as $o): ?>
        <div class="card mb-2">
            <div class="card-body">
                <div class="mb-2">
                    <strong><?= e($o['order_ref'] ?? 'ORD-' . (1000 + $o['order_id'])) ?></strong>
                    — <?= e($o['customer_name']) ?>
                    <?php if (!empty($o['table_number'])): ?><span class="badge bg-secondary"><?= e($o['table_number']) ?></span><?php endif; ?>
                </div>
                <form method="post" action="<?= BASE_URL ?>/staff/process-order.php" class="d-flex gap-1">
                    <input type="hidden" name="order_id" value="<?= $o['order_id'] ?>">
                    <select name="status" class="form-select form-select-sm">
                        <option value="preparing">Preparing</option>
                        <option value="ready">Ready</option>
                        <option value="completed">Completed</option>
                    </select>
                    <button class="btn btn-sm btn-success">Mark Ready / Complete</button>
                </form>
            </div>
        </div>
        <?php endforeach; ?>
        <?php if (empty($queue['regular'])): ?><p class="text-muted small">No regular orders in queue</p><?php endif; ?>
    </div>
</div>
<?php require BASE_PATH . '/views/layouts/staff-footer.php'; ?>
