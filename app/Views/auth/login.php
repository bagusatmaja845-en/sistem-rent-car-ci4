<?= $this->extend('layouts/main_pelanggan') ?>
<?= $this->section('content') ?>

<div class="row justify-content-center my-5">
    <div class="col-md-5 col-lg-4">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4 p-md-5">
                <div class="text-center mb-4">
                    <span class="brand-badge mb-2" style="width:48px;height:48px;font-size:1.3rem;">
                        <i class="bi bi-person-lock"></i>
                    </span>
                    <h4 class="fw-bold mb-1">Selamat Datang</h4>
                    <p class="text-muted small mb-0">Masuk untuk memesan armada pilihan Anda</p>
                </div>

                <form action="<?= base_url('login') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Username</label>
                        <input type="text" name="username" class="form-control form-control-lg fs-6" value="<?= old('username') ?>" placeholder="Masukkan username" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label small fw-semibold">Password</label>
                        <input type="password" name="password" class="form-control form-control-lg fs-6" placeholder="Masukkan password" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 rounded-pill py-2 fw-semibold">Masuk Sekarang</button>
                </form>

                <p class="text-center small text-muted mt-4 mb-0">
                    Belum punya akun? <a href="<?= base_url('register') ?>" class="fw-semibold text-decoration-none">Daftar di sini</a>
                </p>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>