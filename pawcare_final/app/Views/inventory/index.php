<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="row mb-4">
    <div class="col-md-6">
        <a href="<?= base_url('inventory/in') ?>" class="card text-decoration-none h-100" style="border-left: 4px solid #20c997;">
            <div class="card-body text-center py-4">
                <div class="fs-1 text-success mb-2"><i class="bi bi-box-arrow-in-down"></i></div>
                <h5 class="fw-bold text-dark">Catat Barang Masuk</h5>
                <p class="text-muted mb-0">Tambahkan stok saat ada pengadaan barang baru.</p>
            </div>
        </a>
    </div>
    <div class="col-md-6">
        <a href="<?= base_url('inventory/out') ?>" class="card text-decoration-none h-100" style="border-left: 4px solid #fd7e14;">
            <div class="card-body text-center py-4">
                <div class="fs-1 text-warning mb-2"><i class="bi bi-box-arrow-up"></i></div>
                <h5 class="fw-bold text-dark">Catat Barang Keluar</h5>
                <p class="text-muted mb-0">Kurangi stok saat ada penjualan atau barang rusak.</p>
            </div>
        </a>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <i class="bi bi-info-circle-fill me-2"></i> Status Stok Barang Saat Ini
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th width="5%" class="text-center">No</th>
                        <th width="15%">Kode Barang</th>
                        <th width="35%">Nama Barang</th>
                        <th width="20%">Kategori</th>
                        <th width="25%" class="text-center">Stok Tersedia</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($items)): ?>
                        <?php $no = 1; foreach($items as $item): ?>
                        <tr>
                            <td class="text-center"><?= $no++ ?></td>
                            <td><span class="badge bg-secondary"><?= $item['item_code'] ?></span></td>
                            <td class="fw-bold"><?= $item['name'] ?></td>
                            <td><?= $item['category_name'] ?></td>
                            <td class="text-center">
                                <?php if($item['stock'] == 0): ?>
                                    <span class="badge bg-danger">Habis</span>
                                <?php elseif($item['stock'] < 10): ?>
                                    <span class="badge bg-warning text-dark px-3"><?= $item['stock'] ?> (Menipis)</span>
                                <?php else: ?>
                                    <span class="badge bg-success px-3"><?= $item['stock'] ?></span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">Belum ada data barang.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
