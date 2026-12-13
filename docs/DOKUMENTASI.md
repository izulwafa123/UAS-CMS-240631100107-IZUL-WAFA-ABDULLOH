# Dokumentasi Singkat: Aplikasi Inventaris Laboratorium

**Mata kuliah:** Pemrograman CMS (UAS Gasal 2026/2027), Pendidikan Informatika, Universitas Trunojoyo Madura
**Nama / NIM:** Izulwafa Abdulloh / 240641100107

## 1. Deskripsi masalah

Barang di laboratorium komputer (komputer, perangkat jaringan, furnitur, dan perlengkapan praktikum) sering dicatat di buku atau lembar kerja terpisah. Akibatnya jumlah barang sulit dicek, barang rusak tidak terpantau, dan pencarian barang memakan waktu.

## 2. Tujuan aplikasi

- Memusatkan pencatatan barang inventaris laboratorium dalam satu database.
- Memudahkan laboran mencari barang dan melihat jumlah serta kondisinya.
- Menerapkan CRUD, MySQL, Bootstrap, dan pola MVC pada CodeIgniter 3.

## 3. Fitur

| Fitur | Keterangan |
|---|---|
| Halaman utama | Nama aplikasi, ringkasan total unit, grafik kondisi, 5 barang terbaru |
| Daftar barang | Data dari MySQL, pagination 8 baris per halaman |
| Tambah barang | Form dengan validasi |
| Ubah barang | Form terisi data lama |
| Hapus barang | Modal konfirmasi sebelum hapus |
| Validasi | Kolom wajib, kode unik, jumlah angka bulat |
| Pesan sistem | Pesan sukses tambah, ubah, dan hapus (flashdata) |
| Pencarian dan filter | Cari nama/kode, filter kategori dan kondisi |
| Responsif | Bootstrap 5; tabel menjadi kartu di layar kecil |

## 4. Struktur tabel

Database `inventaris_lab`, tabel **`barang`**:

| Kolom | Tipe | Keterangan |
|---|---|---|
| `id_barang` | INT UNSIGNED, AUTO_INCREMENT | Primary key |
| `kode_barang` | VARCHAR(20) | Unik, mis. KOM-001 |
| `nama_barang` | VARCHAR(100) | Wajib |
| `kategori` | VARCHAR(50) | Perangkat Komputer, Jaringan, Elektronik, Furnitur, Perlengkapan Praktikum |
| `jumlah` | INT UNSIGNED | Jumlah unit |
| `kondisi` | ENUM('Baik','Rusak Ringan','Rusak Berat') | Kondisi barang |
| `keterangan` | VARCHAR(255) | Opsional |
| `created_at` | DATETIME | Waktu dibuat |
| `updated_at` | DATETIME | Waktu terakhir diubah |

## 5. Penerapan MVC

- **Model** (`models/Barang_model.php`): seluruh query database (ambil, hitung, tambah, ubah, hapus, ringkasan).
- **View** (`views/`): tampilan HTML dengan Bootstrap; tidak ada query di view.
- **Controller** (`controllers/Home.php`, `Barang.php`): menerima request, menjalankan validasi, memanggil model, lalu memilih view.

## 6. Tangkapan layar

Letakkan gambar di folder `docs/screenshots/` lalu tampilkan di sini.

1. Halaman utama: `screenshots/01-beranda.png`
2. Daftar barang: `screenshots/02-daftar.png`
3. Form tambah barang (juga contoh validasi gagal): `screenshots/03-tambah.png`
4. Form ubah barang: `screenshots/04-ubah.png`
5. Konfirmasi hapus: `screenshots/05-hapus.png`
6. Tampilan di layar kecil (HP): `screenshots/06-mobile.png`

## 7. Bantuan dan sumber

Lihat bagian "Sumber dan bantuan yang digunakan" pada `README.md` (termasuk pernyataan bantuan AI).
