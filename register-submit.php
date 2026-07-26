<?php
require_once __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(route('register'));
}
verify_csrf();

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$passwordConfirm = $_POST['password_confirmation'] ?? '';

$errors = [];
if ($name === '' || mb_strlen($name) > 255) {
    $errors['name'] = 'Nama wajib diisi.';
}
if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 255) {
    $errors['email'] = 'Email tidak valid.';
} else {
    $stmt = $pdo->prepare('SELECT COUNT(*) c FROM users WHERE email = ?');
    $stmt->execute([$email]);
    if ((int) $stmt->fetch()->c > 0) {
        $errors['email'] = 'Email sudah terdaftar.';
    }
}
if (mb_strlen($password) < 8) {
    $errors['password'] = 'Password minimal 8 karakter.';
} elseif ($password !== $passwordConfirm) {
    $errors['password'] = 'Konfirmasi password tidak cocok.';
}

if (!empty($errors)) {
    set_errors($errors);
    set_old_input(['name' => $name, 'email' => $email]);
    redirect(route('register'));
}

$hash = password_hash($password, PASSWORD_BCRYPT);
$stmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'warga')");
$stmt->execute([$name, $email, $hash]);

$userId = (int) $pdo->lastInsertId();
session_regenerate_id(true);
$_SESSION['user_id'] = $userId;

flash('success', 'Pendaftaran berhasil, selamat datang!');
redirect(route('welcome'));
