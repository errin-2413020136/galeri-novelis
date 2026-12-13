<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm p-4 p-md-5">
            <div class="mb-4">
                <h1 class="h3 fw-bold mb-1"><i class="bi bi-person-plus-fill text-warning me-2"></i>Register Anggota Baru</h1>
                <p class="text-muted small mb-0">Lengkapi seluruh data berikut untuk mendaftar sebagai kontributor Galeri Novelis.</p>
            </div>

            <form action="<?= base_url('register') ?>" method="post" enctype="multipart/form-data" novalidate>
                <?= csrf_field() ?>

                <div class="row g-3">
                    <!-- Nama -->
                    <div class="col-md-6">
                        <label for="nama" class="form-label fw-semibold">Nama Lengkap</label>
                        <input type="text"
                               name="nama"
                               id="nama"
                               class="form-control <?= isset($validation) && $validation->hasError('nama') ? 'is-invalid' : '' ?>"
                               value="<?= old('nama') ?>"
                               placeholder="Nama lengkap"
                               required>
                        <?php if (isset($validation) && $validation->hasError('nama')): ?>
                            <div class="invalid-feedback"><?= esc($validation->getError('nama')) ?></div>
                        <?php endif; ?>
                    </div>

                    <!-- NPM -->
                    <div class="col-md-6">
                        <label for="npm" class="form-label fw-semibold">NPM</label>
                        <input type="text"
                               name="npm"
                               id="npm"
                               inputmode="numeric"
                               class="form-control <?= isset($validation) && $validation->hasError('npm') ? 'is-invalid' : '' ?>"
                               value="<?= old('npm') ?>"
                               placeholder="Contoh: 2413020136"
                               required>
                        <?php if (isset($validation) && $validation->hasError('npm')): ?>
                            <div class="invalid-feedback"><?= esc($validation->getError('npm')) ?></div>
                        <?php endif; ?>
                    </div>

                    <!-- Alamat -->
                    <div class="col-12">
                        <label for="alamat" class="form-label fw-semibold">Alamat Lengkap</label>
                        <textarea name="alamat"
                                  id="alamat"
                                  rows="2"
                                  class="form-control <?= isset($validation) && $validation->hasError('alamat') ? 'is-invalid' : '' ?>"
                                  placeholder="Masukkan alamat tempat tinggal"
                                  required><?= old('alamat') ?></textarea>
                        <?php if (isset($validation) && $validation->hasError('alamat')): ?>
                            <div class="invalid-feedback"><?= esc($validation->getError('alamat')) ?></div>
                        <?php endif; ?>
                    </div>

                    <!-- No. Telepon -->
                    <div class="col-md-6">
                        <label for="telp" class="form-label fw-semibold">No. Telepon</label>
                        <input type="tel"
                               name="telp"
                               id="telp"
                               class="form-control <?= isset($validation) && $validation->hasError('telp') ? 'is-invalid' : '' ?>"
                               value="<?= old('telp') ?>"
                               placeholder="081234567890"
                               required>
                        <div class="form-text">Format: diawali 08 / 62 / +62 (10–15 digit).</div>
                        <?php if (isset($validation) && $validation->hasError('telp')): ?>
                            <div class="invalid-feedback"><?= esc($validation->getError('telp')) ?></div>
                        <?php endif; ?>
                    </div>

                    <!-- Email -->
                    <div class="col-md-6">
                        <label for="email" class="form-label fw-semibold">Email</label>
                        <input type="email"
                               name="email"
                               id="email"
                               class="form-control <?= isset($validation) && $validation->hasError('email') ? 'is-invalid' : '' ?>"
                               value="<?= old('email') ?>"
                               placeholder="nama@domain.com"
                               required>
                        <div class="form-text">Gunakan format valid: <code>xxx@xxx.xxx</code>.</div>
                        <?php if (isset($validation) && $validation->hasError('email')): ?>
                            <div class="invalid-feedback"><?= esc($validation->getError('email')) ?></div>
                        <?php endif; ?>
                    </div>

                    <!-- Password 1 -->
                    <div class="col-md-6">
                        <label for="password" class="form-label fw-semibold">Password</label>
                        <input type="password"
                               name="password"
                               id="password"
                               class="form-control <?= isset($validation) && $validation->hasError('password') ? 'is-invalid' : '' ?>"
                               placeholder="Minimal 6 karakter"
                               required>
                        <?php if (isset($validation) && $validation->hasError('password')): ?>
                            <div class="invalid-feedback"><?= esc($validation->getError('password')) ?></div>
                        <?php endif; ?>
                    </div>

                    <!-- Password 2 -->
                    <div class="col-md-6">
                        <label for="password_confirm" class="form-label fw-semibold">Ulangi Password</label>
                        <input type="password"
                               name="password_confirm"
                               id="password_confirm"
                               class="form-control <?= isset($validation) && $validation->hasError('password_confirm') ? 'is-invalid' : '' ?>"
                               placeholder="Ketik ulang password"
                               required>
                        <?php if (isset($validation) && $validation->hasError('password_confirm')): ?>
                            <div class="invalid-feedback"><?= esc($validation->getError('password_confirm')) ?></div>
                        <?php endif; ?>
                    </div>

                    <!-- Upload Photo -->
                    <div class="col-md-6">
                        <label for="photo" class="form-label fw-semibold">Upload Foto Profil</label>
                        <input type="file"
                               name="photo"
                               id="photo"
                               accept=".jpg,.jpeg,.png,.webp,image/*"
                               class="form-control <?= isset($validation) && $validation->hasError('photo') ? 'is-invalid' : '' ?>"
                               required>
                        <div class="form-text">Format: JPG, JPEG, PNG, WEBP. Ukuran maksimal: 2 MB.</div>
                        <?php if (isset($validation) && $validation->hasError('photo')): ?>
                            <div class="invalid-feedback"><?= esc($validation->getError('photo')) ?></div>
                        <?php endif; ?>
                        <div class="mt-2 d-none" id="photoPreviewWrap">
                            <img id="photoPreview" src="#" alt="Preview Foto" class="rounded border" style="width: 84px; height: 84px; object-fit: cover;">
                        </div>
                    </div>

                    <!-- Captcha -->
                    <div class="col-md-6">
                        <label for="captcha" class="form-label fw-semibold">Kode Captcha</label>
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <img src="<?= base_url('captcha') ?>"
                                 id="captchaImg"
                                 alt="Captcha"
                                 class="rounded border"
                                 style="height: 50px;">
                            <button type="button" id="refreshCaptcha" class="btn btn-outline-secondary btn-sm" title="Muat ulang captcha">
                                <i class="bi bi-arrow-clockwise"></i> Ganti
                            </button>
                        </div>
                        <input type="text"
                               name="captcha"
                               id="captcha"
                               class="form-control <?= isset($validation) && $validation->hasError('captcha') ? 'is-invalid' : '' ?>"
                               placeholder="Masukkan kode di atas"
                               autocomplete="off"
                               required>
                        <?php if (isset($validation) && $validation->hasError('captcha')): ?>
                            <div class="invalid-feedback"><?= esc($validation->getError('captcha')) ?></div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="d-grid d-md-flex justify-content-md-between align-items-center mt-4 pt-3 border-top gap-2">
                    <span class="small text-muted">Sudah punya akun? <a href="<?= base_url('login') ?>">Login di sini</a></span>
                    <button type="submit" class="btn btn-accent px-4 fw-semibold">
                        <i class="bi bi-check2-circle me-1"></i>Daftar Sekarang
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.getElementById('refreshCaptcha').addEventListener('click', function () {
    document.getElementById('captchaImg').src = '<?= base_url('captcha') ?>?t=' + Date.now();
});

document.getElementById('photo').addEventListener('change', function (e) {
    const file = e.target.files[0];
    const wrap = document.getElementById('photoPreviewWrap');
    const img  = document.getElementById('photoPreview');

    if (file) {
        img.src = URL.createObjectURL(file);
        wrap.classList.remove('d-none');
    } else {
        wrap.classList.add('d-none');
    }
});
</script>
<?= $this->endSection() ?>
