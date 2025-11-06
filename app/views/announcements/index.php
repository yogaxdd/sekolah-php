<?php require_once APP_PATH . '/views/layouts/header.php'; ?>

<div class="container my-5">
    <h1 class="mb-4">Pengumuman</h1>

    <?php if (empty($announcements)): ?>
        <div class="alert alert-info">Tidak ada pengumuman.</div>
    <?php else: ?>
        <?php foreach ($announcements as $announcement): ?>
        <div class="card mb-3">
            <div class="card-body">
                <h5 class="card-title">
                    <a href="<?= url('announcements/' . $announcement['slug']) ?>" class="text-decoration-none">
                        <?= e($announcement['title']) ?>
                    </a>
                </h5>
                <p class="card-text text-muted small">
                    <i class="far fa-calendar"></i> <?= formatDate($announcement['published_at']) ?>
                </p>
                <p class="card-text"><?= e(truncate($announcement['excerpt'] ?? strip_tags($announcement['content']), 200)) ?></p>
                <a href="<?= url('announcements/' . $announcement['slug']) ?>" class="btn btn-warning btn-sm">Baca Selengkapnya</a>
            </div>
        </div>
        <?php endforeach; ?>

        <?= renderPagination($pagination) ?>
    <?php endif; ?>
</div>

<?php require_once APP_PATH . '/views/layouts/footer.php'; ?>
