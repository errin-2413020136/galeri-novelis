<?= $this->extend('layouts/panel') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <p class="text-muted small mb-0">Kelola data galeri novelis yang Anda tambahkan.</p>
    <a href="<?= base_url('user/gallery/create') ?>" class="btn btn-warning fw-semibold btn-sm">
        <i class="bi bi-plus-lg me-1"></i>Tambah Novelis
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th width="70">Foto</th>
                    <th>Nama Novelis</th>
                    <th>Negara</th>
                    <th>Karya Terkenal</th>
                    <th width="170" class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (! empty($galleries)): ?>
                    <?php foreach ($galleries as $item): ?>
                        <tr>
                            <td>
                                <img src="<?= base_url('uploads/galleries/' . esc($item['gambar'] ?: 'default-novelis.png')) ?>"
                                     alt="<?= esc($item['nama_novelis']) ?>"
                                     class="rounded border"
                                     style="width: 56px; height: 42px; object-fit: cover;">
                            </td>
                            <td class="fw-semibold"><?= esc($item['nama_novelis']) ?></td>
                            <td><span class="badge bg-secondary"><?= esc($item['negara']) ?></span></td>
                            <td><?= esc($item['karya_terkenal']) ?></td>
                            <td class="text-end">
                                <a href="<?= base_url('user/gallery/edit/' . $item['id']) ?>" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>
                                <form action="<?= base_url('user/gallery/delete/' . $item['id']) ?>" method="post" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data novelis ini?');">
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
                        <td colspan="5" class="text-center text-muted py-4">Belum ada data galeri. Silakan tambah data baru.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
