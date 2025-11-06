<?php require_once APP_PATH . '/views/layouts/header.php'; ?>

<div class="container my-5">
    <h1 class="mb-4">Galeri</h1>

    <?php if (empty($media)): ?>
        <div class="alert alert-info">Belum ada foto di galeri.</div>
    <?php else: ?>
        <div class="row">
            <?php foreach ($media as $item): ?>
            <div class="col-md-4 col-sm-6 mb-4">
                <div class="gallery-item">
                    <img src="<?= uploadUrl($item['path']) ?>" class="img-fluid rounded" alt="<?= e($item['alt']) ?>" onclick="openLightbox('<?= uploadUrl($item['path']) ?>')">
                    <?php if ($item['alt']): ?>
                    <p class="text-center mt-2"><?= e($item['alt']) ?></p>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <?= renderPagination($pagination) ?>
    <?php endif; ?>
</div>

<?php require_once APP_PATH . '/views/layouts/footer.php'; ?>
