<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="hk-card p-4 mb-4" style="background: #0d0d0f; color: #fff;">
    <span class="badge rounded-0 mb-2" style="background: var(--hk-acid); color: #0d0d0f;">COURT GEAR DROP</span>
    <h1 class="fw-bold mb-1">Sepatu Basket Performa Tinggi</h1>
    <p class="mb-0 text-secondary">Filter berdasarkan kategori, tipe lapangan (Indoor / Outdoor / All-Court), dan urutkan harga.</p>
</div>

<form method="get" action="<?= base_url('/') ?>" class="row g-2 mb-4">
    <div class="col-md-4"><input type="text" name="q" value="<?= esc($q ?? '') ?>" class="form-control rounded-0" placeholder="Cari nama, brand, atau SKU..."></div>
    <div class="col-md-3">
        <select name="category" class="form-select rounded-0">
            <option value="">Semua Kategori</option>
            <?php foreach ($categories as $c): ?>
                <option value="<?= $c['id'] ?>" <?= ($catId ?? null) == $c['id'] ? 'selected' : '' ?>><?= esc($c['name']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-2">
        <select name="court" class="form-select rounded-0">
            <option value="">Semua Court</option>
            <?php foreach (['Indoor', 'Outdoor', 'All-Court'] as $ct): ?>
                <option value="<?= $ct ?>" <?= ($courtType ?? '') === $ct ? 'selected' : '' ?>><?= $ct ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-2">
        <select name="sort" class="form-select rounded-0">
            <option value="">Featured</option>
            <option value="price_asc" <?= ($sort ?? '') === 'price_asc' ? 'selected' : '' ?>>Harga Termurah</option>
            <option value="price_desc" <?= ($sort ?? '') === 'price_desc' ? 'selected' : '' ?>>Harga Termahal</option>
        </select>
    </div>
    <div class="col-md-1"><button type="submit" class="btn hk-btn w-100">Filter</button></div>
</form>

<div class="row g-4">
    <?php foreach ($products as $p): ?>
        <div class="col-md-6 col-lg-3">
            <div class="hk-card p-3 h-100 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex justify-content-between small text-muted mb-1">
                        <span><?= esc($p['brand']) ?> · <?= esc($p['court_type']) ?></span>
                        <code><?= esc($p['sku']) ?></code>
                    </div>
                    <h5 class="fw-bold"><?= esc($p['name']) ?></h5>
                    <p class="small text-muted"><?= esc($p['description']) ?></p>
                </div>
                <div>
                    <div class="fw-bold fs-5 mb-2">Rp <?= number_format((int) $p['price'], 0, ',', '.') ?></div>
                    <div class="small mb-2">Stok: <strong><?= esc($p['stock']) ?></strong></div>
                    <a href="<?= base_url('product/' . $p['id']) ?>" class="btn hk-btn w-100">Detail &amp; Pilih Size</a>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>
<?= $this->endSection() ?>
