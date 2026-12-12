<?= $this->extend('layouts/main_admin') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Manajemen Data User</h4>
    <a href="<?= base_url('admin/users/tambah') ?>" class="btn btn-primary rounded-pill px-4 fw-semibold">
        <i class="bi bi-person-plus me-1"></i> Tambah User
    </a>
</div>

<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="card-body p-0">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr><th class="ps-4">Nama Lengkap</th><th>Username</th><th>No HP</th><th>Role</th><th class="pe-4">Aksi</th></tr>
            </thead>
            <tbody>
                <?php foreach ($users as $u): ?>
                    <tr>
                        <td class="ps-4 fw-bold"><?= esc($u['nama_lengkap']) ?></td>
                        <td><?= esc($u['username']) ?></td>
                        <td><?= esc($u['no_hp']) ?></td>
                        <td><span class="badge rounded-pill <?= $u['role'] === 'admin' ? 'bg-dark' : 'bg-info text-dark' ?>"><?= esc($u['role']) ?></span></td>
                        <td class="pe-4">
                            <form action="<?= base_url('admin/users/hapus/' . $u['id_user']) ?>" method="post" onsubmit="return confirm('Hapus user ini?')">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-sm btn-danger rounded-pill px-3">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>