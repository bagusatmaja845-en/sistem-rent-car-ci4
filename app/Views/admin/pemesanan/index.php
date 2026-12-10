<?= $this->extend('layouts/main_admin') ?>
<?= $this->section('content') ?>

<h3 class="fw-bold mb-3">Data Pemesanan & Verifikasi Pembayaran</h3>

<?php if (session()->getFlashdata('success')) : ?>
    <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
<?php endif; ?>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Kode</th>
                    <th>Pelanggan</th>
                    <th>Mobil</th>
                    <th>Periode</th>
                    <th>Pembayaran</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($bookings as $b) : ?>
                    <tr>
                        <td class="fw-semibold"><?= esc($b['kode_booking']) ?></td>
                        <td><?= esc($b['nama_lengkap']) ?></td>
                        <td><?= esc($b['nama_mobil']) ?></td>
                        <td><?= date('d M', strtotime($b['tgl_mulai'])) ?> - <?= date('d M Y', strtotime($b['tgl_selesai'])) ?></td>
                        <td>
                            <span class="badge <?= ($b['status_verifikasi'] ?? '') === 'terverifikasi' ? 'bg-success' : (($b['status_verifikasi'] ?? '') === 'menunggu' ? 'bg-warning text-dark' : 'bg-secondary') ?>">
                                <?= esc(ucfirst($b['status_verifikasi'] ?? 'Belum bayar')) ?>
                            </span>
                        </td>
                        <td>
                            <a href="<?= base_url('admin/bookings/detail/' . $b['id_booking']) ?>" class="btn btn-sm btn-outline-primary">
                                <?= ($b['status_verifikasi'] ?? '') === 'menunggu' ? 'Verifikasi' : 'Detail' ?>
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>