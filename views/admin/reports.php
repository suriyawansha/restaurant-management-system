<?php
$pageTitle = 'Reports';
$reportType = $_GET['type'] ?? 'daily';
require BASE_PATH . '/views/layouts/admin-header.php';
?>
<div class="p-4">
    <h1 class="text-white mb-4">Reports</h1>
    <div class="btn-group mb-4 flex-wrap">
        <a href="?type=daily" class="btn btn-<?= $reportType === 'daily' ? 'warning' : 'outline-light' ?>">Daily Sales</a>
        <a href="?type=weekly" class="btn btn-<?= $reportType === 'weekly' ? 'warning' : 'outline-light' ?>">Weekly Sales</a>
        <a href="?type=monthly" class="btn btn-<?= $reportType === 'monthly' ? 'warning' : 'outline-light' ?>">Monthly Sales</a>
        <a href="?type=foods" class="btn btn-<?= $reportType === 'foods' ? 'warning' : 'outline-light' ?>">Most Ordered Foods</a>
        <a href="?type=queue" class="btn btn-<?= $reportType === 'queue' ? 'warning' : 'outline-light' ?>">Queue Performance</a>
        <a href="?type=occupancy" class="btn btn-<?= $reportType === 'occupancy' ? 'warning' : 'outline-light' ?>">Table Occupancy</a>
        <a href="?type=utilization" class="btn btn-<?= $reportType === 'utilization' ? 'warning' : 'outline-light' ?>">Table Utilization</a>
        <a href="?type=cashier" class="btn btn-<?= $reportType === 'cashier' ? 'warning' : 'outline-light' ?>">Cashier Performance</a>
    </div>
    <?php if ($reportType === 'foods'): ?>
    <div class="card p-3">
        <h5>Most Ordered Items</h5>
        <table class="table"><thead><tr><th>Rank</th><th>Food</th><th>Orders</th></tr></thead>
        <tbody><?php foreach ($popular as $f): ?><tr><td>#<?= $f['rank'] ?></td><td><?= e($f['item_name']) ?></td><td><?= $f['total_orders'] ?></td></tr><?php endforeach; ?></tbody></table>
    </div>
    <?php elseif ($reportType === 'queue'): ?>
    <div class="card p-3">
        <h5>Queue Performance Report</h5>
        <canvas id="queueChart" height="100"></canvas>
        <table class="table mt-3"><thead><tr><th>Day</th><th>Orders Received</th><th>Orders Processed</th></tr></thead>
        <tbody><?php foreach ($queuePerf as $r): ?><tr><td><?= e($r['day']) ?></td><td><?= $r['enqueued'] ?></td><td><?= $r['dequeued'] ?></td></tr><?php endforeach; ?></tbody></table>
    </div>
    <script>
    new Chart(document.getElementById('queueChart'), {
        type: 'bar',
        data: {
            labels: <?= json_encode(array_column(array_reverse($queuePerf), 'day')) ?>,
            datasets: [
                { label: 'Orders Received', data: <?= json_encode(array_column(array_reverse($queuePerf), 'enqueued')) ?>, backgroundColor: '#28a745' },
                { label: 'Orders Processed', data: <?= json_encode(array_column(array_reverse($queuePerf), 'dequeued')) ?>, backgroundColor: '#dc3545' }
            ]
        }
    });
    </script>
    <?php elseif ($reportType === 'occupancy'): ?>
    <div class="card p-3">
        <h5>Table Occupancy Report</h5>
        <canvas id="occupancyChart" height="100"></canvas>
        <table class="table mt-3"><thead><tr><th>Status</th><th>Table Count</th></tr></thead>
        <tbody><?php foreach ($occupancy as $r): ?><tr><td><?= e($r['status']) ?></td><td><?= $r['table_count'] ?></td></tr><?php endforeach; ?></tbody></table>
    </div>
    <script>
    new Chart(document.getElementById('occupancyChart'), {
        type: 'doughnut',
        data: {
            labels: <?= json_encode(array_column($occupancy, 'status')) ?>,
            datasets: [{ data: <?= json_encode(array_column($occupancy, 'table_count')) ?>, backgroundColor: ['#28a745', '#dc3545', '#ffc107'] }]
        }
    });
    </script>
    <?php elseif ($reportType === 'utilization'): ?>
    <div class="card p-3">
        <h5>Table Utilization Report</h5>
        <table class="table"><thead><tr><th>Table</th><th>Capacity</th><th>Status</th><th>Total Orders</th><th>Revenue</th></tr></thead>
        <tbody><?php foreach ($utilization as $r): ?><tr><td><?= e($r['table_number']) ?></td><td><?= $r['capacity'] ?></td><td><?= e($r['status']) ?></td><td><?= $r['total_orders'] ?></td><td><?= formatMoney((float)$r['revenue']) ?></td></tr><?php endforeach; ?></tbody></table>
    </div>
    <?php elseif ($reportType === 'cashier'): ?>
    <div class="card p-3">
        <h5>Cashier Performance Report</h5>
        <table class="table"><thead><tr><th>Cashier</th><th>Total Orders</th><th>Orders Today</th><th>Total Revenue</th></tr></thead>
        <tbody><?php foreach ($cashierPerf as $r): ?><tr><td><?= e($r['full_name']) ?></td><td><?= $r['total_orders'] ?></td><td><?= $r['orders_today'] ?></td><td><?= formatMoney((float)$r['total_revenue']) ?></td></tr><?php endforeach; ?></tbody></table>
    </div>
    <?php else: ?>
    <div class="card p-3">
        <h5><?= ucfirst($reportType) ?> Sales Report</h5>
        <table class="table"><thead><tr><th>Period</th><th>Orders</th><th>Revenue</th></tr></thead>
        <tbody><?php foreach ($sales as $r): ?><tr><td><?= e($r['period_label']) ?></td><td><?= $r['order_count'] ?></td><td><?= formatMoney((float)$r['revenue']) ?></td></tr><?php endforeach; ?></tbody></table>
    </div>
    <?php endif; ?>
</div>
<?php require BASE_PATH . '/views/layouts/admin-footer.php'; ?>
