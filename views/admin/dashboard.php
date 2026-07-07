<?php $pageTitle = 'Admin Dashboard'; require BASE_PATH . '/views/layouts/admin-header.php'; ?>
<div class="p-4">
    <h1 class="text-white mb-4">Admin Dashboard</h1>
    <div class="row g-3 mb-4">
        <div class="col-md-3"><div class="stat-card"><h3><?= $stats['customers'] ?></h3><p>Total Customers</p></div></div>
        <div class="col-md-3"><div class="stat-card"><h3><?= $stats['orders'] ?></h3><p>Total Orders</p></div></div>
        <div class="col-md-3"><div class="stat-card"><h3><?= formatMoney($stats['revenue']) ?></h3><p>Daily Revenue</p></div></div>
        <div class="col-md-3"><div class="stat-card"><h3><?= $stats['menu_items'] ?></h3><p>Menu Items</p></div></div>
        <div class="col-md-3"><div class="stat-card"><h3><?= $stats['tables'] ?></h3><p>Total Tables</p></div></div>
        <div class="col-md-3"><div class="stat-card"><h3><?= $stats['active_tables'] ?></h3><p>Active Tables</p></div></div>
    </div>
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card p-3">
                <h5>Sales Chart (Daily)</h5>
                <canvas id="salesChart" height="120"></canvas>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card p-3">
                <h5>Most Popular Items</h5>
                <ul class="list-group list-group-flush">
                    <?php foreach ($popular as $f): ?>
                    <li class="list-group-item d-flex justify-content-between">
                        <span>#<?= $f['rank'] ?> <?= e($f['item_name']) ?></span>
                        <span class="badge bg-secondary"><?= $f['total_orders'] ?></span>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const labels = <?= json_encode(array_column(array_reverse($salesDaily), 'period_label')) ?>;
    const data = <?= json_encode(array_map('floatval', array_column(array_reverse($salesDaily), 'revenue'))) ?>;
    new Chart(document.getElementById('salesChart'), {
        type: 'line',
        data: { labels, datasets: [{ label: 'Revenue (Rs.)', data, borderColor: '#d4a017', fill: true, backgroundColor: 'rgba(212,160,23,0.2)' }] },
        options: { responsive: true, plugins: { legend: { display: false } } }
    });
});
</script>
<?php require BASE_PATH . '/views/layouts/admin-footer.php'; ?>
