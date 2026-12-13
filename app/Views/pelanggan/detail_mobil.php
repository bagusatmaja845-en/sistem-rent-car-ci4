<?= $this->extend('layouts/main_pelanggan') ?>
<?= $this->section('content') ?>

<?php
    $fotoFile = !empty($car['foto']) && file_exists(FCPATH . 'uploads/mobil/' . $car['foto'])
        ? base_url('uploads/mobil/' . $car['foto'])
        : null;
?>

<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="row g-0">
        <div class="col-md-6 bg-light d-flex align-items-center justify-content-center" style="min-height: 340px;">
            <?php if ($fotoFile): ?>
                <img src="<?= $fotoFile ?>" class="w-100 h-100" alt="<?= esc($car['nama_mobil']) ?>" style="object-fit: cover;">
            <?php else: ?>
                <div class="text-center text-secondary p-5">
                    <i class="bi bi-car-front display-3 d-block mb-2"></i>
                    <span>Foto Belum Tersedia</span>
                </div>
            <?php endif; ?>
        </div>
        <div class="col-md-6 p-4 p-md-5 d-flex flex-column bg-white">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2"><?= esc($car['nama_merek']) ?></span>
                <span class="badge rounded-pill px-3 py-2 <?= $car['status'] === 'tersedia' ? 'bg-success' : 'bg-secondary' ?>">
                    <?= ucfirst($car['status']) ?>
                </span>
            </div>

            <h3 class="fw-bold mb-1"><?= esc($car['nama_mobil']) ?></h3>
            <h4 class="text-primary fw-bold mb-4">Rp <?= number_format($car['harga_sewa'], 0, ',', '.') ?> <small class="fs-6 fw-normal text-muted">/ hari</small></h4>

            <div class="row g-2 mb-4">
                <div class="col-6"><div class="p-3 bg-light rounded-3"><small class="text-muted d-block">Plat Nomor</small><strong><?= esc($car['plat_nomor']) ?></strong></div></div>
                <div class="col-6"><div class="p-3 bg-light rounded-3"><small class="text-muted d-block">Jenis</small><strong><?= esc($car['jenis']) ?></strong></div></div>
                <div class="col-6"><div class="p-3 bg-light rounded-3"><small class="text-muted d-block">Tahun</small><strong><?= esc($car['tahun']) ?></strong></div></div>
                <div class="col-6"><div class="p-3 bg-light rounded-3"><small class="text-muted d-block">Transmisi</small><strong><?= esc($car['transmisi']) ?></strong></div></div>
                <div class="col-12"><div class="p-3 bg-light rounded-3"><small class="text-muted d-block">Kapasitas Penumpang</small><strong><?= esc($car['kapasitas']) ?> Orang</strong></div></div>
            </div>

            <div class="mt-auto d-flex gap-2">
                <a href="<?= base_url('katalog') ?>" class="btn btn-outline-secondary rounded-pill px-4">Kembali</a>
                <?php if ($car['status'] === 'tersedia'): ?>
                    <a href="<?= base_url('pesan/' . $car['id_mobil']) ?>" class="btn btn-primary rounded-pill flex-grow-1 fw-semibold">
                        Pesan Mobil Ini <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                <?php else: ?>
                    <button class="btn btn-secondary rounded-pill flex-grow-1" disabled>Sedang Tidak Tersedia</button>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>