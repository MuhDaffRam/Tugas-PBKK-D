<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="hk-card p-4">
    <h4 class="fw-bold mb-3">Pesanan Saya</h4>
    <table class="table">
        <thead><tr><th>Kode</th><th>Penerima</th><th>Total</th><th>Status</th><th>Tanggal</th></tr></thead>
        <tbody>
            <?php foreach ($orders as $o): ?>
                <tr>
                    <td><code><?= esc($o['order_code']) ?></code></td>
                    <td><?= esc($o['recipient_name']) ?></td>
                    <td>Rp <?= number_format((int) $o['total_amount'], 0, ',', '.') ?></td>
                    <td><span class="badge bg-dark rounded-0"><?= esc(strtoupper($o['status'])) ?></span></td>
                    <td><?= esc($o['created_at']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>
