-- =========================================================================
-- seeder-profil-desa.sql
-- Data ASLI diambil dari dokumen "PROFIL DESA SUMBERURIP TAHUN 2026"
-- (Pemerintah Desa Sumberurip, Kec. Pebayuran, Kab. Bekasi).
--
-- CARA PAKAI:
-- 1. Buka phpMyAdmin > database `desa_sumberurip_db` > tab Import.
-- 2. Pilih file ini > klik Go.
-- 3. Data akan mengisi/menambah tabel: profil_desas (update), halaman_desas,
--    perangkat_desas, statistik_penduduks, fasilitas_desas, potensi_ekonomis.
--
-- CATATAN:
-- - Struktur organisasi di dokumen PDF sumbernya (tabel org-chart) agak
--   kacau urutannya waktu di-extract jadi teks, jadi cuma Kepala Desa &
--   Sekretaris Desa yang saya masukin (itu yang jelas jabatannya). Sisa
--   perangkat (Kasi/Kaur/Kadus) SILAKAN isi manual lewat admin panel biar
--   nama & jabatannya kepasang bener sesuai bagan aslinya.
-- - Aman dijalankan berkali-kali untuk tabel yang pakai WHERE NOT EXISTS;
--   tapi untuk statistik/fasilitas/potensi TIDAK ada pengecekan duplikat,
--   jadi jangan import 2x kalau tidak mau datanya dobel.
-- =========================================================================

SET NAMES utf8mb4;

-- =========================================================================
-- 1. UPDATE PROFIL DESA (angka & deskripsi resmi dari dokumen)
-- =========================================================================
UPDATE `profil_desas` SET
    `nama_desa` = 'Desa Sumberurip',
    `kecamatan` = 'Pebayuran',
    `kabupaten` = 'Bekasi',
    `deskripsi` = 'Desa Sumberurip merupakan salah satu dari 12 desa dan 1 kelurahan di wilayah Kecamatan Pebayuran, Kabupaten Bekasi, Provinsi Jawa Barat, dengan luas wilayah kurang lebih 315 hektar. Sebelah utara dan timur berbatasan dengan Sungai Kali Citarum (Kabupaten Karawang), sebelah selatan berbatasan dengan Desa Sumberreja, dan sebelah barat berbatasan dengan Desa Karang Segar.',
    `sambutan` = 'Assalamu''alaikum Warahmatullahi Wabarakatuh.\n\nSelamat datang di website resmi Desa Sumberurip, Kecamatan Pebayuran, Kabupaten Bekasi. Semoga informasi yang kami sajikan dapat bermanfaat bagi seluruh warga dan masyarakat luas.',
    `kepala_desa` = 'Jajang Sujai',
    `kode_pos` = '17710',
    `alamat_kantor` = 'Kantor Desa Sumberurip, Kecamatan Pebayuran, Kabupaten Bekasi, Jawa Barat 17710',
    `jumlah_dusun` = 3,
    `jumlah_kk` = 1937,
    `jumlah_penduduk` = 5873,
    `luas_wilayah` = 315
WHERE `id` = (SELECT id FROM (SELECT id FROM `profil_desas` ORDER BY id ASC LIMIT 1) AS t);

-- =========================================================================
-- 2. HALAMAN DESA (Sejarah & Kondisi Wilayah)
-- =========================================================================
INSERT INTO `halaman_desas` (`judul`, `slug`, `ringkasan`, `konten`, `tampil_di_home`, `urutan`)
VALUES (
    'Sejarah Desa Sumberurip',
    'sejarah-desa-sumberurip',
    'Perjalanan sejarah Desa Sumberurip sejak pemekaran tahun 1978 hingga masa kepemimpinan saat ini.',
    'Desa Sumberurip diawali dengan pemekaran pada tahun 1978, dikarenakan wilayah induk yang cukup luas serta keinginan sebagian besar warga untuk memisahkan diri. Kepemimpinan pertama dijabat oleh PJS Bapak Ali Basyah pada tahun 1984 sampai dengan 1992.\n\nBerikut perkembangan kepemimpinan Desa Sumberurip dari masa ke masa:\n\n1984 - 1992: ALI BASYAH\nPeriode pemekaran desa, kepala Desa Sumberurip dijabat oleh Ali Basyah. Bersama masyarakat secara gotong-royong meneruskan pembangunan hingga akhirnya berhenti dari jabatan dan diteruskan oleh kepala desa yang baru.\n\n1993 - 2001: M. TAMIN S\nPada masa ini dibangun SMPN 2 Pebayuran dengan bantuan pemerintah, selain penataan desa secara gotong-royong bersama masyarakat.\n\n2001 - 2006: M. BOAN B.R\nMenjabat sebagai Kepala Desa Sumberurip selama kurang dari 5 tahun.\n\n2006 - 2012: M. TAMIN S (periode kedua)\nPada masa kepemimpinan ini desa meraih capaian pembayaran PBB terbaik di Kabupaten Bekasi, serta dibangunnya SMKN 1 Pebayuran.\n\n2012 - 2018: CANDRA IRIANA\nBanyak dilakukan pembangunan rumah tidak layak huni (rutilahu) dan peningkatan di bidang kesehatan.\n\n2018 - 2026: JAJANG SUJAI\nMasa kepemimpinan selama 6 tahun ditambah perpanjangan 2 tahun. Fokus pada peningkatan pelayanan surat-menyurat, program pemutihan surat tanah (PTSL), peningkatan pelayanan kesehatan, pembangunan dan rehabilitasi sarana pendidikan, pengerasan rabat beton jalan lingkungan dan jalan desa, pembangunan jembatan penghubung akses jalan, rehabilitasi sarana MCK, pembangunan TPS di setiap RT, serta rumah tidak layak huni bagi masyarakat berpenghasilan rendah.',
    1,
    1
);

