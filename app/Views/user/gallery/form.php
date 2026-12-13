<?= $this->extend('layouts/panel') ?>

<?= $this->section('content') ?>

<?php
$isEdit = $item !== null;
$action = $isEdit ? base_url('user/gallery/update/' . $item['id']) : base_url('user/gallery/store');
?>

<div class="card border-0 shadow-sm p-4">
    <h2 class="h5 fw-bold mb-3"><?= $isEdit ? 'Edit Galeri Novelis' : 'Tambah Galeri Novelis' ?></h2>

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
            <div class="col-md-6">
                <label for="nama_novelis" class="form-label fw-semibold">Nama Novelis</label>
                <input type="text" name="nama_novelis" id="nama_novelis" class="form-control <?= isset($errors['nama_novelis']) ? 'is-invalid' : '' ?>" value="<?= old('nama_novelis', $item['nama_novelis'] ?? '') ?>" required>
            </div>
            <div class="col-md-6">
                <label for="negara" class="form-label fw-semibold">Negara Asal</label>
                <input type="text" name="negara" id="negara" class="form-control <?= isset($errors['negara']) ? 'is-invalid' : '' ?>" value="<?= old('negara', $item['negara'] ?? '') ?>" placeholder="Contoh: Indonesia" required>
            </div>
            <div class="col-12">
                <label for="karya_terkenal" class="form-label fw-semibold">Karya Terkenal</label>
                <input type="text" name="karya_terkenal" id="karya_terkenal" class="form-control <?= isset($errors['karya_terkenal']) ? 'is-invalid' : '' ?>" value="<?= old('karya_terkenal', $item['karya_terkenal'] ?? '') ?>" placeholder="Contoh: Laskar Pelangi" required>
            </div>
            <div class="col-12">
                <label for="biografi" class="form-label fw-semibold">Biografi Singkat</label>
                <textarea name="biografi" id="biografi" rows="4" class="form-control <?= isset($errors['biografi']) ? 'is-invalid' : '' ?>" required><?= old('biografi', $item['biografi'] ?? '') ?></textarea>
            </div>
            <div class="col-md-6">
                <label for="gambar" class="form-label fw-semibold">
                    Foto Novelis <?= $isEdit ? '(Kosongkan jika tidak diganti)' : '' ?>
                </label>
                <input type="file" name="gambar" id="gambar" accept=".jpg,.jpeg,.png,.webp" class="form-control <?= isset($errors['gambar']) ? 'is-invalid' : '' ?>" <?= $isEdit ? '' : 'required' ?>>
                <div class="form-text">Format JPG/PNG/WEBP, maksimal 2 MB.</div>
            </div>
            <?php if ($isEdit): ?>
                <div class="col-md-6 d-flex align-items-center gap-3">
                    <img src="<?= base_url('uploads/galleries/' . esc($item['gambar'] ?: 'default-novelis.png')) ?>" alt="Preview" class="rounded border" style="width: 90px; height: 64px; object-fit: cover;">
                    <span class="small text-muted">Foto saat ini</span>
                </div>
            <?php endif; ?>
        </div>

        <div class="mt-4 pt-3 border-top d-flex gap-2">
            <button type="submit" class="btn btn-warning fw-semibold">
                <i class="bi bi-save me-1"></i><?= $isEdit ? 'Simpan Perubahan' : 'Simpan Novelis' ?>
            </button>
            <a href="<?= base_url('user/gallery') ?>" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>

<?= $this->endSection() ?>
