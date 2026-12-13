<?= $this->extend('layouts/main_pelanggan') ?>
<?= $this->section('content') ?>

<!-- Hero Section -->
<section class="rounded-4 p-4 p-md-5 mb-4 text-white position-relative overflow-hidden shadow"
         style="background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 65%, #2563eb 100%);">
    <div class="row align-items-center">
        <div class="col-lg-8">
            <span class="badge bg-warning text-dark fw-semibold mb-2 px-3 py-2 rounded-pill">
                <i class="bi bi-stars me-1"></i> Armada Terawat &amp; Harga Transparan
            </span>
            <h1 class="display-6 fw-bold mb-2">Sewa Mobil Nyaman untuk Setiap Perjalanan Anda</h1>
            <p class="text-white-50 mb-0">
                Pilih unit lepas kunci atau dengan driver profesional. Cek ketersediaan jadwal secara real-time di bawah ini.
            </p>
        </div>
    </div>
</section>

<!-- Filter Pencarian -->
<div class="card border-0 shadow-sm rounded-4 mb-5">
    <div class="card-body p-4">
        <h6 class="fw-bold mb-3 text-dark"><i class="bi bi-calendar-check text-primary me-2"></i>Cek Jadwal Kosong</h6>
        <form action="<?= base_url('katalog') ?>" method="get" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label small fw-semibold text-muted">Tanggal Ambil</label>
                <input type="date" name="tgl_mulai" class="form-control" value="<?= esc($tgl_mulai ?? '') ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold text-muted">Tanggal Kembali</label>
                <input type="date" name="tgl_selesai" class="form-control" value="<?= esc($tgl_selesai ?? '') ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold text-muted">Merek / Tipe Mobil</label>
                <input type="text" name="keyword" class="form-control" placeholder="Cari Avanza, Brio, MPV..." value="<?= esc($keyword ?? '') ?>">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100 fw-semibold">
                    <i class="bi bi-search me-1"></i> Cek Unit
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Daftar Armada -->
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">Pilihan Armada Kami</h4>
    <span class="text-muted small"><?= count($cars) ?> unit ditemukan</span>
</div>

<div class="row g-4 mb-5">
    <?php if (empty($cars)): ?>
        <div class="col-12">
            <div class="alert alert-warning text-center rounded-4 py-4">
                <i class="bi bi-info-circle fs-4 d-block mb-2"></i>
                Tidak ada mobil yang tersedia untuk jadwal atau kata kunci tersebut.
            </div>
        </div>
    <?php else: ?>
        <?php foreach ($cars as $car): ?>
            <?php
                $fotoFile = !empty($car['foto']) && file_exists(FCPATH . 'uploads/mobil/' . $car['foto'])
                    ? base_url('uploads/mobil/' . $car['foto'])
                    : null;
            ?>
            <div class="col-md-6 col-lg-4">
                <div class="card car-card h-100 bg-white shadow-sm">
                    <div class="position-relative bg-light" style="height: 210px;">
                        <?php if ($fotoFile): ?>
                            <img src="<?= $fotoFile ?>" class="w-100 h-100" alt="<?= esc($car['nama_mobil']) ?>" style="object-fit: cover;">
                        <?php else: ?>
                            <div class="w-100 h-100 d-flex flex-column align-items-center justify-content-center text-secondary">
                                <i class="bi bi-car-front fs-1 mb-1"></i>
                                <small>Foto Belum Tersedia</small>
                            </div>
                        <?php endif; ?>
                        <span class="badge position-absolute top-0 end-0 m-3 px-3 py-2 rounded-pill <?= $car['status'] === 'tersedia' ? 'bg-success' : 'bg-secondary' ?>">
                            <?= ucfirst($car['status']) ?>
                        </span>
                    </div>

                    <div class="card-body d-flex flex-column p-4">
                        <small class="text-primary fw-semibold text-uppercase mb-1"><?= esc($car['nama_merek']) ?></small>
                        <h5 class="card-title fw-bold mb-3"><?= esc($car['nama_mobil']) ?></h5>

                        <div class="d-flex flex-wrap gap-2 mb-4">
                            <span class="spec-pill"><i class="bi bi-tag me-1"></i><?= esc($car['jenis']) ?></span>
                            <span class="spec-pill"><i class="bi bi-gear me-1"></i><?= esc($car['transmisi']) ?></span>
                            <span class="spec-pill"><i class="bi bi-people me-1"></i><?= esc($car['kapasitas']) ?> Kursi</span>
                            <span class="spec-pill"><i class="bi bi-calendar me-1"></i><?= esc($car['tahun']) ?></span>
                        </div>

                        <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                            <div>
                                <small class="text-muted d-block">Mulai dari</small>
                                <span class="fw-bold fs-5 text-dark">Rp <?= number_format($car['harga_sewa'], 0, ',', '.') ?></span>
                                <small class="text-muted">/hari</small>
                            </div>
                            <a href="<?= base_url('mobil/' . $car['id_mobil']) ?>" class="btn btn-dark rounded-pill px-3 fw-semibold">
                                Detail <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<!-- Keunggulan Layanan -->
<section class="row g-3">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4 p-3 h-100">
            <div class="card-body d-flex gap-3 align-items-start">
                <i class="bi bi-shield-check fs-2 text-primary"></i>
                <div>
                    <h6 class="fw-bold mb-1">Unit Bersih &amp; Terawat</h6>
                    <p class="text-muted small mb-0">Servis berkala rutin sebelum armada diserahkan ke pelanggan.</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4 p-3 h-100">
            <div class="card-body d-flex gap-3 align-items-start">
                <i class="bi bi-clock-history fs-2 text-primary"></i>
                <div>
                    <h6 class="fw-bold mb-1">Booking Cepat Online</h6>
                    <p class="text-muted small mb-0">Cek jadwal kosong, pesan, dan unggah bukti bayar langsung dari rumah.</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4 p-3 h-100">
            <div class="card-body d-flex gap-3 align-items-start">
                <i class="bi bi-person-badge fs-2 text-primary"></i>
                <div>
                    <h6 class="fw-bold mb-1">Lepas Kunci / Driver</h6>
                    <p class="text-muted small mb-0">Fleksibel memilih sewa lepas kunci atau ditemani driver berpengalaman.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>