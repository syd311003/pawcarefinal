<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="card" style="max-width: 700px;">
    <div class="card-header">
        <i class="bi bi-plus-circle me-2"></i> Tambah Barang Baru
    </div>
    <div class="card-body">
        <form action="<?= base_url('item') ?>" method="post">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="item_code" class="form-label text-muted">Kode Barang <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="item_code" name="item_code" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="category_id" class="form-label text-muted">Kategori <span class="text-danger">*</span></label>
                    <select class="form-select" id="category_id" name="category_id" required>
                        <option value="">Pilih Kategori...</option>
                        <?php foreach($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>"><?= $cat['name'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="mb-3">
                <label for="name" class="form-label text-muted">Nama Barang <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="name" name="name" required>
            </div>
            <div class="row">
                <div class="col-md-6 mb-4">
                    <label for="price" class="form-label text-muted">Harga (Rp) <span class="text-danger">*</span></label>
                    <input type="number" class="form-control" id="price" name="price" required min="0">
                </div>
                <div class="col-md-6 mb-4">
                    <label for="stock" class="form-label text-muted">Stok Awal <span class="text-danger">*</span></label>
                    <input type="number" class="form-control" id="stock" name="stock" required min="0" value="0">
                </div>
            </div>
            <div>
                <button type="submit" class="btn btn-primary px-4 rounded-pill">Simpan Data</button>
                <a href="<?= base_url('item') ?>" class="btn btn-light px-4 rounded-pill ms-2">Batal</a>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>
