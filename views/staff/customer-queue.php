<?php $pageTitle = 'Customer Queue'; require BASE_PATH . '/views/layouts/staff-header.php'; ?>
<h2 class="mb-4">Customer Queue Monitor</h2>
<p class="text-muted">Estimated wait time is calculated based on your position and average preparation time (<?= $avgPrep ?> min per order).</p>
<div class="table-responsive">
    <table class="table table-striped bg-white">
        <thead><tr><th>Pos</th><th>Order</th><th>Customer</th><th>VIP</th><th>Est. Wait</th><th>Status</th></tr></thead>
        <tbody>
        <?php
        $pos = 1;
        foreach (array_merge($queue['vip'], $queue['regular']) as $o):
            $wait = $pos * $avgPrep;
        ?>
        <tr class="<?= $o['is_vip'] ? 'table-warning' : '' ?>">
            <td><?= $pos++ ?></td>
            <td>#<?= $o['order_id'] ?></td>
            <td><?= e($o['customer_name']) ?></td>
            <td><?= $o['is_vip'] ? '★ VIP' : '' ?></td>
            <td><?= $wait ?> min</td>
            <td><?= e($o['order_status']) ?></td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php require BASE_PATH . '/views/layouts/staff-footer.php'; ?>
