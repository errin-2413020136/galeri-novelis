<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<!-- Hero Section -->
<section class="hero-banner p-4 p-md-5 mb-4 shadow-sm">
    <div class="row align-items-center g-4">
        <div class="col-lg-8">
            <span class="badge bg-warning text-dark mb-2">UAS Pemrograman Web &bull; CodeIgniter 4</span>
            <h1 class="display-6 fw-bold mb-3">Galeri Novelis Terkenal Dunia &amp; Nusantara</h1>
            <p class="lead text-light opacity-75 mb-4">
                Jelajahi profil para sastrawan legendaris, karya monumental mereka, serta kumpulan artikel ulasan sastra yang ditulis oleh komunitas pembaca.
            </p>
            <div class="d-flex flex-wrap gap-2">
                <a href="<?= base_url('gallery') ?>" class="btn btn-warning fw-semibold px-4">
                    <i class="bi bi-images me-1"></i>Lihat Gallery Novelis
                </a>
                <a href="<?= base_url('register') ?>" class="btn btn-outline-light px-4">
                    <i class="bi bi-person-plus me-1"></i>Daftar Anggota
                </a>
            </div>
        </div>
        <div class="col-lg-4 text-center d-none d-lg-block">
            <i class="bi bi-book-half text-warning" style="font-size: 7rem; opacity: 0.9;"></i>
        </div>
    </div>
</section>

<!-- Ringkasan Statistik -->
<section class="row g-3 mb-5">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="bg-warning bg-opacity-25 text-warning-emphasis rounded-3 p-3 fs-3">
                    <i class="bi bi-people-fill"></i>
                </div>
                <div>
                    <div class="text-muted small">Koleksi Novelis</div>
                    <div class="fs-4 fw-bold"><?= esc($totalNovelis) ?> Tokoh</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-3 fs-3">
                    <i class="bi bi-journal-richtext"></i>
                </div>
                <div>
                    <div class="text-muted small">Artikel Sastra</div>
                    <div class="fs-4 fw-bold"><?= esc($totalArtikel) ?> Artikel</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="bg-success bg-opacity-10 text-success rounded-3 p-3 fs-3">
                    <i class="bi bi-person-check-fill"></i>
                </div>
                <div>
                    <div class="text-muted small">Kontributor Terdaftar</div>
                    <div class="fs-4 fw-bold"><?= esc($totalUser) ?> Anggota</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Novelis Terbaru -->
<section class="mb-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h4 fw-bold mb-0"><i class="bi bi-stars text-warning me-2"></i>Novelis Pilihan</h2>
        <a href="<?= base_url('gallery') ?>" class="btn btn-sm btn-outline-dark">Lihat Semua</a>
    </div>
    <div class="row g-4">
        <?php if (! empty($latestNovelis)): ?>
            <?php foreach ($latestNovelis as $item): ?>
                <?= view('guest/_novelis_card', ['item' => $item]) ?>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="alert alert-info">Belum ada data novelis di galeri.</div>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Artikel Terbaru -->
<section>
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h4 fw-bold mb-0"><i class="bi bi-newspaper text-warning me-2"></i>Artikel Sastra Terbaru</h2>
        <a href="<?= base_url('gallery#artikel') ?>" class="btn btn-sm btn-outline-dark">Semua Artikel</a>
    </div>
    <div class="row g-4">
        <?php if (! empty($latestArticles)): ?>
            <?php foreach ($latestArticles as $art): ?>
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body d-flex flex-column">
                            <span class="badge bg-dark align-self-start mb-2"><?= esc($art['kategori']) ?></span>
                            <h5 class="card-title fw-bold"><?= esc($art['judul']) ?></h5>
                            <p class="card-text small text-muted flex-grow-1">
                                <?= esc(character_limiter(strip_tags($art['konten']), 120)) ?>
                            </p>
                            <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                                <small class="text-muted"><?= esc($art['penulis'] ?? 'Admin') ?></small>
                                <a href="<?= base_url('artikel/' . esc($art['slug'])) ?>" class="btn btn-sm btn-outline-dark">
                                    Baca <i class="bi bi-book ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="alert alert-info">Belum ada artikel yang dipublikasikan.</div>
            </div>
        <?php endif; ?>
    </div>
</section>

<?= $this->endSection() ?>
