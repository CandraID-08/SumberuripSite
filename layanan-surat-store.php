<?php
require_once __DIR__ . '/config.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(route('layanan-surat.index'));
}
verify_csrf();

$jenisSurat = trim($_POST['jenis_surat'] ?? '');
$keperluan = trim($_POST['keperluan'] ?? '');
$nik = trim($_POST['nik'] ?? '');
$nomorWhatsapp = trim($_POST['nomor_whatsapp'] ?? '');

$errors = [];
if ($jenisSurat === '' || mb_strlen($jenisSurat) > 255) $errors['jenis_surat'] = 'Jenis surat wajib dipilih.';
if ($keperluan === '' || mb_strlen($keperluan) > 1000) $errors['keperluan'] = 'Keperluan wajib diisi.';
if ($nomorWhatsapp === '' || mb_strlen($nomorWhatsapp) > 20) $errors['nomor_whatsapp'] = 'Nomor WhatsApp wajib diisi.';
if ($nik !== '' && mb_strlen($nik) > 20) $errors['nik'] = 'NIK tidak valid.';

if (!empty($errors)) {
    set_errors($errors);
    set_old_input($_POST);
    redirect(route('layanan-surat.index'));
}

$lampiranPath = null;
if (!empty($_FILES['lampiran']['name'])) {
    $lampiranPath = upload_file($_FILES['lampiran'], 'lampiran-surat', ['jpg', 'jpeg', 'png', 'pdf']);
}

$stmt = $pdo->prepare('INSERT INTO layanan_surats (user_id, jenis_surat, keperluan, nik, nomor_whatsapp, lampiran, status) VALUES (?, ?, ?, ?, ?, ?, ?)');
$stmt->execute([current_user()->id, $jenisSurat, $keperluan, $nik ?: null, $nomorWhatsapp, $lampiranPath, 'diajukan']);

flash('success', 'Pengajuan surat berhasil dikirim, silakan pantau statusnya di halaman ini.');
redirect(route('layanan-surat.index'));
