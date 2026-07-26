<?php
require_once __DIR__ . '/config.php';
$profil = $pdo->query('SELECT * FROM profil_desas LIMIT 1')->fetch() ?: null;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cek Status Pengaduan - <?= $profil->nama_desa ?? 'Desa Sumberurip' ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 text-gray-800">

    <header class="bg-green-800 text-white">
        <div class="max-w-3xl mx-auto px-6 py-4 flex items-center justify-between">
            <a href="<?= route('welcome') ?>" class="flex items-center gap-3">
                <div class="w-9 h-9 bg-white rounded-full flex items-center justify-center text-green-800 font-bold text-sm">DS</div>
                <span class="font-bold text-sm"><?= $profil->nama_desa ?? 'Desa Sumberurip' ?></span>
            </a>
            <a href="<?= route('pengaduan.index') ?>" class="text-xs text-green-200 hover:text-white">&larr; Kirim Pengaduan Baru</a>
        </div>
    </header>

    <main class="max-w-md mx-auto px-6 py-16">
        <h1 class="text-2xl font-extrabold text-green-800 mb-2 text-center">Cek Status Pengaduan</h1>
        <p class="text-gray-500 mb-8 text-center">Masukkan kode tiket yang kamu dapat waktu ngirim laporan.</p>

        <form method="POST" action="<?= route('pengaduan.cek.proses') ?>" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 space-y-4">
            <?= csrf_field() ?>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Kode Tiket</label>
                <input type="text" name="kode_tiket" required placeholder="Contoh: PGD-AB12CD" class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm text-center tracking-widest font-semibold uppercase focus:outline-none focus:ring-2 focus:ring-green-500">
                <?php if (flash_error('kode_tiket')): $message = flash_error('kode_tiket'); ?> <p class="text-xs text-red-500 mt-1 text-center"><?= $message ?></p> <?php endif; ?>
            </div>
            <button type="submit" class="w-full bg-green-700 text-white font-semibold px-6 py-2.5 rounded-lg hover:bg-green-800 transition">
                Cek Status
            </button>
        </form>
    </main>

    <footer class="bg-green-900 text-green-200 text-sm text-center py-6">
        &copy; <?= date('Y') ?> Pemerintah <?= $profil->nama_desa ?? 'Desa Sumberurip' ?>
    </footer>

</body>
</html>
