<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<h3 class="fw-bold mb-3">Dashboard Admin ShuttleHub</h3>
<div class="row g-3 mb-4">
    <div class="col-md-3"><div class="sh-card p-3"><div class="small text-secondary">Total Lapangan</div><div class="fs-3 fw-bold"><?= esc($totalCourts) ?></div></div></div>
    <div class="col-md-3"><div class="sh-card p-3"><div class="small text-secondary">Total Booking</div><div class="fs-3 fw-bold"><?= esc($totalBookings) ?></div></div></div>
    <div class="col-md-3"><div class="sh-card p-3"><div class="small text-secondary">Pending Verifikasi</div><div class="fs-3 fw-bold text-warning"><?= esc($pendingCount) ?></div></div></div>
    <div class="col-md-3"><div class="sh-card p-3"><div class="small text-secondary">Estimasi Pendapatan</div><div class="fs-4 fw-bold" style="color: var(--sh-lime);">Rp <?= number_format($revenue, 0, ',', '.') ?></div></div></div>
</div>

<div class="sh-card p-4">
    <h5 class="fw-bold mb-3">Booking Terbaru</h5>
    <table class="table table-dark-sh">
        <thead><tr><th>Kode</th><th>Pelanggan</th><th>Lapangan</th><th>Tanggal</th><th>Status</th></tr></thead>
        <tbody>
            <?php foreach ($recentBookings as $b): ?>
                <tr>
                    <td><code><?= esc($b['booking_code']) ?></code></td>
                    <td><?= esc($b['customer_name']) ?></td>
                    <td><?= esc($b['court_name']) ?></td>
                    <td><?= esc($b['booking_date']) ?></td>
                    <td><span class="badge bg-secondary"><?= esc($b['status']) ?></span></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>
