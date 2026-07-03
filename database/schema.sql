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
