<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<h3 class="fw-bold mb-1">Dashboard Dosen</h3>
<p class="text-muted mb-4"><?= esc($dosen['nama'] ?? '-') ?> · NIP <?= esc($dosen['nip'] ?? '-') ?></p>

<div class="row g-4">
    <div class="col-md-7">
        <div class="sk-card p-3">
            <h5 class="fw-bold mb-3">Kelas Diampu</h5>
            <table class="table table-sm align-middle">
                <thead><tr><th>Mata Kuliah</th><th>Kelas</th><th>Jadwal</th><th>Peserta</th><th>Aksi</th></tr></thead>
                <tbody>
                    <?php foreach ($kelasList as $k): ?>
                        <tr>
                            <td><?= esc($k['nama_mk']) ?></td>
                            <td><?= esc($k['nama_kelas']) ?></td>
                            <td><?= esc($k['jadwal']) ?></td>
                            <td><?= esc($k['terisi']) ?>/<?= esc($k['kuota']) ?></td>
                            <td><a href="<?= base_url('dosen/nilai/' . $k['id']) ?>" class="btn btn-sm btn-primary">Input Nilai</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="col-md-5">
        <div class="sk-card p-3">
            <h5 class="fw-bold mb-3">Mahasiswa Perwalian</h5>
            <table class="table table-sm">
                <thead><tr><th>NRP</th><th>Nama</th><th>Smt</th></tr></thead>
                <tbody>
                    <?php foreach ($perwalian as $m): ?>
                        <tr><td><?= esc($m['nrp']) ?></td><td><?= esc($m['nama']) ?></td><td><?= esc($m['semester_aktif']) ?></td></tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
