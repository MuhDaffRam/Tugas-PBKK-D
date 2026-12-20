<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<h3 class="fw-bold mb-3">Dashboard Admin HoopKicks</h3>
<div class="row g-3">
    <div class="col-md-3"><div class="hk-card p-3"><div class="small text-muted">Total Produk</div><div class="fs-3 fw-bold"><?= esc($totalProducts) ?></div></div></div>
    <div class="col-md-3"><div class="hk-card p-3"><div class="small text-muted">Stok Menipis (≤5)</div><div class="fs-3 fw-bold text-danger"><?= esc($lowStockCount) ?></div></div></div>
    <div class="col-md-3"><div class="hk-card p-3"><div class="small text-muted">Total Pesanan</div><div class="fs-3 fw-bold"><?= esc($totalOrders) ?></div></div></div>
    <div class="col-md-3"><div class="hk-card p-3"><div class="small text-muted">Omzet</div><div class="fs-4 fw-bold">Rp <?= number_format((int) $revenue, 0, ',', '.') ?></div></div></div>
</div>
<?= $this->endSection() ?>
