<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="fw-bold mb-0">Pengisian FRS (Semester <?= esc($mahasiswa['semester_aktif']) ?>)</h3>
    <span class="badge bg-primary fs-6">SKS Aktif: <?= esc($sksAktif) ?> / <?= esc($mahasiswa['batas_sks']) ?></span>
</div>

<div class="sk-card p-3 mb-4">
    <h5 class="fw-bold mb-3">Daftar Kelas Tersedia</h5>
    <table class="table table-sm align-middle">
        <thead><tr><th>Kode</th><th>Mata Kuliah</th><th>SKS</th><th>Kelas</th><th>Jadwal</th><th>Kuota</th><th>Aksi</th></tr></thead>
        <tbody>
            <?php foreach ($kelasList as $k): ?>
                <tr>
                    <td><code><?= esc($k['kode_mk']) ?></code></td>
                    <td><?= esc($k['nama_mk']) ?></td>
                    <td><?= esc($k['sks']) ?></td>
                    <td><?= esc($k['nama_kelas']) ?></td>
                    <td><?= esc($k['jadwal']) ?></td>
                    <td><?= esc($k['terisi']) ?>/<?= esc($k['kuota']) ?></td>
                    <td>
                        <form action="<?= base_url('mahasiswa/frs/ambil/' . $k['id']) ?>" method="post">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-sm btn-primary">Ambil</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<div class="sk-card p-3">
    <h5 class="fw-bold mb-3">Mata Kuliah Diambil</h5>
    <table class="table table-sm align-middle">
        <thead><tr><th>Kode</th><th>Mata Kuliah</th><th>SKS</th><th>Kelas</th><th>Aksi</th></tr></thead>
        <tbody>
            <?php foreach ($frsDiambil as $f): ?>
                <tr>
                    <td><code><?= esc($f['kode_mk']) ?></code></td>
                    <td><?= esc($f['nama_mk']) ?></td>
                    <td><?= esc($f['sks']) ?></td>
                    <td><?= esc($f['nama_kelas']) ?></td>
                    <td>
                        <form action="<?= base_url('mahasiswa/frs/drop/' . $f['id']) ?>" method="post">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-sm btn-outline-danger">Drop</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>
