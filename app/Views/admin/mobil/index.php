<?= $this->extend('layouts/main_admin') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="fw-bold mb-0">Data Mobil</h3>
    <div class="d-flex gap-2">
        <form action="<?= base_url('admin/cars') ?>" method="get" class="d-flex">
            <input type="text" name="keyword" class="form-control form-control-sm me-2" placeholder="Cari mobil / plat..." value="<?= esc($keyword ?? '') ?>">
            <button class="btn btn-sm btn-outline-secondary" type="submit">Cari</button>
        </form>
        <a href="<?= base_url('admin/cars/create') ?>" class="btn btn-sm btn-primary">+ Tambah Mobil</a>
    </div>
</div>

<?php if (session()->getFlashdata('success')) : ?>
    <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
<?php endif; ?>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Plat</th>
                    <th>Mobil</th>
                    <th>Merek</th>
                    <th>Tarif/Hari</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($cars as $c) : ?>
                    <tr>
                        <td class="fw-semibold"><?= esc($c['plat_nomor']) ?></td>
                        <td><?= esc($c['nama_mobil']) ?></td>
                        <td><?= esc($c['nama_merek']) ?></td>
                        <td>Rp <?= number_format($c['harga_sewa'], 0, ',', '.') ?></td>
                        <td>
                            <span class="badge <?= $c['status'] === 'tersedia' ? 'bg-success' : ($c['status'] === 'disewa' ? 'bg-warning text-dark' : 'bg-secondary') ?>">
                                <?= esc(ucfirst($c['status'])) ?>
                            </span>
                        </td>
                        <td>
                            <a href="<?= base_url('admin/cars/edit/' . $c['id_mobil']) ?>" class="btn btn-sm btn-outline-primary">Ubah</a>
                            <form action="<?= base_url('admin/cars/delete/' . $c['id_mobil']) ?>" method="post" class="d-inline" onsubmit="return confirm('Hapus data mobil ini?')">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>