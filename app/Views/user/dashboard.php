<?= $this->extend('layouts/panel') ?>

<?= $this->section('content') ?>

<div class="row g-4 mb-4">
    <!-- Kartu Profil User -->
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <img src="<?= base_url('uploads/profiles/' . esc($user['photo'] ?: 'default.png')) ?>"
                         alt="<?= esc($user['nama']) ?>"
                         class="rounded-circle border border-2 border-warning"
                         style="width: 78px; height: 78px; object-fit: cover;">
                    <div>
                        <h5 class="fw-bold mb-1"><?= esc($user['nama']) ?></h5>
                        <div class="small text-muted">NPM: <?= esc($user['npm']) ?></div>
                        <span class="badge bg-warning text-dark mt-1 text-capitalize"><?= esc($user['role']) ?></span>
                    </div>
                </div>
                <ul class="list-group list-group-flush small mb-3">
                    <li class="list-group-item px-0 d-flex justify-content-between">
                        <span class="text-muted">Email</span>
                        <span class="fw-semibold"><?= esc($user['email']) ?></span>
                    </li>
                    <li class="list-group-item px-0 d-flex justify-content-between">
                        <span class="text-muted">Telepon</span>
                        <span class="fw-semibold"><?= esc($user['telp']) ?></span>
                    </li>
                    <li class="list-group-item px-0">
                        <div class="text-muted mb-1">Alamat</div>
                        <div class="fw-semibold"><?= esc($user['alamat']) ?></div>
                    </li>
                </ul>
                <a href="<?= base_url('user/profile') ?>" class="btn btn-dark btn-sm w-100">
                    <i class="bi bi-pencil-square me-1"></i>Edit Profil Saya
                </a>
            </div>
        </div>
    </div>

    <!-- Statistik & Aksi Cepat -->
    <div class="col-lg-7">
        <div class="row g-3 mb-3">
            <div class="col-sm-6">
                <div class="card border-0 shadow-sm p-3 h-100">
                    <div class="d-flex align-items-center gap-3">
                        <div class="bg-warning bg-opacity-25 text-warning-emphasis rounded-3 p-3 fs-3">
                            <i class="bi bi-images"></i>
                        </div>
                        <div>
                            <div class="text-muted small">Galeri Novelis Saya</div>
                            <div class="fs-3 fw-bold"><?= esc($totalGaleri) ?></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6">
                <div class="card border-0 shadow-sm p-3 h-100">
                    <div class="d-flex align-items-center gap-3">
                        <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-3 fs-3">
                            <i class="bi bi-journal-text"></i>
                        </div>
                        <div>
                            <div class="text-muted small">Artikel Saya</div>
                            <div class="fs-3 fw-bold"><?= esc($totalArtikel) ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm p-4">
            <h6 class="fw-bold mb-3">Aksi Cepat Kontributor</h6>
            <div class="d-flex flex-wrap gap-2">
                <a href="<?= base_url('user/gallery/create') ?>" class="btn btn-warning fw-semibold">
                    <i class="bi bi-plus-circle me-1"></i>Tambah Galeri Novelis
                </a>
                <a href="<?= base_url('user/articles/create') ?>" class="btn btn-outline-dark fw-semibold">
                    <i class="bi bi-journal-plus me-1"></i>Tulis Artikel Baru
                </a>
                <a href="<?= base_url('gallery') ?>" class="btn btn-outline-secondary">
                    <i class="bi bi-eye me-1"></i>Lihat Galeri Publik
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Daftar Konten Terbaru Milik User -->
<div class="row g-4">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                <span class="fw-bold">Galeri Terbaru Saya</span>
                <a href="<?= base_url('user/gallery') ?>" class="btn btn-sm btn-outline-dark">Kelola Semua</a>
            </div>
            <div class="card-body">
                <?php if (! empty($recentGaleri)): ?>
                    <ul class="list-group list-group-flush">
                        <?php foreach ($recentGaleri as $g): ?>
                            <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="fw-semibold"><?= esc($g['nama_novelis']) ?></div>
                                    <small class="text-muted"><?= esc($g['negara']) ?> &bull; <?= esc($g['karya_terkenal']) ?></small>
                                </div>
                                <a href="<?= base_url('user/gallery/edit/' . $g['id']) ?>" class="btn btn-sm btn-light border">Edit</a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <p class="text-muted small mb-0">Anda belum menambahkan data novelis.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                <span class="fw-bold">Artikel Terbaru Saya</span>
                <a href="<?= base_url('user/articles') ?>" class="btn btn-sm btn-outline-dark">Kelola Semua</a>
            </div>
            <div class="card-body">
                <?php if (! empty($recentArtikel)): ?>
                    <ul class="list-group list-group-flush">
                        <?php foreach ($recentArtikel as $a): ?>
                            <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="fw-semibold"><?= esc($a['judul']) ?></div>
                                    <small class="text-muted"><?= esc($a['kategori']) ?></small>
                                </div>
                                <a href="<?= base_url('user/articles/edit/' . $a['id']) ?>" class="btn btn-sm btn-light border">Edit</a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <p class="text-muted small mb-0">Anda belum menulis artikel apa pun.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
