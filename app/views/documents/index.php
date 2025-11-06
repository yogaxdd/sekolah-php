<?php require_once APP_PATH . '/views/layouts/header.php'; ?>

<div class="container my-5">
    <h1 class="mb-4">Dokumen & Unduhan</h1>

    <div class="row">
        <div class="col-md-9">
            <?php if (empty($documents)): ?>
                <div class="alert alert-info">Belum ada dokumen tersedia.</div>
            <?php else: ?>
                <div class="list-group">
                    <?php foreach ($documents as $doc): ?>
                    <div class="list-group-item">
                        <div class="d-flex w-100 justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1">
                                    <i class="fas fa-file-pdf text-danger"></i> <?= e($doc['title']) ?>
                                </h6>
                                <?php if ($doc['category_name']): ?>
                                <small class="text-muted">Kategori: <?= e($doc['category_name']) ?></small>
                                <?php endif; ?>
                                <br>
                                <small class="text-muted">
                                    <i class="fas fa-download"></i> <?= $doc['downloads_count'] ?> downloads | 
                                    <i class="far fa-calendar"></i> <?= formatDate($doc['created_at']) ?>
                                </small>
                            </div>
                            <a href="<?= url('documents?action=download&id=' . $doc['id']) ?>" class="btn btn-primary btn-sm">
                                <i class="fas fa-download"></i> Download
                            </a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <?= renderPagination($pagination) ?>
            <?php endif; ?>
        </div>

        <div class="col-md-3">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Kategori</h5>
                </div>
                <div class="list-group list-group-flush">
                    <?php foreach ($categories as $category): ?>
                    <a href="<?= url('documents?category=' . $category['slug']) ?>" class="list-group-item list-group-item-action">
                        <?= e($category['name']) ?>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once APP_PATH . '/views/layouts/footer.php'; ?>
