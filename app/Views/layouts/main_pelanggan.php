<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Cakra Buana Rental Mobil') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/style.css') ?>" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">

    <!-- Navbar Pelanggan -->
    <nav class="navbar navbar-expand-lg navbar-cakra sticky-top py-3">
        <div class="container">
            <a class="navbar-brand fw-bold text-dark" href="<?= base_url('/') ?>">
                <i class="bi bi-car-front-fill text-primary me-1"></i> Cakra Buana Rental
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarPelanggan">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarPelanggan">
                <?php $uri = service('uri')->getSegment(1); ?>
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link <?= $uri === '' ? 'active' : '' ?>" href="<?= base_url('/') ?>">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $uri === 'katalog' ? 'active' : '' ?>" href="<?= base_url('katalog') ?>">Katalog</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('katalog#syarat') ?>">Syarat</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $uri === 'riwayat' ? 'active' : '' ?>" href="<?= base_url('riwayat') ?>">Riwayat Pesanan</a>
                    </li>
                </ul>

                <div class="d-flex align-items-center gap-2">
                    <?php if (session()->get('logged_in') || session()->get('id_user')): ?>
                        <span class="text-muted small me-2">
                            Halo, <strong><?= esc(session()->get('nama_lengkap') ?? session()->get('username')) ?></strong>
                        </span>
                        <a href="<?= base_url('logout') ?>" class="btn btn-outline-danger btn-sm px-3">Logout</a>
                    <?php else: ?>
                        <a href="<?= base_url('login') ?>" class="btn btn-outline-dark btn-sm px-3">Login</a>
                        <a href="<?= base_url('register') ?>" class="btn btn-dark btn-sm px-3">Daftar</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- Konten Utama -->
    <main class="flex-grow-1">
        <?= $this->renderSection('content') ?>
    </main>

    <!-- Footer -->
    <footer class="bg-white border-top py-4 mt-5">
        <div class="container text-center text-muted small">
            <p class="mb-1 fw-semibold text-dark">Rental Mobil Cakra Buana</p>
            <p class="mb-0">Layanan Sewa Mobil Jakarta & Tangerang &bull; &copy; <?= date('Y') ?> Kelompok 5</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <?= $this->renderSection('scripts') ?>
</body>
</html>