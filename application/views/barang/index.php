<?php
$kelas_kondisi = array('Baik' => 'baik', 'Rusak Ringan' => 'ringan', 'Rusak Berat' => 'berat');
?>
<div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-end gap-3 mb-4">
    <div>
        <h1 class="page-title">Daftar barang</h1>
        <p class="page-sub mb-0"><?= (int) $total ?> barang<?= $ada_filter ? ' sesuai pencarian' : ' tercatat' ?></p>
    </div>
    <a href="<?= site_url('barang/tambah') ?>" class="btn btn-brand">
        <i class="bi bi-plus-lg"></i> Tambah barang
    </a>
</div>

<form method="get" action="<?= site_url('barang') ?>" class="filter row g-2 mb-3">
    <div class="col-12 col-md-5">
        <label class="visually-hidden" for="q">Cari barang</label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-search"></i></span>
            <input type="search" class="form-control" id="q" name="q" value="<?= html_escape($q) ?>"
                   placeholder="Cari nama atau kode barang">
        </div>
    </div>
    <div class="col-6 col-md-3">
        <label class="visually-hidden" for="kategori">Kategori</label>
        <select class="form-select" id="kategori" name="kategori">
            <option value="">Semua kategori</option>
            <?php foreach ($daftar_kategori as $k): ?>
                <option value="<?= html_escape($k) ?>" <?= $kategori === $k ? 'selected' : '' ?>><?= html_escape($k) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-6 col-md-2">
        <label class="visually-hidden" for="kondisi">Kondisi</label>
        <select class="form-select" id="kondisi" name="kondisi">
            <option value="">Semua kondisi</option>
            <?php foreach ($daftar_kondisi as $k): ?>
                <option value="<?= html_escape($k) ?>" <?= $kondisi === $k ? 'selected' : '' ?>><?= html_escape($k) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-12 col-md-2 d-flex gap-2">
        <button type="submit" class="btn btn-ink flex-grow-1">Cari</button>
        <?php if ($ada_filter): ?>
            <a href="<?= site_url('barang') ?>" class="btn btn-outline-ink" title="Hapus filter" aria-label="Hapus filter"><i class="bi bi-x-lg"></i></a>
        <?php endif; ?>
    </div>
</form>

<?php if (empty($barang)): ?>
    <div class="empty">
        <i class="bi bi-search"></i>
        <?php if ($ada_filter): ?>
            <h3>Tidak ada barang yang cocok</h3>
            <p>Coba kata kunci lain atau hapus filter.</p>
            <a href="<?= site_url('barang') ?>" class="btn btn-outline-ink">Hapus filter</a>
        <?php else: ?>
            <h3>Belum ada barang</h3>
            <p>Tambahkan barang pertama untuk mulai mencatat inventaris.</p>
            <a href="<?= site_url('barang/tambah') ?>" class="btn btn-brand">Tambah barang</a>
        <?php endif; ?>
    </div>
<?php else: ?>
    <div class="table-card">
        <table class="table table-stack align-middle mb-0">
            <thead>
                <tr>
                    <th class="col-no">No</th>
                    <th>Barang</th>
                    <th>Kategori</th>
                    <th class="text-md-end">Jumlah</th>
                    <th>Kondisi</th>
                    <th class="text-md-end col-aksi">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = $offset + 1; foreach ($barang as $b): ?>
                    <tr>
                        <td data-label="No" class="text-muted"><?= $no++ ?></td>
                        <td data-label="Barang">
                            <div class="item-name"><?= html_escape($b->nama_barang) ?></div>
                            <div class="item-code"><?= html_escape($b->kode_barang) ?>
                                <?php if ($b->keterangan): ?>&middot; <?= html_escape($b->keterangan) ?><?php endif; ?>
                            </div>
                        </td>
                        <td data-label="Kategori"><?= html_escape($b->kategori) ?></td>
                        <td data-label="Jumlah" class="text-md-end num"><?= (int) $b->jumlah ?></td>
                        <td data-label="Kondisi">
                            <span class="kondisi kondisi-<?= $kelas_kondisi[$b->kondisi] ?>"><?= html_escape($b->kondisi) ?></span>
                        </td>
                        <td data-label="Aksi" class="text-md-end">
                            <div class="d-inline-flex gap-1">
                                <a href="<?= site_url('barang/ubah/' . $b->id_barang) ?>" class="btn btn-sm btn-icon"
                                   title="Ubah" aria-label="Ubah <?= html_escape($b->nama_barang) ?>">
                                    <i class="bi bi-pencil-square"></i><span class="d-md-none ms-1">Ubah</span>
                                </a>
                                <button type="button" class="btn btn-sm btn-icon btn-icon-danger btn-hapus"
                                        data-bs-toggle="modal" data-bs-target="#modalHapus"
                                        data-url="<?= site_url('barang/hapus/' . $b->id_barang) ?>"
                                        data-nama="<?= html_escape($b->nama_barang) ?>"
                                        title="Hapus" aria-label="Hapus <?= html_escape($b->nama_barang) ?>">
                                    <i class="bi bi-trash3"></i><span class="d-md-none ms-1">Hapus</span>
                                </button>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 mt-3">
        <small class="text-muted">
            Menampilkan <?= $offset + 1 ?>&ndash;<?= $offset + count($barang) ?> dari <?= (int) $total ?> barang
        </small>
        <?= $this->pagination->create_links() ?>
    </div>
<?php endif; ?>

<!-- Konfirmasi hapus -->
<div class="modal fade" id="modalHapus" tabindex="-1" aria-labelledby="judulHapus" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <?= form_open('', array('id' => 'formHapus', 'class' => 'modal-content')) ?>
            <div class="modal-body p-4">
                <div class="d-flex gap-3">
                    <div class="modal-icon"><i class="bi bi-trash3"></i></div>
                    <div>
                        <h2 class="h5 fw-bold" id="judulHapus">Hapus barang ini?</h2>
                        <p class="mb-0 text-muted">
                            <strong id="namaHapus" class="text-dark"></strong> akan dihapus dari inventaris
                            dan tidak bisa dikembalikan.
                        </p>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 pt-0 px-4 pb-4">
                <button type="button" class="btn btn-outline-ink" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-danger">Ya, hapus</button>
            </div>
        <?= form_close() ?>
    </div>
</div>
