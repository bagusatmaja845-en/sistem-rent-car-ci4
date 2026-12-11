<?= $this->extend('layouts/main_admin') ?>
<?= $this->section('content') ?>

<h3 class="fw-bold mb-4">Dashboard Laporan Penyewaan</h3>

<!-- 4 Kartu Ringkasan Utama (Sesuai Wireframe Gambar 7) -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card shadow-sm border-1 h-100">
            <div class="card-body">
                <p class="text-muted small mb-2">Pendapatan Bulan Ini</p>
                <h4 class="fw-bold mb-0">
                    Rp <?= number_format($pendapatan_bulan_ini ?? 0, 0, ',', '.') ?>
                </h4>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card shadow-sm border-1 h-100">
            <div class="card-body">
                <p class="text-muted small mb-2">Total Pemesanan</p>
                <h4 class="fw-bold mb-0"><?= esc($total_pemesanan ?? 0) ?></h4>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card shadow-sm border-1 h-100">
            <div class="card-body">
                <p class="text-muted small mb-2">Mobil Tersedia</p>
                <h4 class="fw-bold mb-0"><?= esc($mobil_tersedia ?? 0) ?></h4>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card shadow-sm border-1 h-100">
            <div class="card-body">
                <p class="text-muted small mb-2">Menunggu Verifikasi</p>
                <h4 class="fw-bold mb-0"><?= esc($menunggu_verifikasi ?? 0) ?></h4>
            </div>
        </div>
    </div>
</div>

<!-- Grafik Pendapatan Bulanan & Mobil Terlaris -->
<div class="row g-4">
    <div class="col-lg-7">
        <div class="card shadow-sm border-1 h-100">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3">Grafik Pendapatan Bulanan</h5>
                <canvas id="chartPendapatan" height="160"></canvas>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card shadow-sm border-1 h-100">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3">Mobil Terlaris</h5>

                <?php if (empty($mobil_terlaris)): ?>
                    <p class="text-muted small mb-0">Belum ada data penyewaan selesai.</p>
                <?php else: ?>
                    <div class="list-group list-group-flush">
                        <?php foreach ($mobil_terlaris as $idx => $m): ?>
                            <div class="list-group-item px-0 d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center gap-3">
                                    <span class="fw-bold text-muted"><?= $idx + 1 ?></span>
                                    <div class="bg-light border rounded d-flex align-items-center justify-content-center" style="width: 42px; height: 42px;">
                                        <i class="bi bi-car-front text-secondary"></i>
                                    </div>
                                    <div>
                                        <div class="fw-semibold"><?= esc($m['nama_mobil']) ?></div>
                                        <small class="text-muted"><?= esc($m['nama_merek'] ?? '') ?></small>
                                    </div>
                                </div>
                                <span class="badge bg-dark rounded-pill px-3 py-2">
                                    <?= esc($m['total_sewa'] ?? 0) ?>x
                                </span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const ctx = document.getElementById('chartPendapatan');
    if (!ctx) return;

    const labels = <?= json_encode($grafik_label ?? ['Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des']) ?>;
    const values = <?= json_encode($grafik_nilai ?? [0, 0, 0, 0, 0, 0, 0, 0]) ?>;

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Pendapatan (Rp)',
                data: values,
                backgroundColor: '#334155',
                borderRadius: 6
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function (value) {
                            return 'Rp ' + value.toLocaleString('id-ID');
                        }
                    }
                }
            }
        }
    });
});
</script>
<?= $this->endSection() ?>