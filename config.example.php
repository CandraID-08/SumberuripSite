<?php
/**
 * config.example.php
 * TEMPLATE kredensial. File ini AMAN di-push ke GitHub (tidak ada rahasia).
 *
 * CARA PAKAI:
 *   1. Copy file ini jadi `config.local.php` (di folder yang sama)
 *   2. Isi nilai-nilai di bawah sesuai environment kamu (lokal/Laragon
 *      atau hosting seperti InfinityFree)
 *   3. Jangan pernah commit config.local.php -- sudah otomatis di-ignore
 *      lewat .gitignore.
 */

// ==== DATABASE ====
// Untuk Laragon/XAMPP lokal, biasanya:
//   DB_HOST -> 'localhost', DB_USER -> 'root', DB_PASS -> ''
// Untuk hosting (InfinityFree/dst), ambil dari panel hosting kamu.
define('DB_HOST', 'localhost');
define('DB_NAME', 'desa_sumberurip_db');
define('DB_USER', 'root');
define('DB_PASS', '');

// ==== EMAIL (SMTP) ====
// Dipakai untuk fitur "Lupa Password". PHP mail() tidak dipakai karena
// sering diblokir di hosting gratisan.
//
// Contoh pakai Gmail:
//   SMTP_HOST -> 'smtp.gmail.com', SMTP_PORT -> 587
//   SMTP_USER -> alamat gmail kamu
//   SMTP_PASS -> App Password 16 digit (BUKAN password akun biasa),
//                buat di https://myaccount.google.com/apppasswords
//
// Contoh pakai Brevo (dulu Sendinblue, gratis 300 email/hari, lebih ramah
// buat hosting gratisan karena tidak butuh App Password Google):
//   SMTP_HOST -> 'smtp-relay.brevo.com', SMTP_PORT -> 587
//   SMTP_USER & SMTP_PASS -> dari dashboard Brevo > SMTP & API
//
// Kalau SMTP_USER dikosongkan, sistem otomatis fallback ke mode "tampilkan
// link di layar" (dev mode) supaya tetap bisa dites tanpa email asli.
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USER', '');
define('SMTP_PASS', '');
define('SMTP_ENCRYPTION', 'tls');
define('SMTP_FROM_EMAIL', '');
