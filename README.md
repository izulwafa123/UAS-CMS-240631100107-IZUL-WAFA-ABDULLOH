# Inventaris Laboratorium

Aplikasi web untuk mencatat barang inventaris laboratorium (kode, nama, kategori, jumlah, kondisi,
dan keterangan), lengkap dengan pencarian, filter, dan ringkasan kondisi barang di halaman utama.

Proyek UAS **Pemrograman CMS**, Program Studi Pendidikan Informatika, Universitas Trunojoyo Madura,
Gasal 2026/2027.

| | |
|---|---|
| Nama | Izulwafa Abdulloh |
| NIM | 240641100107 |
| Kelas | 5C |
| Dosen | Krisna Raditya Pratama, M.Pd. |

**Repositori:** https://github.com/izulwafa123/UAS-CMS-240631100107-IZUL-WAFA-ABDULLOH/edit/main/README.md  

**Halaman Aplikasi:**
<img width="1920" height="1080" alt="Screenshot 2026-12-13 224320" src="https://github.com/user-attachments/assets/8f42c62d-0869-4193-b0f3-eb93cbf34c1f" />

## Teknologi

- **CodeIgniter 3** (3.1.13), pola MVC
- **PHP** 7.4 sampai 8.3 (diuji di PHP 8.1 dan 8.3)
- **MySQL / MariaDB** (lewat XAMPP dan phpMyAdmin)
- **Bootstrap 5.3.3** dan Bootstrap Icons 1.11.3 (CDN), font Plus Jakarta Sans (Google Fonts)

## Fitur

**Pengelolaan inventaris (CRUD)**

- **Halaman utama:** nama aplikasi, ringkasan (total unit, jumlah jenis barang, jumlah kategori),
  bar perbandingan kondisi barang (Baik, Rusak Ringan, Rusak Berat), dan 5 barang terbaru
- **Create:** form tambah barang
- **Read:** daftar barang dari database, dengan pencarian (nama atau kode), filter kategori dan
  kondisi, serta pagination 8 baris per halaman
- **Update:** form ubah dengan data lama terisi otomatis
- **Delete:** modal konfirmasi sebelum menghapus; hapus hanya diterima lewat POST
- **Validasi server:** kolom wajib tidak boleh kosong, kode barang harus unik, jumlah berupa angka bulat
- **Pesan sukses/gagal** setelah tambah, ubah, atau hapus (flashdata session)
- **Perlindungan CSRF** pada semua form, dan semua keluaran di-escape dengan `html_escape()`
- **Tampilan responsif:** menu menjadi tombol hamburger dan tabel menjadi kartu di layar kecil

Kategori barang: Perangkat Komputer, Jaringan, Elektronik, Furnitur, Perlengkapan Praktikum.

## Struktur Folder (bagian yang dibuat)

```
application/
├── config/
│   ├── autoload.php          # memuat database, session, form_validation, pagination, helper url dan form
│   ├── config.php            # base_url otomatis, session, CSRF
│   ├── database.php          # koneksi ke inventaris_lab
│   └── routes.php            # default_controller = home
├── controllers/
│   ├── Home.php              # halaman utama
│   └── Barang.php            # CRUD: index, tambah, ubah, hapus
├── models/
│   └── Barang_model.php      # seluruh query ke tabel barang
└── views/
    ├── templates/header.php, footer.php
    ├── home.php
    └── barang/index.php, form.php
assets/
├── css/style.css
└── js/app.js                 # mengisi modal konfirmasi hapus
database/
└── inventaris_lab.sql        # database, tabel barang, dan data contoh
docs/
├── DOKUMENTASI.md
└── screenshots/
system/                       # inti CodeIgniter 3 (tidak diubah)
index.php
```

## Instalasi

1. **Unduh repositori ini** (tombol *Code, Download ZIP*, atau `git clone`), lalu ekstrak.
2. **Pindahkan foldernya ke `htdocs` XAMPP**, misalnya
   `C:\xampp\htdocs\240641100107_IzulwafaAbdulloh_InventarisLaboratorium`.
