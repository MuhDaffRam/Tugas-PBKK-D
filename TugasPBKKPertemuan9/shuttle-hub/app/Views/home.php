<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="sh-card p-4 p-md-5 mb-4">
    <span class="badge bg-success mb-2">JAM OPERASIONAL 07:00 – 22:00 WIB</span>
    <h1 class="fw-bold mb-2">Booking Lapangan Badminton Instan</h1>
    <p class="text-secondary mb-0">Pilih lapangan berstandar BWF, cek jadwal bebas bentrok, dan unggah bukti transfer langsung dari satu portal.</p>
</div>

<div class="row g-4">
    <?php foreach ($courts as $court): ?>
        <div class="col-md-6 col-lg-3">
            <div class="sh-card p-4 h-100 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="badge <?= $court['status'] === 'available' ? 'bg-success' : 'bg-warning text-dark' ?>">
                            <?= esc(strtoupper($court['status'])) ?>
                        </span>
                        <span class="small text-secondary"><?= esc($court['surface_type']) ?></span>
                    </div>
                    <h5 class="fw-bold"><?= esc($court['name']) ?></h5>
                    <p class="small text-secondary"><?= esc($court['description']) ?></p>
                </div>
                <div>
                    <div class="fs-5 fw-bold mb-3" style="color: var(--sh-lime);">
                        Rp <?= number_format((int) $court['price_per_hour'], 0, ',', '.') ?> <span class="fs-6 text-secondary">/ jam</span>
                    </div>
                    <?php if ($court['status'] === 'available'): ?>
                        <a href="<?= base_url('booking/' . $court['id']) ?>" class="btn sh-btn-lime w-100">Pesan Lapangan</a>
                    <?php else: ?>
                        <button class="btn btn-secondary w-100" disabled>Sedang Perawatan</button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>
<?= $this->endSection() ?>
