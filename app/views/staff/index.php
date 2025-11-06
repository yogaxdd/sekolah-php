<?php require_once APP_PATH . '/views/layouts/header.php'; ?>

<div class="container my-5">
    <h1 class="mb-4">Staf & Karyawan</h1>

    <div class="row">
        <?php foreach ($staff as $member): ?>
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <?php if ($member['photo_path']): ?>
                <img src="<?= uploadUrl($member['photo_path']) ?>" class="card-img-top" alt="<?= e($member['name']) ?>">
                <?php else: ?>
                <div class="card-img-top bg-secondary text-white d-flex align-items-center justify-content-center" style="height: 250px;">
                    <i class="fas fa-user fa-5x"></i>
                </div>
                <?php endif; ?>
                <div class="card-body">
                    <h5 class="card-title"><?= e($member['name']) ?></h5>
                    <?php if ($member['position']): ?>
                    <p class="card-text text-muted"><i class="fas fa-briefcase"></i> <?= e($member['position']) ?></p>
                    <?php endif; ?>
                    <?php if ($member['email']): ?>
                    <p class="card-text small"><i class="fas fa-envelope"></i> <?= e($member['email']) ?></p>
                    <?php endif; ?>
                    <?php if ($member['phone']): ?>
                    <p class="card-text small"><i class="fas fa-phone"></i> <?= e($member['phone']) ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <?= renderPagination($pagination) ?>
</div>

<?php require_once APP_PATH . '/views/layouts/footer.php'; ?>
