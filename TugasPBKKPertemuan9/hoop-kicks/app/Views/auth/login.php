<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="hk-card p-4">
            <h4 class="fw-bold mb-3">Masuk ke HoopKicks</h4>
            <form action="<?= base_url('login') ?>" method="post">
                <?= csrf_field() ?>
                <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control rounded-0" required></div>
                <div class="mb-3"><label class="form-label">Password</label><input type="password" name="password" class="form-control rounded-0" required></div>
                <button type="submit" class="btn hk-btn w-100">Masuk</button>
            </form>
            <hr>
            <div class="small text-muted">Admin: <code>admin@hoopkicks.id</code> / <code>admin123</code><br>Customer: <code>daffa@student.its.ac.id</code> / <code>daffa123</code></div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
