<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="card" style="max-width: 600px;">
    <div class="card-header">
        <i class="bi bi-plus-circle me-2"></i> Tambah Kategori Baru
    </div>
    <div class="card-body">
        <form action="<?= base_url('category') ?>" method="post">
            <div class="mb-3">
                <label for="name" class="form-label text-muted">Nama Kategori <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="name" name="name" required>
            </div>
            <div class="mb-4">
                <label for="description" class="form-label text-muted">Deskripsi</label>
                <textarea class="form-control" id="description" name="description" rows="3"></textarea>
            </div>
            <div>
                <button type="submit" class="btn btn-primary px-4 rounded-pill">Simpan Data</button>
                <a href="<?= base_url('category') ?>" class="btn btn-light px-4 rounded-pill ms-2">Batal</a>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>
