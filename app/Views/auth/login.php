<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Cakra Buana Rental</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/style.css') ?>" rel="stylesheet">
</head>
<body class="d-flex align-items-center justify-content-center min-vh-100 py-4">

<div class="container" style="max-width: 440px;">
    <div class="card shadow-sm border-1 overflow-hidden">
        <!-- Tab Navigasi Login & Daftar (Sesuai Wireframe) -->
        <div class="row g-0 text-center border-bottom">
            <div class="col-6">
                <a href="<?= base_url('login') ?>" class="d-block py-3 fw-semibold text-decoration-none bg-white text-dark border-end">
                    Login
                </a>
            </div>
            <div class="col-6">
                <a href="<?= base_url('register') ?>" class="d-block py-3 fw-semibold text-decoration-none bg-light text-muted">
                    Daftar
                </a>
            </div>
        </div>

        <div class="card-body p-4">
            <div class="text-center mb-4">
                <h4 class="fw-bold mb-1">Masuk ke Cakra Buana</h4>
                <p class="text-muted small mb-0">Sistem Informasi Rental Mobil</p>
            </div>

            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success small"><?= esc(session()->getFlashdata('success')) ?></div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger small"><?= esc(session()->getFlashdata('error')) ?></div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('errors')): ?>
                <div class="alert alert-danger small">
                    <ul class="mb-0 ps-3">
                        <?php foreach ((array) session()->getFlashdata('errors') as $err): ?>
                            <li><?= esc($err) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('login') ?>" method="post">
                <?= csrf_field() ?>

                <div class="mb-3">
                    <label for="username" class="form-label fw-semibold small">Username / Email</label>
                    <input type="text" id="username" name="username" class="form-control"
                           placeholder="Masukkan username" value="<?= esc(old('username')) ?>" required autofocus>
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label fw-semibold small">Password</label>
                    <input type="password" id="password" name="password" class="form-control"
                           placeholder="Masukkan password" required>
                </div>

                <button type="submit" class="btn btn-dark w-100 py-2 fw-semibold">Masuk</button>
            </form>

            <div class="text-center mt-3">
                <a href="<?= base_url('katalog') ?>" class="small text-muted text-decoration-none">
                    &larr; Kembali ke Katalog Mobil
                </a>
            </div>
        </div>
    </div>
</div>

</body>
</html>