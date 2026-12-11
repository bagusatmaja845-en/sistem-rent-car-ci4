<?= $this->extend('layouts/main_pelanggan') ?>
<?= $this->section('content') ?>

<div class="container py-4">
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <!-- Box Cek Jadwal Kosong (Sesuai Wireframe Gambar 4) -->
    <div class="card shadow-sm border-1 mb-4">
        <div class="card-body p-4">
            <h5 class="fw-bold mb-3">Cek jadwal kosong</h5>
            <form action="<?= base_url('katalog') ?>" method="get" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label for="tgl_mulai" class="form-label small fw-semibold">Tanggal ambil</label>
                    <input type="date" id="tgl_mulai" name="tgl_mulai" class="form-control"
                           min="<?= date('Y-m-d') ?>" value="<?= esc($tgl_mulai ?? '') ?>">
                </div>
                <div class="col-md-3">
                    <label for="tgl_selesai" class="form-label small fw-semibold">Tanggal kembali</label>
                    <input type="date" id="tgl_selesai" name="tgl_selesai" class="form-control"
                           min="<?= date('Y-m-d') ?>" value="<?= esc($tgl_selesai ?? '') ?>">
                </div>
                <div class="col-md-4">
                    <label for="keyword" class="form-label small fw-semibold">Merek / Tipe</label>
                    <input type="text" id="keyword" name="keyword" class="form-control"
                           placeholder="Cari nama mobil atau merek..." value="<?= esc($keyword ?? '') ?>">
                </div>
                <div class="col-md-2 d-grid">
                    <button type="submit" class="btn btn-dark fw-semibold">Cek Ketersediaan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Daftar Kartu Mobil -->
    <div class="row g-4">
        <?php if (empty($cars)): ?>
            <div class="col-12">
                <div class="alert alert-light border text-center py-5">
                    <p class="mb-0 text-muted">Tidak ada unit mobil yang sesuai dengan filter pencarian Anda.</p>
                </div>
            </div>
        <?php else: ?>
            <?php foreach ($cars as $c): ?>
                <?php
                    // Controller dapat mengirim flag 'is_available' hasil cek jadwal bentrok, atau fallback ke kolom 'status'
                    $tersedia = isset($c['is_available']) ? (bool) $c['is_available'] : ($c['status'] === 'tersedia');
                    $queryTanggal = (!empty($tgl_mulai) && !empty($tgl_selesai))
                        ? '?tgl_mulai=' . urlencode($tgl_mulai) . '&tgl_selesai=' . urlencode($tgl_selesai)
                        : '';
                ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card car-card h-100 shadow-sm">
                        <div class="car-img-wrapper">
                            <?php if (!empty($c['foto'])): ?>
                                <img src="<?= base_url('uploads/cars/' . $c['foto']) ?>" alt="<?= esc($c['nama_mobil']) ?>">
                            <?php else: ?>
                                <i class="bi bi-car-front fs-1 text-secondary"></i>
                            <?php endif; ?>
                        </div>

                        <div class="card-body d-flex flex-column justify-content-between p-3">
                            <div>
                                <div class="d-flex justify-content-between align-items-start mb-1">
                                    <h5 class="fw-bold mb-0"><?= esc($c['nama_mobil']) ?></h5>
                                    <?php if ($tersedia): ?>
                                        <span class="badge bg-success-subtle text-success border border-success-subtle">Tersedia</span>
                                    <?php elseif ($c['status'] === 'perawatan'): ?>
                                        <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle">Perawatan</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">Disewa</span>
                                    <?php endif; ?>
                                </div>

                                <p class="text-muted small mb-2">
                                    <?= esc($c['nama_merek'] ?? '') ?> &bull; <?= esc($c['jenis']) ?> &bull; <?= esc($c['transmisi']) ?> &bull; <?= esc($c['kapasitas']) ?> Kursi
                                </p>

                                <p class="fw-semibold fs-6 text-dark mb-3">
                                    Rp <?= number_format($c['harga_sewa'], 0, ',', '.') ?> <span class="text-muted fw-normal small">/ hari</span>
                                </p>
                            </div>

                            <div class="d-grid">
                                <?php if ($tersedia): ?>
                                    <a href="<?= base_url('pesan/' . $c['id_mobil'] . $queryTanggal) ?>" class="btn btn-dark">
                                        Lihat Detail & Pesan
                                    </a>
                                <?php else: ?>
                                    <button type="button" class="btn btn-outline-secondary" disabled>Tidak tersedia</button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <!-- Informasi Syarat Sewa (Dari Proposal Bab II & IV) -->
    <div id="syarat" class="card shadow-sm border-1 mt-5">
        <div class="card-body p-4">
            <h5 class="fw-bold mb-3">Syarat & Ketentuan Penyewaan</h5>
            <ul class="text-muted mb-0">
                <li>Penyewa wajib menyiapkan jaminan fisik berupa <strong>KTP Asli dan Kartu Keluarga (KK) Asli</strong> saat serah terima unit (dikembalikan setelah masa sewa selesai).</li>
                <li>Pembayaran sewa dilakukan melalui transfer bank dan mengunggah bukti transfer pada halaman <strong>Riwayat Pesanan</strong>.</li>
                <li>Pastikan rentang tanggal ambil dan tanggal kembali sudah sesuai sebelum mengirim pesanan.</li>
            </ul>
        </div>
    </div>
</div>

<?= $this->endSection() ?>