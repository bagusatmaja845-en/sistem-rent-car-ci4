<?= $this->extend('layouts/main_admin') ?>
<?= $this->section('content') ?>

<h4 class="fw-bold mb-4">Manajemen Merek Mobil</h4>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-3">Tambah Merek Baru</h6>
                <form action="<?= base_url('admin/merek/simpan') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Nama Merek</label>
                        <input type="text" name="nama_merek" class="form-control" placeholder="Contoh: Suzuki" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 rounded-pill fw-semibold">Simpan Merek</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-body p-0">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr><th class="ps-4">No</th><th>Nama Merek</th><th class="pe-4">Aksi</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($brands as $i => $brand): ?>
                            <tr>
                                <td class="ps-4"><?= $i + 1 ?></td>
                                <td class="fw-semibold"><?= esc($brand['nama_merek']) ?></td>
                                <td class="pe-4">
                                    <form action="<?= base_url('admin/merek/hapus/' . $brand['id_merek']) ?>" method="post" onsubmit="return confirm('Hapus merek ini?')">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>