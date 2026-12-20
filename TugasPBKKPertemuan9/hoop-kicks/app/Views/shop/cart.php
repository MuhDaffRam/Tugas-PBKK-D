<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="hk-card p-4">
    <h3 class="fw-bold mb-3">Keranjang Belanja</h3>
    <?php if (empty($items)): ?>
        <p class="text-muted">Keranjang masih kosong.</p>
        <a href="<?= base_url('/') ?>" class="btn hk-btn">Lihat Katalog</a>
    <?php else: ?>
        <table class="table align-middle">
            <thead><tr><th>Sepatu</th><th>Size</th><th>Harga</th><th>Qty</th><th>Subtotal</th><th>Aksi</th></tr></thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                    <tr>
                        <td class="fw-bold"><?= esc($item['product']['name']) ?></td>
                        <td><?= esc($item['size']) ?></td>
                        <td>Rp <?= number_format((int) $item['product']['price'], 0, ',', '.') ?></td>
                        <td><?= esc($item['qty']) ?></td>
                        <td class="fw-bold">Rp <?= number_format((int) $item['subtotal'], 0, ',', '.') ?></td>
                        <td>
                            <form action="<?= base_url('cart/remove/' . $item['key']) ?>" method="post">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-0">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <div class="d-flex justify-content-between align-items-center mt-3">
            <div class="fs-4 fw-bold">Total: Rp <?= number_format((int) $total, 0, ',', '.') ?></div>
            <a href="<?= base_url('checkout') ?>" class="btn hk-btn-accent px-4">Lanjut Checkout</a>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
