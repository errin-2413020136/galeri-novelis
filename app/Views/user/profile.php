<?= $this->extend('layouts/panel') ?>

<?= $this->section('content') ?>

<div class="card border-0 shadow-sm p-4">
    <h2 class="h5 fw-bold mb-3">Edit Profil Pengguna</h2>

    <?php if (! empty($errors)): ?>
        <div class="alert alert-danger">
            <ul class="mb-0 small">
                <?php foreach ($errors as $err): ?>
                    <li><?= esc($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="<?= base_url('user/profile') ?>" method="post" enctype="multipart/form-data" novalidate>
        <?= csrf_field() ?>

        <div class="row g-3">
            <div class="col-md-6">
                <label for="nama" class="form-label fw-semibold">Nama Lengkap</label>
                <input type="text" name="nama" id="nama" class="form-control <?= isset($errors['nama']) ? 'is-invalid' : '' ?>" value="<?= old('nama', $user['nama']) ?>" required>
            </div>
            <div class="col-md-6">
                <label for="npm" class="form-label fw-semibold">NPM</label>
                <input type="text" name="npm" id="npm" class="form-control <?= isset($errors['npm']) ? 'is-invalid' : '' ?>" value="<?= old('npm', $user['npm']) ?>" required>
            </div>
            <div class="col-12">
                <label for="alamat" class="form-label fw-semibold">Alamat</label>
                <textarea name="alamat" id="alamat" rows="2" class="form-control <?= isset($errors['alamat']) ? 'is-invalid' : '' ?>" required><?= old('alamat', $user['alamat']) ?></textarea>
            </div>
            <div class="col-md-6">
                <label for="telp" class="form-label fw-semibold">No. Telepon</label>
                <input type="text" name="telp" id="telp" class="form-control <?= isset($errors['telp']) ? 'is-invalid' : '' ?>" value="<?= old('telp', $user['telp']) ?>" required>
            </div>
            <div class="col-md-6">
                <label for="email" class="form-label fw-semibold">Email</label>
                <input type="email" name="email" id="email" class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>" value="<?= old('email', $user['email']) ?>" required>
            </div>

            <div class="col-md-6">
                <label for="password" class="form-label fw-semibold">Password Baru (Opsional)</label>
                <input type="password" name="password" id="password" class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>" placeholder="Kosongkan jika tidak ingin mengganti">
            </div>
            <div class="col-md-6">
                <label for="password_confirm" class="form-label fw-semibold">Ulangi Password Baru</label>
                <input type="password" name="password_confirm" id="password_confirm" class="form-control <?= isset($errors['password_confirm']) ? 'is-invalid' : '' ?>" placeholder="Ketik ulang password baru">
            </div>

            <div class="col-md-6">
                <label for="photo" class="form-label fw-semibold">Ganti Foto Profil (Opsional)</label>
                <input type="file" name="photo" id="photo" accept=".jpg,.jpeg,.png,.webp" class="form-control <?= isset($errors['photo']) ? 'is-invalid' : '' ?>">
                <div class="form-text">Format JPG/PNG/WEBP, maksimal 2 MB.</div>
            </div>
            <div class="col-md-6 d-flex align-items-center gap-3">
                <img src="<?= base_url('uploads/profiles/' . esc($user['photo'] ?: 'default.png')) ?>"
                     alt="Foto Saat Ini"
                     class="rounded-circle border"
                     style="width: 72px; height: 72px; object-fit: cover;">
                <span class="small text-muted">Foto profil saat ini</span>
            </div>
        </div>

        <div class="mt-4 pt-3 border-top d-flex gap-2">
            <button type="submit" class="btn btn-warning fw-semibold">
                <i class="bi bi-save me-1"></i>Simpan Perubahan
            </button>
            <a href="<?= base_url('user/dashboard') ?>" class="btn btn-outline-secondary">Kembali</a>
        </div>
    </form>
</div>

<?= $this->endSection() ?>
