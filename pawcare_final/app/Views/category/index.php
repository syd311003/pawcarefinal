<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-tags-fill me-2"></i> Master Kategori</span>
        <a href="<?= base_url('category/new') ?>" class="btn btn-sm btn-primary rounded-pill px-3">
            <i class="bi bi-plus-lg"></i> Tambah Kategori
        </a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th width="5%" class="text-center">No</th>
                        <th width="30%">Nama Kategori</th>
                        <th width="45%">Deskripsi</th>
                        <th width="20%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($categories)): ?>
                        <?php $no = 1;
                        foreach ($categories as $cat): ?>
                            <tr>
                                <td class="text-center"><?= $no++ ?></td>
                                <td class="fw-bold"><?= $cat['name'] ?></td>
                                <td><?= $cat['description'] ?></td>
                                <td class="text-center">
                                    <a href="<?= base_url('category/delete/' . $cat['id']) ?>"
                                        class="btn btn-sm btn-outline-danger rounded-circle"
                                        onclick="return confirm('Apakah Anda yakin ingin menghapus kategori ini?');">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="text-center py-4 text-muted">Belum ada data kategori.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>