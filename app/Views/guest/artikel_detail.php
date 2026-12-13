<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?= base_url('/') ?>">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="<?= base_url('gallery#artikel') ?>">Artikel</a></li>
        <li class="breadcrumb-item active" aria-current="page"><?= esc($artikel['judul']) ?></li>
    </ol>
</nav>

<article class="card border-0 shadow-sm p-4 p-md-5">
    <div class="mb-3">
        <span class="badge bg-dark mb-2"><?= esc($artikel['kategori']) ?></span>
        <h1 class="h2 fw-bold"><?= esc($artikel['judul']) ?></h1>
        <div class="text-muted small">
            <i class="bi bi-person me-1"></i><?= esc($artikel['penulis'] ?? 'Admin') ?>
            &bull;
            <i class="bi bi-calendar3 ms-2 me-1"></i><?= date('d M Y, H:i', strtotime($artikel['created_at'])) ?> WIB
        </div>
    </div>

    <?php if (! empty($artikel['gambar'])): ?>
        <img src="<?= base_url('uploads/articles/' . esc($artikel['gambar'])) ?>"
             alt="<?= esc($artikel['judul']) ?>"
             class="img-fluid rounded mb-4"
             style="max-height: 400px; object-fit: cover;">
    <?php endif; ?>

    <div class="lh-lg text-dark">
        <?= nl2br(esc($artikel['konten'])) ?>
    </div>

    <div class="mt-4 pt-3 border-top">
        <a href="<?= base_url('gallery#artikel') ?>" class="btn btn-outline-dark btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Kembali ke Daftar Artikel
        </a>
    </div>
</article>

<?= $this->endSection() ?>
