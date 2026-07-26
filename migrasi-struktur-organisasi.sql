-- =========================================================================
-- migrasi-struktur-organisasi.sql
-- Menambahkan tabel untuk halaman "Struktur Organisasi" (bagan/organigram)
-- + mengisi data awal sesuai SOTK Desa Sumberurip (dari dokumen profil desa).
-- Import lewat phpMyAdmin > database desa_sumberurip_db > tab Import.
-- Aman dijalankan sekali. Kalau tabel sudah ada, baris CREATE TABLE akan
-- otomatis dilewati (IF NOT EXISTS).
-- =========================================================================

CREATE TABLE IF NOT EXISTS `struktur_organisasi` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  -- kelompok menentukan posisi & warna kotak di bagan:
  --   bpd          = BPD (sejajar Kepala Desa, kolom kiri paling atas)
  --   kepala_desa  = Kepala Desa (puncak struktur)
  --   sekretaris   = Sekretaris Desa
  --   kasi         = Kepala Seksi (cabang kiri, di bawah Kepala Desa)
  --   kaur         = Kepala Urusan (cabang kanan, di bawah Sekretaris)
  --   dusun        = Kepala Dusun (baris paling bawah)
  `kelompok` ENUM('bpd','kepala_desa','sekretaris','kasi','kaur','dusun') NOT NULL,
  `jabatan` VARCHAR(255) NOT NULL,
  `nama` VARCHAR(255) NOT NULL,
  `urutan` INT UNSIGNED NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed data sesuai bagan SOTK Desa Sumberurip Kecamatan Pebayuran, Kab. Bekasi
INSERT INTO `struktur_organisasi` (`kelompok`, `jabatan`, `nama`, `urutan`)
SELECT * FROM (
    SELECT 'bpd' AS kelompok, 'B P D' AS jabatan, 'MA\'MUN' AS nama, 1 AS urutan
    UNION ALL SELECT 'kepala_desa', 'Kepala Desa', 'JAJANG SUJAI', 1
    UNION ALL SELECT 'sekretaris', 'Sekretaris Desa', 'SAMSUDIN', 1
    UNION ALL SELECT 'kasi', 'Kasi Pemerintahan', 'INDRA SUJANA', 1
    UNION ALL SELECT 'kasi', 'Kasi Kesejahteraan', 'MAD ISA', 2
    UNION ALL SELECT 'kasi', 'Kasi Pelayanan', 'AHMAD MUKHLIS', 3
    UNION ALL SELECT 'kaur', 'Kaur T.U Umum', 'SALAHUDIN', 1
    UNION ALL SELECT 'kaur', 'Kaur Keuangan', 'OTONG SASMITA', 2
    UNION ALL SELECT 'kaur', 'Kaur Perencanaan', 'RUDI HS', 3
    UNION ALL SELECT 'dusun', 'Kepala Dusun I', 'JAIDI UMAR ROSIDI', 1
    UNION ALL SELECT 'dusun', 'Kepala Dusun II', 'ENAN SIPIT', 2
    UNION ALL SELECT 'dusun', 'Kepala Dusun III', 'MAHPUD', 3
) AS seed
WHERE NOT EXISTS (SELECT 1 FROM `struktur_organisasi`);
