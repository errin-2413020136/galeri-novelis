<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm p-4 h-100">
            <h1 class="h3 fw-bold mb-3"><i class="bi bi-info-circle-fill text-warning me-2"></i>Tentang Galeri Novelis Terkenal</h1>
            <p class="text-secondary">
                <strong>Galeri Novelis Terkenal</strong> adalah portal literasi berbasis web yang mendokumentasikan profil para penulis novel berpengaruh dari Indonesia maupun dunia, lengkap dengan karya monumental dan artikel ulasan sastra.
            </p>
            <p class="text-secondary">
                Website ini dirancang dengan arsitektur <strong>3 Segmen Pengguna</strong> menggunakan framework <strong>CodeIgniter 4</strong> dan <strong>Bootstrap 5</strong>:
            </p>
            <div class="row g-3 mt-1">
                <div class="col-md-4">
                    <div class="p-3 rounded-3 bg-light border h-100">
                        <h6 class="fw-bold text-dark"><i class="bi bi-globe me-1 text-warning"></i>1. User Tamu</h6>
                        <p class="small text-muted mb-0">Dapat melihat Dashboard publik, Profil, Gallery Novelis, membaca Artikel, mengirim pesan Contact Us, dan mendaftar akun.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 rounded-3 bg-light border h-100">
                        <h6 class="fw-bold text-dark"><i class="bi bi-person-badge me-1 text-primary"></i>2. User Login</h6>
                        <p class="small text-muted mb-0">Memiliki Dashboard pribadi, dapat mengedit profil &amp; foto, serta mengelola (CRUD) galeri novelis dan artikel miliknya.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 rounded-3 bg-light border h-100">
                        <h6 class="fw-bold text-dark"><i class="bi bi-shield-lock me-1 text-danger"></i>3. Admin</h6>
                        <p class="small text-muted mb-0">Mengakses Dashboard laporan &amp; grafik statistik, mengelola data seluruh user, artikel, dan galeri picture.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm p-4 h-100 text-center">
            <img src="<?= base_url('uploads/profiles/default.png') ?>"
                 alt="Foto Pengembang"
                 class="rounded-circle mx-auto mb-3 border border-3 border-warning"
                 style="width: 110px; height: 110px; object-fit: cover;">
            <h5 class="fw-bold mb-1">Errin Shafa Otsama</h5>
            <p class="text-muted small mb-2">NPM: 2413020136</p>
            <span class="badge bg-dark mx-auto mb-3">Proyek UAS Pemrograman Web</span>
            <p class="small text-secondary mb-3">
                Dibangun menggunakan PHP, CodeIgniter 4, Bootstrap 5, MySQL, Git, dan Composer.
            </p>
            <a href="<?= base_url('contact') ?>" class="btn btn-accent btn-sm">
                <i class="bi bi-chat-dots me-1"></i>Hubungi Kami
            </a>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
