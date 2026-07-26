<?php
require_once __DIR__ . '/config.php';

$kodeTiket = strtoupper($_GET['slug'] ?? '');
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
    <title>Status Pengaduan <?= $pengaduan->kode_tiket ?> - <?= $profil->nama_desa ?? 'Desa Sumberurip' ?></title>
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
            <a href="<?= route('pengaduan.cek') ?>" class="text-xs text-green-200 hover:text-white">&larr; Cek Tiket Lain</a>
        </div>
    </header>

    <main class="max-w-2xl mx-auto px-6 py-12">
        <?php
            $statusUrutan = ['diterima', 'diverifikasi', 'diproses', 'selesai'];
            $statusLabel = [
                'diterima' => 'Diterima',
                'diverifikasi' => 'Diverifikasi',
                'diproses' => 'Diproses',
                'selesai' => 'Selesai',
                'ditolak' => 'Ditolak',
            ];
            $stepAktif = array_search($pengaduan->status, $statusUrutan);
        ?>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-6">
            <div class="flex items-start justify-between gap-3 mb-4">
                <div>
                    <span class="inline-block text-xs bg-green-100 text-green-700 font-semibold px-2 py-0.5 rounded-full mb-2"><?= $pengaduan->kategori ?></span>
                    <h1 class="text-xl font-bold"><?= $pengaduan->judul ?></h1>
                    <p class="text-xs text-gray-400 mt-1">Kode tiket: <?= $pengaduan->kode_tiket ?> &middot; <?= time_ago($pengaduan->created_at) ?></p>
                </div>
            </div>

            <?php /* Progress tracker sederhana  */ ?>
            <?php if ($pengaduan->status === 'ditolak'): ?>
                <div class="bg-red-50 border border-red-200 rounded-xl p-4 text-sm text-red-700 mb-4">
                    Pengaduan ini ditolak/tidak dapat diproses lebih lanjut.
                </div>
            <?php else: ?>
                <div class="flex items-center mb-6">
                    <?php foreach ($statusUrutan as $i => $s): ?>
                        <div class="flex-1 flex flex-col items-center">
                            <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold
                                <?= $i <= $stepAktif ? 'bg-green-700 text-white' : 'bg-gray-200 text-gray-400' ?>">
                                <?= $i + 1 ?>
                            </div>
                            <p class="text-[10px] mt-1 text-center <?= $i <= $stepAktif ? 'text-green-700 font-semibold' : 'text-gray-400' ?>">
                                <?= $statusLabel[$s] ?>
                            </p>
                        </div>
                        <?php if ($i !== array_key_last($statusUrutan)): ?>
                            <div class="flex-1 h-0.5 -mt-4 <?= $i < $stepAktif ? 'bg-green-700' : 'bg-gray-200' ?>"></div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <p class="text-sm text-gray-600 whitespace-pre-line"><?= $pengaduan->isi ?></p>
            <?php if ($pengaduan->foto): ?>
                <img src="<?= asset($pengaduan->foto) ?>" alt="Foto pengaduan" class="mt-4 rounded-lg max-h-64 object-cover">
            <?php endif; ?>

            <?php if ($pengaduan->tanggapan): ?>
                <div class="mt-4 bg-green-50 rounded-lg p-4 text-sm">
                    <p class="font-semibold text-green-800 text-xs mb-1">Tanggapan Desa:</p>
                    <p class="text-gray-700"><?= $pengaduan->tanggapan ?></p>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <footer class="bg-green-900 text-green-200 text-sm text-center py-6">
        &copy; <?= date('Y') ?> Pemerintah <?= $profil->nama_desa ?? 'Desa Sumberurip' ?>
    </footer>

</body>
</html>
