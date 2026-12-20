<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center align-items-center" style="min-height: 85vh;">
    <div class="col-md-5">
        <div class="sk-card p-4 shadow-sm">
            <h4 class="fw-bold mb-1">Portal Akademik SIAKAD</h4>
            <p class="small text-muted mb-3">Masuk sebagai Admin, Dosen, atau Mahasiswa</p>
            <form action="<?= base_url('login') ?>" method="post">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label class="form-label">Username / NRP</label>
                    <input type="text" name="username" class="form-control" value="<?= old('username') ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Masuk</button>
            </form>
            <hr>
            <div class="small text-muted">
                <strong>Akun Demo:</strong><br>
                Admin: <code>admin</code> / <code>admin123</code><br>
                Dosen: <code>dosen01</code> / <code>dosen123</code><br>
                Mahasiswa: <code>5025241216</code> / <code>daffa123</code>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
