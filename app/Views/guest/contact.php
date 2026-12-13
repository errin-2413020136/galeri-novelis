<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="row g-4">
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm p-4 h-100 bg-dark text-white">
            <h1 class="h3 fw-bold mb-3"><i class="bi bi-envelope-paper text-warning me-2"></i>Contact Us</h1>
            <p class="text-light opacity-75">
                Punya saran penambahan novelis terkenal, kritik, atau pertanyaan seputar website Galeri Novelis? Kirim pesan Anda melalui formulir di samping.
            </p>
            <hr class="border-secondary">
            <ul class="list-unstyled small mb-0">
                <li class="mb-3"><i class="bi bi-geo-alt text-warning me-2"></i>Jl. Sastra Nusantara No. 1, Indonesia</li>
                <li class="mb-3"><i class="bi bi-envelope text-warning me-2"></i>admin@galerinovelis.test</li>
                <li><i class="bi bi-clock text-warning me-2"></i>Senin - Jumat, 08:00 - 16:00 WIB</li>
            </ul>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card border-0 shadow-sm p-4">
            <h2 class="h5 fw-bold mb-3">Kirim Pesan</h2>
            <form action="<?= base_url('contact') ?>" method="post">
                <?= csrf_field() ?>

                <div class="mb-3">
                    <label for="nama" class="form-label fw-semibold">Nama Lengkap</label>
                    <input type="text"
                           name="nama"
                           id="nama"
                           class="form-control <?= isset($validation) && $validation->hasError('nama') ? 'is-invalid' : '' ?>"
                           value="<?= old('nama') ?>"
                           placeholder="Masukkan nama Anda"
                           required>
                    <?php if (isset($validation) && $validation->hasError('nama')): ?>
                        <div class="invalid-feedback"><?= esc($validation->getError('nama')) ?></div>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold">Alamat Email</label>
                    <input type="email"
                           name="email"
                           id="email"
                           class="form-control <?= isset($validation) && $validation->hasError('email') ? 'is-invalid' : '' ?>"
                           value="<?= old('email') ?>"
                           placeholder="nama@contoh.com"
                           required>
                    <?php if (isset($validation) && $validation->hasError('email')): ?>
                        <div class="invalid-feedback"><?= esc($validation->getError('email')) ?></div>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label for="subjek" class="form-label fw-semibold">Subjek</label>
                    <input type="text"
                           name="subjek"
                           id="subjek"
                           class="form-control <?= isset($validation) && $validation->hasError('subjek') ? 'is-invalid' : '' ?>"
                           value="<?= old('subjek') ?>"
                           placeholder="Contoh: Usulan Novelis Baru"
                           required>
                    <?php if (isset($validation) && $validation->hasError('subjek')): ?>
                        <div class="invalid-feedback"><?= esc($validation->getError('subjek')) ?></div>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label for="pesan" class="form-label fw-semibold">Pesan</label>
                    <textarea name="pesan"
                              id="pesan"
                              rows="4"
                              class="form-control <?= isset($validation) && $validation->hasError('pesan') ? 'is-invalid' : '' ?>"
                              placeholder="Tulis pesan Anda minimal 10 karakter..."
                              required><?= old('pesan') ?></textarea>
                    <?php if (isset($validation) && $validation->hasError('pesan')): ?>
                        <div class="invalid-feedback"><?= esc($validation->getError('pesan')) ?></div>
                    <?php endif; ?>
                </div>

                <button type="submit" class="btn btn-accent px-4">
                    <i class="bi bi-send me-1"></i>Kirim Pesan
                </button>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
