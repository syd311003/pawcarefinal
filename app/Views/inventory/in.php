<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="card" style="max-width: 600px; border-left: 4px solid #20c997;">
    <div class="card-header bg-white">
        <h5 class="mb-0 text-success fw-bold"><i class="bi bi-box-arrow-in-down me-2"></i> Form Barang Masuk</h5>
    </div>
    <div class="card-body p-4">
        <form action="<?= base_url('inventory/storeIn') ?>" method="post">
            <div class="mb-3">
                <label for="transaction_date" class="form-label text-muted">Tanggal Transaksi <span class="text-danger">*</span></label>
                <input type="date" class="form-control" id="transaction_date" name="transaction_date" value="<?= date('Y-m-d') ?>" required>
            </div>
            <div class="mb-3">
                <label for="item_id" class="form-label text-muted">Pilih Barang <span class="text-danger">*</span></label>
                <select class="form-select" id="item_id" name="item_id" required>
                    <option value="">-- Pilih Barang --</option>
                    <?php foreach($items as $item): ?>
                        <option value="<?= $item['id'] ?>">[<?= $item['item_code'] ?>] <?= $item['name'] ?> (Stok saat ini: <?= $item['stock'] ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="quantity" class="form-label text-muted">Jumlah Masuk <span class="text-danger">*</span></label>
                <input type="number" class="form-control" id="quantity" name="quantity" required min="1" placeholder="Contoh: 50">
            </div>
            <div class="mb-4">
                <label for="description" class="form-label text-muted">Keterangan / Catatan</label>
                <textarea class="form-control" id="description" name="description" rows="3" placeholder="Contoh: Tambahan stok dari supplier A"></textarea>
            </div>
            <div>
                <button type="submit" class="btn btn-success px-4 rounded-pill">Simpan Data Masuk</button>
                <a href="<?= base_url('inventory') ?>" class="btn btn-light px-4 rounded-pill ms-2">Batal</a>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>
