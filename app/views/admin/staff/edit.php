<?php require_once APP_PATH . '/views/admin/layouts/header.php'; ?>

<div class="card">
    <div class="card-header">Edit Staf</div>
    <div class="card-body">
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
            
            <div class="mb-3">
                <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control" value="<?= e($staff['name']) ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Jabatan</label>
                <input type="text" name="position" class="form-control" value="<?= e($staff['position']) ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="<?= e($staff['email']) ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Telepon</label>
                <input type="text" name="phone" class="form-control" value="<?= e($staff['phone']) ?>">
            </div>

            <?php if ($staff['photo_path']): ?>
            <div class="mb-3">
                <label class="form-label">Foto Saat Ini</label><br>
                <img src="<?= uploadUrl($staff['photo_path']) ?>" width="150" class="rounded">
            </div>
            <?php endif; ?>

            <div class="mb-3">
                <label class="form-label">Upload Foto Baru (opsional)</label>
                <input type="file" name="photo" class="form-control" accept="image/*">
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Update
            </button>
            <a href="<?= adminUrl('staff') ?>" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>

<?php require_once APP_PATH . '/views/admin/layouts/footer.php'; ?>
