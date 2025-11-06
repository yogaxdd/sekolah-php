<?php require_once APP_PATH . '/views/layouts/header.php'; ?>

<div class="container my-5">
    <h1 class="mb-4">Guru & Pengajar</h1>

    <div class="row">
        <?php foreach ($teachers as $teacher): ?>
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <?php if ($teacher['photo_path']): ?>
                <img src="<?= uploadUrl($teacher['photo_path']) ?>" class="card-img-top" alt="<?= e($teacher['name']) ?>">
                <?php else: ?>
                <div class="card-img-top bg-secondary text-white d-flex align-items-center justify-content-center" style="height: 250px;">
                    <i class="fas fa-user fa-5x"></i>
                </div>
                <?php endif; ?>
                <div class="card-body">
                    <h5 class="card-title"><?= e($teacher['name']) ?></h5>
                    <?php if ($teacher['subject']): ?>
                    <p class="card-text text-muted"><i class="fas fa-book"></i> <?= e($teacher['subject']) ?></p>
                    <?php endif; ?>
                    <?php if ($teacher['email']): ?>
                    <p class="card-text small"><i class="fas fa-envelope"></i> <?= e($teacher['email']) ?></p>
                    <?php endif; ?>
                    <?php if ($teacher['phone']): ?>
                    <p class="card-text small"><i class="fas fa-phone"></i> <?= e($teacher['phone']) ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <?= renderPagination($pagination) ?>
</div>

<?php require_once APP_PATH . '/views/layouts/footer.php'; ?>
