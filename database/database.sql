-- Full database export generated from current schema.sql + seed.sql
-- Target local database: db_liana_pemdaoi
-- Generated: 2026-06-10 00:10:26 +07:00

CREATE DATABASE IF NOT EXISTS db_liana_pemdaoi
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE db_liana_pemdaoi;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS tb_barang_masuk;
DROP TABLE IF EXISTS tb_barang_keluar;
DROP TABLE IF EXISTS tb_surat;
DROP TABLE IF EXISTS tb_riwayat_status;
DROP TABLE IF EXISTS tb_pengajuan_detail;
DROP TABLE IF EXISTS tb_pengajuan;
DROP TABLE IF EXISTS tb_barang;
DROP TABLE IF EXISTS tb_satuan;
DROP TABLE IF EXISTS tb_kategori;
DROP TABLE IF EXISTS tb_user;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE tb_user (
  id_user INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nama_lengkap VARCHAR(120) NOT NULL,
  username VARCHAR(60) NOT NULL,
  password VARCHAR(255) NOT NULL,
  level ENUM('admin', 'pegawai', 'bendahara', 'kepala_bagian') NOT NULL,
  status ENUM('aktif', 'nonaktif') NOT NULL DEFAULT 'aktif',
  foto VARCHAR(255) NULL DEFAULT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uq_tb_user_username (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE tb_kategori (
  id_kategori INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nama_kategori VARCHAR(100) NOT NULL,
  keterangan VARCHAR(255) NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uq_tb_kategori_nama (nama_kategori)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE tb_satuan (
  id_satuan INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nama_satuan VARCHAR(50) NOT NULL,
  keterangan VARCHAR(255) NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uq_tb_satuan_nama (nama_satuan)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE tb_barang (
  id_barang INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  kode_barang VARCHAR(40) NOT NULL,
  nama_barang VARCHAR(150) NOT NULL,
  id_kategori INT UNSIGNED NOT NULL,
  id_satuan INT UNSIGNED NOT NULL,
  stok INT UNSIGNED NOT NULL DEFAULT 0,
  stok_minimum INT UNSIGNED NOT NULL DEFAULT 0,
  keterangan VARCHAR(255) NULL,
  status ENUM('aktif', 'nonaktif') NOT NULL DEFAULT 'aktif',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uq_tb_barang_kode (kode_barang),
  KEY idx_tb_barang_kategori (id_kategori),
  KEY idx_tb_barang_satuan (id_satuan),
  CONSTRAINT fk_tb_barang_kategori FOREIGN KEY (id_kategori) REFERENCES tb_kategori(id_kategori),
  CONSTRAINT fk_tb_barang_satuan FOREIGN KEY (id_satuan) REFERENCES tb_satuan(id_satuan)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE tb_pengajuan (
  id_pengajuan INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nomor_pengajuan VARCHAR(40) NOT NULL,
  id_user INT UNSIGNED NOT NULL,
  judul VARCHAR(150) NOT NULL,
  alasan TEXT NOT NULL,
  status ENUM('diajukan', 'diteruskan', 'revisi', 'ditolak', 'disetujui', 'selesai') NOT NULL DEFAULT 'diajukan',
  catatan_bendahara TEXT NULL,
  id_bendahara INT UNSIGNED NULL,
  tanggal_diperiksa DATETIME NULL,
  id_kepala_bagian INT UNSIGNED NULL,
  tanggal_keputusan DATETIME NULL,
  catatan_keputusan TEXT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uq_tb_pengajuan_nomor (nomor_pengajuan),
  KEY idx_tb_pengajuan_user (id_user),
  KEY idx_tb_pengajuan_status (status),
  KEY idx_tb_pengajuan_bendahara (id_bendahara),
  KEY idx_tb_pengajuan_kepala (id_kepala_bagian),
  CONSTRAINT fk_tb_pengajuan_user FOREIGN KEY (id_user) REFERENCES tb_user(id_user),
  CONSTRAINT fk_tb_pengajuan_bendahara FOREIGN KEY (id_bendahara) REFERENCES tb_user(id_user),
  CONSTRAINT fk_tb_pengajuan_kepala FOREIGN KEY (id_kepala_bagian) REFERENCES tb_user(id_user)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE tb_pengajuan_detail (
  id_detail INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  id_pengajuan INT UNSIGNED NOT NULL,
  id_barang INT UNSIGNED NULL,
  nama_barang VARCHAR(150) NOT NULL,
  id_satuan INT UNSIGNED NULL,
  nama_satuan VARCHAR(50) NOT NULL,
  jumlah INT UNSIGNED NOT NULL,
  keterangan VARCHAR(255) NULL,
  KEY idx_tb_pengajuan_detail_pengajuan (id_pengajuan),
  KEY idx_tb_pengajuan_detail_barang (id_barang),
  KEY idx_tb_pengajuan_detail_satuan (id_satuan),
  CONSTRAINT fk_tb_pengajuan_detail_pengajuan FOREIGN KEY (id_pengajuan) REFERENCES tb_pengajuan(id_pengajuan) ON DELETE CASCADE,
  CONSTRAINT fk_tb_pengajuan_detail_barang FOREIGN KEY (id_barang) REFERENCES tb_barang(id_barang) ON DELETE SET NULL,
  CONSTRAINT fk_tb_pengajuan_detail_satuan FOREIGN KEY (id_satuan) REFERENCES tb_satuan(id_satuan) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE tb_riwayat_status (
  id_riwayat INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  id_pengajuan INT UNSIGNED NOT NULL,
  status_sebelum VARCHAR(30) NULL,
  status_sesudah VARCHAR(30) NOT NULL,
  id_user INT UNSIGNED NOT NULL,
  catatan TEXT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY idx_tb_riwayat_status_pengajuan (id_pengajuan),
  KEY idx_tb_riwayat_status_user (id_user),
  CONSTRAINT fk_tb_riwayat_status_pengajuan FOREIGN KEY (id_pengajuan) REFERENCES tb_pengajuan(id_pengajuan) ON DELETE CASCADE,
  CONSTRAINT fk_tb_riwayat_status_user FOREIGN KEY (id_user) REFERENCES tb_user(id_user)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE tb_surat (
  id_surat INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  id_pengajuan INT UNSIGNED NOT NULL,
  nomor_surat VARCHAR(80) NOT NULL,
  tanggal_surat DATE NOT NULL,
  perihal VARCHAR(150) NULL,
  data_surat LONGTEXT NOT NULL,
  status_arsip ENUM('belum_diarsipkan', 'diarsipkan') NOT NULL DEFAULT 'belum_diarsipkan',
  id_pembuat INT UNSIGNED NOT NULL,
  id_pengarsip INT UNSIGNED NULL,
  tanggal_arsip DATETIME NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_tb_surat_pengajuan (id_pengajuan),
  UNIQUE KEY uq_tb_surat_nomor (nomor_surat),
  KEY idx_tb_surat_tanggal (tanggal_surat),
  KEY idx_tb_surat_pembuat (id_pembuat),
  KEY idx_tb_surat_pengarsip (id_pengarsip),
  CONSTRAINT fk_tb_surat_pengajuan FOREIGN KEY (id_pengajuan) REFERENCES tb_pengajuan(id_pengajuan) ON DELETE CASCADE,
  CONSTRAINT fk_tb_surat_pembuat FOREIGN KEY (id_pembuat) REFERENCES tb_user(id_user),
  CONSTRAINT fk_tb_surat_pengarsip FOREIGN KEY (id_pengarsip) REFERENCES tb_user(id_user)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE tb_barang_masuk (
  id_barang_masuk INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  id_barang INT UNSIGNED NOT NULL,
  id_user INT UNSIGNED NOT NULL,
  id_pengajuan INT UNSIGNED NULL,
  jumlah INT UNSIGNED NOT NULL,
  tanggal_masuk DATE NOT NULL,
  sumber VARCHAR(120) NULL,
  keterangan VARCHAR(255) NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY idx_tb_barang_masuk_barang (id_barang),
  KEY idx_tb_barang_masuk_user (id_user),
  KEY idx_tb_barang_masuk_pengajuan (id_pengajuan),
  KEY idx_tb_barang_masuk_tanggal (tanggal_masuk),
  CONSTRAINT fk_tb_barang_masuk_barang FOREIGN KEY (id_barang) REFERENCES tb_barang(id_barang),
  CONSTRAINT fk_tb_barang_masuk_user FOREIGN KEY (id_user) REFERENCES tb_user(id_user),
  CONSTRAINT fk_tb_barang_masuk_pengajuan FOREIGN KEY (id_pengajuan) REFERENCES tb_pengajuan(id_pengajuan) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE tb_barang_keluar (
  id_barang_keluar INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  id_barang INT UNSIGNED NOT NULL,
  id_user INT UNSIGNED NOT NULL,
  jumlah INT UNSIGNED NOT NULL,
  tanggal_keluar DATE NOT NULL,
  keperluan VARCHAR(255) NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY idx_tb_barang_keluar_barang (id_barang),
  KEY idx_tb_barang_keluar_user (id_user),
  KEY idx_tb_barang_keluar_tanggal (tanggal_keluar),
  CONSTRAINT fk_tb_barang_keluar_barang FOREIGN KEY (id_barang) REFERENCES tb_barang(id_barang),
  CONSTRAINT fk_tb_barang_keluar_user FOREIGN KEY (id_user) REFERENCES tb_user(id_user)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

USE db_liana_pemdaoi;

-- ============================================================
-- USERS (password: password)
-- ============================================================
INSERT INTO tb_user (id_user, nama_lengkap, username, password, level, status) VALUES
(1, 'Andi Pratama', 'admin', '$2y$10$NX9e7r49h2CK4ZyVKejsX.EBv3tx/qPo6HT2L4Oi/LMK9OUMhrnB.', 'admin', 'aktif'),
(2, 'Siti Rahmawati', 'pegawai', '$2y$10$NX9e7r49h2CK4ZyVKejsX.EBv3tx/qPo6HT2L4Oi/LMK9OUMhrnB.', 'pegawai', 'aktif'),
(3, 'Budi Santoso', 'bendahara', '$2y$10$NX9e7r49h2CK4ZyVKejsX.EBv3tx/qPo6HT2L4Oi/LMK9OUMhrnB.', 'bendahara', 'aktif'),
(4, 'Hj. Marlina, S.Sos', 'kepala', '$2y$10$NX9e7r49h2CK4ZyVKejsX.EBv3tx/qPo6HT2L4Oi/LMK9OUMhrnB.', 'kepala_bagian', 'aktif'),
(5, 'Dian Permata', 'dian', '$2y$10$NX9e7r49h2CK4ZyVKejsX.EBv3tx/qPo6HT2L4Oi/LMK9OUMhrnB.', 'pegawai', 'aktif'),
(6, 'Rudi Hartono', 'rudi', '$2y$10$NX9e7r49h2CK4ZyVKejsX.EBv3tx/qPo6HT2L4Oi/LMK9OUMhrnB.', 'pegawai', 'aktif'),
(7, 'Nurul Hidayah', 'nurul', '$2y$10$NX9e7r49h2CK4ZyVKejsX.EBv3tx/qPo6HT2L4Oi/LMK9OUMhrnB.', 'pegawai', 'aktif');

-- ============================================================
-- KATEGORI
-- ============================================================
INSERT INTO tb_kategori (id_kategori, nama_kategori, keterangan) VALUES
(1, 'Alat Tulis Kantor', 'Kebutuhan administrasi harian'),
(2, 'Perlengkapan Kebersihan', 'Kebersihan ruangan dan lingkungan'),
(3, 'Perlengkapan Komputer', 'Perangkat dan aksesoris komputer'),
(4, 'Perlengkapan Rapat', 'Kebutuhan ruang rapat'),
(5, 'Perlengkapan Cetak', 'Tinta, kertas, dan bahan cetak');

-- ============================================================
-- SATUAN
-- ============================================================
INSERT INTO tb_satuan (id_satuan, nama_satuan, keterangan) VALUES
(1, 'Pcs', 'Per buah / item'),
(2, 'Box', 'Per kotak'),
(3, 'Rim', 'Per rim kertas (500 lembar)'),
(4, 'Pak', 'Per paket'),
(5, 'Unit', 'Per unit perangkat'),
(6, 'Lembar', 'Per lembar'),
(7, 'Lusin', 'Per dua belas buah'),
(8, 'Botol', 'Per botol'),
(9, 'Set', 'Per set'),
(10, 'Roll', 'Per gulung'),
(11, 'Tube', 'Per tabung'),
(12, 'Buah', 'Per buah');

-- ============================================================
-- BARANG (15 item)
-- ============================================================
INSERT INTO tb_barang (id_barang, kode_barang, nama_barang, id_kategori, id_satuan, stok, stok_minimum, keterangan, status) VALUES
(1,  'ATK-001', 'Kertas HVS A4 70gr', 1, 3, 45, 10, 'Kertas untuk cetak dokumen', 'aktif'),
(2,  'ATK-002', 'Pulpen Hitam', 1, 2, 18, 5, 'Pulpen standar kantor', 'aktif'),
(3,  'ATK-003', 'Spidol Whiteboard', 1, 2, 8, 4, 'Spidol untuk papan tulis', 'aktif'),
(4,  'ATK-004', 'Binder Clip Besar', 1, 2, 12, 3, 'Penjepit dokumen', 'aktif'),
(5,  'ATK-005', 'Amplop Coklat A4', 1, 4, 6, 5, 'Amplop surat resmi', 'aktif'),
(6,  'KBR-001', 'Tisu Ruangan', 2, 2, 14, 5, 'Tisu kotak untuk meja', 'aktif'),
(7,  'KBR-002', 'Sabun Cuci Tangan', 2, 8, 9, 4, 'Sabun cair dispenser', 'aktif'),
(8,  'KBR-003', 'Pengharum Ruangan', 2, 1, 5, 3, 'Spray pengharum', 'aktif'),
(9,  'KMP-001', 'Tinta Printer Hitam', 3, 1, 4, 3, 'Tinta untuk printer HP', 'aktif'),
(10, 'KMP-002', 'Tinta Printer Warna', 3, 1, 3, 2, 'Tinta CMY printer HP', 'aktif'),
(11, 'KMP-003', 'Mouse USB', 3, 5, 6, 2, 'Mouse optik standar', 'aktif'),
(12, 'KMP-004', 'Flashdisk 32GB', 3, 1, 7, 3, 'USB drive untuk backup', 'aktif'),
(13, 'RPT-001', 'Air Mineral Gelas', 4, 2, 20, 8, 'Air minum kemasan rapat', 'aktif'),
(14, 'RPT-002', 'Snack Rapat', 4, 4, 5, 3, 'Paket snack box', 'aktif'),
(15, 'CTK-001', 'Kertas HVS F4', 5, 3, 30, 8, 'Kertas folio untuk cetak', 'aktif');

-- ============================================================
-- BARANG MASUK (12 bulan kebelakang, realistis)
-- ============================================================
INSERT INTO tb_barang_masuk (id_barang, id_user, id_pengajuan, jumlah, tanggal_masuk, sumber, keterangan) VALUES
-- Jun 2025
(1, 1, NULL, 20, '2025-06-05', 'Pengadaan semester', 'Stok awal semester 2'),
(2, 1, NULL, 10, '2025-06-05', 'Pengadaan semester', NULL),
(6, 1, NULL, 8, '2025-06-10', 'Pengadaan semester', NULL),
-- Jul 2025
(9, 1, NULL, 5, '2025-07-03', 'Pembelian langsung', 'Tinta habis'),
(3, 1, NULL, 6, '2025-07-15', 'Pembelian langsung', NULL),
(13, 1, NULL, 15, '2025-07-20', 'Pembelian langsung', 'Untuk rapat bulanan'),
-- Agu 2025
(1, 1, NULL, 15, '2025-08-02', 'Pengadaan rutin', NULL),
(7, 1, NULL, 6, '2025-08-12', 'Pembelian langsung', NULL),
(12, 1, NULL, 5, '2025-08-18', 'Pembelian langsung', NULL),
-- Sep 2025
(5, 1, NULL, 10, '2025-09-04', 'Pengadaan rutin', 'Amplop surat keluar'),
(14, 1, NULL, 8, '2025-09-15', 'Pembelian langsung', 'Rapat koordinasi'),
(10, 1, NULL, 4, '2025-09-22', 'Pembelian langsung', NULL),
-- Okt 2025
(1, 1, NULL, 25, '2025-10-01', 'Pengadaan triwulan', NULL),
(2, 1, NULL, 12, '2025-10-01', 'Pengadaan triwulan', NULL),
(6, 1, NULL, 10, '2025-10-08', 'Pengadaan triwulan', NULL),
(8, 1, NULL, 6, '2025-10-15', 'Pembelian langsung', NULL),
-- Nov 2025
(9, 1, NULL, 4, '2025-11-05', 'Pembelian langsung', NULL),
(11, 1, NULL, 4, '2025-11-12', 'Pembelian langsung', 'Pengganti mouse rusak'),
(15, 1, NULL, 20, '2025-11-18', 'Pengadaan rutin', NULL),
-- Des 2025
(1, 1, NULL, 10, '2025-12-03', 'Pengadaan akhir tahun', NULL),
(13, 1, NULL, 20, '2025-12-10', 'Pengadaan akhir tahun', 'Rapat akhir tahun'),
(14, 1, NULL, 10, '2025-12-10', 'Pengadaan akhir tahun', NULL),
-- Jan 2026
(1, 1, NULL, 30, '2026-01-06', 'Pengadaan awal tahun', 'Stok tahun baru'),
(2, 1, NULL, 15, '2026-01-06', 'Pengadaan awal tahun', NULL),
(7, 1, NULL, 8, '2026-01-13', 'Pembelian langsung', NULL),
-- Feb 2026
(3, 1, NULL, 8, '2026-02-04', 'Pembelian langsung', NULL),
(9, 1, NULL, 5, '2026-02-17', 'Pembelian langsung', NULL),
(12, 1, NULL, 5, '2026-02-24', 'Pembelian langsung', NULL),
-- Mar 2026
(1, 1, NULL, 20, '2026-03-03', 'Pengadaan rutin', NULL),
(5, 1, NULL, 8, '2026-03-10', 'Pembelian langsung', NULL),
(6, 1, NULL, 10, '2026-03-18', 'Pengadaan rutin', NULL),
-- Apr 2026
(10, 1, NULL, 4, '2026-04-02', 'Pembelian langsung', NULL),
(15, 1, NULL, 15, '2026-04-14', 'Pengadaan rutin', NULL),
(8, 1, NULL, 5, '2026-04-22', 'Pembelian langsung', NULL),
-- Mei 2026
(1, 1, NULL, 15, '2026-05-05', 'Pengadaan rutin', NULL),
(9, 1, NULL, 3, '2026-05-12', 'Pembelian langsung', 'Tinta menipis'),
(13, 1, NULL, 12, '2026-05-16', 'Pembelian langsung', 'Rapat koordinasi');

-- ============================================================
-- BARANG KELUAR (12 bulan, berbagai pegawai)
-- ============================================================
INSERT INTO tb_barang_keluar (id_barang, id_user, jumlah, tanggal_keluar, keperluan) VALUES
-- Jun 2025
(1, 2, 3, '2025-06-08', 'Cetak laporan bulanan'),
(2, 5, 2, '2025-06-12', 'Kebutuhan administrasi'),
-- Jul 2025
(1, 6, 2, '2025-07-05', 'Cetak undangan rapat'),
(13, 2, 3, '2025-07-21', 'Rapat koordinasi'),
(3, 7, 1, '2025-07-25', 'Presentasi'),
-- Agu 2025
(1, 2, 4, '2025-08-06', 'Cetak dokumen pengajuan'),
(7, 5, 2, '2025-08-14', 'Isi ulang dispenser'),
(6, 6, 2, '2025-08-20', 'Ruangan lantai 2'),
-- Sep 2025
(1, 7, 3, '2025-09-03', 'Cetak surat keluar'),
(5, 2, 4, '2025-09-08', 'Kirim surat ke dinas'),
(14, 5, 2, '2025-09-16', 'Rapat internal'),
-- Okt 2025
(1, 2, 5, '2025-10-04', 'Cetak laporan triwulan'),
(2, 6, 3, '2025-10-10', 'Kebutuhan harian'),
(9, 2, 1, '2025-10-18', 'Ganti tinta printer'),
(6, 7, 2, '2025-10-22', 'Ruangan kepala'),
-- Nov 2025
(1, 5, 3, '2025-11-07', 'Cetak proposal'),
(11, 2, 1, '2025-11-13', 'Pengganti mouse rusak'),
(15, 6, 4, '2025-11-20', 'Cetak dokumen folio'),
-- Des 2025
(1, 2, 4, '2025-12-05', 'Cetak laporan akhir tahun'),
(13, 7, 5, '2025-12-11', 'Rapat akhir tahun'),
(14, 5, 3, '2025-12-11', 'Rapat akhir tahun'),
(2, 6, 2, '2025-12-18', 'Kebutuhan administrasi'),
-- Jan 2026
(1, 2, 5, '2026-01-08', 'Cetak program kerja'),
(7, 7, 2, '2026-01-15', 'Isi ulang dispenser'),
(12, 5, 1, '2026-01-20', 'Backup data'),
-- Feb 2026
(1, 6, 3, '2026-02-06', 'Cetak undangan'),
(3, 2, 2, '2026-02-12', 'Rapat mingguan'),
(9, 5, 1, '2026-02-19', 'Ganti tinta'),
-- Mar 2026
(1, 2, 4, '2026-03-05', 'Cetak laporan bulanan'),
(5, 7, 3, '2026-03-12', 'Kirim surat dinas'),
(6, 5, 3, '2026-03-20', 'Ruangan baru'),
-- Apr 2026
(1, 6, 3, '2026-04-04', 'Cetak dokumen'),
(15, 2, 5, '2026-04-16', 'Cetak laporan folio'),
(10, 5, 1, '2026-04-23', 'Ganti tinta warna'),
-- Mei 2026
(1, 2, 3, '2026-05-06', 'Cetak surat keluar'),
(9, 7, 1, '2026-05-13', 'Ganti tinta printer'),
(13, 6, 4, '2026-05-17', 'Rapat koordinasi');

-- ============================================================
-- PENGAJUAN (berbagai status, 12 bulan)
-- ============================================================
INSERT INTO tb_pengajuan (id_pengajuan, nomor_pengajuan, id_user, judul, alasan, status, id_bendahara, tanggal_diperiksa, id_kepala_bagian, tanggal_keputusan, catatan_keputusan, created_at) VALUES
(1, 'PGJ-20250715-001', 2, 'Pengadaan Tinta Printer', 'Stok tinta printer menipis untuk operasional harian.', 'selesai', 3, '2025-07-16 09:00:00', 4, '2025-07-17 10:00:00', 'Disetujui.', '2025-07-15 08:30:00'),
(2, 'PGJ-20250820-001', 5, 'Pengadaan Kertas HVS', 'Kebutuhan cetak dokumen meningkat menjelang audit.', 'selesai', 3, '2025-08-21 08:45:00', 4, '2025-08-22 09:30:00', 'Disetujui.', '2025-08-20 10:00:00'),
(3, 'PGJ-20251005-001', 6, 'Pengadaan Perlengkapan Kebersihan', 'Sabun dan tisu ruangan habis.', 'selesai', 3, '2025-10-06 10:00:00', 4, '2025-10-07 11:00:00', 'Disetujui.', '2025-10-05 09:15:00'),
(4, 'PGJ-20251120-001', 2, 'Pengadaan Mouse dan Flashdisk', 'Mouse rusak 2 unit, flashdisk untuk backup data.', 'selesai', 3, '2025-11-21 08:30:00', 4, '2025-11-22 09:00:00', 'Disetujui.', '2025-11-20 14:00:00'),
(5, 'PGJ-20251210-001', 7, 'Pengadaan Snack Rapat Akhir Tahun', 'Kebutuhan rapat evaluasi akhir tahun.', 'ditolak', 3, '2025-12-11 09:00:00', 4, '2025-12-12 10:00:00', 'Anggaran sudah terpakai.', '2025-12-10 08:00:00'),
(6, 'PGJ-20260115-001', 5, 'Pengadaan ATK Awal Tahun', 'Stok pulpen dan spidol menipis setelah akhir tahun.', 'selesai', 3, '2026-01-16 08:30:00', 4, '2026-01-17 09:00:00', 'Disetujui.', '2026-01-15 10:30:00'),
(7, 'PGJ-20260220-001', 2, 'Pengadaan Amplop Surat', 'Amplop coklat A4 habis untuk surat keluar.', 'disetujui', 3, '2026-02-21 09:00:00', 4, '2026-02-22 10:00:00', 'Disetujui.', '2026-02-20 11:00:00'),
(8, 'PGJ-20260310-001', 6, 'Pengadaan Tisu dan Pengharum', 'Ruangan baru perlu perlengkapan kebersihan.', 'diteruskan', 3, '2026-03-11 08:45:00', NULL, NULL, NULL, '2026-03-10 09:00:00'),
(9, 'PGJ-20260415-001', 7, 'Pengadaan Kertas Folio', 'Stok kertas F4 menipis.', 'revisi', 3, '2026-04-16 09:00:00', NULL, NULL, NULL, '2026-04-15 08:30:00'),
(10, 'PGJ-20260510-001', 2, 'Pengadaan Tinta dan Air Mineral', 'Tinta printer menipis dan stok air mineral rapat habis.', 'diajukan', NULL, NULL, NULL, NULL, NULL, '2026-05-10 10:00:00');

-- ============================================================
-- PENGAJUAN DETAIL
-- ============================================================
INSERT INTO tb_pengajuan_detail (id_pengajuan, id_barang, nama_barang, id_satuan, nama_satuan, jumlah, keterangan) VALUES
(1, 9, 'Tinta Printer Hitam', 1, 'Pcs', 5, 'Untuk printer administrasi'),
(1, 10, 'Tinta Printer Warna', 1, 'Pcs', 3, NULL),
(2, 1, 'Kertas HVS A4 70gr', 3, 'Rim', 15, 'Persiapan audit'),
(3, 6, 'Tisu Ruangan', 2, 'Box', 10, NULL),
(3, 7, 'Sabun Cuci Tangan', 8, 'Botol', 6, NULL),
(4, 11, 'Mouse USB', 5, 'Unit', 2, 'Pengganti rusak'),
(4, 12, 'Flashdisk 32GB', 1, 'Pcs', 5, 'Backup data'),
(5, 14, 'Snack Rapat', 4, 'Pak', 15, 'Rapat evaluasi 50 orang'),
(6, 2, 'Pulpen Hitam', 2, 'Box', 8, NULL),
(6, 3, 'Spidol Whiteboard', 2, 'Box', 4, NULL),
(7, 5, 'Amplop Coklat A4', 4, 'Pak', 8, 'Surat keluar dinas'),
(8, 6, 'Tisu Ruangan', 2, 'Box', 8, NULL),
(8, 8, 'Pengharum Ruangan', 1, 'Pcs', 5, NULL),
(9, 15, 'Kertas HVS F4', 3, 'Rim', 25, 'Stok 3 bulan'),
(10, 9, 'Tinta Printer Hitam', 1, 'Pcs', 3, NULL),
(10, 13, 'Air Mineral Gelas', 2, 'Box', 10, 'Rapat koordinasi');

-- ============================================================
-- RIWAYAT STATUS
-- ============================================================
INSERT INTO tb_riwayat_status (id_pengajuan, status_sebelum, status_sesudah, id_user, catatan, created_at) VALUES
(1, NULL, 'diajukan', 2, 'Pengajuan dibuat.', '2025-07-15 08:30:00'),
(1, 'diajukan', 'diteruskan', 3, 'Diteruskan ke Kepala Bagian.', '2025-07-16 09:00:00'),
(1, 'diteruskan', 'disetujui', 4, 'Disetujui.', '2025-07-17 10:00:00'),
(1, 'disetujui', 'selesai', 1, 'Barang sudah diterima.', '2025-07-20 14:00:00'),
(2, NULL, 'diajukan', 5, 'Pengajuan dibuat.', '2025-08-20 10:00:00'),
(2, 'diajukan', 'diteruskan', 3, 'Diteruskan.', '2025-08-21 08:45:00'),
(2, 'diteruskan', 'disetujui', 4, 'Disetujui.', '2025-08-22 09:30:00'),
(2, 'disetujui', 'selesai', 1, 'Barang diterima.', '2025-08-25 10:00:00'),
(3, NULL, 'diajukan', 6, 'Pengajuan dibuat.', '2025-10-05 09:15:00'),
(3, 'diajukan', 'diteruskan', 3, 'Diteruskan.', '2025-10-06 10:00:00'),
(3, 'diteruskan', 'disetujui', 4, 'Disetujui.', '2025-10-07 11:00:00'),
(3, 'disetujui', 'selesai', 1, 'Barang diterima.', '2025-10-10 09:00:00'),
(4, NULL, 'diajukan', 2, 'Pengajuan dibuat.', '2025-11-20 14:00:00'),
(4, 'diajukan', 'diteruskan', 3, 'Diteruskan.', '2025-11-21 08:30:00'),
(4, 'diteruskan', 'disetujui', 4, 'Disetujui.', '2025-11-22 09:00:00'),
(4, 'disetujui', 'selesai', 1, 'Barang diterima.', '2025-11-25 10:00:00'),
(5, NULL, 'diajukan', 7, 'Pengajuan dibuat.', '2025-12-10 08:00:00'),
(5, 'diajukan', 'diteruskan', 3, 'Diteruskan.', '2025-12-11 09:00:00'),
(5, 'diteruskan', 'ditolak', 4, 'Anggaran sudah terpakai.', '2025-12-12 10:00:00'),
(6, NULL, 'diajukan', 5, 'Pengajuan dibuat.', '2026-01-15 10:30:00'),
(6, 'diajukan', 'diteruskan', 3, 'Diteruskan.', '2026-01-16 08:30:00'),
(6, 'diteruskan', 'disetujui', 4, 'Disetujui.', '2026-01-17 09:00:00'),
(6, 'disetujui', 'selesai', 1, 'Barang diterima.', '2026-01-20 10:00:00'),
(7, NULL, 'diajukan', 2, 'Pengajuan dibuat.', '2026-02-20 11:00:00'),
(7, 'diajukan', 'diteruskan', 3, 'Diteruskan.', '2026-02-21 09:00:00'),
(7, 'diteruskan', 'disetujui', 4, 'Disetujui.', '2026-02-22 10:00:00'),
(8, NULL, 'diajukan', 6, 'Pengajuan dibuat.', '2026-03-10 09:00:00'),
(8, 'diajukan', 'diteruskan', 3, 'Diteruskan ke Kepala Bagian.', '2026-03-11 08:45:00'),
(9, NULL, 'diajukan', 7, 'Pengajuan dibuat.', '2026-04-15 08:30:00'),
(9, 'diajukan', 'diteruskan', 3, 'Diteruskan.', '2026-04-16 09:00:00'),
(9, 'diajukan', 'revisi', 3, 'Jumlah terlalu banyak, kurangi.', '2026-04-16 09:00:00'),
(10, NULL, 'diajukan', 2, 'Pengajuan dibuat.', '2026-05-10 10:00:00');

-- ============================================================
-- SURAT PENGADAAN (untuk pengajuan yang disetujui)
-- ============================================================
INSERT INTO tb_surat (id_pengajuan, nomor_surat, tanggal_surat, perihal, data_surat, id_pembuat, status_arsip) VALUES
(1, '001/SPB-BU/VII/2025', '2025-07-17', 'Pengadaan Barang Operasional', '{}', 4, 'diarsipkan'),
(2, '002/SPB-BU/VIII/2025', '2025-08-22', 'Pengadaan Barang Operasional', '{}', 4, 'diarsipkan'),
(3, '003/SPB-BU/X/2025', '2025-10-07', 'Pengadaan Barang Operasional', '{}', 4, 'diarsipkan'),
(4, '004/SPB-BU/XI/2025', '2025-11-22', 'Pengadaan Barang Operasional', '{}', 4, 'diarsipkan'),
(6, '001/SPB-BU/I/2026', '2026-01-17', 'Pengadaan Barang Operasional', '{}', 4, 'diarsipkan'),
(7, '002/SPB-BU/II/2026', '2026-02-22', '', '{}', 4, 'belum_diarsipkan');
