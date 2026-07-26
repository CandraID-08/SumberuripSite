<?php
/**
 * config.php
 * Konfigurasi dasar aplikasi: koneksi database, session, dan semua fungsi
 * helper (pengganti fungsi bawaan Laravel: route(), asset(), old(), dst).
 *
 * WAJIB di-include paling atas di setiap file PHP.
 */

// ==== KONFIGURASI DATABASE & SMTP (kredensial asli) ====
// Kredensial database & email TIDAK disimpan langsung di file ini supaya
// aman di-push ke Git (walau repo private, tetap best practice). Kredensial
// asli ada di `config.local.php` (di-gitignore, tidak ikut ke-push).
//
// CARA SETUP (sekali aja per environment):
//   1. Copy config.example.php -> config.local.php
//   2. Isi config.local.php dengan kredensial asli kamu
//   3. Selesai, config.php otomatis load dari situ
//
// Kalau config.local.php belum ada, kasih pesan error yang jelas daripada
// error PDO yang membingungkan.
if (!file_exists(__DIR__ . '/config.local.php')) {
    die(
        'File <code>config.local.php</code> belum ada. ' .
        'Copy <code>config.example.php</code> jadi <code>config.local.php</code>, ' .
        'lalu isi kredensial database & SMTP kamu di situ.'
    );
}
require __DIR__ . '/config.local.php';
define('DB_CHARSET', 'utf8mb4');

// Base URL folder aplikasi ini (dipakai buat asset() & url()). Dihitung dari
// lokasi FISIK config.php (root aplikasi) relatif terhadap document root
// web server -- BUKAN dari file yang sedang jalan -- supaya tetap benar
// walau config.php di-include dari admin/edit.php atau admin/actions/*.php
// yang lokasinya lebih dalam.
$__docRoot = isset($_SERVER['DOCUMENT_ROOT']) && $_SERVER['DOCUMENT_ROOT'] !== ''
    ? str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT']))
    : '';
$__appRoot = str_replace('\\', '/', __DIR__);

if ($__docRoot !== '' && str_starts_with($__appRoot, $__docRoot)) {
    $__baseUrl = substr($__appRoot, strlen($__docRoot));
} else {
    // Fallback (misal PHP built-in server tanpa DOCUMENT_ROOT yang cocok):
    // tebak dari folder tempat index.php diakses pertama kali di root app.
    $__baseUrl = '';
}
define('BASE_URL', rtrim($__baseUrl, '/'));
unset($__docRoot, $__appRoot, $__baseUrl);

define('APP_NAME', 'Desa Sumberurip');

// ==== KONFIGURASI EMAIL (SMTP) ====
// Nilai SMTP_HOST, SMTP_PORT, SMTP_USER, SMTP_PASS, SMTP_ENCRYPTION,
// SMTP_FROM_EMAIL sudah didefinisikan lewat config.local.php di atas.
// Dipakai untuk kirim email reset password lewat includes/mailer.php.
// PHP mail() TIDAK dipakai karena diblokir di hosting gratisan (mis. InfinityFree).
//
// Kalau SMTP_USER dikosongkan di config.local.php, sistem otomatis fallback
// ke mode "tampilkan link di layar" (dev mode) supaya tetap bisa dites
// tanpa email asli.
define('SMTP_FROM_NAME', APP_NAME);

