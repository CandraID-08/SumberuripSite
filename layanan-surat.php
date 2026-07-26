<?php
require_once __DIR__ . '/config.php';

$profil = $pdo->query('SELECT * FROM profil_desas LIMIT 1')->fetch() ?: null;

$jenisSurat = [
    'Surat Keterangan Tidak Mampu (SKTM)',
    'Surat Keterangan Domisili',
    'Surat Pengantar RT/RW',
    'Surat Keterangan Usaha',
    'Surat Keterangan Kelahiran',
    'Surat Keterangan Kematian',
    'Surat Pengantar KTP/KK',
    'Lainnya',
];

$pengajuanSaya = [];
if (is_logged_in()) {
    $stmt = $pdo->prepare('SELECT * FROM layanan_surats WHERE user_id = ? ORDER BY created_at DESC');
    $stmt->execute([current_user()->id]);
    $pengajuanSaya = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Layanan Surat Online - <?= $profil->nama_desa ?? 'Desa Sumberurip' ?></title>
    <meta name="description" content="Ajukan permohonan surat keterangan secara online ke <?= $profil->nama_desa ?? 'Desa Sumberurip' ?> — SKTM, domisili, pengantar RT/RW, dan lainnya tanpa perlu datang ke kantor desa.">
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
        <h1 class="text-3xl font-extrabold text-green-800 mb-2">Layanan Surat Online</h1>
        <p class="text-gray-500 mb-8">Ajukan permohonan surat keterangan tanpa perlu datang langsung ke kantor desa. Isi form di bawah, dan pantau status pengajuanmu di halaman ini.</p>

        <?php if (session('success')): ?>
            <div class="mb-6 bg-green-100 text-green-800 text-sm rounded-lg px-4 py-3">
                <?= session('success') ?>
            </div>
        <?php endif; ?>

        <?php if (is_logged_in()): ?>
            <?php /* Form pengajuan surat  */ ?>
            <form method="POST" action="<?= route('layanan-surat.store') ?>" enctype="multipart/form-data" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 space-y-4 mb-10">
                <?= csrf_field() ?>
                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Surat</label>
                        <select name="jenis_surat" required class="w-full border border-gray-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
                            <?php foreach ($jenisSurat as $jenis): ?>
                                <option value="<?= $jenis ?>"><?= $jenis ?></option>
                            <?php endforeach; ?>
                        </select>
                        <?php if (flash_error('jenis_surat')): $message = flash_error('jenis_surat'); ?> <p class="text-xs text-red-500 mt-1"><?= $message ?></p> <?php endif; ?>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">NIK (opsional)</label>
                        <input type="text" name="nik" maxlength="20" class="w-full border border-gray-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500" placeholder="16 digit NIK sesuai KTP">
                        <?php if (flash_error('nik')): $message = flash_error('nik'); ?> <p class="text-xs text-red-500 mt-1"><?= $message ?></p> <?php endif; ?>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nomor WhatsApp</label>
                        <input type="text" name="nomor_whatsapp" value="<?= old('nomor_whatsapp') ?>" required maxlength="20" class="w-full border border-gray-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500" placeholder="08xxxxxxxxxx">
                        <p class="text-xs text-gray-400 mt-1">Dipakai admin desa buat menghubungi kamu soal pengajuan ini.</p>
                        <?php if (flash_error('nomor_whatsapp')): $message = flash_error('nomor_whatsapp'); ?> <p class="text-xs text-red-500 mt-1"><?= $message ?></p> <?php endif; ?>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Keperluan</label>
                    <textarea name="keperluan" rows="4" required maxlength="1000" class="w-full border border-gray-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500" placeholder="Jelaskan keperluan surat ini, misal: untuk melamar pekerjaan, mengurus BPJS, dll"></textarea>
                    <?php if (flash_error('keperluan')): $message = flash_error('keperluan'); ?> <p class="text-xs text-red-500 mt-1"><?= $message ?></p> <?php endif; ?>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Lampiran Pendukung (opsional)</label>
                    <p class="text-xs text-gray-400 mb-1">Scan/foto KTP, KK, atau dokumen pendukung lain. Format JPG/PNG/PDF, maks. 2 MB.</p>
                    <input type="file" name="lampiran" accept="image/*,application/pdf" class="text-sm w-full">
                    <?php if (flash_error('lampiran')): $message = flash_error('lampiran'); ?> <p class="text-xs text-red-500 mt-1"><?= $message ?></p> <?php endif; ?>
                </div>
                <button type="submit" class="bg-green-700 text-white font-semibold px-6 py-2.5 rounded-lg hover:bg-green-800 transition">
                    Ajukan Surat
                </button>
            </form>

            <?php /* Riwayat pengajuan sendiri  */ ?>
            <h2 class="font-bold text-green-800 mb-4">Riwayat Pengajuan Surat Kamu</h2>
            <div class="space-y-4">
                <?php if (count($pengajuanSaya) > 0): foreach ($pengajuanSaya as $item): ?>
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                        <div class="flex items-start justify-between gap-3 mb-2">
                            <div>
                                <span class="inline-block text-xs bg-green-100 text-green-700 font-semibold px-2 py-0.5 rounded-full mb-1"><?= $item->jenis_surat ?></span>
                            </div>
                            <?php
                                $statusWarna = [
                                    'diajukan' => 'bg-yellow-100 text-yellow-700',
                                    'diproses' => 'bg-blue-100 text-blue-700',
                                    'selesai' => 'bg-green-100 text-green-700',
                                    'ditolak' => 'bg-red-100 text-red-700',
                                ][$item->status] ?? 'bg-gray-100 text-gray-700';
                            ?>
                            <span class="text-xs font-semibold px-2 py-1 rounded-full flex-shrink-0 <?= $statusWarna ?>">
                                <?= ucfirst($item->status) ?>
                            </span>
                        </div>
                        <p class="text-sm text-gray-600"><?= $item->keperluan ?></p>
                        <?php if ($item->lampiran): ?>
                            <a href="<?= asset($item->lampiran) ?>" target="_blank" class="inline-block mt-2 text-xs text-green-700 hover:underline">Lihat lampiran yang kamu kirim &rarr;</a>
                        <?php endif; ?>
                        <?php if ($item->catatan_admin): ?>
                            <div class="mt-3 bg-green-50 rounded-lg p-3 text-sm">
                                <p class="font-semibold text-green-800 text-xs mb-1">Catatan Desa:</p>
                                <p class="text-gray-700"><?= $item->catatan_admin ?></p>
                            </div>
                        <?php endif; ?>
                        <?php if ($item->file_surat_jadi): ?>
                            <a href="<?= asset($item->file_surat_jadi) ?>" target="_blank" class="inline-flex items-center gap-1 mt-3 bg-green-700 text-white text-xs font-semibold px-3 py-2 rounded-lg hover:bg-green-800 transition">
                                &#128196; Unduh Surat Jadi
                            </a>
                        <?php endif; ?>
                        <p class="text-xs text-gray-400 mt-3"><?= $item->created_at->diffForHumans() ?></p>
                    </div>
                <?php endforeach; else: ?>
                    <p class="text-sm text-gray-400">Kamu belum pernah mengajukan surat.</p>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="bg-yellow-50 border border-yellow-200 rounded-2xl p-6 text-sm text-gray-700 flex items-start gap-3">
                <span class="text-yellow-500 text-lg leading-none">&#9888;</span>
                <span>
                    <a href="<?= route('login') ?>" class="text-green-700 font-semibold hover:underline">Login</a> atau
                    <a href="<?= route('register') ?>" class="text-green-700 font-semibold hover:underline">daftar</a> dulu buat mengajukan surat.
                </span>
            </div>
        <?php endif; ?>
    </main>

    <footer class="bg-green-900 text-green-200 text-sm text-center py-6">
        &copy; <?= date('Y') ?> Pemerintah <?= $profil->nama_desa ?? 'Desa Sumberurip' ?>
    </footer>

</body>
</html>
