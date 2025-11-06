<?php require_once APP_PATH . '/views/admin/layouts/header.php'; ?>

<div class="d-flex justify-content-between mb-3">
    <div></div>
    <a href="<?= adminUrl('teachers?action=create') ?>" class="btn btn-success">
        <i class="fas fa-plus"></i> Tambah Guru
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Foto</th>
                        <th>Nama</th>
                        <th>Mata Pelajaran</th>
                        <th>Email</th>
                        <th>Telepon</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($teachers)): ?>
                    <tr><td colspan="7" class="text-center">Tidak ada data</td></tr>
                    <?php else: ?>
                        <?php foreach ($teachers as $teacher): ?>
                        <tr>
                            <td><?= $teacher['id'] ?></td>
                            <td>
                                <?php if ($teacher['photo_path']): ?>
                                <img src="<?= uploadUrl($teacher['photo_path']) ?>" width="50" height="50" class="rounded">
                                <?php else: ?>
                                <i class="fas fa-user fa-2x text-muted"></i>
                                <?php endif; ?>
                            </td>
                            <td><?= e($teacher['name']) ?></td>
                            <td><?= e($teacher['subject']) ?></td>
                            <td><?= e($teacher['email']) ?></td>
                            <td><?= e($teacher['phone']) ?></td>
                            <td>
                                <a href="<?= adminUrl('teachers?action=edit&id=' . $teacher['id']) ?>" class="btn btn-sm btn-success">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="<?= adminUrl('teachers?action=delete&id=' . $teacher['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirmDelete()">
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
