<?php $pageTitle = 'Customers'; require BASE_PATH . '/views/layouts/admin-header.php'; ?>
<div class="p-4">
    <h1 class="text-white mb-4">Customer Management</h1>
    <div class="card p-3">
        <table class="table">
            <thead><tr><th>ID</th><th>Name</th><th>Phone</th><th>Email</th><th>VIP</th></tr></thead>
            <tbody>
            <?php foreach ($customers as $c): ?>
            <tr>
                <td><?= $c['customer_id'] ?></td>
                <td><?= e($c['customer_name']) ?></td>
                <td><?= e($c['phone']) ?></td>
                <td><?= e($c['email'] ?? '—') ?></td>
                <td><?= $c['is_vip'] ? '<span class="badge bg-warning text-dark">VIP</span>' : '—' ?></td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require BASE_PATH . '/views/layouts/admin-footer.php'; ?>
