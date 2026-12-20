<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="sh-card p-4">
            <h4 class="fw-bold mb-3">Masuk ke ShuttleHub</h4>
            <form action="<?= base_url('login') ?>" method="post">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="<?= old('email') ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button type="submit" class="btn sh-btn-lime w-100">Masuk</button>
            </form>
            <hr class="border-secondary my-3">
            <p class="small text-secondary mb-0">Demo Admin: <code>admin@shuttlehub.id</code> / <code>admin123</code><br>Demo Pelanggan: <code>daffa@student.its.ac.id</code> / <code>daffa123</code></p>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
