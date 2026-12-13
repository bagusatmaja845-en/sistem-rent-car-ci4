<?= $this->extend('layouts/main_pelanggan') ?>
<?= $this->section('content') ?>

<div class="row justify-content-center my-4">
    <div class="col-md-7 col-lg-5">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4 p-md-5">
                <div class="text-center mb-4">
                    <span class="brand-badge mb-2" style="width:48px;height:48px;font-size:1.3rem;">
                        <i class="bi bi-person-plus"></i>
                    </span>
                    <h4 class="fw-bold mb-1">Daftar Akun Pelanggan</h4>
                    <p class="text-muted small mb-0">Proses cepat hanya butuh 1 menit</p>
                </div>

                <form action="<?= base_url('register') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" class="form-control" value="<?= old('nama_lengkap') ?>" placeholder="Contoh: Budi Santoso" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Username</label>
                        <input type="text" name="username" class="form-control" value="<?= old('username') ?>" placeholder="Contoh: budi123" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Nomor HP / WhatsApp</label>
                        <input type="text" name="no_hp" class="form-control" value="<?= old('no_hp') ?>" placeholder="08xxxxxxxxxx" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label small fw-semibold">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Minimal 5 karakter" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 rounded-pill py-2 fw-semibold">Buat Akun</button>
                </form>

                <p class="text-center small text-muted mt-4 mb-0">
                    Sudah punya akun? <a href="<?= base_url('login') ?>" class="fw-semibold text-decoration-none">Login di sini</a>
                </p>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>