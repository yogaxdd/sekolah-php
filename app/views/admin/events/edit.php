<?php require_once APP_PATH . '/views/admin/layouts/header.php'; ?>

<form method="POST">
    <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
    
    <div class="card">
        <div class="card-body">
            <div class="mb-3">
                <label class="form-label">Judul Event <span class="text-danger">*</span></label>
                <input type="text" name="title" class="form-control" value="<?= e($event['title']) ?>" required>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Tanggal Mulai <span class="text-danger">*</span></label>
                        <input type="datetime-local" name="start_at" class="form-control" value="<?= date('Y-m-d\TH:i', strtotime($event['start_at'])) ?>" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Tanggal Selesai <span class="text-danger">*</span></label>
                        <input type="datetime-local" name="end_at" class="form-control" value="<?= date('Y-m-d\TH:i', strtotime($event['end_at'])) ?>" required>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Lokasi</label>
                <input type="text" name="location" class="form-control" value="<?= e($event['location']) ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="description" class="form-control" rows="5"><?= e($event['description']) ?></textarea>
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Update
            </button>
            <a href="<?= adminUrl('events') ?>" class="btn btn-secondary">Batal</a>
        </div>
    </div>
</form>

<?php require_once APP_PATH . '/views/admin/layouts/footer.php'; ?>
