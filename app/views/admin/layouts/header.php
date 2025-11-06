<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? 'Admin') ?> - Admin Panel</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --sidebar-bg: #1e293b;
            --sidebar-hover: #334155;
            --sidebar-active: #4F46E5;
        }
        body {
            background: #f8fafc;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .sidebar { 
            min-height: 100vh; 
            background: linear-gradient(180deg, var(--sidebar-bg) 0%, #0f172a 100%);
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
        }
        .sidebar .nav-link { 
            color: rgba(255,255,255,0.8);
            padding: 12px 20px;
            margin: 4px 10px;
            border-radius: 10px;
            transition: all 0.3s ease;
            font-weight: 500;
        }
        .sidebar .nav-link:hover { 
            background-color: var(--sidebar-hover);
            color: white;
            transform: translateX(5px);
        }
        .sidebar .nav-link.active { 
            background: var(--sidebar-active);
            color: white;
            box-shadow: 0 4px 15px rgba(79, 70, 229, 0.3);
        }
        .sidebar .nav-link i {
            width: 20px;
            margin-right: 10px;
        }
        .logo-section img {
            max-width: 50px;
            max-height: 50px;
            border-radius: 50%;
            background: white;
            padding: 3px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }
        .admin-header {
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            padding: 15px 30px;
            margin-bottom: 30px;
            border-radius: 15px;
        }
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            transition: transform 0.3s ease;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        .card-header {
            background: #ffffff !important;
            color: #1e293b !important;
            font-weight: 600;
            border-radius: 15px 15px 0 0 !important;
            padding: 15px 20px;
            border-bottom: 2px solid #e2e8f0;
        }
        .bg-warning, .bg-info, .bg-primary, .bg-success, .bg-danger {
            background: #ffffff !important;
            color: #1e293b !important;
            border-left: 4px solid;
        }
        .bg-warning {
            border-left-color: #F59E0B !important;
        }
        .bg-info {
            border-left-color: #06B6D4 !important;
        }
        .bg-primary {
            border-left-color: #4F46E5 !important;
        }
        .bg-success {
            border-left-color: #10B981 !important;
        }
        .bg-danger {
            border-left-color: #EF4444 !important;
        }
        .btn-primary {
            background: #4F46E5;
            border: none;
            border-radius: 10px;
            padding: 10px 20px;
            font-weight: 600;
        }
        .btn-primary:hover {
            background: #4338CA;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(79, 70, 229, 0.3);
        }
        .btn-success {
            background: #10B981;
            border: none;
            border-radius: 10px;
            padding: 10px 20px;
            font-weight: 600;
        }
        .btn-success:hover {
            background: #059669;
        }
        .btn-warning {
            background: #F59E0B;
            border: none;
            border-radius: 10px;
            padding: 10px 20px;
            font-weight: 600;
        }
        .btn-warning:hover {
            background: #D97706;
        }
        .btn-danger {
            background: #EF4444;
            border: none;
            border-radius: 10px;
            padding: 10px 20px;
            font-weight: 600;
        }
        .btn-danger:hover {
            background: #DC2626;
        }
        .btn-sm {
            padding: 6px 12px !important;
            font-size: 0.875rem;
        }
        .form-control {
            border-radius: 10px;
            border: 2px solid #e5e7eb;
        }
        .form-control:focus {
            border-color: #4F46E5;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
        }
        input[type="search"] {
            background: white;
            color: #1e293b;
        }
        input[type="search"]::placeholder {
            color: #6b7280;
        }
        .logo-section {
            padding: 25px 15px;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            margin-bottom: 20px;
        }
        .logo-section img {
            max-width: 80px;
            max-height: 80px;
            border-radius: 50%;
            background: transparent;
            padding: 0;
            filter: drop-shadow(0 4px 15px rgba(0,0,0,0.3));
            margin: 0 auto;
            display: block;
        }
        .logo-section .school-name {
            color: white;
            margin-top: 12px;
            margin-bottom: 4px;
            font-weight: 700;
            font-size: 0.95rem;
            line-height: 1.3;
        }
        .logo-section .admin-label {
            color: rgba(255,255,255,0.7);
            font-size: 0.75rem;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-2 d-md-block sidebar">
                <div class="position-sticky pt-3">
                    <div class="logo-section">
                        <?php if (getSetting('site_logo')): ?>
                            <img src="<?= uploadUrl(getSetting('site_logo')) ?>" alt="Logo">
                        <?php else: ?>
                            <i class="fas fa-graduation-cap fa-4x text-white" style="display: block; margin: 0 auto;"></i>
                        <?php endif; ?>
                        <div class="school-name"><?= e(getSetting('site_name', SITE_NAME)) ?></div>
                        <div class="admin-label">Admin Panel</div>
                    </div>
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link" href="<?= adminUrl() ?>">
                                <i class="fas fa-tachometer-alt"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= adminUrl('posts?type=news') ?>">
                                <i class="fas fa-newspaper"></i> Berita
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= adminUrl('posts?type=announcement') ?>">
                                <i class="fas fa-bullhorn"></i> Pengumuman
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= adminUrl('posts?type=page') ?>">
                                <i class="fas fa-file"></i> Halaman
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= adminUrl('events') ?>">
                                <i class="fas fa-calendar"></i> Event
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= adminUrl('gallery') ?>">
                                <i class="fas fa-images"></i> Galeri
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= adminUrl('documents') ?>">
                                <i class="fas fa-file-pdf"></i> Dokumen
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= adminUrl('teachers') ?>">
                                <i class="fas fa-chalkboard-teacher"></i> Guru
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= adminUrl('staff') ?>">
                                <i class="fas fa-users"></i> Staf
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= adminUrl('ppdb') ?>">
                                <i class="fas fa-user-graduate"></i> PPDB
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= adminUrl('categories') ?>">
                                <i class="fas fa-folder"></i> Kategori
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= adminUrl('tags') ?>">
                                <i class="fas fa-tags"></i> Tag
                            </a>
                        </li>
                        <?php if (hasRole('admin')): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= adminUrl('users') ?>">
                                <i class="fas fa-user"></i> Users
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= adminUrl('settings') ?>">
                                <i class="fas fa-cog"></i> Pengaturan
                            </a>
                        </li>
                        <?php endif; ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= url() ?>" target="_blank">
                                <i class="fas fa-external-link-alt"></i> Lihat Website
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= adminUrl('logout') ?>">
                                <i class="fas fa-sign-out-alt"></i> Logout
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>

            <!-- Main Content -->
            <main class="col-md-10 ms-sm-auto px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2"><?= e($pageTitle ?? 'Dashboard') ?></h1>
                    <div class="text-muted">
                        <i class="fas fa-user"></i> <?= e(getUser()['name']) ?> (<?= e(getUser()['role']) ?>)
                    </div>
                </div>

                <!-- Flash Messages -->
                <?php if ($success = getFlash('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?= e($success) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php endif; ?>
                
                <?php if ($error = getFlash('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?= e($error) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php endif; ?>
