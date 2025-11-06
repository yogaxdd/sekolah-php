<?php require_once APP_PATH . '/views/layouts/header.php'; ?>

<div class="container my-5">
    <article>
        <h1 class="mb-3"><?= e($post['title']) ?></h1>
        
        <div class="text-muted mb-4">
            <i class="far fa-calendar"></i> <?= formatDate($post['published_at']) ?>
        </div>

        <div class="content">
            <?= $post['content'] ?>
        </div>
    </article>

    <div class="mt-4">
        <a href="<?= url('announcements') ?>" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali ke Daftar Pengumuman
        </a>
    </div>
</div>

<?php require_once APP_PATH . '/views/layouts/footer.php'; ?>
