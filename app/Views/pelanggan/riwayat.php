<?= $this->extend('layouts/main_pelanggan') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1"><i class="bi bi-clock-history text-primary me-2"></i>Riwayat Pemesanan Saya</h4>
        <p class="text-muted small mb-0">Pantau status sewa dan unggah bukti pembayaran Anda di sini.</p>
    </div>
    <a href="<?= base_url('katalog') ?>" class="btn btn-outline-primary btn-sm rounded-pill px-3">
        <i class="bi bi-plus-circle me-1"></i> Pesan Lagi
    </a>
</div>

<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Kode Booking</th>
                        <th>Mobil</th>
                        <th>Jadwal Sewa</th>
                        <th>Driver</th>
                        <th>Total Biaya</th>
                        <th>Status</th>
                        <th class="pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($bookings)): ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-5">
                                <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                                Belum ada riwayat pemesanan.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($bookings as $b): ?>
                            <tr>
                                <td class="ps-4 fw-bold text-primary"><?= esc($b['kode_booking']) ?></td>
                                <td>
                                    <div class="fw-semibold"><?= esc($b['nama_mobil']) ?></div>
                                    <small class="text-muted"><?= esc($b['plat_nomor']) ?></small>
                                </td>
                                <td>
                                    <?= esc($b['tgl_mulai']) ?> s/d <?= esc($b['tgl_selesai']) ?>
                                    <div class="small text-muted"><?= esc($b['lama_sewa']) ?> hari</div>
                                </td>
                                <td><?= $b['dengan_driver'] ? 'Dengan Driver' : 'Lepas Kunci' ?></td>
                                <td class="fw-bold">Rp <?= number_format($b['total_biaya'], 0, ',', '.') ?></td>
                                <td>
                                    <?php
                                        $badge = match ($b['status']) {
                                            'belum_bayar'         => 'bg-danger',
                                            'menunggu_verifikasi' => 'bg-warning text-dark',
                                            'dikonfirmasi'        => 'bg-success',
                                            'selesai'             => 'bg-primary',
                                            default               => 'bg-secondary',
                                        };
                                    ?>
                                    <span class="badge rounded-pill px-3 py-2 <?= $badge ?>"><?= esc($b['status']) ?></span>
                                </td>
                                <td class="pe-4">
                                    <?php if ($b['status'] === 'belum_bayar'): ?>
                                        <a href="<?= base_url('bayar/' . $b['id_booking']) ?>" class="btn btn-sm btn-primary rounded-pill px-3 fw-semibold">
                                            <i class="bi bi-upload me-1"></i> Bayar
                                        </a>
                                    <?php else: ?>
                                        <span class="text-muted small">-</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>