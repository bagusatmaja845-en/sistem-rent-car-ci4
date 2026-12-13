<?= $this->extend('layouts/main_admin') ?>
<?= $this->section('content') ?>

<h4 class="fw-bold mb-4">Dashboard Laporan Penyewaan</h4>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4"><div class="card-body p-4">
            <div class="small text-muted mb-1"><i class="bi bi-car-front text-primary me-1"></i>Total Mobil</div>
            <h3 class="fw-bold mb-0"><?= esc($total_mobil) ?></h3>
        </div></div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4"><div class="card-body p-4">
            <div class="small text-muted mb-1"><i class="bi bi-check-circle text-success me-1"></i>Mobil Tersedia</div>
            <h3 class="fw-bold text-success mb-0"><?= esc($mobil_tersedia) ?></h3>
        </div></div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4"><div class="card-body p-4">
            <div class="small text-muted mb-1"><i class="bi bi-hourglass-split text-warning me-1"></i>Menunggu Verifikasi</div>
            <h3 class="fw-bold text-warning mb-0"><?= esc($menunggu_verifikasi) ?></h3>
        </div></div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4"><div class="card-body p-4">
            <div class="small text-muted mb-1"><i class="bi bi-wallet2 text-primary me-1"></i>Total Pendapatan</div>
            <h4 class="fw-bold text-primary mb-0">Rp <?= number_format($total_pendapatan, 0, ',', '.') ?></h4>
        </div></div>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="card-header bg-white fw-bold py-3">5 Pemesanan Terbaru</div>
    <div class="card-body p-0">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Kode</th><th>Pelanggan</th><th>Mobil</th><th>Total</th><th>Status</th><th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($pesanan_terbaru)): ?>
                    <tr><td colspan="6" class="text-center text-muted py-4">Belum ada pemesanan.</td></tr>
                <?php else: ?>
                    <?php foreach ($pesanan_terbaru as $p): ?>
                        <tr>
                            <td class="fw-semibold"><?= esc($p['kode_booking']) ?></td>
                            <td><?= esc($p['nama_lengkap']) ?></td>
                            <td><?= esc($p['nama_mobil']) ?></td>
                            <td>Rp <?= number_format($p['total_biaya'], 0, ',', '.') ?></td>
                            <td><span class="badge bg-secondary"><?= esc($p['status']) ?></span></td>
                            <td><a href="<?= base_url('admin/pemesanan/detail/' . $p['id_booking']) ?>" class="btn btn-sm btn-outline-dark rounded-pill px-3">Detail</a></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>