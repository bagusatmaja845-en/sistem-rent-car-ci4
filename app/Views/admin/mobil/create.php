<?= $this->extend('layouts/main_admin') ?>
<?= $this->section('content') ?>

<h3 class="fw-bold mb-3">Tambah Data Mobil</h3>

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
    <form action="<?= base_url('admin/cars/store') ?>" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Merek</label>
                <select name="id_merek" class="form-select" required>
                    <option value="">-- Pilih Merek --</option>
                    <?php foreach ($brands as $br) : ?>
                        <option value="<?= $br['id_merek'] ?>" <?= old('id_merek') == $br['id_merek'] ? 'selected' : '' ?>>
                            <?= esc($br['nama_merek']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Plat Nomor</label>
                <input type="text" name="plat_nomor" class="form-control" value="<?= old('plat_nomor') ?>" placeholder="Contoh: B 1234 CBA" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Nama Mobil</label>
                <input type="text" name="nama_mobil" class="form-control" value="<?= old('nama_mobil') ?>" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Jenis</label>
                <input type="text" name="jenis" class="form-control" value="<?= old('jenis') ?>" placeholder="MPV / City Car / SUV" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Tahun</label>
                <input type="number" name="tahun" class="form-control" value="<?= old('tahun', date('Y')) ?>" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Transmisi</label>
                <select name="transmisi" class="form-select" required>
                    <option value="Manual" <?= old('transmisi') === 'Manual' ? 'selected' : '' ?>>Manual</option>
                    <option value="Matic" <?= old('transmisi') === 'Matic' ? 'selected' : '' ?>>Matic</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Kapasitas (Kursi)</label>
                <input type="number" name="kapasitas" class="form-control" value="<?= old('kapasitas', 7) ?>" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Harga Sewa / Hari (Rp)</label>
                <input type="number" name="harga_sewa" class="form-control" value="<?= old('harga_sewa') ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Status Unit</label>
                <select name="status" class="form-select" required>
                    <option value="tersedia">Tersedia</option>
                    <option value="disewa">Disewa</option>
                    <option value="perawatan">Perawatan</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Foto Mobil (JPG/PNG)</label>
                <input type="file" name="foto" class="form-control" accept=".jpg,.jpeg,.png" required>
            </div>
        </div>
        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="<?= base_url('admin/cars') ?>" class="btn btn-secondary">Kembali</a>
        </div>
    </form>
</div>

<?= $this->endSection() ?>