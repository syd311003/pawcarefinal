<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="card mb-4">
    <div class="card-body">
        <form action="<?= base_url('report') ?>" method="get" class="row align-items-end g-3">
            <div class="col-md-4">
                <label class="form-label text-muted">Mulai Tanggal</label>
                <input type="date" class="form-control" name="start_date" value="<?= $start_date ?? '' ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label text-muted">Sampai Tanggal</label>
                <input type="date" class="form-control" name="end_date" value="<?= $end_date ?? '' ?>">
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-primary px-4"><i class="bi bi-filter"></i> Filter</button>
                <a href="<?= base_url('report') ?>" class="btn btn-light px-4"><i class="bi bi-arrow-counterclockwise"></i> Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-file-earmark-text-fill me-2"></i> Laporan Transaksi Persediaan</span>
        <button class="btn btn-sm btn-outline-secondary" onclick="window.print()"><i class="bi bi-printer"></i> Cetak</button>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th width="5%" class="text-center">No</th>
                        <th width="15%">Tanggal</th>
                        <th width="15%">Kode Barang</th>
                        <th width="25%">Nama Barang</th>
                        <th width="10%" class="text-center">Jenis</th>
                        <th width="10%" class="text-center">Jumlah</th>
                        <th width="20%">Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($transactions)): ?>
                        <?php $no = 1; foreach($transactions as $trx): ?>
                        <tr>
                            <td class="text-center"><?= $no++ ?></td>
                            <td><?= date('d/m/Y', strtotime($trx['transaction_date'])) ?></td>
                            <td><span class="badge bg-secondary"><?= $trx['item_code'] ?></span></td>
                            <td class="fw-bold"><?= $trx['item_name'] ?></td>
                            <td class="text-center">
                                <?php if($trx['type'] == 'in'): ?>
                                    <span class="badge bg-success bg-opacity-10 text-success"><i class="bi bi-arrow-down-left"></i> Masuk</span>
                                <?php else: ?>
                                    <span class="badge bg-warning bg-opacity-10 text-warning"><i class="bi bi-arrow-up-right"></i> Keluar</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center fw-bold <?= $trx['type'] == 'in' ? 'text-success' : 'text-warning' ?>">
                                <?= $trx['type'] == 'in' ? '+' : '-' ?><?= $trx['quantity'] ?>
                            </td>
                            <td><small class="text-muted"><?= $trx['description'] ?: '-' ?></small></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <div class="fs-1 text-light mb-3"><i class="bi bi-folder-x"></i></div>
                                Belum ada data transaksi pada rentang tanggal ini.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
    @media print {
        body * {
            visibility: hidden;
        }
        .card, .card * {
            visibility: visible;
        }
        .card {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            box-shadow: none !important;
            border: none !important;
        }
        .btn, form {
            display: none !important;
        }
    }
</style>

<?= $this->endSection() ?>
