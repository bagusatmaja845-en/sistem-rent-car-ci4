<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Admin - Cakra Buana Rental') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/style.css') ?>" rel="stylesheet">
</head>
<body>

<div class="d-flex flex-column flex-md-row admin-wrapper">
    <!-- Sidebar Kiri Admin -->
    <aside class="admin-sidebar p-3 d-flex flex-column justify-content-between">
        <div>
            <div class="px-2 py-3 mb-3 border-bottom">
                <h5 class="fw-bold mb-0">Admin Cakra</h5>
                <small class="text-muted">Sistem Rental Mobil</small>
            </div>

            <?php $seg2 = service('uri')->getSegment(2); ?>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link <?= ($seg2 === 'dashboard' || $seg2 === '') ? 'active' : '' ?>" href="<?= base_url('admin/dashboard') ?>">
                        <i class="bi bi-speedometer2 me-2"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($seg2 === 'cars' || $seg2 === 'brands') ? 'active' : '' ?>" href="<?= base_url('admin/cars') ?>">
                        <i class="bi bi-car-front me-2"></i> Merek & Mobil
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $seg2 === 'bookings' ? 'active' : '' ?>" href="<?= base_url('admin/bookings') ?>">
                        <i class="bi bi-receipt me-2"></i> Pemesanan
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $seg2 === 'users' ? 'active' : '' ?>" href="<?= base_url('admin/users') ?>">
                        <i class="bi bi-people me-2"></i> Manajemen User
                    </a>
                </li>
            </ul>
        </div>

        <div class="pt-3 border-top">
            <div class="px-2 mb-2 small text-muted">
                Login sebagai: <strong><?= esc(session()->get('nama_lengkap') ?? 'Admin') ?></strong>
            </div>
            <a href="<?= base_url('logout') ?>" class="nav-link text-danger">
                <i class="bi bi-box-arrow-left me-2"></i> Logout
            </a>
        </div>
    </aside>

    <!-- Konten Utama Admin -->
    <div class="flex-grow-1 p-4">
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= esc(session()->getFlashdata('success')) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?= esc(session()->getFlashdata('error')) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('errors')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <ul class="mb-0">
                    <?php foreach ((array) session()->getFlashdata('errors') as $err): ?>
                        <li><?= esc($err) ?></li>
                    <?php endforeach; ?>
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?= $this->renderSection('content') ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>