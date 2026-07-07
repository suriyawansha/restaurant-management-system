<?php $pageTitle = 'Menu Management'; require BASE_PATH . '/views/layouts/admin-header.php'; ?>
<div class="p-4">
    <h1 class="text-white mb-4">Menu Management</h1>
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card p-3">
                <h5 class="mb-3">Add Menu Item</h5>
                <form method="post" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="add">
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Name</label>
                        <input name="item_name" class="form-control" placeholder="Item name" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Description</label>
                        <textarea name="description" class="form-control" placeholder="Short description" rows="2"></textarea>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Category</label>
                        <input name="category" class="form-control" placeholder="e.g. Pizza, Main" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Price (Rs.)</label>
                        <input name="price" type="number" step="0.01" min="0" class="form-control" placeholder="0.00" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Food Image</label>
                        <input type="file" name="image_file" class="form-control menu-image-input" accept="image/jpeg,image/png,image/webp,image/gif">
                        <div class="form-text">JPG, PNG, WebP or GIF. Max 2MB.</div>
                        <img src="" alt="" class="menu-image-preview mt-2 d-none" width="120" height="90">
                    </div>
                    <button class="btn btn-restaurant w-100">Add Menu Item</button>
                </form>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="card p-3">
                <table class="table table-hover align-middle">
                    <thead><tr><th>Image</th><th>Name</th><th>Category</th><th>Price</th><th>Actions</th></tr></thead>
                    <tbody>
                    <?php foreach ($items as $item): ?>
                    <tr>
                        <td>
                            <img src="<?= imageUrl($item['image'], $item['item_name']) ?>" alt="<?= e($item['item_name']) ?>" class="menu-thumb rounded">
                        </td>
                        <td>
                            <strong><?= e($item['item_name']) ?></strong>
                            <?php if (!$item['is_available']): ?><span class="badge bg-secondary ms-1">Hidden</span><?php endif; ?>
                        </td>
                        <td><?= e($item['category']) ?></td>
                        <td><?= formatMoney((float)$item['price']) ?></td>
                        <td>
                            <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#edit<?= $item['item_id'] ?>">Edit</button>
                            <form method="post" class="d-inline" onsubmit="return confirm('Delete this item?')">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="item_id" value="<?= $item['item_id'] ?>">
                                <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($items)): ?>
                    <tr><td colspan="5" class="text-center text-muted py-4">No menu items yet. Add your first item.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php foreach ($items as $item): ?>
<div class="modal fade" id="edit<?= $item['item_id'] ?>" tabindex="-1">
    <div class="modal-dialog">
        <form method="post" class="modal-content" enctype="multipart/form-data">
            <input type="hidden" name="action" value="edit">
            <input type="hidden" name="item_id" value="<?= $item['item_id'] ?>">
            <div class="modal-header"><h5 class="modal-title">Edit Item</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="text-center mb-3">
                    <img src="<?= imageUrl($item['image'], $item['item_name']) ?>" alt="" class="menu-edit-preview rounded" id="previewEdit<?= $item['item_id'] ?>">
                </div>
                <input name="item_name" class="form-control mb-2" value="<?= e($item['item_name']) ?>" required>
                <textarea name="description" class="form-control mb-2"><?= e($item['description']) ?></textarea>
                <input name="category" class="form-control mb-2" value="<?= e($item['category']) ?>" required>
                <input name="price" type="number" step="0.01" min="0" class="form-control mb-2" value="<?= $item['price'] ?>" required>
                <label class="form-label small fw-semibold">Replace Image</label>
                <input type="file" name="image_file" class="form-control mb-2 menu-image-input" accept="image/jpeg,image/png,image/webp,image/gif" data-preview="#previewEdit<?= $item['item_id'] ?>">
                <div class="form-text mb-2">Leave empty to keep the current image.</div>
                <div class="form-check"><input class="form-check-input" type="checkbox" name="is_available" id="avail<?= $item['item_id'] ?>" <?= $item['is_available'] ? 'checked' : '' ?>><label class="form-check-label" for="avail<?= $item['item_id'] ?>">Available on menu</label></div>
            </div>
            <div class="modal-footer"><button class="btn btn-restaurant">Save Changes</button></div>
        </form>
    </div>
</div>
<?php endforeach; ?>
<script>
document.querySelectorAll('.menu-image-input').forEach((input) => {
    input.addEventListener('change', () => {
        const file = input.files?.[0];
        const preview = input.dataset.preview
            ? document.querySelector(input.dataset.preview)
            : input.closest('form')?.querySelector('.menu-image-preview');
        if (!file || !preview) return;
        preview.src = URL.createObjectURL(file);
        preview.classList.remove('d-none');
    });
});
</script>
<?php require BASE_PATH . '/views/layouts/admin-footer.php'; ?>
