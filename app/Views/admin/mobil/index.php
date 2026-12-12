<?= $this->extend('layouts/main_admin') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Manajemen Data Mobil</h4>
    <a href="<?= base_url('admin/mobil/tambah') ?>" class="btn btn-primary rounded-pill px-4 fw-semibold">
        <i class="bi bi-plus-lg me-1"></i> Tambah Mobil
    </a>
</div>

<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Foto</th><th>Mobil</th><th>Merek</th><th>Plat</th><th>Harga/Hari</th><th>Status</th><th class="pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cars as $c): ?>
                        <tr>
                            <td class="ps-4">
                                <?php if (!empty($c['foto']) && file_exists(FCPATH . 'uploads/mobil/' . $c['foto'])): ?>
                                    <img src="<?= base_url('uploads/mobil/' . $c['foto']) ?>" width="72" height="48" style="object-fit:cover" class="rounded-3 border">
                                <?php else: ?>
                                    <span class="badge bg-light text-secondary border">No Foto</span>
                                <?php endif; ?>
                            </td>
                            <td class="fw-bold"><?= esc($c['nama_mobil']) ?></td>
                            <td><?= esc($c['nama_merek']) ?></td>
                            <td><?= esc($c['plat_nomor']) ?></td>
                            <td>Rp <?= number_format($c['harga_sewa'], 0, ',', '.') ?></td>
                            <td>
                                <span class="badge rounded-pill <?= $c['status'] === 'tersedia' ? 'bg-success' : 'bg-secondary' ?>">
                                    <?= esc($c['status']) ?>
                                </span>
                            </td>
                            <td class="pe-4">
                                <div class="d-flex gap-1">
                                    <a href="<?= base_url('admin/mobil/edit/' . $c['id_mobil']) ?>" class="btn btn-sm btn-warning rounded-pill px-3">Edit</a>
                                    <form action="<?= base_url('admin/mobil/hapus/' . $c['id_mobil']) ?>" method="post" onsubmit="return confirm('Hapus data mobil ini?')">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-sm btn-danger rounded-pill px-3">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>