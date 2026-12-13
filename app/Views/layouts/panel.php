<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'Panel') ?> - Galeri Novelis</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f6f9;
            min-height: 100vh;
        }
        .sidebar {
            width: 260px;
            min-height: 100vh;
            background-color: #1f2430;
            color: #e2e8f0;
        }
        .sidebar .nav-link {
            color: #cbd5e1;
            border-radius: 0.5rem;
            padding: 0.65rem 0.9rem;
            margin-bottom: 0.25rem;
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background-color: rgba(245, 158, 11, 0.16);
            color: #fbbf24;
            font-weight: 600;
        }
        .avatar-sm {
            width: 38px;
            height: 38px;
            object-fit: cover;
        }
        @media (max-width: 991.98px) {
            .sidebar {
                width: 100%;
                min-height: auto;
            }
        }
    </style>
    <?= $this->renderSection('styles') ?>
</head>
<body>
<?php
$uriPath = trim(uri_string(), '/');
$role    = session()->get('role');
$nama    = session()->get('nama') ?? 'Pengguna';
$photo   = session()->get('photo') ?: 'default.png';
?>
<div class="d-lg-flex">
    <!-- Sidebar -->
    <aside class="sidebar p-3 d-flex flex-column flex-shrink-0">
        <a href="<?= base_url('/') ?>" class="d-flex align-items-center gap-2 text-white text-decoration-none mb-3 px-2">
            <i class="bi bi-book-half text-warning fs-4"></i>
            <span class="fs-5 fw-bold">Galeri Novelis</span>
        </a>
        <div class="px-2 mb-3">
            <span class="badge <?= $role === 'admin' ? 'bg-danger' : 'bg-warning text-dark' ?>">
                <?= $role === 'admin' ? 'Segmen 3: Admin' : 'Segmen 2: User Login' ?>
            </span>
        </div>

        <ul class="nav nav-pills flex-column mb-auto">
            <?php if ($role === 'admin'): ?>
                <li class="nav-item">
                    <a class="nav-link <?= $uriPath === 'admin/dashboard' ? 'active' : '' ?>" href="<?= base_url('admin/dashboard') ?>">
                        <i class="bi bi-speedometer2 me-2"></i>Dashboard &amp; Laporan
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= str_starts_with($uriPath, 'admin/users') ? 'active' : '' ?>" href="<?= base_url('admin/users') ?>">
                        <i class="bi bi-people me-2"></i>Kelola User
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= str_starts_with($uriPath, 'admin/gallery') ? 'active' : '' ?>" href="<?= base_url('admin/gallery') ?>">
                        <i class="bi bi-images me-2"></i>Kelola Picture / Galeri
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= str_starts_with($uriPath, 'admin/articles') ? 'active' : '' ?>" href="<?= base_url('admin/articles') ?>">
                        <i class="bi bi-journal-text me-2"></i>Kelola Artikel
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= str_starts_with($uriPath, 'admin/contacts') ? 'active' : '' ?>" href="<?= base_url('admin/contacts') ?>">
                        <i class="bi bi-envelope me-2"></i>Pesan Tamu
                    </a>
                </li>
                <li class="nav-item mt-2 pt-2 border-top border-secondary">
                    <a class="nav-link <?= str_starts_with($uriPath, 'user/profile') ? 'active' : '' ?>" href="<?= base_url('user/profile') ?>">
                        <i class="bi bi-person-gear me-2"></i>Edit Profil Saya
                    </a>
                </li>
            <?php else: ?>
                <li class="nav-item">
                    <a class="nav-link <?= $uriPath === 'user/dashboard' ? 'active' : '' ?>" href="<?= base_url('user/dashboard') ?>">
                        <i class="bi bi-speedometer2 me-2"></i>Dashboard User
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= str_starts_with($uriPath, 'user/profile') ? 'active' : '' ?>" href="<?= base_url('user/profile') ?>">
                        <i class="bi bi-person-gear me-2"></i>Edit Profil
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= str_starts_with($uriPath, 'user/gallery') ? 'active' : '' ?>" href="<?= base_url('user/gallery') ?>">
                        <i class="bi bi-images me-2"></i>Kelola Galeri Novelis
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= str_starts_with($uriPath, 'user/articles') ? 'active' : '' ?>" href="<?= base_url('user/articles') ?>">
                        <i class="bi bi-journal-text me-2"></i>Kelola Artikel
                    </a>
                </li>
            <?php endif; ?>
        </ul>

        <div class="pt-3 mt-3 border-top border-secondary d-grid gap-2">
            <a href="<?= base_url('/') ?>" class="btn btn-outline-light btn-sm">
                <i class="bi bi-globe me-1"></i>Lihat Website Publik
            </a>
            <a href="<?= base_url('logout') ?>" class="btn btn-danger btn-sm">
                <i class="bi bi-box-arrow-right me-1"></i>Logout
            </a>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="flex-grow-1 d-flex flex-column min-vh-100">
        <header class="bg-white border-bottom px-4 py-3 d-flex justify-content-between align-items-center shadow-sm">
            <h1 class="h5 fw-bold mb-0"><?= esc($title ?? 'Panel') ?></h1>
            <div class="d-flex align-items-center gap-2">
                <img src="<?= base_url('uploads/profiles/' . esc($photo)) ?>"
                     alt="<?= esc($nama) ?>"
                     class="rounded-circle avatar-sm border">
                <div class="small lh-sm d-none sm-block d-sm-block">
                    <div class="fw-semibold"><?= esc($nama) ?></div>
                    <div class="text-muted text-capitalize"><?= esc($role) ?></div>
                </div>
            </div>
        </header>

        <main class="p-4 flex-grow-1">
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
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
