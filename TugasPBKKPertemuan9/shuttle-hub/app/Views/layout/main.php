<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'ShuttleHub') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/shuttlehub.css') ?>" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg sh-navbar sticky-top">
    <div class="container">
        <a class="navbar-brand sh-brand" href="<?= base_url('/') ?>">
            <i class="bi bi-trophy-fill me-2"></i>SHUTTLEHUB
        </a>
        <div class="d-flex align-items-center gap-2">
            <?php if (session()->get('isLoggedIn')): ?>
                <?php if (session()->get('role') === 'admin'): ?>
                    <a href="<?= base_url('admin/dashboard') ?>" class="btn btn-sm btn-outline-light">Dashboard Admin</a>
                    <a href="<?= base_url('admin/courts') ?>" class="btn btn-sm btn-outline-light">Lapangan</a>
                    <a href="<?= base_url('admin/bookings') ?>" class="btn btn-sm btn-outline-light">Booking</a>
                <?php else: ?>
                    <a href="<?= base_url('my-bookings') ?>" class="btn btn-sm btn-outline-light">Pesanan Saya</a>
                <?php endif; ?>
                <span class="small text-secondary mx-2"><?= esc(session()->get('name')) ?></span>
                <a href="<?= base_url('logout') ?>" class="btn btn-sm btn-danger">Keluar</a>
            <?php else: ?>
                <a href="<?= base_url('login') ?>" class="btn btn-sm btn-outline-light">Masuk</a>
                <a href="<?= base_url('register') ?>" class="btn btn-sm sh-btn-lime">Daftar</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<main class="container py-4">
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <?= $this->renderSection('content') ?>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
