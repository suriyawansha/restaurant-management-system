<?php $pageTitle = 'Table Management'; require BASE_PATH . '/views/layouts/admin-header.php'; ?>
<div class="p-4">
    <h1 class="text-white mb-4">Table Management</h1>
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card p-3">
                <h5>Add Table</h5>
                <form method="post">
                    <input type="hidden" name="action" value="add">
                    <div class="mb-2"><input name="table_number" class="form-control" placeholder="Table Number" required></div>
                    <div class="mb-2"><input name="capacity" type="number" class="form-control" placeholder="Capacity" min="1" required></div>
                    <div class="mb-2">
                        <select name="status" class="form-select">
                            <option value="Available">Available</option>
                            <option value="Occupied">Occupied</option>
                            <option value="Reserved">Reserved</option>
                        </select>
                    </div>
                    <button class="btn btn-restaurant w-100">Add Table</button>
                </form>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="card p-3">
                <table class="table table-hover">
                    <thead><tr><th>ID</th><th>Number</th><th>Capacity</th><th>Status</th><th>Actions</th></tr></thead>
                    <tbody>
                    <?php foreach ($tables as $table): ?>
                    <tr>
                        <td><?= $table['table_id'] ?></td>
                        <td><?= e($table['table_number']) ?></td>
                        <td><?= $table['capacity'] ?></td>
                        <td><span class="badge bg-secondary"><?= e($table['status']) ?></span></td>
                        <td>
                            <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editTable<?= $table['table_id'] ?>">Edit</button>
                            <form method="post" class="d-inline" onsubmit="return confirm('Delete this table?')">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="table_id" value="<?= $table['table_id'] ?>">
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
<?php foreach ($tables as $table): ?>
<div class="modal fade" id="editTable<?= $table['table_id'] ?>" tabindex="-1">
    <div class="modal-dialog">
        <form method="post" class="modal-content">
            <input type="hidden" name="action" value="edit">
            <input type="hidden" name="table_id" value="<?= $table['table_id'] ?>">
            <div class="modal-header"><h5 class="modal-title">Edit Table</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <input name="table_number" class="form-control mb-2" value="<?= e($table['table_number']) ?>" required>
                <input name="capacity" type="number" class="form-control mb-2" value="<?= $table['capacity'] ?>" min="1" required>
                <select name="status" class="form-select">
                    <?php foreach (['Available', 'Occupied', 'Reserved'] as $s): ?>
                    <option value="<?= $s ?>" <?= $table['status'] === $s ? 'selected' : '' ?>><?= $s ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="modal-footer"><button class="btn btn-restaurant">Save</button></div>
        </form>
    </div>
</div>
<?php endforeach; ?>
<?php require BASE_PATH . '/views/layouts/admin-footer.php'; ?>
