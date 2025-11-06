<?php require_once APP_PATH . '/views/admin/layouts/header.php'; ?>

<form method="POST" enctype="multipart/form-data">
    <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
    
    <div class="row">
        <div class="col-md-8">
            <div class="card mb-3">
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Judul <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Slug</label>
                        <input type="text" name="slug" class="form-control">
                        <small class="text-muted">Kosongkan untuk generate otomatis</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Excerpt</label>
                        <textarea name="excerpt" class="form-control" rows="3"></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Konten</label>
                        <textarea name="content" class="form-control wysiwyg"></textarea>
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
                            <option value="draft">Draft</option>
                            <option value="publish">Publish</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-save"></i> Simpan
                    </button>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-header">Cover Image</div>
                <div class="card-body">
                    <input type="file" name="cover" class="form-control" accept="image/*">
                </div>
            </div>

            <?php if ($this->type == 'news'): ?>
            <div class="card mb-3">
                <div class="card-header">Kategori</div>
                <div class="card-body">
                    <?php foreach ($categories as $category): ?>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="categories[]" value="<?= $category['id'] ?>" id="cat<?= $category['id'] ?>">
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
                    <input type="text" name="tags" class="form-control" placeholder="Tag1, Tag2, Tag3">
                    <small class="text-muted">Pisahkan dengan koma</small>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</form>

<?php require_once APP_PATH . '/views/admin/layouts/footer.php'; ?>
