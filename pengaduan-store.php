<?php
require_once __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(route('pengaduan.index'));
}
verify_csrf();

$nama = trim($_POST['nama'] ?? '');
$nomorWhatsapp = trim($_POST['nomor_whatsapp'] ?? '');
$kategori = trim($_POST['kategori'] ?? '');
$judul = trim($_POST['judul'] ?? '');
$isi = trim($_POST['isi'] ?? '');

$errors = [];
if ($nama === '' || mb_strlen($nama) > 255) $errors['nama'] = 'Nama wajib diisi.';
if ($nomorWhatsapp === '' || mb_strlen($nomorWhatsapp) > 20) $errors['nomor_whatsapp'] = 'Nomor WhatsApp wajib diisi.';
if ($kategori === '') $errors['kategori'] = 'Kategori wajib dipilih.';
if ($judul === '' || mb_strlen($judul) > 255) $errors['judul'] = 'Judul wajib diisi.';
if ($isi === '' || mb_strlen($isi) > 1000) $errors['isi'] = 'Isi pengaduan wajib diisi (maks. 1000 karakter).';

if (!empty($errors)) {
    set_errors($errors);
    set_old_input($_POST);
    redirect(route('pengaduan.index'));
}

$fotoPath = null;
if (!empty($_FILES['foto']['name'])) {
    $fotoPath = upload_file($_FILES['foto'], 'pengaduan', ['jpg', 'jpeg', 'png', 'webp']);
}

// generate kode tiket unik: PGD-XXXXXXXX
do {
    $kodeTiket = 'PGD-' . strtoupper(bin2hex(random_bytes(4)));
    $stmt = $pdo->prepare('SELECT COUNT(*) c FROM pengaduans WHERE kode_tiket = ?');
    $stmt->execute([$kodeTiket]);
} while ((int) $stmt->fetch()->c > 0);

$userId = is_logged_in() ? current_user()->id : null;

$stmt = $pdo->prepare('INSERT INTO pengaduans (kode_tiket, nama, nomor_whatsapp, user_id, kategori, judul, isi, foto, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
$stmt->execute([$kodeTiket, $nama, $nomorWhatsapp, $userId, $kategori, $judul, $isi, $fotoPath, 'diterima']);

flash('success', 'Pengaduan berhasil dikirim. Simpan kode tiket kamu untuk cek status.');
redirect(route('pengaduan.berhasil', $kodeTiket));
