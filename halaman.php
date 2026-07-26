<?php
require_once __DIR__ . '/config.php';

$slug = $_GET['slug'] ?? '';
$stmt = $pdo->prepare('SELECT * FROM halaman_desas WHERE slug = ?');
$stmt->execute([$slug]);
$halaman = $stmt->fetch();
if (!$halaman) {
    http_response_code(404);
    die('Halaman tidak ditemukan.');
}

$profil = $pdo->query('SELECT * FROM profil_desas LIMIT 1')->fetch() ?: null;

$stmt = $pdo->prepare('SELECT * FROM halaman_desas WHERE id != ? AND tampil_di_home = 1 ORDER BY urutan LIMIT 3');
$stmt->execute([$halaman->id]);
$halamanLain = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $halaman->judul ?> - <?= $profil->nama_desa ?? 'Desa Sumberurip' ?></title>
    <meta name="description" content="<?= $halaman->ringkasan ?? $halaman->judul ?>">
    <link rel="canonical" href="<?= route('halaman.show', $halaman->slug) ?>">
    <meta property="og:type" content="article">
    <meta property="og:title" content="<?= $halaman->judul ?>">
    <meta property="og:description" content="<?= $halaman->ringkasan ?? $halaman->judul ?>">
    <meta property="og:url" content="<?= route('halaman.show', $halaman->slug) ?>">
    <?php if ($halaman->gambar): ?>
        <meta property="og:image" content="<?= asset($halaman->gambar) ?>">
    <?php endif; ?>
    <link rel="stylesheet" href="<?= asset('assets/app.css') ?>">
    <script type="module" src="<?= asset('assets/app.js') ?>"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&family=Lora:ital,wght@0,500;0,600;1,500&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
        .font-serif-elegant { font-family: 'Lora', serif; }

        /* Animasi masuk yang ringan & instan — bukan animasi berbasis scroll,
           jadi gak ada delay/lag pas dibuka di HP seperti di halaman utama. */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(14px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .fade-in { animation: fadeInUp .5s ease-out both; }
        .fade-in-1 { animation-delay: .05s; }
        .fade-in-2 { animation-delay: .12s; }
        .fade-in-3 { animation-delay: .2s; }

        .konten-halaman { font-size: 1.0625rem; }
        .konten-halaman p { margin-bottom: 1.25rem; }
        .konten-halaman p:first-of-type {
            font-family: 'Lora', serif;
            font-size: 1.2rem;
            color: #1f2937;
        }

        .hero-overlay {
            background: linear-gradient(180deg, rgba(6,54,32,.15) 0%, rgba(6,54,32,.55) 65%, rgba(6,54,32,.92) 100%);
        }
        .hero-fallback {
            background:
                radial-gradient(circle at 20% 20%, rgba(255,255,255,.08) 0, transparent 40%),
                radial-gradient(circle at 80% 0%, rgba(255,255,255,.06) 0, transparent 45%),
                linear-gradient(135deg, #14532d 0%, #065f46 55%, #14532d 100%);
        }
    </style>
</head>
<body class="bg-[#faf9f6] text-gray-800">

    <?php /* NAVBAR SEDERHANA & ELEGAN  */ ?>
    <header class="bg-green-900/95 backdrop-blur text-white sticky top-0 z-50 border-b border-white/10">
        <div class="max-w-4xl mx-auto px-5 sm:px-6 py-3.5 flex items-center justify-between">
            <a href="<?= route('welcome') ?>" class="flex items-center gap-3 min-w-0">
                <div class="w-9 h-9 rounded-full flex items-center justify-center overflow-hidden">
                    <img src="<?= asset('images/logo-desa.png') ?>" alt="Logo Desa" class="w-full h-full object-cover">
                </div>
                <span class="font-semibold text-sm truncate"><?= $profil->nama_desa ?? 'Desa Sumberurip' ?></span>
            </a>
            <a href="<?= route('welcome') ?>#sejarah-potensi"
               class="flex items-center gap-1.5 text-xs font-medium text-green-100 hover:text-white bg-white/0 hover:bg-white/10 px-3 py-2 rounded-full transition">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                <span class="hidden sm:inline">Kembali ke Beranda</span>
                <span class="sm:hidden">Beranda</span>
            </a>
        </div>
    </header>

    <?php /* BREADCRUMB  */ ?>
    <div class="max-w-4xl mx-auto px-5 sm:px-6 pt-5">
        <nav class="flex items-center gap-2 text-xs text-gray-500">
            <a href="<?= route('welcome') ?>" class="hover:text-green-700">Beranda</a>
            <span>/</span>
            <a href="<?= route('welcome') ?>#sejarah-potensi" class="hover:text-green-700">Sejarah &amp; Potensi</a>
            <span>/</span>
            <span class="text-gray-700 font-medium truncate"><?= $halaman->judul ?></span>
        </nav>
    </div>

    <?php /* HERO  */ ?>
    <section class="max-w-4xl mx-auto px-5 sm:px-6 mt-5 fade-in">
        <div class="relative rounded-3xl overflow-hidden h-64 sm:h-80 md:h-96 shadow-lg">
            <?php if ($halaman->gambar): ?>
                <img src="<?= asset($halaman->gambar) ?>" alt="<?= $halaman->judul ?>" class="absolute inset-0 w-full h-full object-cover">
                <div class="absolute inset-0 hero-overlay"></div>
            <?php else: ?>
                <div class="absolute inset-0 hero-fallback"></div>
            <?php endif; ?>

            <div class="absolute inset-0 flex flex-col justify-end p-6 sm:p-8">
                <span class="inline-flex items-center gap-1.5 self-start bg-yellow-400 text-green-900 text-[11px] font-bold uppercase tracking-wide px-3 py-1 rounded-full mb-3">
                    Sejarah &amp; Potensi Desa
                </span>
                <h1 class="font-serif-elegant text-2xl sm:text-3xl md:text-4xl font-semibold text-white leading-snug drop-shadow-sm">
                    <?= $halaman->judul ?>
                </h1>
            </div>
        </div>
    </section>

    <?php /* KARTU KONTEN  */ ?>
    <main class="max-w-4xl mx-auto px-5 sm:px-6">
        <article class="relative bg-white rounded-3xl shadow-sm border border-gray-100 -mt-4 sm:mt-0 p-6 sm:p-10 md:p-12 fade-in fade-in-1">

            <?php if ($halaman->ringkasan): ?>
                <p class="text-lg text-green-800/90 font-medium leading-relaxed border-l-4 border-yellow-400 pl-4 mb-8">
                    <?= $halaman->ringkasan ?>
                </p>
            <?php endif; ?>

            <div class="konten-halaman text-gray-700 leading-loose whitespace-pre-line">
                <?= $halaman->konten ?>
            </div>

            <?php /* META & BAGIKAN  */ ?>
            <div class="mt-10 pt-6 border-t border-gray-100 flex flex-wrap items-center justify-between gap-4">
                <p class="text-xs text-gray-400">
                    Terakhir diperbarui <?= fmt_tanggal_indo($halaman->updated_at, 'd F Y') ?>
                </p>
                <a href="https://wa.me/?text=<?= urlencode($halaman->judul . ' - ' . request()->url()) ?>"
                   target="_blank" rel="noopener"
                   class="inline-flex items-center gap-2 text-sm font-semibold text-green-700 hover:text-green-800 bg-green-50 hover:bg-green-100 px-4 py-2 rounded-full transition">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M17.6 6.32A8.86 8.86 0 0 0 12.05 3.6c-4.9 0-8.9 4-8.9 8.9 0 1.57.42 3.08 1.2 4.4L3.6 21.6l4.85-1.55a8.87 8.87 0 0 0 3.6.75h.01c4.9 0 8.9-4 8.9-8.9a8.85 8.85 0 0 0-2.36-6.15Zm-5.55 13.7h-.01a7.4 7.4 0 0 1-3.76-1.02l-.27-.16-2.86.92.93-2.79-.18-.29a7.36 7.36 0 0 1-1.13-3.93c0-4.08 3.32-7.4 7.4-7.4a7.36 7.36 0 0 1 7.4 7.4c0 4.08-3.33 7.27-7.52 7.27Z"/></svg>
                    Bagikan
                </a>
            </div>
        </article>

        <?php /* HALAMAN LAINNYA  */ ?>
        <?php if (isset($halamanLain) && count($halamanLain) > 0): ?>
            <div class="mt-10 mb-4 fade-in fade-in-2">
                <h2 class="font-semibold text-green-900 mb-4 px-1">Sejarah &amp; Potensi Lainnya</h2>
                <div class="grid sm:grid-cols-3 gap-4">
                    <?php foreach ($halamanLain as $lain): ?>
                        <a href="<?= route('halaman.show', $lain->slug) ?>"
                           class="group bg-white rounded-2xl border border-gray-100 overflow-hidden hover:shadow-md hover:-translate-y-0.5 transition-all duration-200">
                            <div class="h-28 bg-green-50 overflow-hidden">
                                <?php if ($lain->gambar): ?>
                                    <img src="<?= asset($lain->gambar) ?>" alt="<?= $lain->judul ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                <?php else: ?>
                                    <div class="w-full h-full flex items-center justify-center text-green-600 text-xs">Desa Sumberurip</div>
                                <?php endif; ?>
                            </div>
                            <div class="p-4">
                                <p class="text-sm font-semibold text-gray-800 leading-snug line-clamp-2"><?= $lain->judul ?></p>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <div class="pb-14 pt-2 fade-in fade-in-3">
            <a href="<?= route('welcome') ?>#sejarah-potensi" class="inline-flex items-center gap-2 text-green-700 font-semibold text-sm hover:underline">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Kembali ke Beranda
            </a>
        </div>
    </main>

    <footer class="bg-green-900 text-green-200 text-sm text-center py-6">
        &copy; <?= date('Y') ?> Pemerintah <?= $profil->nama_desa ?? 'Desa Sumberurip' ?>
    </footer>

</body>
</html>
