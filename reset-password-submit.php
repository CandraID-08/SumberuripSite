<?php
require_once __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(route('lupa-password'));
}
verify_csrf();

$token = $_POST['token'] ?? '';
$password = $_POST['password'] ?? '';
$passwordConfirm = $_POST['password_confirmation'] ?? '';

$stmt = $pdo->prepare('SELECT * FROM users WHERE reset_token = ?');
$stmt->execute([$token]);
$user = $stmt->fetch();

if (!$user || !$user->reset_token_expires || strtotime($user->reset_token_expires) <= time()) {
    flash('error', 'Link reset password tidak valid atau sudah kedaluwarsa.');
    redirect(route('lupa-password'));
}

$errors = [];
if (mb_strlen($password) < 8) {
    $errors['password'] = 'Password minimal 8 karakter.';
} elseif ($password !== $passwordConfirm) {
    $errors['password'] = 'Konfirmasi password tidak cocok.';
}

if (!empty($errors)) {
    set_errors($errors);
    redirect(route('reset-password') . '?token=' . urlencode($token));
}

$hash = password_hash($password, PASSWORD_BCRYPT);
$stmt = $pdo->prepare('UPDATE users SET password = ?, reset_token = NULL, reset_token_expires = NULL WHERE id = ?');
$stmt->execute([$hash, $user->id]);

flash('success', 'Password berhasil diubah. Silakan login dengan password baru kamu.');
redirect(route('login'));
