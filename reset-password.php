<?php
require_once __DIR__ . '/config.php';

$token = $_GET['token'] ?? '';

$valid = false;
if ($token !== '') {
    $stmt = $pdo->prepare('SELECT * FROM users WHERE reset_token = ?');
    $stmt->execute([$token]);
    $user = $stmt->fetch();
    if ($user && $user->reset_token_expires && strtotime($user->reset_token_expires) > time()) {
        $valid = true;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reset Password - Desa Sumberurip</title>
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
            <h1 class="text-lg font-bold text-gray-800">Atur Ulang Password</h1>
        </div>

        <?php if (!$valid): ?>
            <div class="bg-red-100 text-red-700 text-sm rounded-lg px-4 py-3 mb-4">
                Link reset password tidak valid atau sudah kedaluwarsa. Silakan minta link baru.
            </div>
            <a href="<?= route('lupa-password') ?>" class="block text-center w-full bg-green-700 text-white font-semibold py-2.5 rounded-lg hover:bg-green-800 transition">
                Minta Link Baru
            </a>
        <?php else: ?>
            <?php if (errors_any()): ?>
                <div class="mb-4 bg-red-100 text-red-700 text-sm rounded-lg px-4 py-3">
                    <?= errors_first() ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="<?= route('reset-password.submit') ?>" class="space-y-4">
                <?= csrf_field() ?>
                <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Password Baru</label>
                    <input type="password" name="password" required minlength="8" autofocus
                        class="w-full border border-gray-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
                    <p class="text-xs text-gray-400 mt-1">Minimal 8 karakter.</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Password Baru</label>
                    <input type="password" name="password_confirmation" required minlength="8"
                        class="w-full border border-gray-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
                </div>
                <button type="submit" class="w-full bg-green-700 text-white font-semibold py-2.5 rounded-lg hover:bg-green-800 transition">
                    Simpan Password Baru
                </button>
            </form>
        <?php endif; ?>

        <p class="text-center text-xs mt-5">
            <a href="<?= route('login') ?>" class="text-gray-400 hover:text-gray-600">&larr; Kembali ke Login</a>
        </p>
    </div>
</body>
</html>