// ==== KONEKSI PDO ====
try {
    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        // FETCH_OBJ dipilih supaya view (hasil konversi dari Blade) yang
        // menulis $item->field (gaya Eloquent) tetap jalan tanpa diubah manual.
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (PDOException $e) {
    die('Koneksi database gagal: ' . htmlspecialchars($e->getMessage()) .
        '<br>Pastikan database "' . DB_NAME . '" sudah dibuat di phpMyAdmin dan kredensial di config.php sudah benar.');
}

// ==== SESSION ====
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ==== ERROR REPORTING (matikan di production!) ====
// ==== ERROR REPORTING ====
// PENTING: display_errors DIMATIKAN (0) supaya detail teknis error PHP
// (path server, query SQL, dll) tidak bocor ke pengunjung publik.
// Error tetap dicatat ke file log server, hanya tidak ditampilkan di layar.
// Kalau lagi development/debug di lokal dan butuh lihat error langsung,
// boleh sementara ganti ke 1 -- tapi WAJIB balikin ke 0 sebelum publish.
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

date_default_timezone_set('Asia/Jakarta');

// =========================================================================
// ====  ROUTE MAP  ========================================================
// =========================================================================
// Peta nama route (gaya Laravel) ke file fisik, biar view lama (hasil
// konversi Blade) tetap bisa pakai route('nama.route') tanpa diubah manual
// satu-satu.
$GLOBALS['ROUTES'] = [
    'welcome' => 'index.php',
    'kontak.kirim' => 'kontak-kirim.php',
    'halaman.show' => 'halaman.php',
    'berita.show' => 'berita.php',
    'fasilitas.index' => 'fasilitas.php',
    'struktur.index' => 'struktur.php',
    'pengaduan.index' => 'pengaduan.php',
    'pengaduan.store' => 'pengaduan-store.php',
    'pengaduan.berhasil' => 'pengaduan-berhasil.php',
    'pengaduan.cek' => 'cek-pengaduan.php',
    'pengaduan.cek.proses' => 'cek-pengaduan-proses.php',
    'pengaduan.status' => 'pengaduan-status.php',
    'apbdes.index' => 'apbdes.php',
    'statistik.index' => 'statistik-penduduk.php',
    'layanan-surat.index' => 'layanan-surat.php',
    'layanan-surat.store' => 'layanan-surat-store.php',
    'sitemap' => 'sitemap.php',

    'login' => 'login.php',
    'login.submit' => 'login-submit.php',
    'register' => 'register.php',
    'register.submit' => 'register-submit.php',
    'logout' => 'logout.php',
    'lupa-password' => 'lupa-password.php',
    'lupa-password.submit' => 'lupa-password-submit.php',
    'reset-password' => 'reset-password.php',
    'reset-password.submit' => 'reset-password-submit.php',
    'komentar.store' => 'komentar-store.php',

    'admin.edit' => 'admin/edit.php',
    'admin.profil.update' => 'admin/actions/profil.php',
    'admin.perangkat.store' => 'admin/actions/perangkat.php',
    'admin.perangkat.update' => 'admin/actions/perangkat.php',
    'admin.perangkat.destroy' => 'admin/actions/perangkat.php',
    'admin.struktur.store' => 'admin/actions/struktur.php',
    'admin.struktur.update' => 'admin/actions/struktur.php',
    'admin.struktur.destroy' => 'admin/actions/struktur.php',
    'admin.berita.store' => 'admin/actions/berita.php',
    'admin.berita.update' => 'admin/actions/berita.php',
    'admin.berita.destroy' => 'admin/actions/berita.php',
    'admin.galeri.store' => 'admin/actions/galeri.php',
    'admin.galeri.destroy' => 'admin/actions/galeri.php',
    'admin.halaman.store' => 'admin/actions/halaman.php',
    'admin.halaman.update' => 'admin/actions/halaman.php',
    'admin.halaman.destroy' => 'admin/actions/halaman.php',
    'admin.pengaduan.update' => 'admin/actions/pengaduan.php',
    'admin.pengaduan.destroy' => 'admin/actions/pengaduan.php',
    'admin.apbdes.store' => 'admin/actions/apbdes.php',
    'admin.apbdes.update' => 'admin/actions/apbdes.php',
    'admin.apbdes.destroy' => 'admin/actions/apbdes.php',
    'admin.statistik.store' => 'admin/actions/statistik.php',
    'admin.statistik.update' => 'admin/actions/statistik.php',
    'admin.statistik.destroy' => 'admin/actions/statistik.php',
    'admin.layanan-surat.update' => 'admin/actions/layanan-surat.php',
    'admin.layanan-surat.destroy' => 'admin/actions/layanan-surat.php',
    'admin.fasilitas.store' => 'admin/actions/fasilitas.php',
    'admin.fasilitas.update' => 'admin/actions/fasilitas.php',
    'admin.fasilitas.destroy' => 'admin/actions/fasilitas.php',
    'admin.potensi.store' => 'admin/actions/potensi.php',
    'admin.potensi.update' => 'admin/actions/potensi.php',
    'admin.potensi.destroy' => 'admin/actions/potensi.php',
    'admin.pesan.destroy' => 'admin/actions/pesan.php',
];

/**
 * route('nama.route', $id atau ['id' => x, 'slug' => y, ...])
 * Menghasilkan URL relatif ke file PHP tujuan, dengan query string kalau
 * ada parameter (id/slug/kodeTiket).
 */
function route(string $name, $params = null): string
{
    $path = $GLOBALS['ROUTES'][$name] ?? '#';
    $url = BASE_URL . '/' . $path;

    if ($params === null) {
        return $url;
    }

    if (is_array($params)) {
        $query = http_build_query($params);
        return $url . ($query ? '?' . $query : '');
    }

    // Objek hasil fetch (gaya Eloquent model-binding di Blade lama): pakai ->id
    if (is_object($params)) {
        $id = $params->id ?? null;
        return $id !== null ? $url . '?id=' . urlencode((string) $id) : $url;
    }

    // Scalar: bisa berupa id numerik atau slug/kode string
    if (is_numeric($params)) {
        return $url . '?id=' . urlencode((string) $params);
    }

    return $url . '?slug=' . urlencode((string) $params);
}

/** Pengganti asset() Laravel: path relatif ke file statis (gambar, css, dst) */
function asset(string $path): string
{
    return BASE_URL . '/' . ltrim($path, '/');
}

/** Pengganti url() Laravel */
function app_url(string $path = ''): string
{
    return BASE_URL . '/' . ltrim($path, '/');
}

/** Alias supaya pemanggilan url() gaya Laravel yang belum sempat dikonversi tetap jalan */
function url(string $path = ''): string
{
    return app_url($path);
}

function absolute_url(string $path): string
{
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    return $scheme . '://' . $host . '/' . ltrim($path, '/');
}

/** Pengganti config('app.name') sederhana */
function app_config(string $key)
{
    if ($key === 'app.name') {
        return APP_NAME;
    }
    return null;
}

// ==== CSRF SEDERHANA ====
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function csrf_field(): string
{
    return '<input type="hidden" name="_token" value="' . htmlspecialchars($_SESSION['csrf_token']) . '">';
}

function csrf_token(): string
{
    return $_SESSION['csrf_token'];
}

function verify_csrf(): void
{
    $token = $_POST['_token'] ?? '';
    if (!$token || !hash_equals($_SESSION['csrf_token'], $token)) {
        http_response_code(419);
        die('Sesi kadaluarsa (CSRF token tidak valid). Silakan kembali dan coba lagi.');
    }
}

/** Pengganti @method('PUT')/@method('DELETE') Blade -> hidden field _method */
function method_field(string $method): string
{
    return '<input type="hidden" name="_method" value="' . htmlspecialchars($method) . '">';
}

/** Baca override method dari form (dipakai di file admin/actions/*.php) */
function request_method(): string
{
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && !empty($_POST['_method'])) {
        return strtoupper($_POST['_method']);
    }
    return $_SERVER['REQUEST_METHOD'] ?? 'GET';
}

