<?php
$pageTitle = $pageTitle ?? APP_NAME;
$isAdminPage = $isAdminPage ?? false;
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> | <?= e(APP_NAME) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= e(url('assets/css/style.css')) ?>" rel="stylesheet">
    <?php if ($isAdminPage): ?><link href="<?= e(url('assets/css/admin.css')) ?>" rel="stylesheet"><?php endif; ?>
    <link href="<?= e(url('assets/css/print.css')) ?>" rel="stylesheet" media="print">
</head>
<body class="<?= !empty($isWelcomePage) ? 'welcome-page' : ($isAdminPage ? 'admin-page' : 'site-page') ?>">
<nav class="navbar navbar-expand-lg navbar-dark <?= !empty($isWelcomePage) ? 'welcome-navbar' : 'site-navbar shadow-sm' ?>">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= e(url('index.php')) ?>">
            <span class="<?= !empty($isWelcomePage) ? 'welcome-brand-mark' : 'site-brand-mark' ?>" aria-hidden="true">P</span><span class="welcome-brand-name">PPDB SMK PGRI 2 PONOROGO</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-label="Buka navigasi"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto">
                <?php if ($isAdminPage): ?>
                    <li class="nav-item"><a class="nav-link" href="<?= e(url('admin/dashboard.php')) ?>">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= e(url('admin/data_pendaftar.php')) ?>">Data Pendaftar</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= e(url('admin/kuota.php')) ?>">Kuota</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= e(url('admin/pengumuman.php')) ?>">Pengumuman</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="<?= e(url('index.php')) ?>"><?= !empty($isWelcomePage) ? 'Home' : 'Beranda' ?></a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= e(url('informasi.php')) ?>">Informasi PPDB</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= e(url('jurusan.php')) ?>">Jurusan</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= e(url('pengumuman.php')) ?>">Pengumuman</a></li>
                    <?php if (empty($isWelcomePage)): ?>
                        <li class="nav-item"><a class="nav-link" href="<?= e(url('daftar.php')) ?>">Pendaftaran</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?= e(url('cek_status.php')) ?>">Cek Status</a></li>
                    <?php endif; ?>
                <?php endif; ?>
            </ul>
            <?php if ($isAdminPage): ?>
                <span class="navbar-text me-3"><?= e(admin_name()) ?></span>
                <div class="d-flex gap-2">
                    <form method="post" action="<?= e(url('admin/logout.php')) ?>"><?= csrf_field() ?><button class="btn btn-outline-light btn-sm">Keluar</button></form>
                </div>
            <?php else: ?>
                <a class="<?= !empty($isWelcomePage) ? 'welcome-login-link' : 'btn btn-outline-light btn-sm' ?>" href="<?= e(url('admin/login.php')) ?>">Login Admin</a>
            <?php endif; ?>
        </div>
    </div>
</nav>
<main class="container py-4">
<?php foreach (['success' => 'success', 'error' => 'danger'] as $key => $style): ?>
    <?php if ($message = flash($key)): ?>
        <div class="alert alert-<?= $style ?> alert-dismissible fade show" role="alert">
            <?= e($message) ?><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    <?php endif; ?>
<?php endforeach; ?>
