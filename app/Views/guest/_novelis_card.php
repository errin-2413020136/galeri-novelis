<?php
$gambar = ! empty($item['gambar']) ? $item['gambar'] : 'default-novelis.png';
?>
<div class="col-md-6 col-lg-4">
    <div class="card card-novelis h-100">
        <img src="<?= base_url('uploads/galleries/' . esc($gambar)) ?>"
             class="novelis-thumb"
             alt="<?= esc($item['nama_novelis']) ?>">
        <div class="card-body d-flex flex-column">
            <div class="d-flex justify-content-between align-items-start mb-2 gap-2">
                <h5 class="card-title mb-0 fw-bold"><?= esc($item['nama_novelis']) ?></h5>
                <span class="badge badge-negara rounded-pill"><?= esc($item['negara']) ?></span>
            </div>
            <p class="small text-muted mb-2">
                <i class="bi bi-journal-bookmark me-1"></i><strong>Karya:</strong> <?= esc($item['karya_terkenal']) ?>
            </p>
            <p class="card-text small text-secondary flex-grow-1">
                <?= esc(character_limiter($item['biografi'], 110)) ?>
            </p>
            <div class="d-flex justify-content-between align-items-center pt-2 border-top mt-2">
                <small class="text-muted">Oleh: <?= esc($item['pengunggah'] ?? 'Admin') ?></small>
                <a href="<?= base_url('gallery/' . $item['id']) ?>" class="btn btn-sm btn-accent">
                    Detail <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>
</div>