3. **Jalankan Apache dan MySQL** dari XAMPP Control Panel.
4. **Import database:** buka <http://localhost/phpmyadmin>, klik tab **Import**, pilih
   `database/inventaris_lab.sql`, lalu klik **Import**. Database `inventaris_lab` beserta tabel
   `barang` dan 15 data contoh akan terbuat.
5. **Cek koneksi** di `application/config/database.php` (bawaan XAMPP: user `root`, password kosong).
6. **Buka** <http://localhost/240641100107_IzulwafaAbdulloh_InventarisLaboratorium/>.

> `base_url` dideteksi otomatis, jadi nama folder boleh diganti tanpa mengubah konfigurasi.
> Bootstrap, ikon, dan font dimuat dari CDN, jadi komputer perlu terhubung ke internet.

### URL penting

Awalan: `http://localhost/240641100107_IzulwafaAbdulloh_InventarisLaboratorium/`

| Halaman | Alamat |
|---|---|
| Beranda | *(awalan)* |
| Daftar barang | `index.php/barang` |
| Pencarian dan filter | `index.php/barang?q=mouse&kategori=Jaringan&kondisi=Baik` |
| Tambah barang | `index.php/barang/tambah` |
| Ubah barang | `index.php/barang/ubah/{id}` |
| Hapus barang | `index.php/barang/hapus/{id}` (hanya POST, lewat tombol di daftar) |

## Pengujian

| No | Skenario | Hasil yang diharapkan |
|---|---|---|
| 1 | Buka halaman utama | Tampil nama aplikasi, ringkasan, bar kondisi, dan 5 barang terbaru |
| 2 | Buka daftar barang | Tabel berisi data dari database, 8 baris per halaman |
| 3 | Pindah ke halaman 2 | Menampilkan baris 9 sampai 15 |
| 4 | Cari "mikro" | Hanya barang yang cocok tampil |
| 5 | Filter kondisi "Rusak Berat" | Hanya barang berkondisi itu yang tampil |
| 6 | Tambah barang dengan data lengkap | Data tersimpan, muncul pesan sukses |
| 7 | Tambah barang dengan semua kolom kosong | Pesan error di setiap kolom wajib, data tidak tersimpan |
| 8 | Tambah barang dengan kode yang sudah ada | Ditolak: "Kode barang sudah dipakai barang lain." |
| 9 | Ubah data barang | Form terisi data lama, perubahan tersimpan, muncul pesan sukses |
| 10 | Buka halaman ubah dengan id yang tidak ada | Halaman 404 |
| 11 | Hapus barang (Batal / Ya, hapus) | Batal: data tetap. Ya: data terhapus dan muncul pesan |
| 12 | Buka alamat hapus langsung lewat browser (GET) | Ditolak (404), data tidak terhapus |
| 13 | Kirim POST hapus tanpa token CSRF | Ditolak (403) |
| 14 | Isi nama barang dengan kode HTML/script | Tampil sebagai teks biasa, tidak dijalankan |
| 15 | Buka di ukuran layar ponsel | Menu menjadi tombol, tabel menjadi kartu |

Dokumentasi singkat (deskripsi masalah, tujuan, fitur, struktur tabel, penerapan MVC, tangkapan layar)
ada di [`docs/DOKUMENTASI.md`](docs/DOKUMENTASI.md).

## Sumber & Bantuan

- Framework: CodeIgniter 3 (British Columbia Institute of Technology, lisensi MIT)
- Tampilan: Bootstrap 5.3 dan Bootstrap Icons (lisensi MIT), font Plus Jakarta Sans (Google Fonts, OFL)
- **Bantuan AI:** kerangka kode dan dokumentasi disusun dengan bantuan Claude (Anthropic),
  kemudian dipelajari, diuji, dan disesuaikan oleh penulis. Penulis memahami dan dapat menjelaskan
  alur kode saat demonstrasi.
- Seluruh data di `inventaris_lab.sql` adalah data contoh (dummy), tidak ada data pribadi.<img width="1920" height="1080" alt="Screenshot 2026-12-13 224320" src="https://github.com/user-attachments/assets/df800315-cf0f-4e93-aaad-a7ba0d217843" />
<img width="1920" height="1080" alt="Screenshot 2026-12-13 224320" src="https://github.com/user-attachments/assets/669cc16d-8c89-4553-82e4-c8e7156277bd" />
