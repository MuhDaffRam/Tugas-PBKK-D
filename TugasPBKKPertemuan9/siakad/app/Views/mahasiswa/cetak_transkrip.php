<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="sk-card p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="fw-bold mb-0">TRANSKRIP AKADEMIK SEMENTARA</h4>
            <div class="small text-muted"><?= esc($mahasiswa['nama']) ?> · NRP <?= esc($mahasiswa['nrp']) ?> · <?= esc($mahasiswa['nama_prodi']) ?></div>
        </div>
        <button onclick="window.print()" class="btn btn-primary no-print">Cetak Transkrip</button>
    </div>
    <table class="table table-bordered">
        <thead><tr><th>Kode</th><th>Mata Kuliah</th><th>SKS</th><th>Huruf</th><th>Bobot</th></tr></thead>
        <tbody>
            <?php foreach ($transkrip as $t): ?>
                <tr>
                    <td><?= esc($t['kode_mk']) ?></td>
                    <td><?= esc($t['nama_mk']) ?></td>
                    <td><?= esc($t['sks']) ?></td>
                    <td><?= esc($t['nilai_huruf'] ?? '-') ?></td>
                    <td><?= esc($t['bobot_mutu'] ?? '-') ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <div class="fw-bold">IPK Kumulatif: <?= number_format((float) $ipk, 2) ?></div>
</div>
<?= $this->endSection() ?>
