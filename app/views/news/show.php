<?php require_once APP_PATH . '/views/layouts/header.php'; ?>

<div class="container my-5">
    <div class="row">
        <div class="col-md-9">
            <article>
                <h1 class="mb-3"><?= e($post['title']) ?></h1>
                
                <div class="text-muted mb-4">
                    <i class="far fa-calendar"></i> <?= formatDate($post['published_at']) ?>
                    <?php if (!empty($categories)): ?>
                        | <i class="fas fa-folder"></i>
                        <?php foreach ($categories as $i => $cat): ?>
                            <a href="<?= url('news?category=' . $cat['slug']) ?>"><?= e($cat['name']) ?></a><?= $i < count($categories) - 1 ? ', ' : '' ?>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <?php if ($post['cover_path']): ?>
                <img src="<?= uploadUrl($post['cover_path']) ?>" class="img-fluid mb-4" alt="<?= e($post['title']) ?>">
                <?php endif; ?>

                <div class="content">
                    <?= $post['content'] ?>
                </div>

                <?php if (!empty($tags)): ?>
                <div class="mt-4">
                    <strong>Tags:</strong>
                    <?php foreach ($tags as $tag): ?>
                        <a href="<?= url('news?tag=' . $tag['slug']) ?>" class="badge bg-secondary text-decoration-none"><?= e($tag['name']) ?></a>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </article>

            <!-- Related News -->
            <?php if (!empty($relatedNews)): ?>
            <div class="mt-5">
                <h4>Berita Terkait</h4>
                <div class="row">
                    <?php foreach ($relatedNews as $related): ?>
                        <?php if ($related['id'] != $post['id']): ?>
                        <div class="col-md-6 mb-3">
                            <div class="card">
                                <?php if ($related['cover_path']): ?>
                                <img src="<?= uploadUrl(getThumbnailPath($related['cover_path'])) ?>" class="card-img-top" alt="<?= e($related['title']) ?>">
                                <?php endif; ?>
                                <div class="card-body">
                                    <h6 class="card-title">
                                        <a href="<?= url('news/' . $related['slug']) ?>"><?= e($related['title']) ?></a>
                                    </h6>
                                    <small class="text-muted"><?= formatDate($related['published_at']) ?></small>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <div class="col-md-3">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Share</h5>
                </div>
                <div class="card-body">
                    <a href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode(url('news/' . $post['slug'])) ?>" target="_blank" class="btn btn-primary btn-sm mb-2 w-100">
                        <i class="fab fa-facebook"></i> Facebook
                    </a>
                    <a href="https://twitter.com/intent/tweet?url=<?= urlencode(url('news/' . $post['slug'])) ?>&text=<?= urlencode($post['title']) ?>" target="_blank" class="btn btn-info btn-sm mb-2 w-100">
                        <i class="fab fa-twitter"></i> Twitter
                    </a>
                    <a href="https://wa.me/?text=<?= urlencode($post['title'] . ' ' . url('news/' . $post['slug'])) ?>" target="_blank" class="btn btn-success btn-sm w-100">
                        <i class="fab fa-whatsapp"></i> WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once APP_PATH . '/views/layouts/footer.php'; ?>
