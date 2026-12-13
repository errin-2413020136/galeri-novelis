<?= $this->extend('layouts/panel') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <p class="text-muted small mb-0">Kelola daftar artikel sastra yang Anda tulis.</p>
    <a href="<?= base_url('user/articles/create') ?>" class="btn btn-warning fw-semibold btn-sm">
        <i class="bi bi-plus-lg me-1"></i>Tulis Artikel
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Judul Artikel</th>
                    <th>Kategori</th>
                    <th>Tanggal</th>
                    <th width="210" class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (! empty($articles)): ?>
                    <?php foreach ($articles as $art): ?>
                        <tr>
                            <td class="fw-semibold"><?= esc($art['judul']) ?></td>
                            <td><span class="badge bg-dark"><?= esc($art['kategori']) ?></span></td>
                            <td class="small text-muted"><?= date('d M Y', strtotime($art['created_at'])) ?></td>
                            <td class="text-end">
                                <a href="<?= base_url('artikel/' . esc($art['slug'])) ?>" target="_blank" class="btn btn-sm btn-outline-secondary" title="Lihat">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="<?= base_url('user/articles/edit/' . $art['id']) ?>" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>
                                <form action="<?= base_url('user/articles/delete/' . $art['id']) ?>" method="post" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus artikel ini?');">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" class="text-center text-muted py-4">Belum ada artikel yang Anda tulis.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
