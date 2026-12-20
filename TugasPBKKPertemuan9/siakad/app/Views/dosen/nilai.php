<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<h4 class="fw-bold mb-3">Input Nilai — <?= esc($kelas['nama_mk'] ?? '') ?> (<?= esc($kelas['nama_kelas'] ?? '') ?>)</h4>
<div class="sk-card p-3">
    <table class="table align-middle">
        <thead><tr><th>NRP</th><th>Nama</th><th>Nilai Angka</th><th>Huruf</th><th>Bobot</th><th>Simpan</th></tr></thead>
        <tbody>
            <?php foreach ($peserta as $p): ?>
                <tr>
                    <td><?= esc($p['nrp']) ?></td>
                    <td><?= esc($p['nama']) ?></td>
                    <td colspan="4">
                        <form action="<?= base_url('dosen/nilai/update/' . $p['id']) ?>" method="post" class="row g-2 align-items-center">
                            <?= csrf_field() ?>
                            <div class="col-4"><input type="number" step="0.01" min="0" max="100" name="nilai_angka" class="form-control form-control-sm" value="<?= esc($p['nilai_angka']) ?>" required></div>
                            <div class="col-3 fw-bold"><?= esc($p['nilai_huruf'] ?? '-') ?></div>
                            <div class="col-2"><?= esc($p['bobot_mutu'] ?? '-') ?></div>
                            <div class="col-3"><button type="submit" class="btn btn-sm btn-primary">Simpan</button></div>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>
