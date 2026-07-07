<?php $pageTitle = 'VIP Management'; require BASE_PATH . '/views/layouts/admin-header.php'; ?>
<div class="p-4">
    <h1 class="text-white mb-4">VIP Customer Management</h1>
    <p class="text-white-50">VIP customers are placed in the priority queue before regular customers.</p>
    <div class="card p-3">
        <table class="table">
            <thead><tr><th>Customer</th><th>Phone</th><th>Status</th><th>Action</th></tr></thead>
            <tbody>
            <?php foreach ($customers as $c): ?>
            <tr>
                <td><?= e($c['customer_name']) ?></td>
                <td><?= e($c['phone']) ?></td>
                <td><?= $c['is_vip'] ? '<span class="badge bg-warning text-dark">VIP</span>' : 'Regular' ?></td>
                <td>
                    <form method="post" class="d-inline">
                        <input type="hidden" name="customer_id" value="<?= $c['customer_id'] ?>">
                        <?php if ($c['is_vip']): ?>
                        <input type="hidden" name="set_vip" value="0">
                        <button type="submit" class="btn btn-sm btn-outline-secondary">Remove VIP</button>
                        <?php else: ?>
                        <input type="hidden" name="set_vip" value="1">
                        <button type="submit" class="btn btn-sm btn-warning">Make VIP</button>
                        <?php endif; ?>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require BASE_PATH . '/views/layouts/admin-footer.php'; ?>
