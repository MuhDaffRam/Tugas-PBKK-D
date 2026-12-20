<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'HoopKicks') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/hoopkicks.css') ?>" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg hk-nav">
    <div class="container">
        <a class="navbar-brand text-white fw-bold" href="<?= base_url('/') ?>">HOOPKICKS // COURT STORE</a>
        <div class="d-flex align-items-center gap-2">
            <a href="<?= base_url('cart') ?>" class="btn btn-sm btn-outline-light rounded-0">
                Keranjang (<?= count(session()->get('cart') ?? []) ?>)
            </a>
            <?php if (session()->get('isLoggedIn')): ?>
                <?php if (session()->get('role') === 'admin'): ?>
                    <a href="<?= base_url('admin/dashboard') ?>" class="btn btn-sm btn-warning rounded-0">Admin</a>
                    <a href="<?= base_url('admin/products') ?>" class="btn btn-sm btn-outline-light rounded-0">Produk</a>
                    <a href="<?= base_url('admin/orders') ?>" class="btn btn-sm btn-outline-light rounded-0">Pesanan</a>
                <?php else: ?>
                    <a href="<?= base_url('my-orders') ?>" class="btn btn-sm btn-outline-light rounded-0">Pesanan Saya</a>
                <?php endif; ?>
                <a href="<?= base_url('logout') ?>" class="btn btn-sm btn-danger rounded-0">Keluar</a>
            <?php else: ?>
                <a href="<?= base_url('login') ?>" class="btn btn-sm hk-btn-accent">Masuk</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<main class="container py-4">
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success rounded-0"><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger rounded-0"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <?= $this->renderSection('content') ?>
</main>
</body>
</html>
