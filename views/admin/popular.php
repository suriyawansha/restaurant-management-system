<?php $pageTitle = 'Popular Foods'; require BASE_PATH . '/views/layouts/admin-header.php'; ?>
<div class="p-4">
    <h1 class="text-white mb-4">Popular Items</h1>
    <div class="row g-4">
        <?php foreach ($top5 as $food): ?>
        <div class="col-md-4 col-lg">
            <div class="card h-100 text-center p-4">
                <div class="display-4 text-warning">#<?= $food['rank'] ?></div>
                <h5><?= e($food['item_name']) ?></h5>
                <p class="text-muted"><?= e($food['category'] ?? '') ?></p>
                <h3 class="text-success"><?= (int)$food['total_orders'] ?></h3>
                <small class="text-muted">Total Orders</small>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>
<?php require BASE_PATH . '/views/layouts/admin-footer.php'; ?>
