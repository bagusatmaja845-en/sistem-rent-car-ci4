<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Cakra Buana Rental</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/style.css') ?>" rel="stylesheet">
</head>
<body class="d-flex align-items-center justify-content-center min-vh-100 py-4">

<div class="container" style="max-width: 460px;">
    <div class="card shadow-sm border-1 overflow-hidden">
        <!-- Tab Navigasi Login & Daftar -->
        <div class="row g-0 text-center border-bottom">
            <div class="col-6">
                <a href="<?= base_url('login') ?>" class="d-block py-3 fw-semibold text-decoration-none bg-light text-muted border-end">
                    Login
                </a>
            </div>
            <div class="col-6">
                <a href="<?= base_url('register') ?>" class="d-block py-3 fw-semibold text-decoration-none bg-white text-dark">
                    Daftar
                </a>
            </div>
        </div>

        <div class="card-body p-4">
            <div class="text-center mb-4">
                <h4 class="fw-bold mb-1">Daftar ke Cakra Buana</h4>
                <p class="text-muted small mb-0">Buat akun pelanggan untuk mulai menyewa mobil</p>
            </div>

            <?php if (session()->getFlashdata('errors')): ?>
                <div class="alert alert-danger small">
                    <ul class="mb-0 ps-3">
                        <?php foreach ((array) session()->getFlashdata('errors') as $err): ?>
                            <li><?= esc($err) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('register') ?>" method="post">
                <?= csrf_field() ?>

                <div class="mb-3">
                    <label for="nama_lengkap" class="form-label fw-semibold small">Nama Lengkap</label>
                    <input type="text" id="nama_lengkap" name="nama_lengkap" class="form-control"
                           placeholder="Nama sesuai KTP" value="<?= esc(old('nama_lengkap')) ?>" required>
                </div>

                <div class="mb-3">
                    <label for="username" class="form-label fw-semibold small">Username</label>
                    <input type="text" id="username" name="username" class="form-control"
                           placeholder="Buat username unik" value="<?= esc(old('username')) ?>" required>
                </div>

                <div class="mb-3">
                    <label for="no_hp" class="form-label fw-semibold small">Nomor HP / WhatsApp</label>
                    <input type="text" id="no_hp" name="no_hp" class="form-control"
                           placeholder="Contoh: 081234567890" value="<?= esc(old('no_hp')) ?>" required>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold small">Password</label>
                    <input type="password" id="password" name="password" class="form-control"
                           placeholder="Minimal 6 karakter" required>
                </div>

                <div class="mb-4">
                    <label for="password_confirm" class="form-label fw-semibold small">Konfirmasi Password</label>
                    <input type="password" id="password_confirm" name="password_confirm" class="form-control"
                           placeholder="Ulangi password" required>
                </div>

                <button type="submit" class="btn btn-dark w-100 py-2 fw-semibold">Daftar Sekarang</button>
            </form>
        </div>
    </div>
</div>

</body>
</html>