<?php require_once APP_PATH . '/views/admin/layouts/header.php'; ?>

<div class="d-flex justify-content-between mb-3">
    <div class="btn-group">
        <a href="<?= adminUrl('ppdb') ?>" class="btn btn-sm <?= !get('status') ? 'btn-primary' : 'btn-outline-primary' ?>">
            Semua (<?= $pendingCount + $acceptedCount + $rejectedCount ?>)
        </a>
        <a href="<?= adminUrl('ppdb?status=pending') ?>" class="btn btn-sm <?= get('status') == 'pending' ? 'btn-warning' : 'btn-outline-warning' ?>">
            Pending (<?= $pendingCount ?>)
        </a>
        <a href="<?= adminUrl('ppdb?status=accepted') ?>" class="btn btn-sm <?= get('status') == 'accepted' ? 'btn-success' : 'btn-outline-success' ?>">
            Diterima (<?= $acceptedCount ?>)
        </a>
        <a href="<?= adminUrl('ppdb?status=rejected') ?>" class="btn btn-sm <?= get('status') == 'rejected' ? 'btn-danger' : 'btn-outline-danger' ?>">
            Ditolak (<?= $rejectedCount ?>)
        </a>
    </div>
    <a href="<?= adminUrl('ppdb?action=export' . (get('status') ? '&status=' . get('status') : '')) ?>" class="btn btn-success">
        <i class="fas fa-file-excel"></i> Export CSV
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Telepon</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($applicants)): ?>
                    <tr><td colspan="7" class="text-center">Tidak ada data</td></tr>
                    <?php else: ?>
                        <?php foreach ($applicants as $applicant): ?>
                        <tr>
                            <td><?= $applicant['id'] ?></td>
                            <td><?= e($applicant['name']) ?></td>
                            <td><?= e($applicant['email']) ?></td>
                            <td><?= e($applicant['phone']) ?></td>
                            <td>
                                <span class="badge bg-<?= $applicant['status'] == 'pending' ? 'warning' : ($applicant['status'] == 'accepted' ? 'success' : 'danger') ?>">
                                    <?= e($applicant['status']) ?>
                                </span>
                            </td>
                            <td><?= formatDate($applicant['created_at']) ?></td>
                            <td>
                                <a href="<?= adminUrl('ppdb?action=view&id=' . $applicant['id']) ?>" class="btn btn-sm btn-info">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="<?= adminUrl('ppdb?action=delete&id=' . $applicant['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirmDelete()">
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
