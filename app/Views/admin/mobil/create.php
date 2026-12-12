<?= $this->extend('layouts/main_admin') ?>
<?= $this->section('content') ?>

<h4 class="fw-bold mb-4">Tambah Data Mobil</h4>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">
        <form action="<?= base_url('admin/mobil/simpan') ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Merek</label>
                    <select name="id_merek" class="form-select" required>
                        <?php foreach ($brands as $b): ?>
                            <option value="<?= $b['id_merek'] ?>"><?= esc($b['nama_merek']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Plat Nomor</label>
                    <input type="text" name="plat_nomor" class="form-control" placeholder="Contoh: G 1234 XY" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Nama Mobil</label>
                    <input type="text" name="nama_mobil" class="form-control" placeholder="Contoh: Toyota Innova Reborn" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Jenis (MPV / SUV / City Car)</label>
                    <input type="text" name="jenis" class="form-control" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Tahun</label>
                    <input type="number" name="tahun" class="form-control" value="2023" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Transmisi</label>
                    <select name="transmisi" class="form-select" required>
                        <option value="Manual">Manual</option>
                        <option value="Matic">Matic</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Kapasitas (Kursi)</label>
                    <input type="number" name="kapasitas" class="form-control" value="7" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Harga Sewa / Hari</label>
                    <input type="number" name="harga_sewa" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Status</label>
                    <select name="status" class="form-select" required>
                        <option value="tersedia">Tersedia</option>
                        <option value="disewa">Disewa</option>
                        <option value="perawatan">Perawatan</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Foto Mobil</label>
                    <input type="file" name="foto" class="form-control" accept="image/*" required>
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold">Simpan Mobil</button>
                <a href="<?= base_url('admin/mobil') ?>" class="btn btn-outline-secondary rounded-pill px-4">Batal</a>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>