<?= $this->extend('layouts/main_pelanggan') ?>
<?= $this->section('content') ?>

<div class="row justify-content-center">
    <div class="col-md-8 col-lg-7">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4 p-md-5">
                <h4 class="fw-bold mb-3">Form Pemesanan Sewa</h4>

                <div class="p-3 bg-light rounded-3 border mb-4 d-flex justify-content-between align-items-center">
                    <div>
                        <strong class="fs-5"><?= esc($car['nama_mobil']) ?></strong>
                        <div class="text-muted small">Plat: <?= esc($car['plat_nomor']) ?> • <?= esc($car['transmisi']) ?></div>
                    </div>
                    <div class="text-end">
                        <small class="text-muted d-block">Tarif Dasar</small>
                        <strong class="text-primary">Rp <?= number_format($car['harga_sewa'], 0, ',', '.') ?>/hari</strong>
                    </div>
                </div>

                <form action="<?= base_url('pesan/simpan') ?>" method="post">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id_mobil" value="<?= esc($car['id_mobil']) ?>">

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Tanggal Mulai Sewa</label>
                            <input type="date" name="tgl_mulai" id="tgl_mulai" class="form-control" min="<?= date('Y-m-d') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Tanggal Selesai Sewa</label>
                            <input type="date" name="tgl_selesai" id="tgl_selesai" class="form-control" min="<?= date('Y-m-d') ?>" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Jenis Jaminan</label>
                        <select name="jenis_jaminan" class="form-select" required>
                            <option value="KTP Asli">KTP Asli</option>
                            <option value="SIM + STNK Motor">SIM + STNK Motor</option>
                            <option value="Deposit Tunai">Deposit Tunai</option>
                        </select>
                    </div>

                    <div class="form-check p-3 bg-light rounded-3 mb-4 ps-5">
                        <input class="form-check-input" type="checkbox" name="dengan_driver" value="1" id="dengan_driver">
                        <label class="form-check-label fw-semibold" for="dengan_driver">
                            Gunakan Jasa Driver <span class="text-primary">(+Rp 150.000 / hari)</span>
                        </label>
                    </div>

                    <div class="alert alert-primary border-0 rounded-3 d-flex justify-content-between align-items-center mb-4">
                        <span>Estimasi Total Biaya</span>
                        <strong class="fs-5" id="estimasi_total">Rp <?= number_format($car['harga_sewa'], 0, ',', '.') ?> (1 hari)</strong>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 rounded-pill py-2 fw-semibold">
                        Buat Pesanan &amp; Lanjut Bayar <i class="bi bi-arrow-right ms-1"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    const hargaSewa = <?= (int) $car['harga_sewa'] ?>;
    const tglMulaiEl = document.getElementById('tgl_mulai');
    const tglSelesaiEl = document.getElementById('tgl_selesai');
    const driverEl = document.getElementById('dengan_driver');
    const totalEl = document.getElementById('estimasi_total');

    function hitung() {
        let hari = 1;
        if (tglMulaiEl.value && tglSelesaiEl.value) {
            const diff = (new Date(tglSelesaiEl.value) - new Date(tglMulaiEl.value)) / (1000 * 60 * 60 * 24);
            hari = Math.max(1, Math.round(diff));
        }
        const driver = driverEl.checked ? 150000 : 0;
        const total = (hargaSewa + driver) * hari;
        totalEl.innerText = 'Rp ' + total.toLocaleString('id-ID') + ' (' + hari + ' hari)';
    }

    tglMulaiEl.addEventListener('change', hitung);
    tglSelesaiEl.addEventListener('change', hitung);
    driverEl.addEventListener('change', hitung);
</script>

<?= $this->endSection() ?>