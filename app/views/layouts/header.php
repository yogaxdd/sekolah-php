<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= e(getSetting('site_description', 'Website Sekolah')) ?>">
    <meta name="keywords" content="<?= e(getSetting('meta_keywords', '')) ?>">
    <title><?= e($pageTitle ?? 'Home') ?> - <?= e(getSetting('site_name', SITE_NAME)) ?></title>
    
    <?php if (getSetting('site_favicon')): ?>
    <link rel="icon" href="<?= uploadUrl(getSetting('site_favicon')) ?>">
    <?php endif; ?>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?= asset('css/style.css') ?>">
    <?php 
    $navbarColor = getSetting('navbar_color', '#4F46E5');
    $navbarColorEnd = getSetting('navbar_color_end', '#4338CA');
    $navbarStyle = getSetting('navbar_style', 'gradient');
    $footerColor = getSetting('footer_color', '#4F46E5');
    $footerColorEnd = getSetting('footer_color_end', '#4338CA');
    $footerStyle = getSetting('footer_style', 'gradient');
    $heroBackground = getSetting('hero_background');
    $heroOverlay = getSetting('hero_overlay_opacity', '50');
    ?>
    <style>
        .navbar {
            <?php if ($navbarStyle === 'solid'): ?>
            background: <?= $navbarColor ?> !important;
            <?php else: ?>
            background: linear-gradient(135deg, <?= $navbarColor ?> 0%, <?= $navbarColorEnd ?> 100%) !important;
            <?php endif; ?>
        }
        
        footer {
            <?php if ($footerStyle === 'solid'): ?>
            background: <?= $footerColor ?> !important;
            <?php else: ?>
            background: linear-gradient(135deg, <?= $footerColor ?> 0%, <?= $footerColorEnd ?> 100%) !important;
            <?php endif; ?>
        }
        
        <?php if ($heroBackground): ?>
        .hero-section {
            background-image: linear-gradient(rgba(0, 0, 0, <?= $heroOverlay / 100 ?>), rgba(0, 0, 0, <?= $heroOverlay / 100 ?>)), url('<?= uploadUrl($heroBackground) ?>');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }
        <?php endif; ?>
    </style>
</head>
<body class="d-flex flex-column min-vh-100">
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="<?= url() ?>">
                <?php if (getSetting('site_logo')): ?>
                    <img src="<?= uploadUrl(getSetting('site_logo')) ?>" alt="Logo" height="50">
                <?php else: ?>
                    <i class="fas fa-graduation-cap" style="font-size: 2rem;"></i>
                <?php endif; ?>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="<?= url() ?>">Beranda</a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Profil</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="<?= url('profile') ?>">Profil Sekolah</a></li>
                            <li><a class="dropdown-item" href="<?= url('page/visi-dan-misi') ?>">Visi & Misi</a></li>
                        </ul>
                    </li>
                    <li class="nav-item"><a class="nav-link" href="<?= url('news') ?>">Berita</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= url('announcements') ?>">Pengumuman</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= url('events') ?>">Agenda</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= url('teachers') ?>">Guru</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= url('gallery') ?>">Galeri</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= url('documents') ?>">Dokumen</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= url('ppdb') ?>">PPDB</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= url('contact') ?>">Kontak</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Flash Messages -->
    <?php if ($success = getFlash('success')): ?>
    <div class="alert alert-success alert-dismissible fade show m-3" role="alert">
        <?= e($success) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>
    
    <?php if ($error = getFlash('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show m-3" role="alert">
        <?= e($error) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>
