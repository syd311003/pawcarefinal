<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card h-100 bg-white" style="border-left: 4px solid var(--primary);">
            <div class="card-body d-flex align-items-center">
                <div class="flex-grow-1">
                    <h6 class="text-muted mb-2 fw-bold text-uppercase" style="font-size: 0.8rem;">Total Jenis Barang</h6>
                    <h3 class="mb-0 fw-bold"><?= $total_items ?></h3>
                    <small class="text-muted">Jumlah data produk</small>
                </div>
                <div class="fs-1 text-primary" style="opacity: 0.2;"><i class="bi bi-box-seam"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card h-100 bg-white" style="border-left: 4px solid #c92020;">
            <div class="card-body d-flex align-items-center">
                <div class="flex-grow-1">
                    <h6 class="text-muted mb-2 fw-bold text-uppercase" style="font-size: 0.8rem;">Total Stok Aktual</h6>
                    <h3 class="mb-0 fw-bold"><?= $total_stock ?></h3>
                    <small class="text-muted">Mengikuti stok barang saat ini</small>
                </div>
                <div class="fs-1 text-success" style="opacity: 0.2;"><i class="bi bi-stack"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card h-100 bg-white" style="border-left: 4px solid #fd7e14;">
            <div class="card-body d-flex align-items-center">
                <div class="flex-grow-1">
                    <h6 class="text-muted mb-2 fw-bold text-uppercase" style="font-size: 0.8rem;">Stok Menipis</h6>
                    <h3 class="mb-0 fw-bold"><?= $low_stock ?></h3>
                    <small class="text-muted">Stok 1 sampai 9</small>
                </div>
                <div class="fs-1 text-warning" style="opacity: 0.2;"><i class="bi bi-exclamation-triangle"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card h-100 bg-white" style="border-left: 4px solid #dc3545;">
            <div class="card-body d-flex align-items-center">
                <div class="flex-grow-1">
                    <h6 class="text-muted mb-2 fw-bold text-uppercase" style="font-size: 0.8rem;">Stok Habis</h6>
                    <h3 class="mb-0 fw-bold"><?= $empty_stock ?></h3>
                    <small class="text-muted">Perlu restock</small>
                </div>
                <div class="fs-1 text-danger" style="opacity: 0.2;"><i class="bi bi-x-circle"></i></div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Nilai Persediaan</span>
                <i class="bi bi-cash-stack text-success"></i>
            </div>
            <div class="card-body">
                <h3 class="fw-bold text-success mb-1">Rp <?= number_format($total_inventory_value, 0, ',', '.') ?></h3>
                <p class="text-muted mb-0">Dihitung realtime dari <strong>stok x harga</strong> pada data barang.</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Mutasi Hari Ini</span>
                <i class="bi bi-calendar-check text-primary"></i>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted"><i class="bi bi-box-arrow-in-down text-success me-2"></i>Masuk</span>
                    <strong><?= $today_in ?></strong>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="text-muted"><i class="bi bi-box-arrow-up text-warning me-2"></i>Keluar</span>
                    <strong><?= $today_out ?></strong>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Status Barang</span>
                <i class="bi bi-pie-chart-fill text-danger"></i>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Tersedia</span>
                    <strong><?= $available_items ?></strong>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="text-muted">Tidak tersedia</span>
                    <strong><?= $empty_stock ?></strong>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Barang Stok Terbanyak</span>
                <i class="bi bi-trophy-fill text-warning"></i>
            </div>
            <div class="card-body">
                <?php if($high_stock): ?>
                    <h4 class="fw-bold mb-1"><?= esc($high_stock['name']) ?></h4>
                    <p class="text-muted mb-2">Kode: <?= esc($high_stock['item_code']) ?></p>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="badge bg-success px-3 py-2" style="font-size: 1rem;">Stok: <?= $high_stock['stock'] ?></span>
                        <h5 class="text-primary fw-bold mb-0">Rp <?= number_format($high_stock['price'], 0, ',', '.') ?></h5>
                    </div>
                <?php else: ?>
                    <p class="text-muted mb-0">Belum ada data barang.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Daftar Stok Menipis</span>
                <a href="<?= base_url('inventory') ?>" class="btn btn-sm btn-light rounded-pill">Lihat Persediaan</a>
            </div>
            <div class="card-body p-0">
                <?php if(!empty($low_stock_items)): ?>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Barang</th>
                                    <th class="text-center">Stok</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($low_stock_items as $item): ?>
                                    <tr>
                                        <td>
                                            <div class="fw-bold"><?= esc($item['name']) ?></div>
                                            <small class="text-muted"><?= esc($item['item_code']) ?></small>
                                        </td>
                                        <td class="text-center fw-bold"><?= $item['stock'] ?></td>
                                        <td>
                                            <?php if($item['stock'] <= 0): ?>
                                                <span class="badge bg-danger">Habis</span>
                                            <?php else: ?>
                                                <span class="badge bg-warning text-dark">Menipis</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="text-muted mb-0 p-4">Tidak ada barang dengan stok menipis.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="card mt-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Transaksi Terbaru</span>
        <a href="<?= base_url('report') ?>" class="btn btn-sm btn-light rounded-pill">Lihat Laporan</a>
    </div>
    <div class="card-body p-0">
        <?php if(!empty($recent_transactions)): ?>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Tanggal</th>
                            <th>Barang</th>
                            <th class="text-center">Tipe</th>
                            <th class="text-center">Jumlah</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($recent_transactions as $trx): ?>
                            <tr>
                                <td><?= date('d/m/Y', strtotime($trx['transaction_date'])) ?></td>
                                <td>
                                    <div class="fw-bold"><?= esc($trx['item_name']) ?></div>
                                    <small class="text-muted"><?= esc($trx['item_code']) ?></small>
                                </td>
                                <td class="text-center">
                                    <?php if($trx['type'] === 'in'): ?>
                                        <span class="badge bg-success">Masuk</span>
                                    <?php else: ?>
                                        <span class="badge bg-warning text-dark">Keluar</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center fw-bold"><?= $trx['quantity'] ?></td>
                                <td><?= esc($trx['description'] ?: '-') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="text-muted mb-0 p-4">Belum ada transaksi barang masuk atau keluar.</p>
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>
