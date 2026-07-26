# Website Desa Sumberurip — Versi PHP Murni

Hasil konversi dari project Laravel ke PHP native (PDO + MySQL), tanpa
framework. Semua fitur dari versi Laravel sudah dipindahkan: profil desa,
berita, galeri, halaman statis, APBDes, statistik penduduk, layanan surat
online, pengaduan warga (sistem tiket), buku tamu/komentar, login & daftar
warga, dan panel admin lengkap.

## 1. Setup Database

1. Buka phpMyAdmin, pastikan database **`desa_sumberurip_db`** sudah ada
   (kamu sudah punya ini).
2. Klik database tsb > tab **Import** > pilih file `database.sql` yang ada
   di folder ini > klik **Go**.
   - Ini akan membuat tabel-tabel baru (users, profil_desas, beritas, dst).
     Tabel lama dari versi project sebelumnya (kalau ada, misal
     `admin_users`, `struktur_organisasi`) TIDAK diutak-atik / tidak akan
     bentrok karena nama tabelnya beda. Hapus manual kalau memang sudah
     tidak dipakai.
3. Import otomatis membuat 1 akun admin default:
   - Email: `admin@sumberurip.desa.id`
   - Password: `admin123`
   - **Segera login dan ganti password ini** (lewat halaman admin, atau
     langsung update tabel `users` di phpMyAdmin kalau perlu).

## 2. Konfigurasi Koneksi

Kredensial database & SMTP **tidak** ada langsung di `config.php` (biar aman
kalau repo ini di-push ke GitHub), tapi ada di file terpisah
`config.local.php` yang di-gitignore.

**Setup sekali aja** (tiap kali clone di laptop baru / laptop partner KKN):

1. Copy `config.example.php` jadi `config.local.php`:
   ```
   cp config.example.php config.local.php
   ```
   (di Windows tinggal duplikat file lewat File Explorer terus rename)
2. Buka `config.local.php`, isi kredensial database & SMTP yang asli:
   ```php
   define('DB_HOST', 'localhost');   // atau host InfinityFree kalau di server
   define('DB_NAME', 'desa_sumberurip_db');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   ```
3. Simpan. `config.php` otomatis load dari `config.local.php` ini.

> ⚠️ **Jangan pernah commit/push `config.local.php`** ke GitHub walaupun
> repo-nya private -- kalau suatu saat repo di-fork, diubah jadi public,
> atau ada orang lain yang diundang kolaborator, kredensial database &
> App Password Gmail bisa langsung kebaca dari situ.

## 3. Jalankan

- **Laragon/XAMPP**: taruh folder ini di `www/` atau `htdocs/`, lalu akses
  lewat `http://localhost/desa-php/` (sesuaikan nama folder).
- **PHP built-in server** (buat testing cepat):
  ```
  php -S localhost:8000
  ```
  lalu buka `http://localhost:8000/`.

Semua routing pakai query string (`?slug=...`, `?id=...`, `?tab=...`) jadi
**tidak butuh** `.htaccess`/mod_rewrite apa pun — langsung jalan di server
mana saja yang bisa jalanin PHP + MySQL.

## 4. Struktur Folder

```
index.php              - beranda
login.php / register.php / logout.php
halaman.php             - konten statis (?slug=...)
berita.php              - detail berita (?slug=...)
fasilitas.php, apbdes.php, statistik-penduduk.php
pengaduan.php + pengaduan-store.php + pengaduan-berhasil.php
cek-pengaduan.php + cek-pengaduan-proses.php + pengaduan-status.php
layanan-surat.php + layanan-surat-store.php
komentar-store.php, kontak-kirim.php, sitemap.php
config.php              - koneksi DB & semua helper (WAJIB di-include tiap file)
config.local.php        - kredensial ASLI (di-gitignore, JANGAN di-push)
config.example.php      - template kredensial (aman di-push, kosong)
database.sql            - skema + seed data
admin/edit.php           - panel admin (semua tab: profil, berita, dst)
admin/actions/*.php      - handler simpan/edit/hapus tiap modul admin
assets/app.css, app.js   - hasil build Tailwind dari project Laravel
uploads/                 - folder upload gambar/lampiran (writable!)
```

## 5. Catatan Keamanan (baca sebelum deploy ke server publik)

- **Set `display_errors` ke `0`** di `config.php` sebelum go-live (baris
  `ini_set('display_errors', 1)`), supaya pesan error PHP tidak bocor ke
  publik.
- Pastikan folder `uploads/` bisa ditulis web server (`chmod 755` atau
  `775`), tapi **tidak bisa dieksekusi sebagai PHP** — kalau hosting kamu
  mendukung, tambahkan file `.htaccess` di dalam `uploads/` berisi:
  ```
  php_flag engine off
  ```
- Ganti password admin default (`admin123`) sesegera mungkin.
- Beberapa teks yang ditampilkan langsung dari input pengguna (isi
  pengaduan, komentar, pesan kontak) saat ini ditampilkan apa adanya tanpa
  `htmlspecialchars()` di sejumlah tempat — kalau website ini akan dipakai
  publik luas, sebaiknya tambahkan escaping HTML di titik-titik tsb untuk
  jaga-jaga dari XSS. Beri tahu saya kalau mau saya rapikan bagian ini.

## 6. Push ke GitHub

Repo ini private buat berdua (kamu & partner KKN), tapi tetap ikuti langkah
ini biar kredensial asli nggak ikut ke-push:

1. **Cek dulu sebelum commit pertama** — pastikan `config.local.php` BELUM
   pernah ke-add ke git (harusnya otomatis di-skip karena ada di
   `.gitignore`). Cek dengan:
   ```
   git status
   ```
   Kalau `config.local.php` muncul di daftar "Untracked files" itu normal
   & aman (artinya memang belum di-track). Kalau dia muncul di bagian yang
   mau di-commit, STOP — berarti `.gitignore` belum kebaca, jangan lanjut
   commit dulu.

2. Init & push seperti biasa:
   ```
   git init
   git add .
   git commit -m "Initial commit"
   git branch -M main
   git remote add origin <url-repo-kamu>
   git push -u origin main
   ```

3. Partner KKN kamu yang mau clone: setelah `git clone`, dia harus jalanin
   langkah di bagian **2. Konfigurasi Koneksi** di atas (copy
   `config.example.php` -> `config.local.php`, isi kredensial) karena
   `config.local.php` memang sengaja nggak ikut ke-clone.

4. Folder `uploads/` isinya file upload (foto berita, galeri, lampiran
   surat) juga sengaja di-gitignore karena itu data runtime, bukan source
   code — jadi setelah clone folder itu baru berisi `.htaccess` doang.
   Itu normal, nanti keisi lagi otomatis pas upload dari admin panel.

> Kalau ternyata `config.local.php` sudah kepalanjur ke-push sebelum baca
> ini, langkahnya: (1) ganti App Password Gmail di
> https://myaccount.google.com/apppasswords — revoke yang lama, buat baru;
> (2) kalau bisa, ganti juga password database di panel InfinityFree;
> (3) baru update `config.local.php` lokal dengan kredensial baru itu.
