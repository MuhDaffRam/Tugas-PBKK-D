<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<h3 class="fw-bold mb-1">Dashboard Mahasiswa</h3>
<p class="text-muted mb-4"><?= esc($mahasiswa['nama'] ?? '-') ?> · NRP <?= esc($mahasiswa['nrp'] ?? '-') ?> · <?= esc($mahasiswa['nama_prodi'] ?? '-') ?></p>

<div class="row g-3 mb-4">
    <div class="col-md-3"><div class="sk-card p-3"><div class="small text-muted">Semester Aktif</div><div class="fs-3 fw-bold"><?= esc($mahasiswa['semester_aktif'] ?? '-') ?></div></div></div>
    <div class="col-md-3"><div class="sk-card p-3"><div class="small text-muted">SKS Diambil</div><div class="fs-3 fw-bold"><?= esc($sksAktif) ?> / <?= esc($mahasiswa['batas_sks'] ?? 24) ?></div></div></div>
    <div class="col-md-3"><div class="sk-card p-3"><div class="small text-muted">IPK Kumulatif</div><div class="fs-3 fw-bold text-primary"><?= number_format((float) $ipk, 2) ?></div></div></div>
    <div class="col-md-3"><div class="sk-card p-3"><div class="small text-muted">Dosen Wali</div><div class="fw-bold mt-2"><?= esc($mahasiswa['nama_dosen_wali'] ?? '-') ?></div></div></div>
</div>
<?= $this->endSection() ?>