// ==== OLD INPUT (form re-fill setelah validasi gagal) ====
function old(string $key, $default = '')
{
    if (isset($_SESSION['_old_input'][$key])) {
        return $_SESSION['_old_input'][$key];
    }
    return $default;
}

function set_old_input(array $data): void
{
    $_SESSION['_old_input'] = $data;
}

function clear_old_input(): void
{
    unset($_SESSION['_old_input']);
}

// ==== FLASH MESSAGES (session('success') / session('error') di Blade) ====
function flash(string $key, string $message): void
{
    $_SESSION['_flash'][$key] = $message;
}

/**
 * Dipanggil dari view: session('success'). Sengaja TIDAK langsung menghapus
 * pesan (supaya aman dipanggil berkali-kali dalam satu halaman, misal di
 * @if dan {{ }} yang sama). Pesan flash baru benar-benar dibersihkan di
 * akhir request lewat register_shutdown_function di bawah.
 */
function session_flash(string $key)
{
    return $_SESSION['_flash'][$key] ?? null;
}

// Alias supaya hasil konversi otomatis dari Blade (session('success')) tetap jalan
function session(string $key)
{
    return session_flash($key);
}

register_shutdown_function(function () {
    $_SESSION['_flash'] = [];
});

// ==== VALIDATION ERRORS (@error di Blade) ====
function set_errors(array $errors): void
{
    $_SESSION['_errors'] = $errors;
}

