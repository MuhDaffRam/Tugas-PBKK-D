<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="hk-card p-4">
    <h4 class="fw-bold mb-3">Kelola Pesanan Masuk</h4>
    <table class="table align-middle">
        <thead><tr><th>Kode</th><th>Penerima</th><th>Total</th><th>Status</th><th>Update Status</th></tr></thead>
        <tbody>
            <?php foreach ($orders as $o): ?>
                <tr>
                    <td><code><?= esc($o['order_code']) ?></code></td>
                    <td><?= esc($o['recipient_name']) ?> (<?= esc($o['phone']) ?>)</td>
                    <td>Rp <?= number_format((int) $o['total_amount'], 0, ',', '.') ?></td>
                    <td><span class="badge bg-dark rounded-0"><?= esc($o['status']) ?></span></td>
                    <td>
                        <form action="<?= base_url('admin/orders/status/' . $o['id']) ?>" method="post" class="d-flex gap-1">
                            <?= csrf_field() ?>
                            <select name="status" class="form-select form-select-sm rounded-0">
                                <?php foreach (['pending', 'paid', 'shipped', 'delivered', 'cancelled'] as $st): ?>
                                    <option value="<?= $st ?>" <?= $o['status'] === $st ? 'selected' : '' ?>><?= ucfirst($st) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <button type="submit" class="btn btn-sm hk-btn">Simpan</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>
