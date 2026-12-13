<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'Galeri Novelis Terkenal') ?> - Galeri Novelis</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/style.css') ?>" rel="stylesheet">
    <?= $this->renderSection('styles') ?>
</head>
<body>
<?php
$uriPath  = trim(uri_string(), '/');
$isLogged = session()->get('isLoggedIn');
$role     = session()->get('role');
?>
<nav class="navbar navbar-expand-lg navbar-dark navbar-literary sticky-top shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="<?= base_url('/') ?>">
            <i class="bi bi-book-half text-warning"></i>
            <span>Galeri Novelis</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link <?= $uriPath === '' ? 'active fw-semibold' : '' ?>" href="<?= base_url('/') ?>">
                        <i class="bi bi-house-door me-1"></i>Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $uriPath === 'profil' ? 'active fw-semibold' : '' ?>" href="<?= base_url('profil') ?>">
                        <i class="bi bi-info-circle me-1"></i>Profil
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= str_starts_with($uriPath, 'gallery') || str_starts_with($uriPath, 'artikel') ? 'active fw-semibold' : '' ?>" href="<?= base_url('gallery') ?>">
                        <i class="bi bi-images me-1"></i>Gallery
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $uriPath === 'contact' ? 'active fw-semibold' : '' ?>" href="<?= base_url('contact') ?>">
                        <i class="bi bi-envelope me-1"></i>Contact Us
                    </a>
                </li>
            </ul>

            <div class="d-flex align-items-center gap-2">
                <?php if ($isLogged): ?>
                    <?php $dashUrl = ($role === 'admin') ? 'admin/dashboard' : 'user/dashboard'; ?>
                    <a href="<?= base_url($dashUrl) ?>" class="btn btn-warning btn-sm fw-semibold">
                        <i class="bi bi-speedometer2 me-1"></i>Dashboard <?= $role === 'admin' ? 'Admin' : 'User' ?>
                    </a>
                    <a href="<?= base_url('logout') ?>" class="btn btn-outline-light btn-sm">
                        <i class="bi bi-box-arrow-right me-1"></i>Logout
                    </a>
                <?php else: ?>
                    <a href="<?= base_url('login') ?>" class="btn btn-outline-light btn-sm">
                        <i class="bi bi-box-arrow-in-right me-1"></i>Login
                    </a>
                    <a href="<?= base_url('register') ?>" class="btn btn-warning btn-sm fw-semibold">
                        <i class="bi bi-person-plus me-1"></i>Register
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<main class="py-4">
    <div class="container">
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i><?= esc(session()->getFlashdata('success')) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i><?= esc(session()->getFlashdata('error')) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?= $this->renderSection('content') ?>
    </div>
</main>

<footer class="footer-literary py-4 mt-auto">
    <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
        <div class="small">
            <strong>Galeri Novelis Terkenal</strong> &mdash; Tugas UAS Pemrograman Web (CodeIgniter 4 &amp; Bootstrap 5)
        </div>
        <div class="small text-secondary">
            &copy; <?= date('Y') ?> Galeri Novelis
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
