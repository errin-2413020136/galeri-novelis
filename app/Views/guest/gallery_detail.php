<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?= base_url('/') ?>">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="<?= base_url('gallery') ?>">Gallery</a></li>
        <li class="breadcrumb-item active" aria-current="page"><?= esc($novelis['nama_novelis']) ?></li>
    </ol>
</nav>

<?php $gambar = ! empty($novelis['gambar']) ? $novelis['gambar'] : 'default-novelis.png'; ?>
<div class="card border-0 shadow-sm overflow-hidden">
    <div class="row g-0">
        <div class="col-md-5 bg-dark d-flex align-items-center justify-content-center">
            <img src="<?= base_url('uploads/galleries/' . esc($gambar)) ?>"
                 alt="<?= esc($novelis['nama_novelis']) ?>"
                 class="img-fluid w-100"
                 style="max-height: 420px; object-fit: cover;">
        </div>
        <div class="col-md-7">
            <div class="card-body p-4 p-lg-5">
                <span class="badge badge-negara rounded-pill mb-2"><?= esc($novelis['negara']) ?></span>
                <h1 class="h2 fw-bold mb-2"><?= esc($novelis['nama_novelis']) ?></h1>
                <p class="text-muted mb-4">
                    <i class="bi bi-journal-bookmark-fill text-warning me-1"></i>
                    <strong>Karya Terkenal:</strong> <?= esc($novelis['karya_terkenal']) ?>
                </p>

                <h6 class="fw-bold text-uppercase small text-secondary">Biografi Singkat</h6>
                <p class="text-dark lh-lg"><?= nl2br(esc($novelis['biografi'])) ?></p>

                <hr class="my-4">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <small class="text-muted">
                        <i class="bi bi-person me-1"></i>Diunggah oleh: <strong><?= esc($novelis['pengunggah'] ?? 'Admin') ?></strong>
                    </small>
                    <a href="<?= base_url('gallery') ?>" class="btn btn-outline-dark btn-sm">
                        <i class="bi bi-arrow-left me-1"></i>Kembali ke Gallery
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
