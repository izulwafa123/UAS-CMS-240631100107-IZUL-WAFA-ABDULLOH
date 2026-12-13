<?php
$edit = ! empty($barang);
$aksi = $edit ? 'barang/ubah/' . $barang->id_barang : 'barang/tambah';

// Nilai awal: data lama (saat ubah) atau kosong (saat tambah). set_value() memakai input terakhir jika validasi gagal.
$nilai = function ($kolom, $default = '') use ($barang, $edit) {
    return set_value($kolom, $edit ? $barang->$kolom : $default);
};
$kelas = function ($kolom) {
    return form_error($kolom) ? 'is-invalid' : '';
};
$kondisi_dipilih = $nilai('kondisi', 'Baik');
?>
<div class="row">
    <div class="col-lg-8 col-xl-7">
        <a href="<?= site_url('barang') ?>" class="link-brand small d-inline-block mb-3">
            <i class="bi bi-arrow-left"></i> Kembali ke daftar
        </a>
        <h1 class="page-title"><?= html_escape($title) ?></h1>
        <p class="page-sub">Kolom bertanda <span class="text-danger">*</span> wajib diisi.</p>

        <?php if (validation_errors()): ?>
            <div class="alert alert-danger d-flex gap-2" role="alert">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <div>Data belum bisa disimpan. Periksa kolom yang diberi tanda merah.</div>
            </div>
        <?php endif; ?>

        <?= form_open($aksi, array('class' => 'form-card', 'novalidate' => 'novalidate')) ?>
            <div class="row g-3">
                <div class="col-md-4">
                    <label for="kode_barang" class="form-label">Kode barang <span class="text-danger">*</span></label>
                    <input type="text" class="form-control <?= $kelas('kode_barang') ?>" id="kode_barang" name="kode_barang"
                           value="<?= html_escape($nilai('kode_barang')) ?>" placeholder="mis. KOM-005" maxlength="20">
                    <div class="invalid-feedback"><?= form_error('kode_barang', '', '') ?></div>
                </div>
                <div class="col-md-8">
                    <label for="nama_barang" class="form-label">Nama barang <span class="text-danger">*</span></label>
                    <input type="text" class="form-control <?= $kelas('nama_barang') ?>" id="nama_barang" name="nama_barang"
                           value="<?= html_escape($nilai('nama_barang')) ?>" placeholder="mis. Headset" maxlength="100">
                    <div class="invalid-feedback"><?= form_error('nama_barang', '', '') ?></div>
                </div>

                <div class="col-md-6">
                    <label for="kategori" class="form-label">Kategori <span class="text-danger">*</span></label>
                    <select class="form-select <?= $kelas('kategori') ?>" id="kategori" name="kategori">
                        <option value="">Pilih kategori</option>
                        <?php foreach ($daftar_kategori as $k): ?>
                            <option value="<?= html_escape($k) ?>" <?= $nilai('kategori') === $k ? 'selected' : '' ?>><?= html_escape($k) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <div class="invalid-feedback"><?= form_error('kategori', '', '') ?></div>
                </div>
                <div class="col-md-6">
                    <label for="jumlah" class="form-label">Jumlah (unit) <span class="text-danger">*</span></label>
                    <input type="number" min="0" class="form-control <?= $kelas('jumlah') ?>" id="jumlah" name="jumlah"
                           value="<?= html_escape($nilai('jumlah')) ?>" placeholder="0">
                    <div class="invalid-feedback"><?= form_error('jumlah', '', '') ?></div>
                </div>

                <div class="col-12">
                    <span class="form-label d-block">Kondisi <span class="text-danger">*</span></span>
                    <div class="d-flex flex-wrap gap-2 <?= $kelas('kondisi') ?>">
                        <?php foreach ($daftar_kondisi as $i => $k): ?>
                            <div>
                                <input type="radio" class="btn-check" name="kondisi" id="kondisi<?= $i ?>"
                                       value="<?= html_escape($k) ?>" <?= $kondisi_dipilih === $k ? 'checked' : '' ?>>
                                <label class="btn btn-choice" for="kondisi<?= $i ?>"><?= html_escape($k) ?></label>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="invalid-feedback"><?= form_error('kondisi', '', '') ?></div>
                </div>

                <div class="col-12">
                    <label for="keterangan" class="form-label">Keterangan <span class="text-muted fw-normal">(opsional)</span></label>
                    <textarea class="form-control <?= $kelas('keterangan') ?>" id="keterangan" name="keterangan" rows="3"
                              maxlength="255" placeholder="mis. Dipakai di Lab Komputer 1"><?= html_escape($nilai('keterangan')) ?></textarea>
                    <div class="invalid-feedback"><?= form_error('keterangan', '', '') ?></div>
                </div>
            </div>

            <div class="d-flex flex-wrap gap-2 mt-4 pt-3 border-top">
                <button type="submit" class="btn btn-brand px-4">
                    <i class="bi bi-check-lg"></i> <?= $edit ? 'Simpan perubahan' : 'Simpan barang' ?>
                </button>
                <a href="<?= site_url('barang') ?>" class="btn btn-outline-ink">Batal</a>
            </div>
        <?= form_close() ?>
    </div>
</div>
