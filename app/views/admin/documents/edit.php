<?php require_once APP_PATH . '/views/admin/layouts/header.php'; ?>

<div class="card">
    <div class="card-header">Edit Dokumen</div>
    <div class="card-body">
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
            
            <div class="mb-3">
                <label class="form-label">Judul Dokumen <span class="text-danger">*</span></label>
                <input type="text" name="title" class="form-control" value="<?= e($document['title']) ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Kategori</label>
                <select name="category_id" class="form-select">
                    <option value="">-- Pilih Kategori --</option>
                    <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat['id'] ?>" <?= $document['category_id'] == $cat['id'] ? 'selected' : '' ?>><?= e($cat['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">File Dokumen Saat Ini</label>
                <p class="form-control-plaintext"><?= basename($document['file_path']) ?></p>
            </div>

            <div class="mb-3">
                <label class="form-label">Upload File Baru (opsional)</label>
                <input type="file" name="file" class="form-control">
                <small class="text-muted">Kosongkan jika tidak ingin mengganti file</small>
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Update
            </button>
            <a href="<?= adminUrl('documents') ?>" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>

<?php require_once APP_PATH . '/views/admin/layouts/footer.php'; ?>
