<?php require_once APP_PATH . '/views/layouts/header.php'; ?>

<div class="container my-5">
    <article>
        <h1 class="mb-3"><?= e($event['title']) ?></h1>
        
        <div class="card mb-4">
            <div class="card-body">
                <p><strong><i class="far fa-calendar"></i> Tanggal Mulai:</strong> <?= formatDateTime($event['start_at']) ?></p>
                <p><strong><i class="far fa-calendar"></i> Tanggal Selesai:</strong> <?= formatDateTime($event['end_at']) ?></p>
                <?php if ($event['location']): ?>
                <p><strong><i class="fas fa-map-marker-alt"></i> Lokasi:</strong> <?= e($event['location']) ?></p>
                <?php endif; ?>
            </div>
        </div>

        <?php if ($event['description']): ?>
        <div class="content">
            <h4>Deskripsi</h4>
            <?= nl2br(e($event['description'])) ?>
        </div>
        <?php endif; ?>
    </article>

    <div class="mt-4">
        <a href="<?= url('events') ?>" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali ke Kalender
        </a>
    </div>
</div>

<?php require_once APP_PATH . '/views/layouts/footer.php'; ?>
