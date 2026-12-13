-- ============================================================
-- Database  : db_rinjani
-- Aplikasi  : RINJANI — Ruang Inventaris Jurusan dan Instalasi Laboratorium
-- Framework : CodeIgniter 3
-- Penyusun  : Rendi Putra Risqi (240631100082)
-- Catatan   : Seluruh data di bawah ini adalah data contoh (dummy).
-- ============================================================

CREATE DATABASE IF NOT EXISTS `db_rinjani`
  DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `db_rinjani`;

-- peminjaman dihapus lebih dulu karena punya foreign key ke inventaris dan users
DROP TABLE IF EXISTS `peminjaman`;
DROP TABLE IF EXISTS `inventaris`;

CREATE TABLE `inventaris` (
  `id_barang`     INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `kode_barang`   VARCHAR(20)  NOT NULL,
  `nama_barang`   VARCHAR(100) NOT NULL,
  `kategori`      VARCHAR(40)  NOT NULL,
  `lokasi`        VARCHAR(60)  NOT NULL,
  `jumlah`        INT(11) UNSIGNED NOT NULL DEFAULT 0,
  `satuan`        VARCHAR(20)  NOT NULL DEFAULT 'unit',
  `kondisi`       ENUM('Baik','Rusak Ringan','Rusak Berat') NOT NULL DEFAULT 'Baik',
  `tanggal_masuk` DATE NOT NULL,
  `keterangan`    TEXT NULL,
  `created_at`    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`    DATETIME NULL DEFAULT NULL,
  PRIMARY KEY (`id_barang`),
  UNIQUE KEY `uk_kode_barang` (`kode_barang`),
  KEY `idx_kategori` (`kategori`),
  KEY `idx_lokasi` (`lokasi`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `inventaris`
  (`kode_barang`, `nama_barang`, `kategori`, `lokasi`, `jumlah`, `satuan`, `kondisi`, `tanggal_masuk`, `keterangan`) VALUES
('KOM-001', 'PC Desktop Core i5 Gen 12',      'Komputer & Laptop',     'Lab SIP',      30, 'unit',  'Baik',         '2025-08-14', 'Pengadaan tahun anggaran 2025'),
('KOM-002', 'Laptop Pengajar 14 inci',        'Komputer & Laptop',     'Ruang Jurusan',        4, 'unit',  'Baik',         '2025-09-02', 'Dipinjamkan ke dosen pengampu praktikum'),
('KOM-003', 'PC Desktop Core i3 Gen 8',       'Komputer & Laptop',     'Lab BEP',      24, 'unit',  'Rusak Ringan', '2021-02-10', '3 unit perlu ganti RAM'),
('JAR-001', 'Switch Manageable 24 Port',      'Jaringan',              'Lab KOMJAR',         3, 'unit',  'Baik',         '2024-03-21', NULL),
('JAR-002', 'Router Mikrotik RB951',          'Jaringan',              'Lab KOMJAR',         8, 'unit',  'Baik',         '2023-11-05', 'Untuk praktikum routing'),
('JAR-003', 'Kabel UTP Cat6',                 'Jaringan',              'Gudang Jurusan',       5, 'roll',  'Baik',         '2024-01-18', '1 roll = 305 meter'),
('MUL-001', 'Proyektor LCD 3500 Lumen',       'Multimedia',            'Lab BEP',       2, 'unit',  'Baik',         '2024-07-30', NULL),
('MUL-002', 'Kamera DSLR',                    'Multimedia',            'Lab BEP',       2, 'unit',  'Rusak Ringan', '2022-05-12', 'Lensa kit sedikit tergores'),
('ELK-001', 'Kit Arduino Uno Starter',        'Elektronika & IoT',     'Lab KOMJAR',  20, 'set',   'Baik',         '2025-02-03', NULL),
('ELK-002', 'Multimeter Digital',             'Elektronika & IoT',     'Lab KOMJAR',  10, 'unit',  'Rusak Berat',  '2019-09-09', '2 unit tidak menyala, menunggu penghapusan aset'),
('FUR-001', 'Meja Komputer Lab',              'Furnitur',              'Lab SIP',      30, 'buah',  'Baik',         '2020-06-15', NULL),
('FUR-002', 'Kursi Lipat Kuliah',             'Furnitur',              'Ruang Jurusan', 40, 'buah',  'Rusak Ringan', '2018-08-20', 'Beberapa sandaran longgar'),
('ATK-001', 'Spidol Whiteboard',              'Alat Tulis & Habis Pakai','Gudang Jurusan',    48, 'buah',  'Baik',         '2026-10-01', 'Stok semester gasal'),
('ATK-002', 'Kertas HVS A4 70 gr',            'Alat Tulis & Habis Pakai','Gudang Jurusan',    12, 'rim',   'Baik',         '2026-10-01', NULL);

-- ------------------------------------------------------------
-- Tabel pengguna untuk login
-- ------------------------------------------------------------

DROP TABLE IF EXISTS `users`;

CREATE TABLE `users` (
  `id_user`    INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `username`   VARCHAR(50)  NOT NULL,
  `nim`        VARCHAR(20)  NULL DEFAULT NULL,
  `password`   VARCHAR(255) NOT NULL,
  `nama`       VARCHAR(100) NOT NULL,
  `role`       ENUM('admin','mahasiswa') NOT NULL DEFAULT 'mahasiswa',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_user`),
  UNIQUE KEY `uk_username` (`username`),
  UNIQUE KEY `uk_nim` (`nim`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Akun contoh (password disimpan sebagai hash bcrypt dari password_hash() PHP)
-- admin     / admin123
-- mahasiswa / mahasiswa123  (bisa juga login dengan NIM 240631100001)
INSERT INTO `users` (`username`, `nim`, `password`, `nama`, `role`) VALUES
('admin',     NULL, '$2y$10$.KmHGCQQ6BTY.mi19.rARuMpt5d87ad3nlus6H6Cl0hH/yBElQzKy', 'Admin Laboratorium', 'admin'),
('mahasiswa', '240631100001', '$2y$10$7IMcyBGxtDYJ8LuHRR/EQ.x/Pi.UoiWvsqs8RW3aHA9/zKhOBa9FK', 'Mahasiswa Pendidikan Informatika', 'mahasiswa');

-- ------------------------------------------------------------
-- Tabel peminjaman barang oleh mahasiswa
-- Status: Menunggu -> (Dipinjam | Ditolak) -> Dikembalikan
-- ------------------------------------------------------------

DROP TABLE IF EXISTS `peminjaman`;

CREATE TABLE `peminjaman` (
  `id_pinjam`         INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_barang`         INT(11) UNSIGNED NOT NULL,
  `id_user`           INT(11) UNSIGNED NOT NULL,
  `jumlah`            INT(11) UNSIGNED NOT NULL,
  `tanggal_pinjam`    DATE NOT NULL,
  `tanggal_kembali`   DATE NOT NULL,
  `keperluan`         VARCHAR(255) NOT NULL,
  `status`            ENUM('Menunggu','Dipinjam','Ditolak','Dikembalikan') NOT NULL DEFAULT 'Menunggu',
  `dikembalikan_pada` DATETIME NULL DEFAULT NULL,
  `created_at`        DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`        DATETIME NULL DEFAULT NULL,
  PRIMARY KEY (`id_pinjam`),
  KEY `idx_status` (`status`),
  KEY `idx_barang` (`id_barang`),
  KEY `idx_user` (`id_user`),
  CONSTRAINT `fk_pinjam_barang` FOREIGN KEY (`id_barang`) REFERENCES `inventaris` (`id_barang`) ON DELETE CASCADE,
  CONSTRAINT `fk_pinjam_user` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Contoh peminjaman oleh akun mahasiswa
INSERT INTO `peminjaman` (`id_barang`, `id_user`, `jumlah`, `tanggal_pinjam`, `tanggal_kembali`, `keperluan`, `status`, `dikembalikan_pada`) VALUES
((SELECT id_barang FROM inventaris WHERE kode_barang = 'ELK-001'), (SELECT id_user FROM users WHERE username = 'mahasiswa'), 5, '2026-12-08', '2026-12-15', 'Praktikum Sistem Tertanam kelompok 3', 'Dipinjam', NULL),
((SELECT id_barang FROM inventaris WHERE kode_barang = 'MUL-001'), (SELECT id_user FROM users WHERE username = 'mahasiswa'), 1, '2026-12-14', '2026-12-14', 'Presentasi seminar proposal', 'Menunggu', NULL),
((SELECT id_barang FROM inventaris WHERE kode_barang = 'MUL-002'), (SELECT id_user FROM users WHERE username = 'mahasiswa'), 1, '2026-12-01', '2026-12-03', 'Dokumentasi kegiatan HIMAPIF', 'Dikembalikan', '2026-12-03 15:20:00');
