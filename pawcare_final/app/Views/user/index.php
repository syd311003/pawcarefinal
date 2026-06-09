<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<?php if (session()->get('role') === 'superadmin'): ?>
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center"><span><i class="bi bi-people-fill me-2"></i>Daftar Pengguna</span><a href="<?= base_url('user/new') ?>" class="btn btn-primary btn-sm rounded-pill px-3"><i class="bi bi-person-plus"></i> Tambah Pengguna</a></div>
    <div class="card-body p-0"><div class="table-responsive"><table class="table table-hover mb-0"><thead><tr><th>No</th><th>Nama</th><th>Email</th><th>Role</th><th>Dibuat</th><th class="text-center">Aksi</th></tr></thead><tbody>
    <?php foreach ($users as $i => $row): ?><tr><td><?= $i+1 ?></td><td class="fw-semibold"><?= trim((string) $row['name']) !== '' ? esc($row['name']) : '<span class="text-muted">Belum diisi</span>' ?><?= (int)$row['id'] === (int)session()->get('id') ? ' <small class="text-muted">(Anda)</small>' : '' ?></td><td><?= esc($row['email']) ?></td><td><span class="badge <?= $row['role'] === 'superadmin' ? 'bg-danger' : 'bg-primary' ?>"><?= $row['role'] === 'superadmin' ? 'Superadmin' : 'Admin Biasa' ?></span></td><td><?= esc($row['created_at'] ?? '-') ?></td><td class="text-center"><a href="<?= base_url('user/'.$row['id'].'/edit') ?>" class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i></a><?php if ((int)$row['id'] !== (int)session()->get('id')): ?><a href="<?= base_url('user/delete/'.$row['id']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus pengguna ini?')"><i class="bi bi-trash"></i></a><?php endif; ?></td></tr><?php endforeach; ?>
    </tbody></table></div></div>
</div>
<?php else: ?>
<div class="row"><div class="col-lg-7"><div class="card"><div class="card-header d-flex justify-content-between"><span><i class="bi bi-person-circle me-2"></i>Profil Admin</span><a href="<?= base_url('user/'.$user['id'].'/edit') ?>" class="btn btn-primary btn-sm rounded-pill px-3">Edit Profil</a></div><div class="card-body"><h5 class="fw-bold"><?= esc($user['name']) ?></h5><span class="badge bg-primary mb-3">Admin Biasa</span><table class="table table-borderless"><tr><td class="text-muted" width="25%">Email</td><td><?= esc($user['email']) ?></td></tr><tr><td class="text-muted">Hak Akses</td><td>Dapat mengelola data operasional dan profil sendiri, tetapi tidak dapat menambah, mengedit, atau menghapus pengguna lain.</td></tr></table></div></div></div></div>
<?php endif; ?>
<?= $this->endSection() ?>
