<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="sh-card p-4">
    <h4 class="fw-bold mb-3">Kelola &amp; Verifikasi Booking</h4>
    <table class="table table-dark-sh align-middle">
        <thead><tr><th>Kode</th><th>Pelanggan</th><th>Lapangan</th><th>Jadwal</th><th>Total</th><th>Status</th><th>Update</th></tr></thead>
        <tbody>
            <?php foreach ($bookings as $b): ?>
                <tr>
                    <td><code><?= esc($b['booking_code']) ?></code></td>
                    <td><?= esc($b['customer_name']) ?></td>
                    <td><?= esc($b['court_name']) ?></td>
                    <td><?= esc($b['booking_date']) ?> <?= esc(substr($b['start_time'], 0, 5)) ?>–<?= esc(substr($b['end_time'], 0, 5)) ?></td>
                    <td>Rp <?= number_format((int) $b['total_price'], 0, ',', '.') ?></td>
                    <td><span class="badge bg-info text-dark"><?= esc($b['status']) ?></span></td>
                    <td>
                        <form action="<?= base_url('admin/bookings/status/' . $b['id']) ?>" method="post" class="d-flex gap-1">
                            <?= csrf_field() ?>
                            <select name="status" class="form-select form-select-sm">
                                <?php foreach (['pending', 'confirmed', 'completed', 'cancelled'] as $st): ?>
                                    <option value="<?= $st ?>" <?= $b['status'] === $st ? 'selected' : '' ?>><?= ucfirst($st) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <button type="submit" class="btn btn-sm sh-btn-lime">Simpan</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>
