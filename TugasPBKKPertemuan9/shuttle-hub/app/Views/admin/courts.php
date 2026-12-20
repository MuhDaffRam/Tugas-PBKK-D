<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row g-4">
    <div class="col-md-4">
        <div class="sh-card p-4">
            <h5 class="fw-bold mb-3">Tambah Lapangan</h5>
            <form action="<?= base_url('admin/courts/store') ?>" method="post">
                <?= csrf_field() ?>
                <div class="mb-2"><label class="form-label">Nama Lapangan</label><input type="text" name="name" class="form-control" required></div>
                <div class="mb-2"><label class="form-label">Jenis Lantai</label><input type="text" name="surface_type" class="form-control" required></div>
                <div class="mb-2"><label class="form-label">Harga / Jam</label><input type="number" name="price_per_hour" class="form-control" required></div>
                <div class="mb-3"><label class="form-label">Deskripsi</label><textarea name="description" class="form-control" rows="2"></textarea></div>
                <button type="submit" class="btn sh-btn-lime w-100">Simpan Lapangan</button>
            </form>
        </div>
    </div>
    <div class="col-md-8">
        <div class="sh-card p-4">
            <h5 class="fw-bold mb-3">Daftar Lapangan</h5>
            <table class="table table-dark-sh">
                <thead><tr><th>Nama</th><th>Lantai</th><th>Harga/Jam</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                    <?php foreach ($courts as $c): ?>
                        <tr>
                            <td><?= esc($c['name']) ?></td>
                            <td><?= esc($c['surface_type']) ?></td>
                            <td>Rp <?= number_format((int) $c['price_per_hour'], 0, ',', '.') ?></td>
                            <td><?= esc($c['status']) ?></td>
                            <td>
                                <form action="<?= base_url('admin/courts/delete/' . $c['id']) ?>" method="post" class="d-inline">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
