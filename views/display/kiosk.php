<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#0F172A">
    <title>Smart Restaurant — Order Here</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= BASE_URL ?>/css/style.css?v=6" rel="stylesheet">
</head>
<body class="kiosk-body">
<header class="kiosk-header text-white py-3">
    <div class="container-fluid px-4 d-flex justify-content-between align-items-center">
        <h1 class="h3 mb-0"><i class="bi bi-shop"></i> Smart Restaurant</h1>
        <span class="badge kiosk-badge fs-6">Order Here</span>
    </div>
</header>

<div class="container-fluid kiosk-container px-4 py-3">
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="d-flex gap-2 mb-3">
                <input type="text" id="foodSearch" class="form-control form-control-lg kiosk-input" placeholder="Search menu...">
            </div>

            <div class="kiosk-section mb-4">
                <h4 class="kiosk-section-title"><i class="bi bi-star-fill text-accent"></i> Popular Choices</h4>
                <div class="row g-3" id="popularGrid">
                    <?php foreach ($popular as $food): ?>
                    <div class="col-md-4 col-xl">
                        <div class="card kiosk-popular-card h-100" data-item-id="<?= $food['item_id'] ?>" data-name="<?= e($food['item_name']) ?>" data-price="<?= $food['price'] ?>">
                            <img src="<?= imageUrl($food['image'] ?? '', $food['item_name']) ?>" class="card-img-top kiosk-popular-img" alt="<?= e($food['item_name']) ?>">
                            <div class="card-body text-center p-3">
                                <div class="popular-rank">#<?= $food['rank'] ?></div>
                                <h6 class="mb-1"><?= e($food['item_name']) ?></h6>
                                <p class="text-primary fw-bold mb-2"><?= formatMoney((float)$food['price']) ?></p>
                                <button type="button" class="btn btn-kiosk-add btn-sm w-100" data-id="<?= $food['item_id'] ?>" data-name="<?= e($food['item_name']) ?>" data-price="<?= $food['price'] ?>">Add</button>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <h4 class="kiosk-section-title mb-3"><i class="bi bi-grid"></i> Full Menu</h4>
            <div class="row g-3" id="menuGrid">
                <?php foreach ($menu as $item): ?>
                <div class="col-md-6 col-xl-4 menu-card" data-name="<?= e(strtolower($item['item_name'])) ?>">
                    <div class="card kiosk-food-card h-100">
                        <img src="<?= imageUrl($item['image'], $item['item_name']) ?>" class="card-img-top kiosk-food-img" alt="<?= e($item['item_name']) ?>">
                        <div class="card-body">
                            <span class="badge bg-secondary mb-1"><?= e($item['category']) ?></span>
                            <h5 class="card-title"><?= e($item['item_name']) ?></h5>
                            <p class="card-text text-muted small"><?= e($item['description']) ?></p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fs-5 fw-bold text-primary"><?= formatMoney((float)$item['price']) ?></span>
                                <button type="button" class="btn btn-kiosk-add btn-lg px-4" data-id="<?= $item['item_id'] ?>" data-name="<?= e($item['item_name']) ?>" data-price="<?= $item['price'] ?>">+ Add</button>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="kiosk-sidebar sticky-top">
                <div class="card app-card mb-3">
                    <div class="card-header kiosk-sidebar-header py-3">
                        <h4 class="mb-0"><i class="bi bi-receipt"></i> Your Order</h4>
                    </div>
                    <div class="card-body" id="cartPanel">
                        <p class="text-muted text-center py-3" id="emptyCart">Select items from the menu</p>
                        <div id="cartItems"></div>
                        <hr>
                        <div class="d-flex justify-content-between fs-5 fw-bold">
                            <span>Total</span>
                            <span class="text-primary" id="cartTotal">Rs. 0.00</span>
                        </div>
                    </div>
                </div>

                <div class="card app-card mb-3">
                    <div class="card-body">
                        <h5 class="mb-3"><i class="bi bi-table"></i> Select Table</h5>
                        <div class="row g-2" id="tableGrid">
                            <?php foreach ($tables as $t):
                                $disabled = $t['status'] !== 'Available';
                                $cls = match ($t['status']) {
                                    'Available' => 'table-select-available',
                                    'Occupied' => 'table-select-occupied',
                                    default => 'table-select-reserved',
                                };
                            ?>
                            <div class="col-6">
                                <button type="button"
                                    class="btn w-100 kiosk-table-btn <?= $cls ?> <?= $disabled ? 'disabled' : '' ?>"
                                    data-table-id="<?= $t['table_id'] ?>"
                                    data-table-number="<?= e($t['table_number']) ?>"
                                    data-capacity="<?= $t['capacity'] ?>"
                                    <?= $disabled ? 'disabled' : '' ?>>
                                    <strong><?= e($t['table_number']) ?></strong><br>
                                    <small><?= $t['capacity'] ?> seats · <?= e($t['status']) ?></small>
                                </button>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <p class="small text-muted mt-2 mb-0" id="selectedTableLabel">No table selected</p>
                    </div>
                </div>

                <div class="card app-card mb-3" id="previewCard" style="display:none;">
                    <div class="card-header bg-light border-bottom"><h5 class="mb-0">Order Preview</h5></div>
                    <div class="card-body small" id="orderPreview"></div>
                </div>

                <button type="button" id="confirmOrderBtn" class="btn btn-kiosk-confirm btn-lg w-100 py-3 mb-3" disabled>
                    <i class="bi bi-check-circle-fill"></i> Confirm Order
                </button>
            </div>
        </div>
    </div>
</div>

<div class="toast-container position-fixed top-0 end-0 p-3">
    <div id="kioskErrorToast" class="toast align-items-center text-bg-danger border-0" role="alert">
        <div class="d-flex">
            <div class="toast-body"></div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
</div>

<div class="modal fade" id="successModal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content text-center p-4 app-card">
            <i class="bi bi-check-circle-fill text-success display-1"></i>
            <h3 class="mt-3">Order Sent</h3>
            <p class="text-muted">Your order has been sent to the cashier.<br>Please wait for payment confirmation.</p>
            <button type="button" class="btn btn-kiosk-confirm btn-lg" data-bs-dismiss="modal" id="newOrderBtn">Place Another Order</button>
        </div>
    </div>
</div>

<script>const BASE_URL = '<?= BASE_URL ?>';</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= BASE_URL ?>/js/display.js?v=3"></script>
</body>
</html>
