<?php require_once APP_PATH . '/views/admin/layouts/header.php'; ?>

<div class="d-flex justify-content-between mb-3">
    <div></div>
    <a href="<?= adminUrl('gallery?action=create') ?>" class="btn btn-success">
        <i class="fas fa-plus"></i> Upload Gambar
    </a>
</div>

<div class="row">
    <?php if (empty($media)): ?>
        <div class="col-12">
            <div class="alert alert-info">Belum ada gambar di galeri.</div>
        </div>
    <?php else: ?>
        <?php foreach ($media as $item): ?>
        <div class="col-md-3 mb-4">
            <div class="card">
                <img src="<?= uploadUrl($item['path']) ?>" class="card-img-top" alt="<?= e($item['alt']) ?>" style="height: 200px; object-fit: cover;">
                <div class="card-body">
                    <p class="card-text small"><?= e($item['alt']) ?></p>
                    <a href="<?= adminUrl('gallery?action=delete&id=' . $item['id']) ?>" class="btn btn-sm btn-danger w-100" onclick="return confirmDelete()">
                        <i class="fas fa-trash"></i> Hapus
                    </a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?= renderPagination($pagination) ?>

<?php require_once APP_PATH . '/views/admin/layouts/footer.php'; ?>
