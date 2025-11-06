<?php require_once APP_PATH . '/views/admin/layouts/header.php'; ?>

<form method="POST" enctype="multipart/form-data">
    <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
    
    <div class="row">
        <div class="col-md-8">
            <div class="card mb-3">
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Judul <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control" value="<?= e($post['title']) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Slug</label>
                        <input type="text" name="slug" class="form-control" value="<?= e($post['slug']) ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Excerpt</label>
                        <textarea name="excerpt" class="form-control" rows="3"><?= e($post['excerpt']) ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Konten</label>
                        <textarea name="content" class="form-control wysiwyg"><?= e($post['content']) ?></textarea>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card mb-3">
                <div class="card-header">Publish</div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="draft" <?= $post['status'] == 'draft' ? 'selected' : '' ?>>Draft</option>
                            <option value="publish" <?= $post['status'] == 'publish' ? 'selected' : '' ?>>Publish</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-save"></i> Update
                    </button>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-header">Cover Image</div>
                <div class="card-body">
                    <?php if ($post['cover_path']): ?>
                    <img src="<?= uploadUrl(getThumbnailPath($post['cover_path'])) ?>" class="img-fluid mb-2" alt="Cover">
                    <?php endif; ?>
                    <input type="file" name="cover" class="form-control" accept="image/*">
                    <small class="text-muted">Upload gambar baru untuk mengganti</small>
                </div>
            </div>

            <?php if ($this->type == 'news'): ?>
            <div class="card mb-3">
                <div class="card-header">Kategori</div>
                <div class="card-body">
                    <?php foreach ($categories as $category): ?>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="categories[]" value="<?= $category['id'] ?>" id="cat<?= $category['id'] ?>" <?= in_array($category['id'], $postCategoryIds) ? 'checked' : '' ?>>
                        <label class="form-check-label" for="cat<?= $category['id'] ?>">
                            <?= e($category['name']) ?>
                        </label>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-header">Tags</div>
                <div class="card-body">
                    <input type="text" name="tags" class="form-control" placeholder="Tag1, Tag2, Tag3" value="<?= e($postTagNames) ?>">
                    <small class="text-muted">Pisahkan dengan koma</small>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</form>

<?php require_once APP_PATH . '/views/admin/layouts/footer.php'; ?>
