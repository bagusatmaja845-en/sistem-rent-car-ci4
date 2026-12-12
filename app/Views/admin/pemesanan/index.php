<?= $this->extend('layouts/main_admin') ?>
<?= $this->section('content') ?>

<h4 class="fw-bold mb-4">Manajemen Pemesanan &amp; Verifikasi Pembayaran</h4>

<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Kode</th><th>Pelanggan</th><th>Mobil</th><th>Jadwal</th><th>Total</th><th>Status</th><th class="pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($bookings as $b): ?>
                        <tr>
                            <td class="ps-4 fw-bold text-primary"><?= esc($b['kode_booking']) ?></td>
                            <td><?= esc($b['nama_lengkap']) ?></td>
                            <td><?= esc($b['nama_mobil']) ?></td>
                            <td><?= esc($b['tgl_mulai']) ?> s/d <?= esc($b['tgl_selesai']) ?></td>
                            <td class="fw-semibold">Rp <?= number_format($b['total_biaya'], 0, ',', '.') ?></td>
                            <td><span class="badge rounded-pill bg-secondary"><?= esc($b['status']) ?></span></td>
                            <td class="pe-4">
                                <a href="<?= base_url('admin/pemesanan/detail/' . $b['id_booking']) ?>" class="btn btn-sm btn-outline-dark rounded-pill px-3">Detail &amp; Verifikasi</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>