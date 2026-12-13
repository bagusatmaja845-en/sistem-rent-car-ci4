<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Admin - Cakra Buana Rental') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f4f6f9; }
        .sidebar-admin { width: 250px; background: #0f172a; }
        .sidebar-admin .nav-link { color: #cbd5e1; border-radius: 10px; padding: 10px 14px; }
        .sidebar-admin .nav-link:hover { background: rgba(255,255,255,0.08); color: #fff; }
    </style>
</head>
<body>
<div class="d-flex min-vh-100">
    <aside class="sidebar-admin text-white p-3 d-flex flex-column">
        <div class="d-flex align-items-center gap-2 mb-4 px-2 pt-1">
            <span class="bg-primary text-white rounded-3 d-inline-flex align-items-center justify-content-center" style="width:34px;height:34px;">
                <i class="bi bi-speedometer2"></i>
            </span>
            <h6 class="fw-bold mb-0">Cakra Admin</h6>
        </div>
        <ul class="nav nav-pills flex-column gap-1 mb-auto">
            <li class="nav-item"><a href="<?= base_url('admin/dashboard') ?>" class="nav-link"><i class="bi bi-house me-2"></i>Dashboard</a></li>
            <li class="nav-item"><a href="<?= base_url('admin/merek') ?>" class="nav-link"><i class="bi bi-tags me-2"></i>Data Merek</a></li>
            <li class="nav-item"><a href="<?= base_url('admin/mobil') ?>" class="nav-link"><i class="bi bi-car-front me-2"></i>Data Mobil</a></li>
            <li class="nav-item"><a href="<?= base_url('admin/pemesanan') ?>" class="nav-link"><i class="bi bi-receipt me-2"></i>Pemesanan</a></li>
            <li class="nav-item"><a href="<?= base_url('admin/users') ?>" class="nav-link"><i class="bi bi-people me-2"></i>Data User</a></li>
        </ul>
        <hr class="border-secondary">
        <a href="<?= base_url('/') ?>" class="btn btn-outline-light btn-sm rounded-pill mb-2"><i class="bi bi-globe me-1"></i>Lihat Web</a>
        <a href="<?= base_url('logout') ?>" class="btn btn-danger btn-sm rounded-pill"><i class="bi bi-box-arrow-right me-1"></i>Logout</a>
    </aside>

    <main class="flex-grow-1 p-4">
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show rounded-3 border-0 shadow-sm">
                <i class="bi bi-check-circle-fill me-2"></i><?= esc(session()->getFlashdata('success')) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show rounded-3 border-0 shadow-sm">
                <i class="bi bi-exclamation-triangle-fill me-2"></i><?= esc(session()->getFlashdata('error')) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?= $this->renderSection('content') ?>
    </main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>