<?php require_once APP_PATH . '/views/layouts/header.php'; ?>

<!-- Hero Section -->
<div class="hero-section">
    <div class="container text-center">
        <div class="hero-logo-container">
            <?php if (getSetting('site_logo')): ?>
                <img src="<?= uploadUrl(getSetting('site_logo')) ?>" alt="Logo" class="hero-logo">
            <?php else: ?>
                <i class="fas fa-graduation-cap hero-icon"></i>
            <?php endif; ?>
        </div>
        <h1 class="hero-title"><?= e(getSetting('site_name', SITE_NAME)) ?></h1>
        <p class="hero-tagline"><?= e(getSetting('site_tagline', SITE_TAGLINE)) ?></p>
    </div>
</div>

<!-- Main Content -->
<div class="container my-5">
    <div class="row">
        <!-- Latest News -->
        <div class="col-md-8">
            <h2 class="mb-4">Berita Terbaru</h2>
            <div class="row">
                <?php foreach ($recentNews as $news): ?>
                <div class="col-md-6 mb-4">
                    <div class="card h-100">
                        <?php if ($news['cover_path']): ?>
                        <img src="<?= uploadUrl($news['cover_path']) ?>" class="card-img-top" alt="<?= e($news['title']) ?>">
                        <?php endif; ?>
                        <div class="card-body">
                            <h5 class="card-title"><?= e($news['title']) ?></h5>
                            <p class="card-text text-muted small">
                                <i class="far fa-calendar"></i> <?= formatDate($news['published_at']) ?>
                            </p>
                            <p class="card-text"><?= e(truncate($news['excerpt'] ?? strip_tags($news['content']), 100)) ?></p>
                            <a href="<?= url('news/' . $news['slug']) ?>" class="btn btn-primary btn-sm">Baca Selengkapnya</a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="text-center mt-3">
                <a href="<?= url('news') ?>" class="btn btn-outline-primary">Lihat Semua Berita</a>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-md-4">
            <!-- Announcements -->
            <div class="card mb-4">
                <div class="card-header bg-warning">
                    <h5 class="mb-0" style="font-weight: 600;"><i class="fas fa-bullhorn"></i> Pengumuman</h5>
                </div>
                <div class="list-group list-group-flush">
                    <?php foreach ($recentAnnouncements as $announcement): ?>
                    <a href="<?= url('announcements/' . $announcement['slug']) ?>" class="list-group-item list-group-item-action">
                        <div class="d-flex w-100 justify-content-between">
                            <h6 class="mb-1" style="font-weight: 500;"><?= e($announcement['title']) ?></h6>
                            <small><?= formatDate($announcement['published_at'], 'd/m') ?></small>
                        </div>
                    </a>
                    <?php endforeach; ?>
                </div>
                <div class="card-footer text-center">
                    <a href="<?= url('announcements') ?>" class="btn btn-sm btn-warning">Lihat Semua</a>
                </div>
            </div>

            <!-- Upcoming Events -->
            <div class="card mb-4">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0" style="font-weight: 600;"><i class="fas fa-calendar-alt"></i> Agenda Mendatang</h5>
                </div>
                <div class="list-group list-group-flush">
                    <?php foreach ($upcomingEvents as $event): ?>
                    <a href="<?= url('events/' . $event['id']) ?>" class="list-group-item list-group-item-action">
                        <h6 class="mb-1" style="font-weight: 500;"><?= e($event['title']) ?></h6>
                        <small class="text-muted">
                            <i class="far fa-calendar"></i> <?= formatDate($event['start_at'], 'd M Y') ?>
                        </small>
                    </a>
                    <?php endforeach; ?>
                </div>
                <div class="card-footer text-center">
                    <a href="<?= url('events') ?>" class="btn btn-sm btn-info">Lihat Kalender</a>
                </div>
            </div>

            <!-- Principal's Welcome -->
            <?php if (getSetting('principal_photo') || getSetting('principal_message')): ?>
            <div class="card principal-card">
                <div class="card-header bg-gradient">
                    <h5 class="mb-0" style="font-weight: 600;"><i class="fas fa-user-tie"></i> Sambutan Kepala Sekolah</h5>
                </div>
                <div class="card-body">
                    <?php if (getSetting('principal_photo')): ?>
                    <div class="text-center mb-3">
                        <img src="<?= uploadUrl(getSetting('principal_photo')) ?>" alt="Kepala Sekolah" class="principal-photo">
                        <?php if (getSetting('principal_name')): ?>
                        <h6 class="mt-3 mb-0 fw-bold"><?= e(getSetting('principal_name')) ?></h6>
                        <small class="text-muted">Kepala Sekolah</small>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>
                    <?php if (getSetting('principal_message')): ?>
                    <div class="principal-message">
                        <?= nl2br(e(getSetting('principal_message'))) ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once APP_PATH . '/views/layouts/footer.php'; ?>
