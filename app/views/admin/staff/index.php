<?php require_once APP_PATH . '/views/admin/layouts/header.php'; ?>

<div class="d-flex justify-content-between mb-3">
    <div></div>
    <a href="<?= adminUrl('staff?action=create') ?>" class="btn btn-success">
        <i class="fas fa-plus"></i> Tambah Staf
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
                        <th>Jabatan</th>
                        <th>Email</th>
                        <th>Telepon</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($staff)): ?>
                    <tr><td colspan="7" class="text-center">Tidak ada data</td></tr>
                    <?php else: ?>
                        <?php foreach ($staff as $member): ?>
                        <tr>
                            <td><?= $member['id'] ?></td>
                            <td>
                                <?php if ($member['photo_path']): ?>
                                <img src="<?= uploadUrl($member['photo_path']) ?>" width="50" height="50" class="rounded">
                                <?php else: ?>
                                <i class="fas fa-user fa-2x text-muted"></i>
                                <?php endif; ?>
                            </td>
                            <td><?= e($member['name']) ?></td>
                            <td><?= e($member['position']) ?></td>
                            <td><?= e($member['email']) ?></td>
                            <td><?= e($member['phone']) ?></td>
                            <td>
                                <a href="<?= adminUrl('staff?action=edit&id=' . $member['id']) ?>" class="btn btn-sm btn-success">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="<?= adminUrl('staff?action=delete&id=' . $member['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirmDelete()">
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
