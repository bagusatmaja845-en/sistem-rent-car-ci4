<?= $this->extend('layouts/main_admin') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="fw-bold mb-0">Data Akun Pengguna</h3>
    <a href="<?= base_url('admin/users/create') ?>" class="btn btn-sm btn-primary">+ Tambah User</a>
</div>

<?php if (session()->getFlashdata('success')) : ?>
    <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
<?php endif; ?>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Nama Lengkap</th>
                    <th>Username</th>
                    <th>No. HP</th>
                    <th>Role</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $i => $u) : ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><?= esc($u['nama_lengkap']) ?></td>
                        <td><?= esc($u['username']) ?></td>
                        <td><?= esc($u['no_hp']) ?></td>
                        <td><span class="badge bg-dark"><?= esc(ucfirst($u['role'])) ?></span></td>
                        <td>
                            <a href="<?= base_url('admin/users/edit/' . $u['id_user']) ?>" class="btn btn-sm btn-outline-primary">Ubah</a>
                            <form action="<?= base_url('admin/users/delete/' . $u['id_user']) ?>" method="post" class="d-inline" onsubmit="return confirm('Hapus user ini?')">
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