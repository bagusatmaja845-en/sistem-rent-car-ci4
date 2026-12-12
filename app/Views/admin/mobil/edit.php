<?= $this->extend('layouts/main_admin') ?>
<?= $this->section('content') ?>

<h4 class="fw-bold mb-4">Edit Data Mobil</h4>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">
        <form action="<?= base_url('admin/mobil/update/' . $car['id_mobil']) ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Merek</label>
                    <select name="id_merek" class="form-select" required>
                        <?php foreach ($brands as $b): ?>
                            <option value="<?= $b['id_merek'] ?>" <?= $b['id_merek'] == $car['id_merek'] ? 'selected' : '' ?>><?= esc($b['nama_merek']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Plat Nomor</label>
                    <input type="text" name="plat_nomor" class="form-control" value="<?= esc($car['plat_nomor']) ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Nama Mobil</label>
                    <input type="text" name="nama_mobil" class="form-control" value="<?= esc($car['nama_mobil']) ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Jenis</label>
                    <input type="text" name="jenis" class="form-control" value="<?= esc($car['jenis']) ?>" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Tahun</label>
                    <input type="number" name="tahun" class="form-control" value="<?= esc($car['tahun']) ?>" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Transmisi</label>
                    <select name="transmisi" class="form-select" required>
                        <option value="Manual" <?= $car['transmisi'] === 'Manual' ? 'selected' : '' ?>>Manual</option>
                        <option value="Matic" <?= $car['transmisi'] === 'Matic' ? 'selected' : '' ?>>Matic</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Kapasitas</label>
                    <input type="number" name="kapasitas" class="form-control" value="<?= esc($car['kapasitas']) ?>" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Harga Sewa / Hari</label>
                    <input type="number" name="harga_sewa" class="form-control" value="<?= esc($car['harga_sewa']) ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Status</label>
                    <select name="status" class="form-select" required>
                        <option value="tersedia" <?= $car['status'] === 'tersedia' ? 'selected' : '' ?>>Tersedia</option>
                        <option value="disewa" <?= $car['status'] === 'disewa' ? 'selected' : '' ?>>Disewa</option>
                        <option value="perawatan" <?= $car['status'] === 'perawatan' ? 'selected' : '' ?>>Perawatan</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Ganti Foto (Opsional)</label>
                    <input type="file" name="foto" class="form-control" accept="image/*">
                    <?php if (!empty($car['foto'])): ?>
                        <small class="text-muted">Foto saat ini: <?= esc($car['foto']) ?></small>
                    <?php endif; ?>
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold">Update Mobil</button>
                <a href="<?= base_url('admin/mobil') ?>" class="btn btn-outline-secondary rounded-pill px-4">Batal</a>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>