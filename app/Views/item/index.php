<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-box-seam-fill me-2"></i> Daftar Barang</span>
        <a href="<?= base_url('item/new') ?>" class="btn btn-sm btn-primary rounded-pill px-3">
            <i class="bi bi-plus-lg"></i> Tambah Barang
        </a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th width="5%" class="text-center">No</th>
                        <th width="15%">Kode Barang</th>
                        <th width="25%">Nama Barang</th>
                        <th width="15%">Kategori</th>
                        <th width="15%">Harga</th>
                        <th width="10%" class="text-center">Stok</th>
                        <th width="15%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($items)): ?>
                        <?php $no = 1; foreach($items as $item): ?>
                        <tr>
                            <td class="text-center"><?= $no++ ?></td>
                            <td><span class="badge bg-secondary"><?= $item['item_code'] ?></span></td>
                            <td class="fw-bold">
                                <?= $item['name'] ?><br>
                                <?php if($item['status'] == 'available'): ?>
                                    <span class="badge bg-success bg-opacity-10 text-success" style="font-size: 0.7rem;">Tersedia</span>
                                <?php else: ?>
                                    <span class="badge bg-danger bg-opacity-10 text-danger" style="font-size: 0.7rem;">Tidak Tersedia</span>
                                <?php endif; ?>
                            </td>
                            <td><?= $item['category_name'] ?></td>
                            <td>Rp <?= number_format($item['price'], 0, ',', '.') ?></td>
                            <td class="text-center">
                                <?php if($item['stock'] < 10): ?>
                                    <span class="text-danger fw-bold"><i class="bi bi-exclamation-circle-fill"></i> <?= $item['stock'] ?></span>
                                <?php else: ?>
                                    <span class="fw-bold"><?= $item['stock'] ?></span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <a href="<?= base_url('item/'.$item['id'].'/edit') ?>" class="btn btn-sm btn-outline-primary rounded-circle"><i class="bi bi-pencil"></i></a>
                                <a href="<?= base_url('item/delete/'.$item['id']) ?>" class="btn btn-sm btn-outline-danger rounded-circle" onclick="return confirm('Apakah Anda yakin ingin menghapus barang ini?');"><i class="bi bi-trash"></i></a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">Belum ada data barang.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
