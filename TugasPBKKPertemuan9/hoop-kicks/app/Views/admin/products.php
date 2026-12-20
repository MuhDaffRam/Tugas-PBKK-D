<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row g-4">
    <div class="col-md-4">
        <div class="hk-card p-3">
            <h5 class="fw-bold mb-3">Tambah Produk Sepatu</h5>
            <form action="<?= base_url('admin/products/store') ?>" method="post">
                <?= csrf_field() ?>
                <div class="mb-2"><label class="form-label">SKU</label><input type="text" name="sku" class="form-control rounded-0" required></div>
                <div class="mb-2"><label class="form-label">Brand</label><input type="text" name="brand" class="form-control rounded-0" required></div>
                <div class="mb-2"><label class="form-label">Nama Sepatu</label><input type="text" name="name" class="form-control rounded-0" required></div>
                <div class="mb-2">
                    <label class="form-label">Kategori</label>
                    <select name="category_id" class="form-select rounded-0">
                        <?php foreach ($categories as $c): ?><option value="<?= $c['id'] ?>"><?= esc($c['name']) ?></option><?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-2">
                    <label class="form-label">Tipe Court</label>
                    <select name="court_type" class="form-select rounded-0">
                        <option value="All-Court">All-Court</option>
                        <option value="Indoor">Indoor</option>
                        <option value="Outdoor">Outdoor</option>
                    </select>
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-7"><label class="form-label">Harga</label><input type="number" name="price" class="form-control rounded-0" required></div>
                    <div class="col-5"><label class="form-label">Stok</label><input type="number" name="stock" class="form-control rounded-0" required></div>
                </div>
                <div class="mb-3"><label class="form-label">Deskripsi</label><textarea name="description" class="form-control rounded-0" rows="2"></textarea></div>
                <button type="submit" class="btn hk-btn w-100">Simpan Produk</button>
            </form>
        </div>
    </div>
    <div class="col-md-8">
        <div class="hk-card p-3">
            <h5 class="fw-bold mb-3">Katalog Produk</h5>
            <table class="table align-middle">
                <thead><tr><th>SKU</th><th>Produk</th><th>Court</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr></thead>
                <tbody>
                    <?php foreach ($products as $p): ?>
                        <tr>
                            <td><code><?= esc($p['sku']) ?></code></td>
                            <td><?= esc($p['brand']) ?> <?= esc($p['name']) ?></td>
                            <td><?= esc($p['court_type']) ?></td>
                            <td>Rp <?= number_format((int) $p['price'], 0, ',', '.') ?></td>
                            <td><?= esc($p['stock']) ?></td>
                            <td>
                                <form action="<?= base_url('admin/products/delete/' . $p['id']) ?>" method="post">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-0">Hapus</button>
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
