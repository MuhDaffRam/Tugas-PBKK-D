<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="hk-card p-4">
    <span class="badge bg-dark rounded-0 mb-2"><?= esc($product['brand']) ?> · <?= esc($product['court_type']) ?></span>
    <h2 class="fw-bold"><?= esc($product['name']) ?></h2>
    <p class="text-muted"><?= esc($product['description']) ?></p>
    <div class="fs-4 fw-bold mb-3">Rp <?= number_format((int) $product['price'], 0, ',', '.') ?></div>

    <form action="<?= base_url('cart/add') ?>" method="post" class="row g-3" style="max-width: 420px;">
        <?= csrf_field() ?>
        <input type="hidden" name="product_id" value="<?= esc($product['id']) ?>">
        <div class="col-6">
            <label class="form-label fw-bold">Size (EU)</label>
            <select name="size" class="form-select rounded-0">
                <?php foreach (['EU 40', 'EU 41', 'EU 42', 'EU 43', 'EU 44', 'EU 45', 'EU 46'] as $sz): ?>
                    <option value="<?= $sz ?>"><?= $sz ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-6">
            <label class="form-label fw-bold">Jumlah</label>
            <input type="number" name="qty" value="1" min="1" max="<?= esc($product['stock']) ?>" class="form-control rounded-0">
        </div>
        <div class="col-12">
            <button type="submit" class="btn hk-btn-accent w-100">Tambah ke Keranjang</button>
        </div>
    </form>
</div>
<?= $this->endSection() ?>
