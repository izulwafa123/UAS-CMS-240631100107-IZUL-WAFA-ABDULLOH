<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= html_escape($title) ?> | Inventaris Lab</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/style.css') ?>" rel="stylesheet">
</head>
<body>

<header class="topbar">
    <nav class="navbar navbar-expand-md navbar-dark">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="<?= site_url() ?>">
                <span class="brand-mark"><i class="bi bi-boxes"></i></span>
                <span>Inventaris Lab</span>
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse"
                    data-bs-target="#menuUtama" aria-controls="menuUtama" aria-expanded="false" aria-label="Buka menu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="menuUtama">
                <ul class="navbar-nav me-auto ms-md-4 gap-md-1">
                    <li class="nav-item">
                        <a class="nav-link <?= $menu === 'beranda' ? 'active' : '' ?>" href="<?= site_url() ?>">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $menu === 'inventaris' ? 'active' : '' ?>" href="<?= site_url('barang') ?>">Daftar barang</a>
                    </li>
                </ul>
                <a href="<?= site_url('barang/tambah') ?>" class="btn btn-sm btn-light fw-semibold mt-2 mt-md-0">
                    <i class="bi bi-plus-lg"></i> Tambah barang
                </a>
            </div>
        </div>
    </nav>
</header>

<main class="container py-4 py-md-5">
    <?php if ($this->session->flashdata('sukses')): ?>
        <div class="alert alert-success d-flex align-items-start gap-2 alert-dismissible fade show flash" role="alert">
            <i class="bi bi-check-circle-fill"></i>
            <div><?= html_escape($this->session->flashdata('sukses')) ?></div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    <?php endif; ?>
    <?php if ($this->session->flashdata('gagal')): ?>
        <div class="alert alert-danger d-flex align-items-start gap-2 alert-dismissible fade show flash" role="alert">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <div><?= html_escape($this->session->flashdata('gagal')) ?></div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    <?php endif; ?>
