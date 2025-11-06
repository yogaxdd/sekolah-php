<?php require_once APP_PATH . '/views/admin/layouts/header.php'; ?>

<div class="row">
    <div class="col-md-3">
        <div class="card text-white bg-primary mb-3">
            <div class="card-body">
                <h5 class="card-title"><i class="fas fa-newspaper"></i> Berita</h5>
                <h2><?= $stats['total_news'] ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-warning mb-3">
            <div class="card-body">
                <h5 class="card-title"><i class="fas fa-bullhorn"></i> Pengumuman</h5>
                <h2><?= $stats['total_announcements'] ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-info mb-3">
            <div class="card-body">
                <h5 class="card-title"><i class="fas fa-calendar"></i> Event</h5>
                <h2><?= $stats['total_events'] ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-success mb-3">
            <div class="card-body">
                <h5 class="card-title"><i class="fas fa-user-graduate"></i> PPDB</h5>
                <h2><?= $stats['pending_applicants'] ?> / <?= $stats['total_applicants'] ?></h2>
                <small>Pending / Total</small>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Berita Terbaru</h5>
            </div>
            <div class="list-group list-group-flush">
                <?php foreach ($recentNews as $news): ?>
                <div class="list-group-item">
                    <div class="d-flex w-100 justify-content-between">
                        <h6 class="mb-1"><?= e($news['title']) ?></h6>
                        <small><?= formatDate($news['created_at']) ?></small>
                    </div>
                    <small class="text-muted">Status: <?= e($news['status']) ?></small>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Pendaftar PPDB Terbaru</h5>
            </div>
            <div class="list-group list-group-flush">
                <?php foreach ($recentApplicants as $applicant): ?>
                <div class="list-group-item">
                    <div class="d-flex w-100 justify-content-between">
                        <h6 class="mb-1"><?= e($applicant['name']) ?></h6>
                        <span class="badge bg-<?= $applicant['status'] == 'pending' ? 'warning' : ($applicant['status'] == 'accepted' ? 'success' : 'danger') ?>">
                            <?= e($applicant['status']) ?>
                        </span>
                    </div>
                    <small class="text-muted"><?= e($applicant['email']) ?> | <?= formatDate($applicant['created_at']) ?></small>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once APP_PATH . '/views/admin/layouts/footer.php'; ?>
