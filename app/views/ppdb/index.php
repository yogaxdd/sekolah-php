<?php require_once APP_PATH . '/views/layouts/header.php'; ?>

<div class="container my-5">
    <h1 class="mb-4">Penerimaan Peserta Didik Baru (PPDB)</h1>

    <?php if ($ppdbOpen): ?>
    <div class="alert alert-success">
        <h4><i class="fas fa-check-circle"></i> Pendaftaran Dibuka!</h4>
        <p>Periode pendaftaran: <?= formatDate($startDate) ?> - <?= formatDate($endDate) ?></p>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Form Pendaftaran</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="<?= url('ppdb?action=submit') ?>">
                        <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
                        
                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nomor Telepon <span class="text-danger">*</span></label>
                            <input type="tel" name="phone" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Alamat</label>
                            <textarea name="address" class="form-control" rows="3"></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Sekolah Asal</label>
                            <input type="text" name="previous_school" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Catatan Tambahan</label>
                            <textarea name="note" class="form-control" rows="3"></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Captcha: <?= generateCaptcha() ?> <span class="text-danger">*</span></label>
                            <input type="number" name="captcha" class="form-control" required>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-paper-plane"></i> Kirim Pendaftaran
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">Informasi PPDB</h5>
                </div>
                <div class="card-body">
                    <h6>Persyaratan:</h6>
                    <ul>
                        <li>Fotokopi Ijazah/SKHUN</li>
                        <li>Fotokopi Kartu Keluarga</li>
                        <li>Fotokopi Akta Kelahiran</li>
                        <li>Pas Foto 3x4 (3 lembar)</li>
                    </ul>
                    
                    <h6 class="mt-3">Kontak:</h6>
                    <p>
                        <i class="fas fa-phone"></i> <?= e(getSetting('site_phone')) ?><br>
                        <i class="fas fa-envelope"></i> <?= e(getSetting('site_email')) ?>
                    </p>
                </div>
            </div>
        </div>
    </div>
    <?php else: ?>
    <div class="alert alert-warning">
        <h4><i class="fas fa-exclamation-triangle"></i> Pendaftaran Ditutup</h4>
        <p>Saat ini pendaftaran PPDB belum dibuka. Silakan cek kembali nanti.</p>
    </div>
    <?php endif; ?>
</div>

<?php require_once APP_PATH . '/views/layouts/footer.php'; ?>
