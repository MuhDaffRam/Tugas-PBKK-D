<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="sh-card p-4">
            <h4 class="fw-bold mb-1">Pesan <?= esc($court['name']) ?></h4>
            <p class="small text-secondary mb-3"><?= esc($court['surface_type']) ?> · Rp <?= number_format((int) $court['price_per_hour'], 0, ',', '.') ?> / jam</p>

            <form action="<?= base_url('booking/store') ?>" method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <input type="hidden" name="court_id" value="<?= esc($court['id']) ?>">

                <div class="mb-3">
                    <label class="form-label">Tanggal Main</label>
                    <input type="date" name="booking_date" class="form-control" min="<?= date('Y-m-d') ?>" value="<?= old('booking_date', date('Y-m-d')) ?>" required>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-6">
                        <label class="form-label">Jam Mulai</label>
                        <select name="start_hour" class="form-select">
                            <?php for ($h = 7; $h <= 21; $h++): ?>
                                <option value="<?= $h ?>"><?= sprintf('%02d:00', $h) ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    <div class="col-6">
                        <label class="form-label">Durasi (Jam)</label>
                        <select name="duration_hours" class="form-select">
                            <?php for ($d = 1; $d <= 4; $d++): ?>
                                <option value="<?= $d ?>"><?= $d ?> Jam</option>
                            <?php endfor; ?>
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Bukti Transfer (Opsional, JPG/PNG maks 2MB)</label>
                    <input type="file" name="payment_proof" class="form-control" accept="image/*">
                </div>

                <div class="mb-3">
                    <label class="form-label">Catatan</label>
                    <input type="text" name="notes" class="form-control" placeholder="Misal: pinjam net cadangan">
                </div>

                <button type="submit" class="btn sh-btn-lime w-100">Konfirmasi Booking</button>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
