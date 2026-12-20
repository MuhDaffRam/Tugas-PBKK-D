<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<h3 class="fw-bold mb-3">Dashboard Admin SIAKAD</h3>
<div class="row g-3">
    <div class="col-md-3"><div class="sk-card p-3"><div class="small text-muted">Mahasiswa</div><div class="fs-3 fw-bold"><?= esc($totalMahasiswa) ?></div></div></div>
    <div class="col-md-3"><div class="sk-card p-3"><div class="small text-muted">Dosen</div><div class="fs-3 fw-bold"><?= esc($totalDosen) ?></div></div></div>
    <div class="col-md-3"><div class="sk-card p-3"><div class="small text-muted">Mata Kuliah</div><div class="fs-3 fw-bold"><?= esc($totalMatkul) ?></div></div></div>
    <div class="col-md-3"><div class="sk-card p-3"><div class="small text-muted">Kelas Aktif</div><div class="fs-3 fw-bold"><?= esc($totalKelas) ?></div></div></div>
</div>
<?= $this->endSection() ?>
