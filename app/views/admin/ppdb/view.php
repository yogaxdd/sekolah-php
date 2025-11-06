<?php require_once APP_PATH . '/views/admin/layouts/header.php'; ?>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Detail Pendaftar</h5>
    </div>
    <div class="card-body">
        <table class="table">
            <tr>
                <th width="200">Nama</th>
                <td><?= e($applicant['name']) ?></td>
            </tr>
            <tr>
                <th>Email</th>
                <td><?= e($applicant['email']) ?></td>
            </tr>
            <tr>
                <th>Telepon</th>
                <td><?= e($applicant['phone']) ?></td>
            </tr>
            <tr>
                <th>Alamat</th>
                <td><?= nl2br(e($applicant['address'])) ?></td>
            </tr>
            <tr>
                <th>Sekolah Asal</th>
                <td><?= e($applicant['previous_school']) ?></td>
            </tr>
            <tr>
                <th>Catatan</th>
                <td><?= nl2br(e($applicant['note'])) ?></td>
            </tr>
            <tr>
                <th>Status</th>
                <td>
                    <span class="badge bg-<?= $applicant['status'] == 'pending' ? 'warning' : ($applicant['status'] == 'accepted' ? 'success' : 'danger') ?>">
                        <?= e($applicant['status']) ?>
                    </span>
                </td>
            </tr>
            <tr>
                <th>Tanggal Daftar</th>
                <td><?= formatDateTime($applicant['created_at']) ?></td>
            </tr>
        </table>

        <hr>

        <h5>Update Status</h5>
        <form method="POST" action="<?= adminUrl('ppdb?action=updateStatus&id=' . $applicant['id']) ?>" class="d-inline">
            <select name="status" class="form-select d-inline-block w-auto me-2">
                <option value="pending" <?= $applicant['status'] == 'pending' ? 'selected' : '' ?>>Pending</option>
                <option value="accepted" <?= $applicant['status'] == 'accepted' ? 'selected' : '' ?>>Diterima</option>
                <option value="rejected" <?= $applicant['status'] == 'rejected' ? 'selected' : '' ?>>Ditolak</option>
            </select>
            <button type="submit" class="btn btn-primary">Update Status</button>
        </form>

        <hr>

        <a href="<?= adminUrl('ppdb') ?>" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>
</div>

<?php require_once APP_PATH . '/views/admin/layouts/footer.php'; ?>
