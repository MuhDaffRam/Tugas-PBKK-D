<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="fw-bold mb-0">Nilai &amp; IPK Mahasiswa</h3>
    <span class="badge bg-success fs-6">IPK: <?= number_format((float) $ipk, 2) ?></span>
</div>

<div class="sk-card p-3">
    <table class="table align-middle">
        <thead><tr><th>Kode</th><th>Mata Kuliah</th><th>SKS</th><th>Nilai Angka</th><th>Huruf</th><th>Bobot</th></tr></thead>
        <tbody>
            <?php foreach ($transkrip as $t): ?>
                <tr>
                    <td><code><?= esc($t['kode_mk']) ?></code></td>
                    <td><?= esc($t['nama_mk']) ?></td>
                    <td><?= esc($t['sks']) ?></td>
                    <td><?= esc($t['nilai_angka'] ?? '-') ?></td>
                    <td class="fw-bold"><?= esc($t['nilai_huruf'] ?? '-') ?></td>
                    <td><?= esc($t['bobot_mutu'] ?? '-') ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>