INSERT INTO `halaman_desas` (`judul`, `slug`, `ringkasan`, `konten`, `tampil_di_home`, `urutan`)
VALUES (
    'Kondisi Geografis & Wilayah',
    'kondisi-geografis-wilayah',
    'Letak geografis, luas wilayah, batas desa, serta pembagian dusun dan RT/RW Desa Sumberurip.',
    'LETAK GEOGRAFIS DAN LUAS WILAYAH\n\nDesa Sumberurip merupakan salah satu dari 12 desa dan 1 kelurahan di wilayah Kecamatan Pebayuran, Kabupaten Bekasi, dengan luas wilayah kurang lebih 315 hektar.\n\nBatas-batas wilayah:\n- Sebelah Utara: Sungai Kali Citarum (Kabupaten Karawang)\n- Sebelah Timur: Sungai Kali Citarum (Kabupaten Karawang)\n- Sebelah Selatan: Desa Sumberreja\n- Sebelah Barat: Desa Karang Segar\n\nPEMBAGIAN WILAYAH\n\nWilayah Desa Sumberurip terdiri dari 3 Dusun, 4 RW, dan 9 RT:\n\nDusun 1 (Pamahan) - 1 RW, 3 RT:\n- RT 01 / RW 01, Kp. Pamahan\n- RT 02 / RW 01, Kp. Pamahan\n- RT 03 / RW 01, Kp. Pamahan\n\nDusun 2 (Pamahan) - 1 RW, 2 RT:\n- RT 04 / RW 02, Kp. Pamahan\n- RT 05 / RW 02, Kp. Babakan Kongsi\n\nDusun 3 (Babakan Banten) - 2 RW, 4 RT:\n- RT 06 / RW 03, Kp. Babakan Banten\n- RT 07 / RW 03, Kp. Babakan Banten\n- RT 08 / RW 04, Kp. Babakan Banten\n- RT 09 / RW 04, Kp. Babakan Banten',
    1,
    2
);

-- =========================================================================
-- 3. PERANGKAT DESA (yang jelas jabatannya dari bagan struktur organisasi)
--    Sisanya (Kasi Pemerintahan, Kasi Kesejahteraan, Kasi Pelayanan,
--    Kaur TU Umum, Kaur Keuangan, Kaur Perencanaan, Kepala Dusun I/II/III,
--    Ketua BPD) silakan tambahkan manual lewat admin panel.
-- =========================================================================
INSERT INTO `perangkat_desas` (`nama`, `jabatan`, `urutan`) VALUES
('Jajang Sujai', 'Kepala Desa', 1),
('Samsudin', 'Sekretaris Desa', 2);

-- =========================================================================
-- 4. STATISTIK PENDUDUK (tahun 2026)
-- =========================================================================

-- -- Jenis Kelamin --
INSERT INTO `statistik_penduduks` (`kelompok`, `label`, `jumlah`, `tahun`, `urutan`) VALUES
('jenis_kelamin', 'Laki-laki', 2927, 2026, 1),
('jenis_kelamin', 'Perempuan', 2946, 2026, 2);