function flash_error(string $field)
{
    if (isset($_SESSION['_errors_show'][$field])) {
        return $_SESSION['_errors_show'][$field];
    }
    return null;
}

// Ambil & bersihkan error dari session di awal request GET (setelah redirect)
if (empty($_SESSION['_errors_consumed'])) {
    $_SESSION['_errors_show'] = $_SESSION['_errors'] ?? [];
    unset($_SESSION['_errors']);
}

// ==== PENGGANTI $errors->any()/first()/all() (MessageBag Laravel) ====
function errors_any(): bool
{
    return !empty($_SESSION['_errors_show']);
}

function errors_first(): string
{
    $all = $_SESSION['_errors_show'] ?? [];
    if (empty($all)) {
        return '';
    }
    return reset($all);
}

function errors_all(): array
{
    return array_values($_SESSION['_errors_show'] ?? []);
}

// ==== AUTH SEDERHANA ====
function is_logged_in(): bool
{
    return !empty($_SESSION['user_id']);
}

function current_user(): ?object
{
    global $pdo;
    if (!is_logged_in()) {
        return null;
    }
    static $cached = null;
    if ($cached !== null) {
        return $cached;
    }
    $stmt = $pdo->prepare('SELECT * FROM users WHERE id = ?');
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();
    $cached = $user ?: null;
    return $cached;
}

function is_admin(): bool
{
    $u = current_user();
    return $u && $u->role === 'admin';
}

function require_login(): void
{
    if (!is_logged_in()) {
        header('Location: ' . route('login'));
        exit;
    }
}

function require_admin(): void
{
    require_login();
    if (!is_admin()) {
        http_response_code(403);
        die('Kamu tidak punya akses ke halaman ini.');
    }
}

// ==== UPLOAD FILE HELPER ====
function upload_file(array $file, string $prefix, array $allowedExt = ['jpg', 'jpeg', 'png', 'webp']): ?string
{
    if (empty($file['name']) || $file['error'] !== UPLOAD_ERR_OK) {
        return null;
    }
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowedExt, true)) {
        return null;
    }
    $filename = $prefix . '-' . time() . '-' . substr(bin2hex(random_bytes(4)), 0, 6) . '.' . $ext;
    $dest = __DIR__ . '/uploads/' . $filename;
    if (!is_dir(__DIR__ . '/uploads')) {
        mkdir(__DIR__ . '/uploads', 0755, true);
    }
    if (move_uploaded_file($file['tmp_name'], $dest)) {
        return 'uploads/' . $filename;
    }
    return null;
}

/** Pengganti Str::slug() Laravel */
function str_slug(string $text): string
{
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9]+/', '-', $text);
    return trim($text, '-');
}

/** Pengganti Str::limit() Laravel */
function str_limit(string $text, int $limit = 100, string $end = '...'): string
{
    $text = strip_tags($text);
    if (mb_strlen($text) <= $limit) {
        return $text;
    }
    return rtrim(mb_substr($text, 0, $limit)) . $end;
}

