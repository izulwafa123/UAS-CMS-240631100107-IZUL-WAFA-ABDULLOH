<?php
$total_unit = (int) $ringkasan->unit;
$persen = function ($n) use ($total_unit) {
    return $total_unit > 0 ? round($n / $total_unit * 100, 1) : 0;
};
$kelas_kondisi = array('Baik' => 'baik', 'Rusak Ringan' => 'ringan', 'Rusak Berat' => 'berat');
?>
<section class="row g-4 g-lg-5 align-items-center hero">
    <div class="col-lg-6">
        <h1 class="hero-title">Semua barang laboratorium, tercatat rapi dan mudah dicari.</h1>
        <p class="hero-lead">
            Catat barang, jumlah, dan kategorinya, lalu pantau kondisinya supaya laboran tahu
            apa yang perlu diperbaiki atau diganti.
        </p>
        <div class="d-flex flex-wrap gap-2">
            <a href="<?= site_url('barang') ?>" class="btn btn-brand btn-lg">
                <i class="bi bi-list-ul"></i> Lihat daftar barang
            </a>
            <a href="<?= site_url('barang/tambah') ?>" class="btn btn-outline-ink btn-lg">
                <i class="bi bi-plus-lg"></i> Tambah barang
            </a>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="board">
            <p class="board-sum">
                Laboratorium punya <strong><?= number_format($total_unit, 0, ',', '.') ?> unit</strong>
                dari <strong><?= (int) $ringkasan->jenis ?> jenis barang</strong>
                dalam <?= (int) $ringkasan->kategori ?> kategori.
            </p>

            <?php if ($total_unit > 0): ?>
                <div class="board-bar" role="img"
                     aria-label="Perbandingan kondisi barang: <?= $kondisi['Baik'] ?> baik, <?= $kondisi['Rusak Ringan'] ?> rusak ringan, <?= $kondisi['Rusak Berat'] ?> rusak berat">
                    <?php foreach ($kondisi as $nama => $unit): ?>
                        <?php if ($unit > 0): ?>
                            <span class="seg seg-<?= $kelas_kondisi[$nama] ?>" style="flex-grow: <?= $unit ?>"></span>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="board-bar board-bar-kosong"></div>
            <?php endif; ?>

            <ul class="board-legend">
                <?php foreach ($kondisi as $nama => $unit): ?>
                    <li>
                        <span class="dot seg-<?= $kelas_kondisi[$nama] ?>"></span>
                        <span class="legend-name"><?= html_escape($nama) ?></span>
                        <span class="legend-val"><?= number_format($unit, 0, ',', '.') ?> unit
                            <small>(<?= str_replace('.', ',', $persen($unit)) ?>%)</small></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</section>

<section class="mt-5">
    <div class="d-flex justify-content-between align-items-baseline mb-2">
        <h2 class="h5 fw-bold mb-0">Baru ditambahkan</h2>
        <a href="<?= site_url('barang') ?>" class="link-brand small">Semua barang</a>
    </div>

    <?php if (empty($terbaru)): ?>
        <div class="empty">
            <i class="bi bi-box-seam"></i>
            <h3>Mulai catat barang pertama</h3>
            <p>Belum ada barang di database. Tambahkan satu untuk memulai.</p>
            <a href="<?= site_url('barang/tambah') ?>" class="btn btn-brand">Tambah barang</a>
        </div>
    <?php else: ?>
        <ul class="recent">
            <?php foreach ($terbaru as $b): ?>
                <li>
                    <div class="recent-main">
                        <span class="recent-name"><?= html_escape($b->nama_barang) ?></span>
                        <span class="recent-meta"><?= html_escape($b->kode_barang) ?> &middot; <?= html_escape($b->kategori) ?></span>
                    </div>
                    <div class="recent-side">
                        <span class="num"><?= (int) $b->jumlah ?> unit</span>
                        <span class="kondisi kondisi-<?= $kelas_kondisi[$b->kondisi] ?>"><?= html_escape($b->kondisi) ?></span>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</section>
