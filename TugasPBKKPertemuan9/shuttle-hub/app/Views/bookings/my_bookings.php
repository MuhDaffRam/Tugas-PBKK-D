<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="sh-card p-4">
    <h4 class="fw-bold mb-3">Riwayat Booking Saya</h4>
    <div class="table-responsive">
        <table class="table table-dark-sh align-middle">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Lapangan</th>
                    <th>Tanggal &amp; Jam</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($bookings)): ?>
                    <tr><td colspan="6" class="text-center text-secondary py-4">Belum ada booking.</td></tr>
                <?php else: ?>
                    <?php foreach ($bookings as $b): ?>
                        <tr>
                            <td><code><?= esc($b['booking_code']) ?></code></td>
                            <td><?= esc($b['court_name']) ?></td>
                            <td><?= esc($b['booking_date']) ?> (<?= esc(substr($b['start_time'], 0, 5)) ?>–<?= esc(substr($b['end_time'], 0, 5)) ?>)</td>
                            <td>Rp <?= number_format((int) $b['total_price'], 0, ',', '.') ?></td>
                            <td><span class="badge bg-info text-dark"><?= esc(strtoupper($b['status'])) ?></span></td>
                            <td>
                                <?php if ($b['status'] === 'pending'): ?>
                                    <form action="<?= base_url('my-bookings/cancel/' . $b['id']) ?>" method="post" class="d-inline">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Batalkan</button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
