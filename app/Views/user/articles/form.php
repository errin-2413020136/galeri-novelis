<?= $this->extend('layouts/panel') ?>

<?= $this->section('content') ?>

<?php
$isEdit = $article !== null;
$action = $isEdit ? base_url('user/articles/update/' . $article['id']) : base_url('user/articles/store');
$categories = ['Biografi', 'Ulasan Karya', 'Sejarah Sastra', 'Opini Literasi'];
$selectedCat = old('kategori', $article['kategori'] ?? '');
?>

<div class="card border-0 shadow-sm p-4">
    <h2 class="h5 fw-bold mb-3"><?= $isEdit ? 'Edit Artikel' : 'Tulis Artikel Baru' ?></h2>

    <?php if (! empty($errors)): ?>
        <div class="alert alert-danger">
            <ul class="mb-0 small">
                <?php foreach ($errors as $err): ?>
                    <li><?= esc($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="<?= $action ?>" method="post" enctype="multipart/form-data" novalidate>
        <?= csrf_field() ?>

        <div class="row g-3">
            <div class="col-md-8">
                <label for="judul" class="form-label fw-semibold">Judul Artikel</label>
                <input type="text" name="judul" id="judul" class="form-control <?= isset($errors['judul']) ? 'is-invalid' : '' ?>" value="<?= old('judul', $article['judul'] ?? '') ?>" required>
            </div>
            <div class="col-md-4">
                <label for="kategori" class="form-label fw-semibold">Kategori</label>
                <select name="kategori" id="kategori" class="form-select <?= isset($errors['kategori']) ? 'is-invalid' : '' ?>" required>
                    <option value="">-- Pilih Kategori --</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= esc($cat) ?>" <?= $selectedCat === $cat ? 'selected' : '' ?>><?= esc($cat) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-12">
                <label for="konten" class="form-label fw-semibold">Isi Artikel</label>
                <textarea name="konten" id="konten" rows="7" class="form-control <?= isset($errors['konten']) ? 'is-invalid' : '' ?>" required><?= old('konten', $article['konten'] ?? '') ?></textarea>
            </div>
            <div class="col-md-6">
                <label for="gambar" class="form-label fw-semibold">Gambar Cover (Opsional)</label>
                <input type="file" name="gambar" id="gambar" accept=".jpg,.jpeg,.png,.webp" class="form-control <?= isset($errors['gambar']) ? 'is-invalid' : '' ?>">
                <div class="form-text">Format JPG/PNG/WEBP, maksimal 2 MB.</div>
            </div>
            <?php if ($isEdit && ! empty($article['gambar'])): ?>
                <div class="col-md-6 d-flex align-items-center gap-3">
                    <img src="<?= base_url('uploads/articles/' . esc($article['gambar'])) ?>" alt="Cover" class="rounded border" style="width: 90px; height: 64px; object-fit: cover;">
                    <span class="small text-muted">Cover saat ini</span>
                </div>
            <?php endif; ?>
        </div>

        <div class="mt-4 pt-3 border-top d-flex gap-2">
            <button type="submit" class="btn btn-warning fw-semibold">
                <i class="bi bi-save me-1"></i><?= $isEdit ? 'Simpan Perubahan' : 'Publikasikan Artikel' ?>
            </button>
            <a href="<?= base_url('user/articles') ?>" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>

<?= $this->endSection() ?>
