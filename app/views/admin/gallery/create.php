<?php require_once APP_PATH . '/views/admin/layouts/header.php'; ?>

<div class="card">
    <div class="card-header">Upload Gambar Baru</div>
    <div class="card-body">
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
            
            <div class="mb-3">
                <label class="form-label">Pilih Gambar <span class="text-danger">*</span></label>
                <input type="file" name="image" class="form-control" accept="image/*" required>
                <small class="text-muted">Format: JPG, PNG, GIF (Max 10MB)</small>
            </div>

            <div class="mb-3">
                <label class="form-label">Keterangan/Alt Text</label>
                <input type="text" name="alt" class="form-control">
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="fas fa-upload"></i> Upload
            </button>
            <a href="<?= adminUrl('gallery') ?>" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>

<?php require_once APP_PATH . '/views/admin/layouts/footer.php'; ?>
