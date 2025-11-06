<?php require_once APP_PATH . '/views/admin/layouts/header.php'; ?>

<div class="d-flex justify-content-between mb-3">
    <form method="GET" class="d-flex">
        <input type="hidden" name="route" value="<?= e(get('route')) ?>">
        <input type="text" name="search" class="form-control me-2" placeholder="Cari..." value="<?= e(get('search', '')) ?>">
        <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i></button>
    </form>
    <a href="<?= adminUrl($this->type . '?action=create') ?>" class="btn btn-success">
        <i class="fas fa-plus"></i> Tambah Baru
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Judul</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($posts)): ?>
                    <tr><td colspan="5" class="text-center">Tidak ada data</td></tr>
                    <?php else: ?>
                        <?php foreach ($posts as $post): ?>
                        <tr>
                            <td><?= $post['id'] ?></td>
                            <td><?= e($post['title']) ?></td>
                            <td><span class="badge bg-<?= $post['status'] == 'publish' ? 'success' : 'secondary' ?>"><?= e($post['status']) ?></span></td>
                            <td><?= formatDate($post['created_at']) ?></td>
                            <td>
                                <a href="<?= adminUrl($this->type . '?action=edit&id=' . $post['id']) ?>" class="btn btn-sm btn-success">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="<?= adminUrl($this->type . '?action=delete&id=' . $post['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirmDelete()">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?= renderPagination($pagination) ?>
    </div>
</div>

<?php require_once APP_PATH . '/views/admin/layouts/footer.php'; ?>
