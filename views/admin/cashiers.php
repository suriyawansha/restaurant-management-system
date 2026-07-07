<?php $pageTitle = 'Cashier Management'; require BASE_PATH . '/views/layouts/admin-header.php'; ?>
<div class="p-4">
    <h1 class="text-white mb-4">Cashier Management</h1>
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card p-3">
                <h5>Add Cashier</h5>
                <form method="post">
                    <input type="hidden" name="action" value="add">
                    <div class="mb-2"><input name="full_name" class="form-control" placeholder="Full Name" required></div>
                    <div class="mb-2"><input name="email" type="email" class="form-control" placeholder="Email" required></div>
                    <div class="mb-2"><input name="password" type="password" class="form-control" placeholder="Password" required></div>
                    <button class="btn btn-restaurant w-100">Create Account</button>
                </form>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="card p-3">
                <table class="table table-hover">
                    <thead><tr><th>Name</th><th>Email</th><th>Joined</th><th>Actions</th></tr></thead>
                    <tbody>
                    <?php foreach ($cashiers as $cashier): ?>
                    <tr>
                        <td><?= e($cashier['full_name']) ?></td>
                        <td><?= e($cashier['email']) ?></td>
                        <td><?= e($cashier['created_at']) ?></td>
                        <td>
                            <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editCashier<?= $cashier['id'] ?>">Edit</button>
                            <form method="post" class="d-inline" onsubmit="return confirm('Remove this cashier?')">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="user_id" value="<?= $cashier['id'] ?>">
                                <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php foreach ($cashiers as $cashier): ?>
<div class="modal fade" id="editCashier<?= $cashier['id'] ?>" tabindex="-1">
    <div class="modal-dialog">
        <form method="post" class="modal-content">
            <input type="hidden" name="action" value="edit">
            <input type="hidden" name="user_id" value="<?= $cashier['id'] ?>">
            <div class="modal-header"><h5 class="modal-title">Edit Cashier</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <input name="full_name" class="form-control mb-2" value="<?= e($cashier['full_name']) ?>" required>
                <input name="email" type="email" class="form-control mb-2" value="<?= e($cashier['email']) ?>" required>
                <input name="password" type="password" class="form-control mb-2" placeholder="New password (leave blank to keep)">
            </div>
            <div class="modal-footer"><button class="btn btn-restaurant">Save</button></div>
        </form>
    </div>
</div>
<?php endforeach; ?>
<?php require BASE_PATH . '/views/layouts/admin-footer.php'; ?>
