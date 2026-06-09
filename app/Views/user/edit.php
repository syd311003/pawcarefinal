<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="card" style="max-width: 700px;">
    <div class="card-header"><i class="bi bi-person-lines-fill me-2"></i>Edit Pengguna</div>
    <div class="card-body">
        <form action="<?= base_url('user/'.$user['id']) ?>" method="post">
            <?= csrf_field() ?><input type="hidden" name="_method" value="PUT">
            <div class="mb-3">
                <label class="form-label">Nama</label>
                <input type="text" name="name" class="form-control" value="<?= esc(old('name') ?? $user['name']) ?>" placeholder="Nama masih kosong">
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="<?= esc(old('email') ?? $user['email']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Password Baru</label>
                <input type="password" name="password" class="form-control" minlength="6" placeholder="Kosongkan jika tidak diubah">
            </div>
            <div class="mb-4">
                <label class="form-label">Role</label>
                <input class="form-control" value="<?= $user['role'] === 'superadmin' ? 'Superadmin' : 'Admin Biasa' ?>" disabled>
                <small class="text-muted">Role dikunci. Sistem hanya memiliki satu superadmin.</small>
            </div>
            <button class="btn btn-primary rounded-pill px-4">Simpan Perubahan</button>
            <a href="<?= base_url('user') ?>" class="btn btn-light rounded-pill px-4 ms-2">Batal</a>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
