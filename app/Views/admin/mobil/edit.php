<?= $this->extend('layouts/main_admin') ?>
<?= $this->section('content') ?>

<h3 class="fw-bold mb-3">Ubah Data Mobil</h3>

<?php if (session()->getFlashdata('errors')) : ?>
    <div class="alert alert-danger">
        <ul class="mb-0">
            <?php foreach ((array) session()->getFlashdata('errors') as $err) : ?>
                <li><?= esc($err) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<div class="card shadow-sm p-4">
    <form action="<?= base_url('admin/cars/update/' . $car['id_mobil']) ?>" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Merek</label>
                <select name="id_merek" class="form-select" required>
                    <?php foreach ($brands as $br) : ?>
                        <option value="<?= $br['id_merek'] ?>" <?= $car['id_merek'] == $br['id_merek'] ? 'selected' : '' ?>>
                            <?= esc($br['nama_merek']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Plat Nomor</label>
                <input type="text" name="plat_nomor" class="form-control" value="<?= esc(old('plat_nomor', $car['plat_nomor'])) ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Nama Mobil</label>
                <input type="text" name="nama_mobil" class="form-control" value="<?= esc(old('nama_mobil', $car['nama_mobil'])) ?>" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Jenis</label>
                <input type="text" name="jenis" class="form-control" value="<?= esc(old('jenis', $car['jenis'])) ?>" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Tahun</label>
                <input type="number" name="tahun" class="form-control" value="<?= esc(old('tahun', $car['tahun'])) ?>" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Transmisi</label>
                <select name="transmisi" class="form-select" required>
                    <option value="Manual" <?= $car['transmisi'] === 'Manual' ? 'selected' : '' ?>>Manual</option>
                    <option value="Matic" <?= $car['transmisi'] === 'Matic' ? 'selected' : '' ?>>Matic</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Kapasitas</label>
                <input type="number" name="kapasitas" class="form-control" value="<?= esc(old('kapasitas', $car['kapasitas'])) ?>" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Harga Sewa / Hari (Rp)</label>
                <input type="number" name="harga_sewa" class="form-control" value="<?= esc(old('harga_sewa', $car['harga_sewa'])) ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Status Unit</label>
                <select name="status" class="form-select" required>
                    <option value="tersedia" <?= $car['status'] === 'tersedia' ? 'selected' : '' ?>>Tersedia</option>
                    <option value="disewa" <?= $car['status'] === 'disewa' ? 'selected' : '' ?>>Disewa</option>
                    <option value="perawatan" <?= $car['status'] === 'perawatan' ? 'selected' : '' ?>>Perawatan</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Ganti Foto (Opsional)</label>
                <input type="file" name="foto" class="form-control" accept=".jpg,.jpeg,.png">
            </div>
        </div>
        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn btn-primary">Perbarui</button>
            <a href="<?= base_url('admin/cars') ?>" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>

<?= $this->endSection() ?>