-- -- Usia --
INSERT INTO `statistik_penduduks` (`kelompok`, `label`, `jumlah`, `tahun`, `urutan`) VALUES
('usia', '0-5 Tahun', 602, 2026, 1),
('usia', '6-10 Tahun', 400, 2026, 2),
('usia', '11-15 Tahun', 662, 2026, 3),
('usia', '16-20 Tahun', 413, 2026, 4),
('usia', '21-25 Tahun', 703, 2026, 5),
('usia', '26-30 Tahun', 562, 2026, 6),
('usia', '31-35 Tahun', 525, 2026, 7),
('usia', '36-40 Tahun', 480, 2026, 8),
('usia', '41-45 Tahun', 376, 2026, 9),
('usia', '46-50 Tahun', 338, 2026, 10),
('usia', '51-55 Tahun', 306, 2026, 11),
('usia', '56-60 Tahun', 270, 2026, 12),
('usia', '61-65 Tahun', 148, 2026, 13),
('usia', '66-70 Tahun', 42, 2026, 14),
('usia', '71-75 Tahun', 27, 2026, 15),
('usia', 'Di atas 75 Tahun', 19, 2026, 16);

-- -- Mata Pencaharian --
INSERT INTO `statistik_penduduks` (`kelompok`, `label`, `jumlah`, `tahun`, `urutan`) VALUES
('pekerjaan', 'Petani Pemilik Tanah', 687, 2026, 1),
('pekerjaan', 'Buruh Tani', 1346, 2026, 2),
('pekerjaan', 'Pengusaha Dagang', 428, 2026, 3),
('pekerjaan', 'Pengrajin', 27, 2026, 4),
('pekerjaan', 'Pengusaha Angkutan', 62, 2026, 5),
('pekerjaan', 'PNS', 17, 2026, 6),
('pekerjaan', 'TNI', 6, 2026, 7),
('pekerjaan', 'Pensiunan PNS/TNI/POLRI', 6, 2026, 8),
('pekerjaan', 'Peternak', 8, 2026, 9);

-- -- Tingkat Pendidikan --
INSERT INTO `statistik_penduduks` (`kelompok`, `label`, `jumlah`, `tahun`, `urutan`) VALUES
('pendidikan', 'Belum Sekolah', 1981, 2026, 1),
('pendidikan', 'SD/Sederajat', 1720, 2026, 2),
('pendidikan', 'SMP/Sederajat', 1024, 2026, 3),
('pendidikan', 'SMA/Sederajat', 720, 2026, 4),
('pendidikan', 'Perguruan Tinggi', 52, 2026, 5),
('pendidikan', 'Buta Huruf', 376, 2026, 6);

-- -- Agama --
INSERT INTO `statistik_penduduks` (`kelompok`, `label`, `jumlah`, `tahun`, `urutan`) VALUES
('agama', 'Islam', 5831, 2026, 1),
('agama', 'Kristen Protestan & Budha', 42, 2026, 2);

-- =========================================================================
-- 5. FASILITAS DESA (pendidikan, ibadah, kesehatan)
-- =========================================================================
INSERT INTO `fasilitas_desas` (`nama`, `jumlah`, `satuan`, `ikon`, `urutan`) VALUES
('SMK Negeri', 1, 'unit', '🏫', 1),
('SMP Negeri', 1, 'unit', '🏫', 2),
('Madrasah Tsanawiyah Swasta', 1, 'unit', '🏫', 3),
('SD Negeri', 3, 'unit', '🏫', 4),
('MI Swasta', 1, 'unit', '🏫', 5),
('TK Swasta', 2, 'unit', '🏫', 6),
('Pondok Pesantren / Majlis Ta''lim', 8, 'unit', '🕌', 7),
('Masjid Jami', 3, 'unit', '🕌', 8),
('Mushola / Langgar', 12, 'unit', '🕌', 9),
('Madrasah', 2, 'unit', '🕌', 10),
('Posyandu', 5, 'unit', '🏥', 11),
('Puskesmas', 1, 'unit', '🏥', 12);

-- =========================================================================
-- 6. POTENSI EKONOMI DESA (pertanian, peternakan, perdagangan)
-- =========================================================================
INSERT INTO `potensi_ekonomis` (`nama`, `nilai`, `ikon`, `urutan`) VALUES
('Lahan Sawah Padi', '486 Ha', '🌾', 1),
('Ternak Ayam', '7.500 ekor', '🐔', 2),
('Ternak Domba', '400 ekor', '🐑', 3),
('Ternak Sapi', '15 ekor', '🐄', 4),
('Toko / Kios', '118 buah', '🏪', 5),
('Petani Pemilik Sawah', '687 orang', '🧑', 6),
('Buruh Tani', '1.346 orang', '🌾', 7),
('Pengusaha Dagang', '428 orang', '🏪', 8);
