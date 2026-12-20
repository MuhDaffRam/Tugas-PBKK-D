<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="sk-card p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="fw-bold mb-0">FORMULIR RENCANA STUDI (FRS)</h4>
            <div class="small text-muted"><?= esc($mahasiswa['nama']) ?> · NRP <?= esc($mahasiswa['nrp']) ?> · <?= esc($mahasiswa['nama_prodi']) ?></div>
        </div>
        <button onclick="window.print()" class="btn btn-primary no-print">Cetak FRS</button>
    </div>
    <table class="table table-bordered">
        <thead><tr><th>Kode</th><th>Mata Kuliah</th><th>SKS</th><th>Kelas</th><th>Jadwal</th><th>Ruang</th></tr></thead>
        <tbody>
            <?php foreach ($frsDiambil as $f): ?>
                <tr>
                    <td><?= esc($f['kode_mk']) ?></td>
                    <td><?= esc($f['nama_mk']) ?></td>
                    <td><?= esc($f['sks']) ?></td>
                    <td><?= esc($f['nama_kelas']) ?></td>
                    <td><?= esc($f['jadwal']) ?></td>
                    <td><?= esc($f['ruangan']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <div class="fw-bold">Total SKS Semester <?= esc($mahasiswa['semester_aktif']) ?>: <?= esc($sksAktif) ?> SKS</div>
</div>
<?= $this->endSection() ?>
