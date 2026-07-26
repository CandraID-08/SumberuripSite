<?php
require_once __DIR__ . '/config.php';

$kodeTiket = $_GET['slug'] ?? '';
$stmt = $pdo->prepare('SELECT * FROM pengaduans WHERE kode_tiket = ?');
$stmt->execute([$kodeTiket]);
$pengaduan = $stmt->fetch();
if (!$pengaduan) {
    http_response_code(404);
    die('Data pengaduan tidak ditemukan.');
}
$profil = $pdo->query('SELECT * FROM profil_desas LIMIT 1')->fetch() ?: null;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pengaduan Terkirim - <?= $profil->nama_desa ?? 'Desa Sumberurip' ?></title>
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
            <a href="<?= route('welcome') ?>" class="text-xs text-green-200 hover:text-white">&larr; Kembali ke Beranda</a>
        </div>
    </header>

    <main class="max-w-xl mx-auto px-6 py-16 text-center">
        <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6 text-3xl">✅</div>
        <h1 class="text-2xl font-extrabold text-green-800 mb-2">Pengaduan Berhasil Dikirim</h1>
        <p class="text-gray-500 mb-8">Simpan kode tiket ini baik-baik. Kamu bisa cek status penanganan pengaduan kapan aja pakai kode ini, gak perlu login.</p>

        <div class="bg-white border-2 border-dashed border-green-300 rounded-2xl p-8 mb-8">
            <p class="text-xs text-gray-400 uppercase tracking-wider mb-2">Kode Tiket Kamu</p>
            <p class="text-3xl font-extrabold text-green-800 tracking-widest"><?= $pengaduan->kode_tiket ?></p>
        </div>

        <div class="flex flex-col sm:flex-row gap-3 justify-center">
            <a href="<?= route('pengaduan.status', $pengaduan->kode_tiket) ?>" class="bg-green-700 text-white font-semibold px-6 py-3 rounded-lg hover:bg-green-800 transition">
                Lihat Status Sekarang
            </a>
            <a href="<?= route('welcome') ?>" class="border border-gray-300 text-gray-600 font-semibold px-6 py-3 rounded-lg hover:bg-gray-100 transition">
                Kembali ke Beranda
            </a>
        </div>
    </main>

    <footer class="bg-green-900 text-green-200 text-sm text-center py-6">
        &copy; <?= date('Y') ?> Pemerintah <?= $profil->nama_desa ?? 'Desa Sumberurip' ?>
    </footer>

</body>
</html>
