-- Database: inventaris_lab
-- Aplikasi Inventaris Laboratorium (CodeIgniter 3 + Bootstrap 5 + MySQL)
-- Semua data di bawah adalah data contoh (dummy).

CREATE DATABASE IF NOT EXISTS `inventaris_lab`
  DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `inventaris_lab`;

DROP TABLE IF EXISTS `barang`;
CREATE TABLE `barang` (
  `id_barang`   INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `kode_barang` VARCHAR(20)  NOT NULL,
  `nama_barang` VARCHAR(100) NOT NULL,
  `kategori`    VARCHAR(50)  NOT NULL,
  `jumlah`      INT UNSIGNED NOT NULL DEFAULT 0,
  `kondisi`     ENUM('Baik','Rusak Ringan','Rusak Berat') NOT NULL DEFAULT 'Baik',
  `keterangan`  VARCHAR(255) DEFAULT NULL,
  `created_at`  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_barang`),
  UNIQUE KEY `uk_kode_barang` (`kode_barang`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `barang` (`kode_barang`,`nama_barang`,`kategori`,`jumlah`,`kondisi`,`keterangan`,`created_at`) VALUES
('KOM-001','PC Desktop Core i5','Perangkat Komputer',20,'Baik','Dipakai di Lab Komputer 1','2026-11-02 08:10:00'),
('KOM-002','Monitor LED 19 inci','Perangkat Komputer',20,'Baik','Satu set dengan PC desktop','2026-11-02 08:15:00'),
('KOM-003','Keyboard USB','Perangkat Komputer',22,'Baik','Dua unit sebagai cadangan','2026-11-02 08:20:00'),
('KOM-004','Mouse optik','Perangkat Komputer',25,'Rusak Ringan','Tiga unit scroll macet','2026-11-02 08:25:00'),
('NET-001','Kabel LAN Cat6 3 meter','Jaringan',12,'Baik','Untuk praktikum jaringan','2026-11-05 09:00:00'),
('NET-002','Switch 8 port','Jaringan',3,'Baik',NULL,'2026-11-05 09:05:00'),
('NET-003','Router MikroTik hAP','Jaringan',2,'Baik','Praktikum konfigurasi router','2026-11-05 09:10:00'),
('NET-004','Crimping tool','Jaringan',5,'Rusak Ringan','Pegangan longgar','2026-11-05 09:15:00'),
('ELK-001','Proyektor','Elektronik',2,'Baik','Lab 1 dan Lab 2','2026-11-09 10:00:00'),
('ELK-002','Stabilizer','Elektronik',4,'Rusak Berat','Menunggu penghapusan aset','2026-11-09 10:05:00'),
('ELK-003','Terminal kabel listrik','Elektronik',10,'Baik',NULL,'2026-11-09 10:10:00'),
('FUR-001','Kursi lab','Furnitur',30,'Baik',NULL,'2026-11-12 13:00:00'),
('FUR-002','Meja komputer','Furnitur',20,'Rusak Ringan','Dua meja engsel patah','2026-11-12 13:05:00'),
('PRK-001','Set obeng presisi','Perlengkapan Praktikum',6,'Baik','Untuk praktikum perakitan PC','2026-11-16 08:30:00'),
('PRK-002','Spidol papan tulis','Perlengkapan Praktikum',15,'Baik',NULL,'2026-11-16 08:35:00');