/** Pengganti sederhana Carbon ->diffForHumans(), menerima string tanggal MySQL */
function time_ago($datetime): string
{
    $timestamp = is_string($datetime) ? strtotime($datetime) : (int) $datetime;
    $diff = time() - $timestamp;
    if ($diff < 60) return 'baru saja';
    if ($diff < 3600) return floor($diff / 60) . ' menit yang lalu';
    if ($diff < 86400) return floor($diff / 3600) . ' jam yang lalu';
    if ($diff < 2592000) return floor($diff / 86400) . ' hari yang lalu';
    if ($diff < 31536000) return floor($diff / 2592000) . ' bulan yang lalu';
    return floor($diff / 31536000) . ' tahun yang lalu';
}

function count_where(array $items, string $field, $value): int
{
    $n = 0;
    foreach ($items as $item) {
        if ((is_object($item) ? ($item->$field ?? null) : ($item[$field] ?? null)) === $value) {
            $n++;
        }
    }
    return $n;
}

function format_rupiah($angka): string
{
    return 'Rp ' . number_format((float) $angka, 0, ',', '.');
}

/**
 * Pengganti ->format() Carbon untuk string tanggal biasa dari database.
 * Dipakai untuk format yang TIDAK butuh nama bulan Indonesia (mis. 'Y-m-d').
 */
function fmt_tanggal($dateString, string $format): string
{
    if (empty($dateString)) {
        return '-';
    }
    $ts = is_numeric($dateString) ? (int) $dateString : strtotime((string) $dateString);
    if ($ts === false) {
        return '-';
    }
    return date($format, $ts);
}

/**
 * Pengganti ->translatedFormat() Carbon (nama bulan berbahasa Indonesia).
 * Mendukung token: d, j, m, n, Y, y, H, i, s, F (nama bulan panjang ID), M (nama bulan pendek ID).
 */
function fmt_tanggal_indo($dateString, string $format): string
{
    if (empty($dateString)) {
        return '-';
    }
    $ts = is_numeric($dateString) ? (int) $dateString : strtotime((string) $dateString);
    if ($ts === false) {
        return '-';
    }
    $bulanPanjang = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    $bulanPendek = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    $bulanKe = (int) date('n', $ts);

    $result = '';
    $len = strlen($format);
    for ($i = 0; $i < $len; $i++) {
        $char = $format[$i];
        if ($char === 'F') {
            $result .= $bulanPanjang[$bulanKe];
        } elseif ($char === 'M') {
            $result .= $bulanPendek[$bulanKe];
        } elseif ($char === '\\' && $i + 1 < $len) {
            $result .= $format[++$i];
        } else {
            $result .= date($char, $ts);
        }
    }
    return $result;
}

/** Objek request() minimal, pengganti request() Laravel (dipakai untuk ->url() saat ini) */
function request(): object
{
    static $req = null;
    if ($req === null) {
        $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        $uri = $_SERVER['REQUEST_URI'] ?? '/';
        $fullUrl = $scheme . '://' . $host . $uri;
        $req = new class($fullUrl) {
            private string $fullUrl;
            public function __construct(string $fullUrl) { $this->fullUrl = $fullUrl; }
            public function url(): string { return $this->fullUrl; }
        };
    }
    return $req;
}

/** Pengganti Auth facade Laravel: auth()->user(), auth()->user()->isAdmin(), auth()->check() */
function auth(): object
{
    static $authObj = null;
    if ($authObj === null) {
        $authObj = new class {
            public function user(): ?object
            {
                $u = current_user();
                if ($u === null) {
                    return null;
                }
                return new class($u) {
                    private object $data;
                    public function __construct(object $data) { $this->data = $data; }
                    public function __get($name) { return $this->data->$name ?? null; }
                    public function __isset($name) { return isset($this->data->$name); }
                    public function isAdmin(): bool { return ($this->data->role ?? null) === 'admin'; }
                };
            }
            public function check(): bool { return is_logged_in(); }
        };
    }
    return $authObj;
}

/** Pengganti ->first() Collection Laravel untuk array PHP biasa */
function arr_first(array $arr)
{
    foreach ($arr as $item) {
        return $item;
    }
    return null;
}

function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}
