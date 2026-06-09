<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="card" style="max-width: 700px;">
    <div class="card-header"><i class="bi bi-person-plus-fill me-2"></i>Tambah Admin Baru</div>
    <div class="card-body">
        <div class="alert alert-info">
            Akun yang dibuat otomatis menjadi <strong>Admin Biasa</strong>. Data profil dan cabang akan dikosongkan terlebih dahulu.
        </div>
        <form action="<?= base_url('user') ?>" method="post">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label">Email Login</label>
                <input type="email" name="email" class="form-control" value="<?= esc(old('email')) ?>" required>
            </div>
            <div class="mb-4">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" minlength="6" required>
                <small class="text-muted">Minimal 6 karakter.</small>
            </div>
            <button class="btn btn-primary rounded-pill px-4">Tambah Admin</button>
            <a href="<?= base_url('user') ?>" class="btn btn-light rounded-pill px-4 ms-2">Batal</a>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
