<?= $this->extend('layouts/main_admin') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="fw-bold mb-0">Detail Pemesanan: <?= esc($booking['kode_booking']) ?></h3>
    <a href="<?= base_url('admin/bookings') ?>" class="btn btn-sm btn-secondary">Kembali</a>
</div>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card shadow-sm p-4">
            <h5 class="fw-bold mb-3">Informasi Sewa</h5>
            <p class="mb-1"><strong>Pelanggan:</strong> <?= esc($booking['nama_lengkap']) ?> (<?= esc($booking['no_hp']) ?>)</p>
            <p class="mb-1"><strong>Mobil:</strong> <?= esc($booking['nama_mobil']) ?> (<?= esc($booking['plat_nomor']) ?>)</p>
            <p class="mb-1"><strong>Periode:</strong> <?= esc($booking['tgl_mulai']) ?> s/d <?= esc($booking['tgl_selesai']) ?> (<?= esc($booking['lama_sewa']) ?> hari)</p>
            <p class="mb-1"><strong>Layanan:</strong> <?= $booking['dengan_driver'] ? 'Dengan Driver' : 'Lepas Kunci' ?></p>
            <p class="mb-1"><strong>Jenis Jaminan:</strong> <?= esc($booking['jenis_jaminan']) ?></p>
            <p class="mb-1"><strong>Total Biaya:</strong> Rp <?= number_format($booking['total_biaya'], 0, ',', '.') ?></p>
            <p class="mb-3"><strong>Status Pesanan:</strong> <span class="badge bg-primary"><?= esc($booking['status']) ?></span></p>

            <?php if ($booking['status'] === 'dikonfirmasi') : ?>
                <form action="<?= base_url('admin/bookings/complete/' . $booking['id_booking']) ?>" method="post">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-success">Tandai Selesai</button>
                </form>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card shadow-sm p-4">
            <h5 class="fw-bold mb-3">Verifikasi Bukti Pembayaran</h5>
            <?php if (empty($payment)) : ?>
                <p class="text-muted mb-0">Pelanggan belum mengunggah bukti pembayaran.</p>
            <?php else : ?>
                <p class="mb-1"><strong>Metode:</strong> <?= esc($payment['metode']) ?></p>
                <p class="mb-1"><strong>Jumlah:</strong> Rp <?= number_format($payment['jumlah'], 0, ',', '.') ?></p>
                <p class="mb-3"><strong>Status:</strong> <span class="badge bg-info text-dark"><?= esc($payment['status_verifikasi']) ?></span></p>

                <div class="mb-3">
                    <img src="<?= base_url('uploads/bukti_transfer/' . $payment['bukti_transfer']) ?>" alt="Bukti Transfer" class="img-fluid rounded border" style="max-height: 280px;">
                </div>

                <?php if ($payment['status_verifikasi'] === 'menunggu') : ?>
                    <div class="d-flex gap-2">
                        <form action="<?= base_url('admin/payments/verify/' . $payment['id_pembayaran']) ?>" method="post">
                            <?= csrf_field() ?>
                            <input type="hidden" name="aksi" value="terverifikasi">
                            <button type="submit" class="btn btn-success">Verifikasi (Lunas)</button>
                        </form>
                        <form action="<?= base_url('admin/payments/verify/' . $payment['id_pembayaran']) ?>" method="post">
                            <?= csrf_field() ?>
                            <input type="hidden" name="aksi" value="ditolak">
                            <button type="submit" class="btn btn-danger">Tolak Pembayaran</button>
                        </form>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<?= $this->endSection() ?>