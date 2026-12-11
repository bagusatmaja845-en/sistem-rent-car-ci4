<?= $this->extend('layouts/main_pelanggan') ?>
<?= $this->section('content') ?>

<div class="container py-4">
    <h3 class="fw-bold mb-4">Form Pemesanan Sewa Mobil</h3>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('errors')): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ((array) session()->getFlashdata('errors') as $err): ?>
                    <li><?= esc($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <!-- Kartu Detail Mobil Kiri (Sesuai Wireframe Gambar 5) -->
        <div class="col-lg-4">
            <div class="card shadow-sm border-1 h-100">
                <div class="car-img-wrapper" style="height: 210px;">
                    <?php if (!empty($car['foto'])): ?>
                        <img src="<?= base_url('uploads/cars/' . $car['foto']) ?>" alt="<?= esc($car['nama_mobil']) ?>">
                    <?php else: ?>
                        <i class="bi bi-car-front fs-1 text-secondary"></i>
                    <?php endif; ?>
                </div>
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-2"><?= esc($car['nama_mobil']) ?></h5>
                    <p class="text-muted small mb-3">
                        <?= esc($car['jenis']) ?> &nbsp;|&nbsp; <?= esc($car['kapasitas']) ?> kursi &nbsp;|&nbsp; <?= esc($car['transmisi']) ?>
                    </p>
                    <p class="fw-semibold mb-2">
                        Tarif: Rp <?= number_format($car['harga_sewa'], 0, ',', '.') ?> / hari
                    </p>
                    <p class="mb-0 small">
                        Status: <span class="badge bg-success"><?= esc(ucfirst($car['status'])) ?></span>
                    </p>
                </div>
            </div>
        </div>

        <!-- Form Input Pemesanan Kanan -->
        <div class="col-lg-8">
            <div class="card shadow-sm border-1">
                <div class="card-body p-4">
                    <form id="formPemesanan" action="<?= base_url('pesan/store') ?>" method="post"
                          data-harga="<?= esc($car['harga_sewa']) ?>">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id_mobil" value="<?= esc($car['id_mobil']) ?>">

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="tgl_mulai" class="form-label fw-semibold">Tanggal ambil</label>
                                <input type="date" id="tgl_mulai" name="tgl_mulai" class="form-control"
                                       min="<?= date('Y-m-d') ?>"
                                       value="<?= esc(old('tgl_mulai') ?? ($tgl_mulai ?? '')) ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label for="tgl_selesai" class="form-label fw-semibold">Tanggal kembali</label>
                                <input type="date" id="tgl_selesai" name="tgl_selesai" class="form-control"
                                       min="<?= date('Y-m-d') ?>"
                                       value="<?= esc(old('tgl_selesai') ?? ($tgl_selesai ?? '')) ?>" required>
                            </div>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label for="dengan_driver" class="form-label fw-semibold">Layanan</label>
                                <select id="dengan_driver" name="dengan_driver" class="form-select" required>
                                    <option value="0" <?= old('dengan_driver') === '0' ? 'selected' : '' ?>>Lepas Kunci</option>
                                    <option value="1" <?= old('dengan_driver') === '1' ? 'selected' : '' ?>>Dengan Driver</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="jenis_jaminan" class="form-label fw-semibold">Jenis jaminan</label>
                                <select id="jenis_jaminan" name="jenis_jaminan" class="form-select" required>
                                    <option value="KTP Asli & KK" <?= old('jenis_jaminan') === 'KTP Asli & KK' ? 'selected' : '' ?>>KTP Asli & Kartu Keluarga (KK)</option>
                                    <option value="KTP Asli" <?= old('jenis_jaminan') === 'KTP Asli' ? 'selected' : '' ?>>KTP Asli</option>
                                    <option value="Kartu Keluarga (KK) Asli" <?= old('jenis_jaminan') === 'Kartu Keluarga (KK) Asli' ? 'selected' : '' ?>>Kartu Keluarga (KK) Asli</option>
                                </select>
                            </div>
                        </div>

                        <!-- Kotak Ringkasan Biaya Otomatis -->
                        <div class="bg-light border rounded p-3 mb-4">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Lama sewa</span>
                                <span id="lama_sewa_text" class="fw-semibold">0 hari</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="fw-bold fs-5">Total biaya</span>
                                <span id="total_biaya_text" class="fw-bold fs-4 text-dark">Rp 0</span>
                            </div>
                            <small class="text-muted d-block">
                                Uang muka / pembayaran dibayar via transfer setelah pesanan dibuat.
                            </small>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="<?= base_url('katalog') ?>" class="btn btn-outline-secondary px-4">Batal</a>
                            <button type="submit" class="btn btn-dark px-4 fw-semibold">Kirim Pesanan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url('assets/js/booking.js') ?>"></script>
<?= $this->endSection() ?>