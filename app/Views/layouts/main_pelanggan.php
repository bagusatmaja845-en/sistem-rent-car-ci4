<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Cakra Buana Rental') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f4f6f9;
            color: #1e293b;
        }
        .navbar-custom {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid #e2e8f0;
        }
        .brand-badge {
            width: 36px;
            height: 36px;
            background: linear-gradient(135deg, #0f172a, #2563eb);
            color: #fff;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .nav-link {
            font-weight: 500;
            color: #475569 !important;
            transition: color 0.2s;
        }
        .nav-link:hover {
            color: #2563eb !important;
        }
        .car-card {
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            overflow: hidden;
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }
        .car-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 16px 32px rgba(15, 23, 42, 0.08) !important;
        }
        .spec-pill {
            background-color: #f1f5f9;
            color: #475569;
            font-size: 0.78rem;
            padding: 4px 10px;
            border-radius: 999px;
            font-weight: 500;
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">

<nav class="navbar navbar-expand-lg navbar-custom sticky-top py-2">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2 text-dark" href="<?= base_url('/') ?>">
            <span class="brand-badge"><i class="bi bi-car-front-fill"></i></span>
            <span>Cakra Buana <span class="text-primary">Rental</span></span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navPelanggan">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navPelanggan">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-lg-2">
                <li class="nav-item"><a class="nav-link" href="<?= base_url('/') ?>">Beranda</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= base_url('katalog') ?>">Katalog Armada</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= base_url('syarat') ?>">Syarat &amp; Ketentuan</a></li>
                <?php if (session()->get('logged_in') && session()->get('role') === 'pelanggan'): ?>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('riwayat') ?>">Riwayat Pesanan</a></li>
                <?php endif; ?>
            </ul>
            <div class="d-flex gap-2 align-items-center">
                <?php if (session()->get('logged_in')): ?>
                    <span class="small text-muted me-2 d-none d-lg-inline">
                        <i class="bi bi-person-circle me-1"></i><strong><?= esc(session()->get('nama_lengkap')) ?></strong>
                    </span>
                    <?php if (session()->get('role') === 'admin'): ?>
                        <a href="<?= base_url('admin/dashboard') ?>" class="btn btn-outline-primary btn-sm rounded-pill px-3">Panel Admin</a>
                    <?php endif; ?>
                    <a href="<?= base_url('logout') ?>" class="btn btn-outline-danger btn-sm rounded-pill px-3">Logout</a>
                <?php else: ?>
                    <a href="<?= base_url('login') ?>" class="btn btn-outline-dark btn-sm rounded-pill px-3">Login</a>
                    <a href="<?= base_url('register') ?>" class="btn btn-primary btn-sm rounded-pill px-3 fw-semibold">Daftar</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<main class="container my-4 flex-grow-1">
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show rounded-3 border-0 shadow-sm" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i><?= esc(session()->getFlashdata('success')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show rounded-3 border-0 shadow-sm" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i><?= esc(session()->getFlashdata('error')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?= $this->renderSection('content') ?>
</main>

<footer class="bg-dark text-light py-4 mt-5">
    <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
        <div class="fw-semibold">
            <i class="bi bi-car-front-fill text-primary me-2"></i>Cakra Buana Rental Mobil
        </div>
        <div class="small text-secondary">
            &copy; <?= date('Y') ?> Kelompok 5 — Institut Widya Pratama Pekalongan
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>