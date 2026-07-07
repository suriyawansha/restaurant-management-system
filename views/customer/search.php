<?php $pageTitle = 'Food Search'; require BASE_PATH . '/views/layouts/header.php'; ?>
<div class="container py-4">
    <h1>Search Menu</h1>
    <p class="text-muted">Find your favorite dishes by name or keyword.</p>
    <form method="get" class="row g-2 mb-4" id="searchForm">
        <div class="col-md-8">
            <input type="text" name="q" id="searchInput" class="form-control form-control-lg" placeholder="Search food..." value="<?= e($term) ?>" autocomplete="off">
        </div>
        <div class="col-md-4">
            <button type="submit" class="btn btn-restaurant btn-lg w-100">Search</button>
        </div>
    </form>
    <div id="searchResults">
        <?php if ($term !== ''): ?>
        <h4>Results for "<?= e($term) ?>" (<?= count($results) ?>)</h4>
        <?php if (empty($results)): ?>
        <div class="alert alert-info">No items found matching your search.</div>
        <?php else: ?>
        <div class="row g-3">
            <?php foreach ($results as $item): ?>
            <div class="col-md-4">
                <div class="card food-card shadow-sm">
                    <div class="card-body">
                        <h5><?= e($item['item_name']) ?></h5>
                        <p class="text-success fw-bold"><?= formatMoney((float)$item['price']) ?></p>
                        <span class="badge bg-secondary"><?= e($item['category']) ?></span>
                        <form method="post" action="<?= BASE_URL ?>/api/cart-add.php" class="mt-2">
                            <input type="hidden" name="item_id" value="<?= $item['item_id'] ?>">
                            <button class="btn btn-sm btn-restaurant">Add to Cart</button>
                        </form>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
        <?php endif; ?>
    </div>
</div>
<?php
$pageScripts = ['search.js'];
require BASE_PATH . '/views/layouts/footer.php';
?>
