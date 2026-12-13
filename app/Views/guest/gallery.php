<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
    <div>
        <h1 class="h3 fw-bold mb-1"><i class="bi bi-images text-warning me-2"></i>Gallery Novelis Terkenal</h1>
        <p class="text-muted small mb-0">Temukan tokoh sastra berdasarkan nama, karya terkenal, atau negara asal.</p>
    </div>
</div>

<!-- Form Pencarian & Filter Negara -->
<form action="<?= base_url('gallery') ?>" method="get" class="card border-0 shadow-sm p-3 mb-4">
    <div class="row g-2 align-items-center">
        <div class="col-md-6">
            <div class="input-group">
                <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                <input type="text" name="q" class="form-control" placeholder="Cari nama novelis atau karya terkenal..." value="<?= esc($keyword) ?>">
            </div>
        </div>
        <div class="col-md-4">
            <select name="negara" class="form-select">
                <option value="">-- Semua Negara --</option>
                <?php foreach ($countries as $c): ?>
                    <option value="<?= esc($c['negara']) ?>" <?= $negara === $c['negara'] ? 'selected' : '' ?>>
                        <?= esc($c['negara']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-accent w-100">Filter</button>
            <?php if ($keyword !== '' || $negara !== ''): ?>
                <a href="<?= base_url('gallery') ?>" class="btn btn-outline-secondary" title="Reset"><i class="bi bi-x-lg"></i></a>
            <?php endif; ?>
        </div>
    </div>
</form>

<!-- Grid Galeri Novelis -->
<div class="row g-4 mb-5">
    <?php if (! empty($galleries)): ?>
        <?php foreach ($galleries as $item): ?>
            <?= view('guest/_novelis_card', ['item' => $item]) ?>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="col-12">
            <div class="alert alert-warning mb-0">
                Data novelis tidak ditemukan untuk kata kunci tersebut.
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- Daftar Artikel Sastra -->
<hr class="my-4">
<section id="artikel">
    <h2 class="h4 fw-bold mb-3"><i class="bi bi-journal-text text-warning me-2"></i>Artikel &amp; Ulasan Sastra</h2>
    <div class="row g-4">
        <?php if (! empty($articles)): ?>
            <?php foreach ($articles as $art): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge bg-dark"><?= esc($art['kategori']) ?></span>
                                <small class="text-muted"><?= date('d M Y', strtotime($art['created_at'])) ?></small>
                            </div>
                            <h5 class="card-title fw-bold"><?= esc($art['judul']) ?></h5>
                            <p class="card-text small text-muted flex-grow-1">
                                <?= esc(character_limiter(strip_tags($art['konten']), 130)) ?>
                            </p>
                            <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                                <small class="text-muted">Penulis: <?= esc($art['penulis'] ?? 'Admin') ?></small>
                                <a href="<?= base_url('artikel/' . esc($art['slug'])) ?>" class="btn btn-sm btn-outline-dark">Baca Selengkapnya</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="alert alert-info">Belum ada artikel tersedia.</div>
            </div>
        <?php endif; ?>
    </div>
</section>

<?= $this->endSection() ?>
