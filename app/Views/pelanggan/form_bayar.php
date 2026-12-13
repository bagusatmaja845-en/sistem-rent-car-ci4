<?= $this->extend('layouts/main_pelanggan') ?>
<?= $this->section('content') ?>

<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4 p-md-5">
                <h4 class="fw-bold mb-3"><i class="bi bi-credit-card text-primary me-2"></i>Konfirmasi Pembayaran</h4>

                <div class="p-3 bg-light rounded-3 border mb-4">
                    <div class="d-flex justify-content-between mb-1"><span class="text-muted">Kode Booking</span><strong><?= esc($booking['kode_booking']) ?></strong></div>
                    <div class="d-flex justify-content-between mb-1"><span class="text-muted">Mobil</span><strong><?= esc($booking['nama_mobil']) ?></strong></div>
                    <div class="d-flex justify-content-between mb-2"><span class="text-muted">Jadwal</span><span><?= esc($booking['tgl_mulai']) ?> s/d <?= esc($booking['tgl_selesai']) ?> (<?= esc($booking['lama_sewa']) ?> hari)</span></div>
                    <hr class="my-2">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="fw-semibold">Total Tagihan</span>
                        <strong class="text-primary fs-5">Rp <?= number_format($booking['total_biaya'], 0, ',', '.') ?></strong>
                    </div>
                </div>

                <form action="<?= base_url('bayar/simpan') ?>" method="post" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id_booking" value="<?= esc($booking['id_booking']) ?>">

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Metode Pembayaran</label>
                        <select name="metode" class="form-select" required>
                            <option value="Transfer Bank BCA (1234567890)">Transfer Bank BCA (1234567890)</option>
                            <option value="Transfer Bank BRI (0987654321)">Transfer Bank BRI (0987654321)</option>
                            <option value="QRIS / E-Wallet">QRIS / E-Wallet</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-semibold">Upload Bukti Transfer (JPG / PNG)</label>
                        <input type="file" name="bukti_transfer" class="form-control" accept="image/*" required>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 rounded-pill py-2 fw-semibold">
                        <i class="bi bi-upload me-1"></i> Kirim Bukti Pembayaran
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>