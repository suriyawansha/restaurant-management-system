<?php $pageTitle = 'Cart'; require BASE_PATH . '/views/layouts/header.php'; ?>
<div class="container py-4">
    <h1>Your Cart</h1>
    <?php $cart = getCart(); if (empty($cart)): ?>
    <div class="alert alert-info">Your cart is empty. <a href="<?= BASE_URL ?>/menu.php">Browse menu</a></div>
    <?php else: ?>
    <div class="row">
        <div class="col-lg-8">
            <form method="post" action="<?= BASE_URL ?>/api/cart-update.php">
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead><tr><th>Item</th><th>Price</th><th>Qty</th><th>Subtotal</th><th></th></tr></thead>
                        <tbody>
                        <?php foreach ($cart as $item): ?>
                        <tr>
                            <td><?= e($item['item_name']) ?></td>
                            <td><?= formatMoney($item['price']) ?></td>
                            <td><input type="number" name="qty[<?= $item['item_id'] ?>]" value="<?= $item['quantity'] ?>" min="1" class="form-control form-control-sm" style="width:80px"></td>
                            <td><?= formatMoney($item['price'] * $item['quantity']) ?></td>
                            <td>
                                <a href="<?= BASE_URL ?>/api/cart-remove.php?item_id=<?= $item['item_id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Remove item?')"><i class="bi bi-trash"></i></a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <button type="submit" class="btn btn-outline-secondary">Update Quantities</button>
            </form>
        </div>
        <div class="col-lg-4">
            <div class="card shadow-sm cart-sidebar p-4">
                <h4>Order Summary</h4>
                <hr>
                <p class="d-flex justify-content-between"><span>Total</span><strong class="text-success"><?= formatMoney(cartTotal()) ?></strong></p>
                <a href="<?= BASE_URL ?>/checkout.php" class="btn btn-restaurant w-100 btn-lg">Proceed to Checkout</a>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>
<?php require BASE_PATH . '/views/layouts/footer.php'; ?>
