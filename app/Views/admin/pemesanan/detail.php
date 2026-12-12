<?= $this->extend('layouts/main_admin') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Detail Pemesanan: <?= esc($booking['kode_booking']) ?></h4>
    <a href="<?= base_url('admin/pemesanan') ?>" class="btn btn-outline-secondary btn-sm rounded-pill px-3">Kembali</a>
</div>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white fw-bold py-3">Informasi Penyewa &amp; Unit</div>
            <div class="card-body p-4">
                <p><strong>Pelanggan:</strong> <?= esc($booking['nama_lengkap']) ?> (<?= esc($booking['no_hp']) ?>)</p>
                <p><strong>Mobil:</strong> <?= esc($booking['nama_mobil']) ?> — <?= esc($booking['plat_nomor']) ?></p>
                <p><strong>Jadwal:</strong> <?= esc($booking['tgl_mulai']) ?> s/d <?= esc($booking['tgl_selesai']) ?> (<?= esc($booking['lama_sewa']) ?> hari)</p>
                <p><strong>Driver:</strong> <?= $booking['dengan_driver'] ? 'Dengan Driver' : 'Lepas Kunci' ?></p>
                <p><strong>Jaminan:</strong> <?= esc($booking['jenis_jaminan']) ?></p>
                <p><strong>Total Biaya:</strong> <span class="fw-bold text-primary">Rp <?= number_format($booking['total_biaya'], 0, ',', '.') ?></span></p>
                <p class="mb-0"><strong>Status Pesanan:</strong> <span class="badge rounded-pill bg-dark px-3 py-2"><?= esc($booking['status']) ?></span></p>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white fw-bold py-3">Bukti Pembayaran &amp; Verifikasi</div>
            <div class="card-body p-4">
                <?php if (!empty($booking['bukti_transfer'])): ?>
                    <p><strong>Metode:</strong> <?= esc($booking['metode']) ?></p>
                    <p><strong>Waktu Bayar:</strong> <?= esc($booking['tgl_bayar']) ?></p>
                    <img src="<?= base_url('uploads/bukti_transfer/' . $booking['bukti_transfer']) ?>" class="img-fluid rounded-3 border mb-3" style="max-height: 260px;">
                <?php else: ?>
                    <div class="alert alert-warning rounded-3">Pelanggan belum mengunggah bukti pembayaran.</div>
                <?php endif; ?>

                <?php if ($booking['status'] === 'menunggu_verifikasi'): ?>
                    <div class="d-flex gap-2">
                        <form action="<?= base_url('admin/pemesanan/verifikasi/' . $booking['id_booking']) ?>" method="post">
                            <?= csrf_field() ?>
                            <input type="hidden" name="aksi" value="terima">
                            <button type="submit" class="btn btn-success rounded-pill px-4">Terima &amp; Konfirmasi</button>
                        </form>
                        <form action="<?= base_url('admin/pemesanan/verifikasi/' . $booking['id_booking']) ?>" method="post">
                            <?= csrf_field() ?>
                            <input type="hidden" name="aksi" value="tolak">
                            <button type="submit" class="btn btn-danger rounded-pill px-4">Tolak Pembayaran</button>
                        </form>
                    </div>
                <?php elseif ($booking['status'] === 'dikonfirmasi'): ?>
                    <form action="<?= base_url('admin/pemesanan/selesai/' . $booking['id_booking']) ?>" method="post">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-primary rounded-pill px-4">Tandai Selesai (Mobil Kembali)</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>