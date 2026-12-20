<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<h3 class="fw-bold mb-3">Master Akademik</h3>
<div class="row g-4">
    <div class="col-md-6">
        <div class="sk-card p-3 mb-3">
            <h6 class="fw-bold">Tambah Mahasiswa</h6>
            <form action="<?= base_url('admin/mahasiswa/store') ?>" method="post" class="row g-2">
                <?= csrf_field() ?>
                <div class="col-4"><input type="text" name="nrp" class="form-control form-control-sm" placeholder="NRP" required></div>
                <div class="col-8"><input type="text" name="nama" class="form-control form-control-sm" placeholder="Nama Lengkap" required></div>
                <div class="col-5">
                    <select name="prodi_id" class="form-select form-select-sm">
                        <?php foreach ($prodi as $p): ?><option value="<?= $p['id'] ?>"><?= esc($p['nama_prodi']) ?></option><?php endforeach; ?>
                    </select>
                </div>
                <div class="col-5">
                    <select name="dosen_wali_id" class="form-select form-select-sm">
                        <?php foreach ($dosen as $d): ?><option value="<?= $d['id'] ?>"><?= esc($d['nama']) ?></option><?php endforeach; ?>
                    </select>
                </div>
                <div class="col-2"><button type="submit" class="btn btn-sm btn-primary w-100">+</button></div>
            </form>
        </div>

        <div class="sk-card p-3">
            <h6 class="fw-bold">Buka Kelas Baru</h6>
            <form action="<?= base_url('admin/kelas/store') ?>" method="post" class="row g-2">
                <?= csrf_field() ?>
                <div class="col-6">
                    <select name="mk_id" class="form-select form-select-sm">
                        <?php foreach ($matkul as $m): ?><option value="<?= $m['id'] ?>"><?= esc($m['nama_mk']) ?></option><?php endforeach; ?>
                    </select>
                </div>
                <div class="col-6">
                    <select name="dosen_id" class="form-select form-select-sm">
                        <?php foreach ($dosen as $d): ?><option value="<?= $d['id'] ?>"><?= esc($d['nama']) ?></option><?php endforeach; ?>
                    </select>
                </div>
                <div class="col-3"><input type="text" name="nama_kelas" class="form-control form-control-sm" placeholder="Kelas" required></div>
                <div class="col-4"><input type="text" name="jadwal" class="form-control form-control-sm" placeholder="Jadwal" required></div>
                <div class="col-3"><input type="text" name="ruangan" class="form-control form-control-sm" placeholder="Ruang" required></div>
                <div class="col-2"><input type="number" name="kuota" class="form-control form-control-sm" value="40" required></div>
                <div class="col-12"><button type="submit" class="btn btn-sm btn-primary">Tambah Kelas</button></div>
            </form>
        </div>
    </div>

    <div class="col-md-6">
        <div class="sk-card p-3">
            <h6 class="fw-bold">Daftar Kelas Aktif</h6>
            <table class="table table-sm">
                <thead><tr><th>MK</th><th>Kelas</th><th>Dosen</th><th>Kuota</th></tr></thead>
                <tbody>
                    <?php foreach ($kelas as $k): ?>
                        <tr>
                            <td><?= esc($k['nama_mk']) ?></td>
                            <td><?= esc($k['nama_kelas']) ?></td>
                            <td><?= esc($k['nama_dosen']) ?></td>
                            <td><?= esc($k['terisi']) ?>/<?= esc($k['kuota']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
