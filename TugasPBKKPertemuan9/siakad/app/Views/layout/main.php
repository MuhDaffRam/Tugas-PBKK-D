<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'SIAKAD') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/siakad.css') ?>" rel="stylesheet">
</head>
<body>
<?php $role = session()->get('role'); ?>
<div class="container-fluid">
    <div class="row">
        <?php if (session()->get('isLoggedIn')): ?>
            <aside class="col-md-3 col-lg-2 p-3 sk-sidebar no-print">
                <h5 class="fw-bold mb-1" style="color: var(--sk-gold);">SIAKAD PORTAL</h5>
                <div class="small text-secondary mb-4">Role: <?= esc(strtoupper((string) $role)) ?></div>

                <?php if ($role === 'admin'): ?>
                    <a href="<?= base_url('admin/dashboard') ?>">Dashboard</a>
                    <a href="<?= base_url('admin/master') ?>">Master Akademik</a>
                <?php elseif ($role === 'dosen'): ?>
                    <a href="<?= base_url('dosen/dashboard') ?>">Dashboard Dosen</a>
                <?php elseif ($role === 'mahasiswa'): ?>
                    <a href="<?= base_url('mahasiswa/dashboard') ?>">Dashboard</a>
                    <a href="<?= base_url('mahasiswa/frs') ?>">Pengisian FRS</a>
                    <a href="<?= base_url('mahasiswa/nilai') ?>">Nilai &amp; IPK</a>
                    <a href="<?= base_url('mahasiswa/cetak-frs') ?>">Cetak FRS</a>
                    <a href="<?= base_url('mahasiswa/cetak-transkrip') ?>">Cetak Transkrip</a>
                <?php endif; ?>

                <hr class="border-secondary">
                <a href="<?= base_url('logout') ?>" class="text-danger">Keluar</a>
            </aside>
        <?php endif; ?>

        <main class="<?= session()->get('isLoggedIn') ? 'col-md-9 col-lg-10' : 'col-12' ?> p-4">
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success no-print"><?= esc(session()->getFlashdata('success')) ?></div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger no-print"><?= esc(session()->getFlashdata('error')) ?></div>
            <?php endif; ?>

            <?= $this->renderSection('content') ?>
        </main>
    </div>
</div>
</body>
</html>
