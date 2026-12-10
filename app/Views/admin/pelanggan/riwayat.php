<?= $this->extend('layouts/main_pelanggan') ?>
<?= $this->section('content') ?>

<div class="container py-4">
    <h3 class="mb-3 fw-bold">Riwayat Pemesanan Saya</h3>

    <?php if (session()->getFlashdata('success')) : ?>
        <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('errors')) : ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ((array) session()->getFlashdata('errors') as $err) : ?>
                    <li><?= esc($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Kode</th>
                        <th>Mobil</th>
                        <th>Periode Sewa</th>
                        <th>Layanan</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($bookings)) : ?>
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">Belum ada riwayat pemesanan.</td>
                        </tr>
                    <?php else : ?>
                        <?php foreach ($bookings as $b) : ?>
                            <tr>
                                <td class="fw-semibold"><?= esc($b['kode_booking']) ?></td>
                                <td><?= esc($b['nama_mobil']) ?></td>
                                <td><?= date('d M Y', strtotime($b['tgl_mulai'])) ?> - <?= date('d M Y', strtotime($b['tgl_selesai'])) ?></td>
                                <td><?= $b['dengan_driver'] ? 'Dengan Driver' : 'Lepas Kunci' ?></td>
                                <td>Rp <?= number_format($b['total_biaya'], 0, ',', '.') ?></td>
                                <td>
                                    <?php
                                    $badge = match ($b['status']) {
                                        'belum_bayar' => 'bg-warning text-dark',
                                        'menunggu_verifikasi' => 'bg-info text-dark',
                                        'dikonfirmasi', 'selesai' => 'bg-success',
                                        'dibatalkan' => 'bg-danger',
                                        default => 'bg-secondary',
                                    };
                                    ?>
                                    <span class="badge <?= $badge ?>"><?= esc(str_replace('_', ' ', ucfirst($b['status']))) ?></span>
                                </td>
                                <td>
                                    <?php if ($b['status'] === 'belum_bayar') : ?>
                                        <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#modalBayar<?= $b['id_booking'] ?>">
                                            Bayar
                                        </button>
                                    <?php else : ?>
                                        <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#modalDetail<?= $b['id_booking'] ?>">
                                            Lihat
                                        </button>
                                    <?php endif; ?>
                                </td>
                            </tr>

                            <!-- Modal Upload Bukti Pembayaran -->
                            <div class="modal fade" id="modalBayar<?= $b['id_booking'] ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <form action="<?= base_url('bayar/' . $b['id_booking']) ?>" method="post" enctype="multipart/form-data" class="modal-content">
                                        <?= csrf_field() ?>
                                        <div class="modal-header">
                                            <h5 class="modal-title">Upload Bukti Transfer (<?= esc($b['kode_booking']) ?>)</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label class="form-label">Metode Transfer</label>
                                                <select name="metode" class="form-select" required>
                                                    <option value="Transfer BCA">Transfer BCA</option>
                                                    <option value="Transfer Mandiri">Transfer Mandiri</option>
                                                    <option value="Transfer BRI">Transfer BRI</option>
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Nominal Pembayaran (Rp)</label>
                                                <input type="number" name="jumlah" class="form-control" value="<?= esc($b['total_biaya']) ?>" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Bukti Transfer (JPG/PNG/PDF, Maks 2MB)</label>
                                                <input type="file" name="bukti_transfer" class="form-control" accept=".jpg,.jpeg,.png,.pdf" required>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-primary">Kirim Bukti</button>
                                        </div>
                                    </form>
                                </div>
                            </div>

                            <!-- Modal Detail Ringkas -->
                            <div class="modal fade" id="modalDetail<?= $b['id_booking'] ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Detail Pesanan <?= esc($b['kode_booking']) ?></h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <p class="mb-1"><strong>Mobil:</strong> <?= esc($b['nama_mobil']) ?></p>
                                            <p class="mb-1"><strong>Lama Sewa:</strong> <?= esc($b['lama_sewa']) ?> hari</p>
                                            <p class="mb-1"><strong>Jenis Jaminan:</strong> <?= esc($b['jenis_jaminan']) ?></p>
                                            <p class="mb-0"><strong>Total Biaya:</strong> Rp <?= number_format($b['total_biaya'], 0, ',', '.') ?></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>