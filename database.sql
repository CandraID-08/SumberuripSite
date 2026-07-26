-- =========================================================================
-- database.sql — Skema untuk desa_sumberurip_db (versi PHP murni)
-- Import file ini lewat phpMyAdmin > pilih database desa_sumberurip_db > Import
--
-- CATATAN: database desa_sumberurip_db yang sudah ada di phpMyAdmin kamu
-- sepertinya berisi tabel dari versi lama (admin_users, struktur_organisasi,
-- dst). Tabel-tabel di bawah ini punya nama BERBEDA (users, perangkat_desas,
-- dst) mengikuti struktur project Laravel kamu, jadi aman diimport
-- berdampingan. Kalau mau bersih-bersih tabel lama yang sudah tidak dipakai,
-- hapus manual lewat phpMyAdmin setelah yakin datanya tidak diperlukan lagi.
-- =========================================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ==== USERS (login warga & admin) ====
CREATE TABLE IF NOT EXISTS `users` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(255) NOT NULL,
  `email` VARCHAR(255) NOT NULL UNIQUE,
  `email_verified_at` TIMESTAMP NULL DEFAULT NULL,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('admin','warga') NOT NULL DEFAULT 'warga',
  `remember_token` VARCHAR(100) NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ==== PROFIL DESA ====
CREATE TABLE IF NOT EXISTS `profil_desas` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `nama_desa` VARCHAR(255) NOT NULL,
  `kecamatan` VARCHAR(255) NOT NULL,
  `kabupaten` VARCHAR(255) NOT NULL,
  `deskripsi` TEXT NULL,
  `sambutan` TEXT NULL,
  `kepala_desa` VARCHAR(255) NULL,
  `kode_pos` VARCHAR(10) NULL,
  `alamat_kantor` TEXT NULL,
  `telepon` VARCHAR(255) NULL,
  `email` VARCHAR(255) NULL,
  `facebook` VARCHAR(255) NULL,
  `instagram` VARCHAR(255) NULL,
  `jam_operasional` VARCHAR(255) NULL,
  `foto_desa` VARCHAR(255) NULL,
  `jumlah_dusun` INT UNSIGNED NOT NULL DEFAULT 0,
  `jumlah_kk` INT UNSIGNED NOT NULL DEFAULT 0,
  `jumlah_penduduk` INT UNSIGNED NOT NULL DEFAULT 0,
  `luas_wilayah` DECIMAL(10,2) NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ==== PERANGKAT DESA ====
CREATE TABLE IF NOT EXISTS `perangkat_desas` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `nama` VARCHAR(255) NOT NULL,
  `jabatan` VARCHAR(255) NOT NULL,
  `foto` VARCHAR(255) NULL,
  `urutan` INT UNSIGNED NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ==== BERITA ====
CREATE TABLE IF NOT EXISTS `beritas` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `judul` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(255) NOT NULL UNIQUE,
  `tanggal` DATE NOT NULL,
  `ringkasan` VARCHAR(255) NOT NULL,
  `isi` LONGTEXT NULL,
  `gambar` VARCHAR(255) NULL,
  `tampilkan` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ==== GALERI ====
CREATE TABLE IF NOT EXISTS `galeris` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `judul` VARCHAR(255) NULL,
  `foto` VARCHAR(255) NOT NULL,
  `urutan` INT UNSIGNED NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ==== PESAN (kontak) ====
CREATE TABLE IF NOT EXISTS `pesans` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `nama` VARCHAR(255) NOT NULL,
  `email` VARCHAR(255) NOT NULL,
  `pesan` TEXT NOT NULL,
  `sudah_dibaca` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ==== KOMENTAR (buku tamu, 1x per user) ====
CREATE TABLE IF NOT EXISTS `komentars` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `user_id` BIGINT UNSIGNED NOT NULL UNIQUE,
  `isi` TEXT NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT `komentars_user_id_fk` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ==== HALAMAN DESA (konten statis: sejarah, dsb) ====
CREATE TABLE IF NOT EXISTS `halaman_desas` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `judul` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(255) NOT NULL UNIQUE,
  `ringkasan` VARCHAR(500) NULL,
  `konten` LONGTEXT NULL,
  `gambar` VARCHAR(255) NULL,
  `tampil_di_home` TINYINT(1) NOT NULL DEFAULT 1,
  `urutan` INT UNSIGNED NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ==== PENGADUAN (sistem tiket) ====
CREATE TABLE IF NOT EXISTS `pengaduans` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `kode_tiket` VARCHAR(20) NULL UNIQUE,
  `nama` VARCHAR(255) NULL,
  `nomor_whatsapp` VARCHAR(20) NULL,
  `user_id` BIGINT UNSIGNED NULL,
  `kategori` VARCHAR(255) NOT NULL,
  `judul` VARCHAR(255) NOT NULL,
  `isi` TEXT NOT NULL,
  `foto` VARCHAR(255) NULL,
  `status` ENUM('diterima','diverifikasi','diproses','selesai','ditolak') NOT NULL DEFAULT 'diterima',
  `tanggapan` TEXT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT `pengaduans_user_id_fk` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ==== APBDES ====
