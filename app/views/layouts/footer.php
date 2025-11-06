    <!-- Footer -->
    <footer class="bg-dark text-white mt-auto py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h5><?= e(getSetting('site_name', SITE_NAME)) ?></h5>
                    <p><?= e(getSetting('site_tagline', SITE_TAGLINE)) ?></p>
                    <p><i class="fas fa-map-marker-alt"></i> <?= e(getSetting('site_address', '')) ?></p>
                    <p><i class="fas fa-phone"></i> <?= e(getSetting('site_phone', '')) ?></p>
                    <p><i class="fas fa-envelope"></i> <?= e(getSetting('site_email', '')) ?></p>
                </div>
                <div class="col-md-4">
                    <h5>Link Cepat</h5>
                    <ul class="list-unstyled">
                        <li><a href="<?= url('profile') ?>" class="text-white">Profil Sekolah</a></li>
                        <li><a href="<?= url('news') ?>" class="text-white">Berita</a></li>
                        <li><a href="<?= url('teachers') ?>" class="text-white">Guru & Staf</a></li>
                        <li><a href="<?= url('ppdb') ?>" class="text-white">PPDB</a></li>
                        <li><a href="<?= url('contact') ?>" class="text-white">Kontak</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h5>Media Sosial</h5>
                    <div class="social-links">
                        <?php if (getSetting('facebook_url')): ?>
                        <a href="<?= e(getSetting('facebook_url')) ?>" class="text-white me-3" target="_blank">
                            <i class="fab fa-facebook fa-2x"></i>
                        </a>
                        <?php endif; ?>
                        <?php if (getSetting('twitter_url')): ?>
                        <a href="<?= e(getSetting('twitter_url')) ?>" class="text-white me-3" target="_blank">
                            <i class="fab fa-twitter fa-2x"></i>
                        </a>
                        <?php endif; ?>
                        <?php if (getSetting('instagram_url')): ?>
                        <a href="<?= e(getSetting('instagram_url')) ?>" class="text-white me-3" target="_blank">
                            <i class="fab fa-instagram fa-2x"></i>
                        </a>
                        <?php endif; ?>
                        <?php if (getSetting('youtube_url')): ?>
                        <a href="<?= e(getSetting('youtube_url')) ?>" class="text-white me-3" target="_blank">
                            <i class="fab fa-youtube fa-2x"></i>
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <hr class="bg-white">
            <div class="text-center">
                <p>&copy; <?= date('Y') ?> <?= e(getSetting('site_name', SITE_NAME)) ?>. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Custom JS -->
    <script src="<?= asset('js/main.js') ?>"></script>
</body>
</html>
