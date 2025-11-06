<?php require_once APP_PATH . '/views/layouts/header.php'; ?>

<div class="container my-5">
    <div class="row">
        <div class="col-md-9">
            <h1 class="mb-4">Berita</h1>
            
            <!-- Search Form -->
            <form method="GET" action="<?= url('news') ?>" class="mb-4">
                <div class="input-group">
                    <input type="text" name="search" class="form-control" placeholder="Cari berita..." value="<?= e(get('search', '')) ?>">
                    <button class="btn btn-primary" type="submit"><i class="fas fa-search"></i> Cari</button>
                </div>
            </form>

            <!-- News List -->
            <?php if (empty($posts)): ?>
                <div class="alert alert-info">Tidak ada berita ditemukan.</div>
            <?php else: ?>
                <?php foreach ($posts as $post): ?>
                <div class="card mb-4">
                    <div class="row g-0">
                        <?php if ($post['cover_path']): ?>
                        <div class="col-md-4">
                            <img src="<?= uploadUrl($post['cover_path']) ?>" class="img-fluid rounded-start" alt="<?= e($post['title']) ?>">
                        </div>
                        <?php endif; ?>
                        <div class="<?= $post['cover_path'] ? 'col-md-8' : 'col-md-12' ?>">
                            <div class="card-body">
                                <h5 class="card-title">
                                    <a href="<?= url('news/' . $post['slug']) ?>" class="text-decoration-none"><?= e($post['title']) ?></a>
                                </h5>
                                <p class="card-text text-muted small">
                                    <i class="far fa-calendar"></i> <?= formatDate($post['published_at']) ?>
                                </p>
                                <p class="card-text"><?= e(truncate($post['excerpt'] ?? strip_tags($post['content']), 200)) ?></p>
                                <a href="<?= url('news/' . $post['slug']) ?>" class="btn btn-primary btn-sm">Baca Selengkapnya</a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>

                <!-- Pagination -->
                <?= renderPagination($pagination) ?>
            <?php endif; ?>
        </div>

        <!-- Sidebar -->
        <div class="col-md-3">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Kategori</h5>
                </div>
                <div class="list-group list-group-flush">
                    <a href="<?= url('news') ?>" class="list-group-item list-group-item-action">Semua Berita</a>
                    <?php foreach ($categories as $category): ?>
                    <a href="<?= url('news?category=' . $category['slug']) ?>" class="list-group-item list-group-item-action">
                        <?= e($category['name']) ?>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once APP_PATH . '/views/layouts/footer.php'; ?>
