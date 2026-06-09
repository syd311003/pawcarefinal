<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="card" style="max-width: 600px; border-left: 4px solid #fd7e14;">
    <div class="card-header bg-white">
        <h5 class="mb-0 text-warning fw-bold"><i class="bi bi-box-arrow-up me-2"></i> Form Barang Keluar</h5>
    </div>
    <div class="card-body p-4">
        <form action="<?= base_url('inventory/storeOut') ?>" method="post">
            <div class="mb-3">
                <label for="transaction_date" class="form-label text-muted">Tanggal Transaksi <span class="text-danger">*</span></label>
                <input type="date" class="form-control" id="transaction_date" name="transaction_date" value="<?= date('Y-m-d') ?>" required>
            </div>
            <div class="mb-3">
                <label for="item_id" class="form-label text-muted">Pilih Barang (Hanya yang memiliki stok) <span class="text-danger">*</span></label>
                <select class="form-select" id="item_id" name="item_id" required>
                    <option value="">-- Pilih Barang --</option>
                    <?php foreach($items as $item): ?>
                        <option value="<?= $item['id'] ?>">[<?= $item['item_code'] ?>] <?= $item['name'] ?> (Stok saat ini: <?= $item['stock'] ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="quantity" class="form-label text-muted">Jumlah Keluar <span class="text-danger">*</span></label>
                <input type="number" class="form-control" id="quantity" name="quantity" required min="1" placeholder="Contoh: 5">
            </div>
            <div class="mb-4">
                <label for="description" class="form-label text-muted">Keterangan / Tujuan</label>
                <textarea class="form-control" id="description" name="description" rows="3" placeholder="Contoh: Terjual di toko offline"></textarea>
            </div>
            <div>
                <button type="submit" class="btn btn-warning px-4 rounded-pill">Simpan Data Keluar</button>
                <a href="<?= base_url('inventory') ?>" class="btn btn-light px-4 rounded-pill ms-2">Batal</a>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>
