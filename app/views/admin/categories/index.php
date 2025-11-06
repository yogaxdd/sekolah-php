<?php require_once APP_PATH . '/views/admin/layouts/header.php'; ?>

<div class="d-flex justify-content-between mb-3">
    <h4>Manajemen Kategori</h4>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">Tambah Kategori Baru</div>
            <div class="card-body">
                <form method="POST" action="<?= adminUrl('categories?action=create') ?>">
                    <div class="mb-3">
                        <label class="form-label">Nama Kategori</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Slug (opsional)</label>
                        <input type="text" name="slug" class="form-control">
                        <small class="text-muted">Kosongkan untuk generate otomatis</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tipe</label>
                        <select name="type" class="form-select">
                            <option value="news">Berita</option>
                            <option value="doc">Dokumen</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-plus"></i> Tambah Kategori
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card">
            <div class="card-header">Daftar Kategori</div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nama</th>
                                <th>Slug</th>
                                <th>Tipe</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($categories)): ?>
                            <tr><td colspan="5" class="text-center">Tidak ada data</td></tr>
                            <?php else: ?>
                                <?php foreach ($categories as $category): ?>
                                <tr>
                                    <td><?= $category['id'] ?></td>
                                    <td><?= e($category['name']) ?></td>
                                    <td><?= e($category['slug']) ?></td>
                                    <td><span class="badge bg-info"><?= e($category['type']) ?></span></td>
                                    <td>
                                        <a href="<?= adminUrl('categories?action=delete&id=' . $category['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirmDelete()">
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
