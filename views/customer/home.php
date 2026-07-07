<?php $pageTitle = 'Home'; require BASE_PATH . '/views/layouts/header.php'; ?>
<section class="hero-section text-white text-center py-5">
    <div class="container py-5">
        <h1 class="display-4 fw-bold">Welcome to Smart Restaurant</h1>
        <p class="lead col-lg-8 mx-auto">Order online, track your order status, and enjoy priority VIP service — fresh food delivered with care.</p>
        <a href="<?= BASE_URL ?>/menu.php" class="btn btn-warning btn-lg me-2">Browse Menu</a>
        <a href="<?= BASE_URL ?>/search.php" class="btn btn-outline-light btn-lg">Search Menu</a>
    </div>
</section>
<section class="container py-5">
    <h2 class="text-center mb-4">Customer Favorites</h2>
    <div class="row g-4">
        <?php foreach ($popular as $food): ?>
        <div class="col-md-4 col-lg">
            <div class="card food-card h-100 border-0 shadow-sm">
                <img src="<?= imageUrl($food['image']) ?>" class="card-img-top" alt="<?= e($food['item_name']) ?>">
                <div class="card-body">
                    <span class="badge bg-warning text-dark">#<?= $food['rank'] ?></span>
                    <h5 class="card-title mt-2"><?= e($food['item_name']) ?></h5>
                    <p class="text-muted small mb-0"><?= (int)$food['total_orders'] ?> orders</p>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>
<section class="bg-light py-5">
    <div class="container">
        <h2 class="text-center mb-4">Featured Menu</h2>
        <div class="row g-4">
            <?php foreach ($menu as $item): ?>
            <div class="col-md-6 col-lg-3">
                <div class="card food-card h-100 shadow-sm">
                    <img src="<?= imageUrl($item['image']) ?>" class="card-img-top" alt="">
                    <div class="card-body">
                        <h5><?= e($item['item_name']) ?></h5>
                        <p class="text-success fw-bold"><?= formatMoney((float)$item['price']) ?></p>
                        <form method="post" action="<?= BASE_URL ?>/api/cart-add.php">
                            <input type="hidden" name="item_id" value="<?= $item['item_id'] ?>">
                            <button class="btn btn-restaurant btn-sm w-100">Add to Cart</button>
                        </form>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php require BASE_PATH . '/views/layouts/footer.php'; ?>
