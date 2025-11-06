<?php require_once APP_PATH . '/views/layouts/header.php'; ?>

<div class="container my-5">
    <h1 class="mb-4">Kontak Kami</h1>

    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Kirim Pesan</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="<?= url('contact?action=submit') ?>">
                        <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
                        
                        <div class="mb-3">
                            <label class="form-label">Nama <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Subjek <span class="text-danger">*</span></label>
                            <input type="text" name="subject" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Pesan <span class="text-danger">*</span></label>
                            <textarea name="message" class="form-control" rows="5" required></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Captcha: <?= generateCaptcha() ?> <span class="text-danger">*</span></label>
                            <input type="number" name="captcha" class="form-control" required>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-paper-plane"></i> Kirim Pesan
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card mb-3">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">Informasi Kontak</h5>
                </div>
                <div class="card-body">
                    <p><i class="fas fa-map-marker-alt"></i> <strong>Alamat:</strong><br>
                    <?= nl2br(e(getSetting('site_address'))) ?></p>
                    
                    <p><i class="fas fa-phone"></i> <strong>Telepon:</strong><br>
                    <?= e(getSetting('site_phone')) ?></p>
                    
                    <p><i class="fas fa-envelope"></i> <strong>Email:</strong><br>
                    <?= e(getSetting('site_email')) ?></p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once APP_PATH . '/views/layouts/footer.php'; ?>
