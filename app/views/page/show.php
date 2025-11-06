<?php require_once APP_PATH . '/views/layouts/header.php'; ?>

<div class="container my-5">
    <h1 class="mb-4"><?= e($page['title']) ?></h1>

    <?php if ($page['cover_path']): ?>
    <img src="<?= uploadUrl($page['cover_path']) ?>" class="img-fluid mb-4" alt="<?= e($page['title']) ?>">
    <?php endif; ?>

    <div class="content">
        <?= $page['content'] ?>
    </div>
</div>

<?php require_once APP_PATH . '/views/layouts/footer.php'; ?>
