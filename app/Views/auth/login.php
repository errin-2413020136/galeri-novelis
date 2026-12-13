<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
        <div class="card border-0 shadow-sm p-4 p-md-5">
            <div class="text-center mb-4">
                <i class="bi bi-shield-lock-fill text-warning fs-1"></i>
                <h1 class="h3 fw-bold mt-2 mb-1">Login Akun</h1>
                <p class="text-muted small mb-0">Masuk sebagai User atau Admin Galeri Novelis.</p>
            </div>

            <form action="<?= base_url('login') ?>" method="post" novalidate>
                <?= csrf_field() ?>

                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold">Email</label>
                    <input type="email"
                           name="email"
                           id="email"
                           class="form-control <?= isset($validation) && $validation->hasError('email') ? 'is-invalid' : '' ?>"
                           value="<?= old('email') ?>"
                           placeholder="nama@domain.com"
                           required>
                    <?php if (isset($validation) && $validation->hasError('email')): ?>
                        <div class="invalid-feedback"><?= esc($validation->getError('email')) ?></div>
                    <?php endif; ?>
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label fw-semibold">Password</label>
                    <input type="password"
                           name="password"
                           id="password"
                           class="form-control <?= isset($validation) && $validation->hasError('password') ? 'is-invalid' : '' ?>"
                           placeholder="Masukkan password"
                           required>
                    <?php if (isset($validation) && $validation->hasError('password')): ?>
                        <div class="invalid-feedback"><?= esc($validation->getError('password')) ?></div>
                    <?php endif; ?>
                </div>

                <button type="submit" class="btn btn-accent w-100 fw-semibold py-2">
                    <i class="bi bi-box-arrow-in-right me-1"></i>Login
                </button>
            </form>

            <div class="text-center mt-3 small">
                Belum punya akun? <a href="<?= base_url('register') ?>">Register di sini</a>
            </div>

            <div class="alert alert-light border small mt-4 mb-0">
                <div class="fw-semibold mb-1"><i class="bi bi-info-circle me-1"></i>Akun Uji Coba (Seeder):</div>
                <div><strong>Admin:</strong> <code>admin@galerinovelis.test</code> / <code>admin123</code></div>
                <div><strong>User:</strong> <code>user@galerinovelis.test</code> / <code>user123</code></div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
