<?php require_once APP_PATH . '/views/admin/layouts/header.php'; ?>

<div class="d-flex justify-content-between mb-3">
    <div></div>
    <a href="<?= adminUrl('documents?action=create') ?>" class="btn btn-success">
        <i class="fas fa-plus"></i> Upload Dokumen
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
                        <th>Kategori</th>
                        <th>Downloads</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($documents)): ?>
                    <tr><td colspan="6" class="text-center">Tidak ada data</td></tr>
                    <?php else: ?>
                        <?php foreach ($documents as $doc): ?>
                        <tr>
                            <td><?= $doc['id'] ?></td>
                            <td><?= e($doc['title']) ?></td>
                            <td><?= e($doc['category_name'] ?? '-') ?></td>
                            <td><?= $doc['downloads_count'] ?></td>
                            <td><?= formatDate($doc['created_at']) ?></td>
                            <td>
                                <a href="<?= adminUrl('documents?action=edit&id=' . $doc['id']) ?>" class="btn btn-sm btn-success">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="<?= adminUrl('documents?action=delete&id=' . $doc['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirmDelete()">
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
