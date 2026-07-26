<?php
require_once __DIR__ . '/config.php';
if (is_logged_in()) {
    redirect(is_admin() ? route('admin.edit') : route('welcome'));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Desa Sumberurip</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="bg-green-900 min-h-screen flex items-center justify-center px-4">
    <div class="bg-white rounded-2xl shadow-lg w-full max-w-sm p-8">
        <div class="text-center mb-6">
            <div class="w-14 h-14 rounded-full flex items-center justify-center mx-auto mb-3 overflow-hidden">
                <img src="<?= asset('images/logo-desa.png') ?>" alt="Logo Desa" class="w-full h-full object-cover">
            </div>
            <h1 class="text-lg font-bold text-gray-800">Login</h1>
            <p class="text-xs text-gray-500">Desa Sumberurip</p>
        </div>

        <?php if (errors_any()): ?>
            <div class="mb-4 bg-red-100 text-red-700 text-sm rounded-lg px-4 py-3">
                <?= errors_first() ?>
            </div>
        <?php endif; ?>

        <?php if (session('success')): ?>
            <div class="mb-4 bg-green-100 text-green-800 text-sm rounded-lg px-4 py-3">
                <?= session('success') ?>
            </div>
        <?php endif; ?>
        <?php if (session('error')): ?>
            <div class="mb-4 bg-yellow-100 text-yellow-800 text-sm rounded-lg px-4 py-3">
                <?= session('error') ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="<?= route('login.submit') ?>" class="space-y-4">
            <?= csrf_field() ?>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input type="email" name="email" value="<?= old('email') ?>" required autofocus
                    class="w-full border border-gray-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                <input type="password" name="password" required
                    class="w-full border border-gray-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
            </div>
            <div class="flex items-center justify-between">
                <label class="flex items-center gap-2 text-sm text-gray-600">
                    <input type="checkbox" name="remember"> Ingat saya
                </label>
                <a href="<?= route('lupa-password') ?>" class="text-sm text-green-700 hover:underline">Lupa password?</a>
            </div>
            <button type="submit" class="w-full bg-green-700 text-white font-semibold py-2.5 rounded-lg hover:bg-green-800 transition">
                Masuk
            </button>
        </form>

        <p class="text-center text-sm text-gray-500 mt-5">
            Belum punya akun? <a href="<?= route('register') ?>" class="text-green-700 font-semibold hover:underline">Daftar di sini</a>
        </p>
        <p class="text-center text-xs mt-3">
            <a href="<?= route('welcome') ?>" class="text-gray-400 hover:text-gray-600">&larr; Kembali ke website</a>
        </p>
    </div>
</body>
</html>
