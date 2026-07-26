<?php
require_once __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(route('welcome'));
}
verify_csrf();

$nama = trim($_POST['nama'] ?? '');
$email = trim($_POST['email'] ?? '');
$pesan = trim($_POST['pesan'] ?? '');

$errors = [];
if ($nama === '' || mb_strlen($nama) > 255) {
    $errors['nama'] = 'Nama wajib diisi.';
}
if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'Email tidak valid.';
}
if ($pesan === '' || mb_strlen($pesan) > 2000) {
    $errors['pesan'] = 'Pesan wajib diisi (maks. 2000 karakter).';
}

if (!empty($errors)) {
    set_errors($errors);
    set_old_input($_POST);
    redirect(route('welcome') . '#kontak');
}

$stmt = $pdo->prepare('INSERT INTO pesans (nama, email, pesan, sudah_dibaca) VALUES (?, ?, ?, 0)');
$stmt->execute([$nama, $email, $pesan]);

flash('success', 'Pesan berhasil dikirim, terima kasih!');
redirect(route('welcome') . '#kontak');
