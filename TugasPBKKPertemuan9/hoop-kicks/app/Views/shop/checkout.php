<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="hk-card p-4">
            <h4 class="fw-bold mb-3">Checkout Pesanan</h4>
            <form action="<?= base_url('checkout') ?>" method="post">
                <?= csrf_field() ?>
                <div class="mb-3"><label class="form-label">Nama Penerima</label><input type="text" name="recipient_name" class="form-control rounded-0" value="<?= esc(session()->get('name')) ?>" required></div>
                <div class="mb-3"><label class="form-label">No. Telepon</label><input type="text" name="phone" class="form-control rounded-0" required></div>
                <div class="mb-3"><label class="form-label">Alamat Pengiriman</label><textarea name="shipping_address" class="form-control rounded-0" rows="3" required></textarea></div>
                <button type="submit" class="btn hk-btn-accent w-100">Buat Pesanan</button>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
