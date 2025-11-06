<?php require_once APP_PATH . '/views/admin/layouts/header.php'; ?>

<div class="d-flex justify-content-between mb-3">
    <h4>Manajemen Tag</h4>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">Tambah Tag Baru</div>
            <div class="card-body">
                <form method="POST" action="<?= adminUrl('tags?action=create') ?>">
                    <div class="mb-3">
                        <label class="form-label">Nama Tag</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Slug (opsional)</label>
                        <input type="text" name="slug" class="form-control">
                        <small class="text-muted">Kosongkan untuk generate otomatis</small>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-plus"></i> Tambah Tag
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card">
            <div class="card-header">Daftar Tag</div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nama</th>
                                <th>Slug</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($tags)): ?>
                            <tr><td colspan="4" class="text-center">Tidak ada data</td></tr>
                            <?php else: ?>
                                <?php foreach ($tags as $tag): ?>
                                <tr>
                                    <td><?= $tag['id'] ?></td>
                                    <td><?= e($tag['name']) ?></td>
                                    <td><?= e($tag['slug']) ?></td>
                                    <td>
                                        <a href="<?= adminUrl('tags?action=delete&id=' . $tag['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirmDelete()">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once APP_PATH . '/views/admin/layouts/footer.php'; ?>
