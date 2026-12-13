<?= $this->extend('layouts/main_pelanggan') ?>
<?= $this->section('content') ?>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4 p-md-5">
        <h4 class="fw-bold mb-1"><i class="bi bi-file-text text-primary me-2"></i>Syarat &amp; Ketentuan Sewa</h4>
        <p class="text-muted small mb-4">Mohon baca ketentuan berikut sebelum melakukan pemesanan armada di Cakra Buana Rental.</p>

        <div class="list-group list-group-flush">
            <div class="list-group-item px-0 py-3"><strong>1. Akun Terdaftar:</strong> Penyewa wajib memiliki akun dan nomor HP/WhatsApp yang aktif.</div>
            <div class="list-group-item px-0 py-3"><strong>2. Jaminan Lepas Kunci:</strong> Wajib menyerahkan jaminan (KTP Asli / SIM + STNK Motor / Deposit Tunai) saat serah terima unit.</div>
            <div class="list-group-item px-0 py-3"><strong>3. Layanan Driver:</strong> Penambahan jasa driver profesional dikenakan tarif Rp 150.000 per hari.</div>
            <div class="list-group-item px-0 py-3"><strong>4. Pembayaran:</strong> Pembayaran dilakukan melalui transfer bank / QRIS, lalu bukti transfer diunggah di menu Riwayat Pesanan.</div>
            <div class="list-group-item px-0 py-3 border-0"><strong>5. Verifikasi:</strong> Pemesanan resmi dikunci setelah pembayaran diverifikasi oleh admin.</div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>