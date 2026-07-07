<?php $pageTitle = 'Menu'; require BASE_PATH . '/views/layouts/header.php'; ?>
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Our Menu</h1>
        <a href="<?= BASE_URL ?>/cart.php" class="btn btn-restaurant">View Cart (<?= cartCount() ?>)</a>
    </div>
    <p class="text-muted">Browse our full selection of dishes, organized by category.</p>
    <?php
    $byCat = [];
    foreach ($items as $item) {
        $byCat[$item['category']][] = $item;
    }
    foreach ($byCat as $cat => $catItems):
    ?>
    <h3 class="mt-4 text-restaurant"><?= e($cat) ?></h3>
    <div class="row g-4">
        <?php foreach ($catItems as $item): ?>
        <div class="col-md-6 col-lg-4">
            <div class="card food-card h-100 shadow-sm">
                <img src="<?= imageUrl($item['image']) ?>" class="card-img-top" alt="">
                <div class="card-body d-flex flex-column">
                    <h5><?= e($item['item_name']) ?></h5>
                    <p class="text-muted small flex-grow-1"><?= e($item['description']) ?></p>
                    <p class="fw-bold text-success"><?= formatMoney((float)$item['price']) ?></p>
                    <form method="post" action="<?= BASE_URL ?>/api/cart-add.php">
                        <input type="hidden" name="item_id" value="<?= $item['item_id'] ?>">
                        <input type="hidden" name="redirect" value="/menu.php">
                        <button class="btn btn-restaurant w-100"><i class="bi bi-plus-circle"></i> Add to Cart</button>
                    </form>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endforeach; ?>
</div>
<?php require BASE_PATH . '/views/layouts/footer.php'; ?>
