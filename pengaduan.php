<?php
require_once __DIR__ . '/config.php';

$profil = $pdo->query('SELECT * FROM profil_desas LIMIT 1')->fetch() ?: null;

$pengaduanSaya = [];
if (is_logged_in()) {
    $stmt = $pdo->prepare('SELECT * FROM pengaduans WHERE user_id = ? ORDER BY created_at DESC');
    $stmt->execute([current_user()->id]);
    $pengaduanSaya = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pengaduan Warga - <?= $profil->nama_desa ?? 'Desa Sumberurip' ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 text-gray-800">

    <?php /* HEADER SEDERHANA  */ ?>
    <header class="bg-green-800 text-white">
        <div class="max-w-3xl mx-auto px-6 py-4 flex items-center justify-between">
            <a href="<?= route('welcome') ?>" class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-full flex items-center justify-center overflow-hidden">
                    <img src="<?= asset('images/logo-desa.png') ?>" alt="Logo Desa" class="w-full h-full object-cover">
                </div>
                <span class="font-bold text-sm"><?= $profil->nama_desa ?? 'Desa Sumberurip' ?></span>
            </a>
            <a href="<?= route('welcome') ?>" class="text-xs text-green-200 hover:text-white">
                &larr; Kembali ke Beranda
            </a>
        </div>
    </header>

    <main class="max-w-3xl mx-auto px-6 py-12">
        <div class="flex items-start justify-between gap-4 mb-2">
            <h1 class="text-3xl font-extrabold text-green-800">Pengaduan Warga</h1>
            <a href="<?= route('pengaduan.cek') ?>" class="flex-shrink-0 text-sm font-semibold text-green-700 hover:underline whitespace-nowrap">
                Cek Status Pengaduan &rarr;
            </a>
        </div>
        <p class="text-gray-500 mb-8">Sampaikan laporan atau keluhan seputar infrastruktur, pelayanan, keamanan, lingkungan, dan lainnya. Gak perlu login — laporan kamu bakal dapet kode tiket buat dicek statusnya kapan aja.</p>

        <?php if (session('success')): ?>
            <div class="mb-6 bg-green-100 text-green-800 text-sm rounded-lg px-4 py-3">
                <?= session('success') ?>
            </div>
        <?php endif; ?>

        <?php /* Form kirim pengaduan, terbuka buat siapa aja  */ ?>
        <form method="POST" action="<?= route('pengaduan.store') ?>" enctype="multipart/form-data" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 space-y-4 mb-10">
            <?= csrf_field() ?>
            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                    <input type="text" name="nama" value="<?= old('nama') ?>" required maxlength="255" class="w-full border border-gray-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500" placeholder="Nama kamu">
                    <?php if (flash_error('nama')): $message = flash_error('nama'); ?> <p class="text-xs text-red-500 mt-1"><?= $message ?></p> <?php endif; ?>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nomor WhatsApp</label>
                    <input type="text" name="nomor_whatsapp" value="<?= old('nomor_whatsapp') ?>" required maxlength="20" class="w-full border border-gray-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500" placeholder="08xxxxxxxxxx">
                    <?php if (flash_error('nomor_whatsapp')): $message = flash_error('nomor_whatsapp'); ?> <p class="text-xs text-red-500 mt-1"><?= $message ?></p> <?php endif; ?>
                </div>
            </div>
            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                    <select name="kategori" class="w-full border border-gray-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
                        <option value="Infrastruktur">Infrastruktur (jalan, jembatan, dll)</option>
                        <option value="Pelayanan">Pelayanan Administrasi</option>
                        <option value="Keamanan">Keamanan & Ketertiban</option>
                        <option value="Lingkungan">Lingkungan & Kebersihan</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Judul Singkat</label>
                    <input type="text" name="judul" value="<?= old('judul') ?>" required maxlength="255" class="w-full border border-gray-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500" placeholder="Misal: Jalan rusak di RT 03">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Isi Laporan</label>
                <textarea name="isi" rows="4" required maxlength="1000" class="w-full border border-gray-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500" placeholder="Jelaskan detail laporan/keluhan kamu..."><?= old('isi') ?></textarea>
                <?php if (flash_error('isi')): $message = flash_error('isi'); ?> <p class="text-xs text-red-500 mt-1"><?= $message ?></p> <?php endif; ?>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Foto Pendukung (opsional)</label>
                <input type="file" name="foto" accept="image/*" class="text-sm w-full">
            </div>
            <button type="submit" class="bg-green-700 text-white font-semibold px-6 py-2.5 rounded-lg hover:bg-green-800 transition">
                Kirim Pengaduan
            </button>
        </form>

        <?php if (is_logged_in()): ?>
            <?php /* Riwayat pengaduan buat yang login, tetep ditampilin sebagai bonus  */ ?>
            <h2 class="font-bold text-green-800 mb-4">Riwayat Pengaduan Akun Kamu</h2>
            <div class="space-y-4">
                <?php if (count($pengaduanSaya) > 0): foreach ($pengaduanSaya as $item): ?>
                    <a href="<?= route('pengaduan.status', $item->kode_tiket) ?>" class="block bg-white rounded-2xl shadow-sm border border-gray-100 p-5 hover:border-green-300 transition">
                        <div class="flex items-start justify-between gap-3 mb-2">
                            <div>
                                <span class="inline-block text-xs bg-green-100 text-green-700 font-semibold px-2 py-0.5 rounded-full mb-1"><?= $item->kategori ?></span>
                                <p class="font-semibold"><?= $item->judul ?></p>
                                <p class="text-xs text-gray-400 mt-1">Kode tiket: <?= $item->kode_tiket ?></p>
                            </div>
                            <?php
                                $statusWarna = [
                                    'diterima' => 'bg-yellow-100 text-yellow-700',
                                    'diverifikasi' => 'bg-indigo-100 text-indigo-700',
                                    'diproses' => 'bg-blue-100 text-blue-700',
                                    'selesai' => 'bg-green-100 text-green-700',
                                    'ditolak' => 'bg-red-100 text-red-700',
                                ][$item->status] ?? 'bg-gray-100 text-gray-700';
                            ?>
                            <span class="text-xs font-semibold px-2 py-1 rounded-full flex-shrink-0 <?= $statusWarna ?>">
                                <?= ucfirst($item->status) ?>
                            </span>
                        </div>
                    </a>
                <?php endforeach; else: ?>
                    <p class="text-sm text-gray-400">Kamu belum pernah mengirim pengaduan.</p>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </main>

    <footer class="bg-green-900 text-green-200 text-sm text-center py-6">
        &copy; <?= date('Y') ?> Pemerintah <?= $profil->nama_desa ?? 'Desa Sumberurip' ?>
    </footer>

</body>
</html>
