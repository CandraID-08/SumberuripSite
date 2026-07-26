<?php
require_once __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(route('lupa-password'));
}
verify_csrf();

$email = trim($_POST['email'] ?? '');

if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    set_errors(['email' => 'Masukkan alamat email yang valid.']);
    set_old_input(['email' => $email]);
    redirect(route('lupa-password'));
}

$stmt = $pdo->prepare('SELECT * FROM users WHERE email = ?');
$stmt->execute([$email]);
$user = $stmt->fetch();

if (!$user) {
    set_errors(['email' => 'Email tersebut tidak terdaftar di sistem kami.']);
    set_old_input(['email' => $email]);
    redirect(route('lupa-password'));
}

// Generate token acak & simpan dengan masa berlaku 1 jam
$token = bin2hex(random_bytes(32));
$expires = date('Y-m-d H:i:s', time() + 3600);

$stmt = $pdo->prepare('UPDATE users SET reset_token = ?, reset_token_expires = ? WHERE id = ?');
$stmt->execute([$token, $expires, $user->id]);

//$resetLink = route('reset-password') . '?token=' . urlencode($token);
$resetLink = absolute_url('reset-password.php') . '?token=' . urlencode($token);

// Coba kirim email lewat SMTP. Kalau SMTP belum dikonfigurasi di config.php
// (SMTP_USER kosong) atau pengiriman gagal, halaman ini tetap menampilkan
// link secara langsung sebagai fallback -- supaya fitur tetap bisa dites
// tanpa email asli, dan tidak membuat user stuck kalau SMTP bermasalah.
require_once __DIR__ . '/includes/mailer.php';
$emailResult = kirim_email_reset_password($email, $resetLink);
$emailTerkirim = $emailResult['success'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Link Reset Password - Desa Sumberurip</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="bg-green-900 min-h-screen flex items-center justify-center px-4">
    <div class="bg-white rounded-2xl shadow-lg w-full max-w-md p-8">
        <div class="text-center mb-6">
            <div class="w-14 h-14 bg-green-100 rounded-full flex items-center justify-center text-green-700 text-2xl mx-auto mb-3">
                ✅
            </div>
            <?php if ($emailTerkirim): ?>
                <h1 class="text-lg font-bold text-gray-800">Email Reset Password Terkirim</h1>
                <p class="text-xs text-gray-500 mt-1">Kami sudah mengirim link reset password ke <span class="font-semibold"><?= htmlspecialchars($email) ?></span>. Cek inbox (atau folder spam) kamu.</p>
            <?php else: ?>
                <h1 class="text-lg font-bold text-gray-800">Link Reset Password Dibuat</h1>
                <p class="text-xs text-gray-500 mt-1">Berlaku selama 1 jam untuk akun: <span class="font-semibold"><?= htmlspecialchars($email) ?></span></p>
            <?php endif; ?>
        </div>

        <?php if (!$emailTerkirim): ?>
        <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-4 mb-4">
            <p class="text-xs text-gray-600 mb-2">
                ⚠️ <strong>Catatan pengembangan:</strong> email belum terkirim<?= !empty($emailResult['error']) ? ' (' . htmlspecialchars($emailResult['error']) . ')' : '' ?>, jadi link reset ditampilkan langsung di sini sebagai fallback. Pastikan SMTP_HOST/SMTP_USER/SMTP_PASS di config.php sudah diisi dengan benar supaya email betulan terkirim.
            </p>
        </div>

        <div class="mb-5">
            <label class="block text-xs font-medium text-gray-500 mb-1">Link Reset Password:</label>
            <div class="bg-gray-100 rounded-lg px-3 py-2 text-xs break-all text-green-800 font-mono select-all">
                <?= htmlspecialchars($resetLink) ?>
            </div>
        </div>
        <a href="<?= htmlspecialchars($resetLink) ?>" class="block text-center w-full bg-green-700 text-white font-semibold py-2.5 rounded-lg hover:bg-green-800 transition mb-3">
                    Buka Halaman Reset Password
        </a>
        <?php else: ?>
        <p class="text-center text-xs text-gray-400 mb-3">Buka email kamu dan klik tombol/link di dalamnya untuk lanjut mengatur ulang password. Link ini cuma dikirim ke email yang terdaftar, jadi orang lain gak bisa reset password akun kamu.</p>
        <?php endif; ?>

        <p class="text-center text-xs mt-3">
            <a href="<?= route('login') ?>" class="text-gray-400 hover:text-gray-600">&larr; Kembali ke Login</a>
        </p>
    </div>
</body>
</html>
