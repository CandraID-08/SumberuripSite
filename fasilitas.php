<?php
require_once __DIR__ . '/config.php';

$profil = $pdo->query('SELECT * FROM profil_desas LIMIT 1')->fetch() ?: null;
$fasilitas = $pdo->query('SELECT * FROM fasilitas_desas ORDER BY urutan')->fetchAll();
$potensi = $pdo->query('SELECT * FROM potensi_ekonomis ORDER BY urutan')->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Fasilitas & Potensi Desa - <?= $profil->nama_desa ?? 'Desa Sumberurip' ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
        .kartu-hover { transition: transform .25s ease, box-shadow .25s ease; }
        .kartu-hover:hover { transform: translateY(-4px); }
    </style>
</head>
<body class="bg-gray-50 text-gray-800">

    <?php /* HEADER SEDERHANA  */ ?>
    <header class="bg-green-800 text-white">
        <div class="max-w-6xl mx-auto px-6 py-4 flex items-center justify-between">
            <a href="<?= route('welcome') ?>" class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-full flex items-center justify-center overflow-hidden">
                    <img src="<?= asset('images/logo-desa.png') ?>" alt="Logo Desa" class="w-full h-full object-cover">
                </div>
                <span class="font-bold text-sm"><?= $profil->nama_desa ?? 'Desa Sumberurip' ?></span>
            </a>
            <a href="<?= route('welcome') ?>#fasilitas-potensi" class="text-xs text-green-200 hover:text-white">
                &larr; Kembali ke Beranda
            </a>
        </div>
    </header>

    <main class="max-w-6xl mx-auto px-6 py-12">
        <h1 class="text-3xl font-extrabold text-green-800 mb-2">Fasilitas & Potensi Desa</h1>
        <p class="text-gray-500 mb-10">Daftar lengkap fasilitas umum dan potensi ekonomi <?= $profil->nama_desa ?? 'Desa Sumberurip' ?>.</p>

        <?php /* FASILITAS DESA  */ ?>
        <?php if (count($fasilitas) > 0): ?>
            <h2 class="text-xl font-bold text-green-800 mb-6">Fasilitas Desa</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-14">
                <?php foreach ($fasilitas as $item): ?>
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 text-center hover:shadow-md transition kartu-hover">
                        <div class="text-3xl mb-2"><?= $item->ikon ?: '📌' ?></div>
                        <p class="text-xl font-extrabold text-green-700"><?= $item->jumlah ?></p>
                        <p class="text-xs text-gray-500 mt-1"><?= $item->nama ?> (<?= $item->satuan ?>)</p>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php /* POTENSI EKONOMI  */ ?>
        <?php if (count($potensi) > 0): ?>
            <h2 class="text-xl font-bold text-green-800 mb-6">Potensi Ekonomi Desa</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <?php foreach ($potensi as $item): ?>
                    <div class="bg-green-50 rounded-2xl p-5 text-center hover:bg-green-100 transition kartu-hover">
                        <div class="text-3xl mb-2"><?= $item->ikon ?: '📌' ?></div>
                        <p class="text-lg font-bold text-green-800"><?= $item->nilai ?></p>
                        <p class="text-xs text-gray-500 mt-1"><?= $item->nama ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if (count($fasilitas) === 0 && count($potensi) === 0): ?>
            <p class="text-sm text-gray-400 text-center py-16">Belum ada data fasilitas atau potensi desa.</p>
        <?php endif; ?>
    </main>

    <footer class="bg-green-900 text-green-200 text-sm text-center py-6">
        &copy; <?= date('Y') ?> Pemerintah <?= $profil->nama_desa ?? 'Desa Sumberurip' ?>
    </footer>

</body>
</html>
