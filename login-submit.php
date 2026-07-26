<?php
require_once __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(route('login'));
}
verify_csrf();

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

$stmt = $pdo->prepare('SELECT * FROM users WHERE email = ?');
$stmt->execute([$email]);
$user = $stmt->fetch();

if (!$user || !password_verify($password, $user->password)) {
    set_errors(['email' => 'Email atau password salah.']);
    set_old_input(['email' => $email]);
    redirect(route('login'));
}

// regenerasi session id, cegah session fixation
session_regenerate_id(true);
$_SESSION['user_id'] = $user->id;

redirect($user->role === 'admin' ? route('admin.edit') : route('welcome'));