CREATE TABLE IF NOT EXISTS `apbdes` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `tahun` SMALLINT UNSIGNED NOT NULL,
  `jenis` ENUM('pendapatan','belanja','pembiayaan') NOT NULL,
  `kategori` VARCHAR(255) NOT NULL,
  `uraian` VARCHAR(255) NOT NULL,
  `anggaran` DECIMAL(15,2) NOT NULL DEFAULT 0,
  `realisasi` DECIMAL(15,2) NULL,
  `keterangan` TEXT NULL,
  `urutan` INT UNSIGNED NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ==== STATISTIK PENDUDUK ====
CREATE TABLE IF NOT EXISTS `statistik_penduduks` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `kelompok` ENUM('jenis_kelamin','usia','pekerjaan','pendidikan','agama') NOT NULL,
  `label` VARCHAR(255) NOT NULL,
  `jumlah` INT UNSIGNED NOT NULL DEFAULT 0,
  `tahun` SMALLINT UNSIGNED NOT NULL,
  `urutan` INT UNSIGNED NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ==== LAYANAN SURAT ====
CREATE TABLE IF NOT EXISTS `layanan_surats` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `jenis_surat` VARCHAR(255) NOT NULL,
  `keperluan` TEXT NOT NULL,
  `nik` VARCHAR(20) NULL,
  `nomor_whatsapp` VARCHAR(20) NULL,
  `lampiran` VARCHAR(255) NULL,
  `status` ENUM('diajukan','diproses','selesai','ditolak') NOT NULL DEFAULT 'diajukan',
  `catatan_admin` TEXT NULL,
  `file_surat_jadi` VARCHAR(255) NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT `layanan_surats_user_id_fk` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ==== FASILITAS DESA ====
CREATE TABLE IF NOT EXISTS `fasilitas_desas` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `nama` VARCHAR(255) NOT NULL,
  `jumlah` INT UNSIGNED NOT NULL DEFAULT 0,
  `satuan` VARCHAR(255) NOT NULL DEFAULT 'unit',
  `ikon` VARCHAR(10) NULL,
  `urutan` INT UNSIGNED NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ==== POTENSI EKONOMI ====
CREATE TABLE IF NOT EXISTS `potensi_ekonomis` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `nama` VARCHAR(255) NOT NULL,
  `nilai` VARCHAR(255) NOT NULL,
  `ikon` VARCHAR(10) NULL,
  `urutan` INT UNSIGNED NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

SET FOREIGN_KEY_CHECKS = 1;

-- =========================================================================
-- SEED DATA (data contoh awal, silakan edit lewat panel admin nanti)
-- =========================================================================

INSERT INTO `profil_desas`
(`nama_desa`,`kecamatan`,`kabupaten`,`deskripsi`,`sambutan`,`kepala_desa`,`kode_pos`,`alamat_kantor`,`telepon`,`email`,`jam_operasional`,`foto_desa`,`jumlah_dusun`,`jumlah_kk`,`jumlah_penduduk`,`luas_wilayah`)
SELECT 'Desa Sumberurip','Pebayuran','Bekasi',
'Desa Sumberurip merupakan salah satu dari 12 desa dan 1 kelurahan di wilayah Kecamatan Pebayuran, Kabupaten Bekasi, Provinsi Jawa Barat.',
'Assalamu''alaikum Warahmatullahi Wabarakatuh.\n\nSelamat datang di website resmi Desa Sumberurip.',
'Jajang Sujai','17710','Kantor Desa Sumberurip, Kecamatan Pebayuran, Kabupaten Bekasi, Jawa Barat 17710','(021) 000-0000','desasumberurip.pebayuran@gmail.com','Senin - Jumat, 08.00 - 15.00 WIB','png/sumberurip.png',3,1937,5873,315
WHERE NOT EXISTS (SELECT 1 FROM `profil_desas`);

-- Akun admin default: email admin@sumberurip.desa.id / password: admin123
-- SEGERA GANTI PASSWORD INI setelah login pertama kali!
INSERT INTO `users` (`name`,`email`,`password`,`role`)
SELECT 'Admin Desa','admin@sumberurip.desa.id','$2y$10$FlV8P0/rTzzhVMKlsXiFqed4Zbmx8O2hKAat4BSErBdFFFL9UNtSa','admin'
WHERE NOT EXISTS (SELECT 1 FROM `users` WHERE `email` = 'admin@sumberurip.desa.id');
