<?php
require_once __DIR__ . '/config.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(route('welcome'));
}
verify_csrf();

$user = current_user();

$stmt = $pdo->prepare('SELECT COUNT(*) c FROM komentars WHERE user_id = ?');
$stmt->execute([$user->id]);
if ((int) $stmt->fetch()->c > 0) {
    flash('error', 'Kamu sudah pernah mengirim komentar sebelumnya.');
    redirect(route('welcome') . '#komentar');
}

$isi = trim($_POST['isi'] ?? '');
if ($isi === '' || mb_strlen($isi) > 500) {
    set_errors(['isi' => 'Komentar wajib diisi (maks. 500 karakter).']);
    redirect(route('welcome') . '#komentar');
}

$stmt = $pdo->prepare('INSERT INTO komentars (user_id, isi) VALUES (?, ?)');
$stmt->execute([$user->id, $isi]);

flash('success', 'Komentar berhasil dikirim, terima kasih!');
redirect(route('welcome') . '#komentar');
