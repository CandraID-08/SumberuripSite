<?php
require_once __DIR__ . '/config.php';

// Halaman utama (beranda) — setara WelcomeController::index()
$profil = $pdo->query('SELECT * FROM profil_desas LIMIT 1')->fetch() ?: null;
$perangkat = $pdo->query('SELECT * FROM perangkat_desas ORDER BY urutan')->fetchAll();

$strukturRows = $pdo->query("SELECT * FROM struktur_organisasi ORDER BY FIELD(kelompok, 'bpd','kepala_desa','sekretaris','kasi','kaur','dusun'), urutan")->fetchAll();
$s = ['bpd' => [], 'kepala_desa' => [], 'sekretaris' => [], 'kasi' => [], 'kaur' => [], 'dusun' => []];
foreach ($strukturRows as $row) {
    $s[$row->kelompok][] = $row;
}
$labelKelompokStruktur = [
    'bpd' => 'BPD',
    'kepala_desa' => 'Kepala Desa',
    'sekretaris' => 'Sekretaris Desa',
    'kasi' => 'Kasi (Kepala Seksi)',
    'kaur' => 'Kaur (Kepala Urusan)',
    'dusun' => 'Kepala Dusun',
];
$berita = $pdo->query("SELECT * FROM beritas WHERE tampilkan = 1 ORDER BY tanggal DESC LIMIT 3")->fetchAll();
$galeri = $pdo->query('SELECT * FROM galeris ORDER BY urutan LIMIT 8')->fetchAll();
$halamanHome = $pdo->query('SELECT * FROM halaman_desas WHERE tampil_di_home = 1 ORDER BY urutan')->fetchAll();

$stmt = $pdo->query('SELECT k.*, u.name AS user_name FROM komentars k JOIN users u ON u.id = k.user_id ORDER BY k.created_at DESC');
$komentarRows = $stmt->fetchAll();
$komentar = [];
foreach ($komentarRows as $row) {
    $row->user = (object) ['name' => $row->user_name];
    $komentar[] = $row;
}

$sudahKomentar = false;
if (is_logged_in()) {
    $stmt = $pdo->prepare('SELECT COUNT(*) c FROM komentars WHERE user_id = ?');
    $stmt->execute([current_user()->id]);
    $sudahKomentar = (int) $stmt->fetch()->c > 0;
}

$fasilitas = $pdo->query('SELECT * FROM fasilitas_desas ORDER BY urutan')->fetchAll();
$potensi = $pdo->query('SELECT * FROM potensi_ekonomis ORDER BY urutan')->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $profil->nama_desa ?? (app_config('app.name') ?: 'Desa Sumberurip') ?> - Kecamatan <?= $profil->kecamatan ?? '' ?>, Kabupaten <?= $profil->kabupaten ?? '' ?></title>

    <?php /* SEO: meta description & keywords  */ ?>
    <?php
        $seoDeskripsi = $profil->deskripsi
            ?? 'Website resmi ' . ($profil->nama_desa ?? 'Desa Sumberurip') . ', Kecamatan ' . ($profil->kecamatan ?? '') . ', Kabupaten ' . ($profil->kabupaten ?? '') . '. Informasi profil desa, berita, layanan surat online, APBDes, statistik penduduk, dan pengaduan warga.';
        $seoDeskripsi = str_limit(strip_tags($seoDeskripsi), 160, '');
        $seoGambar = $profil->foto_desa ?? null;
    ?>
    <meta name="description" content="<?= $seoDeskripsi ?>">
    <meta name="keywords" content="<?= $profil->nama_desa ?? 'Desa Sumberurip' ?>, website desa, desa <?= $profil->kecamatan ?? '' ?>, layanan surat online, APBDes, pengaduan warga, profil desa">
    <meta name="author" content="Pemerintah <?= $profil->nama_desa ?? 'Desa Sumberurip' ?>">
    <link rel="canonical" href="<?= url('/') ?>">

    <?php /* Open Graph (Facebook, WhatsApp, dll)  */ ?>
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= $profil->nama_desa ?? 'Desa Sumberurip' ?> - Website Resmi Desa">
    <meta property="og:description" content="<?= $seoDeskripsi ?>">
    <meta property="og:url" content="<?= url('/') ?>">
    <meta property="og:locale" content="id_ID">
    <?php if ($seoGambar): ?>
        <meta property="og:image" content="<?= asset($seoGambar) ?>">
    <?php endif; ?>

    <?php /* Twitter Card  */ ?>
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= $profil->nama_desa ?? 'Desa Sumberurip' ?> - Website Resmi Desa">
    <meta name="twitter:description" content="<?= $seoDeskripsi ?>">
    <?php if ($seoGambar): ?>
        <meta name="twitter:image" content="<?= asset($seoGambar) ?>">
    <?php endif; ?>

    <?php /* Structured data (schema.org) biar Google ngerti ini situs pemerintahan desa  */ ?>
    <script type="application/ld+json">
    {
        "@@context": "https://schema.org",
        "@type": "GovernmentOrganization",
        "name": <?= json_encode($profil->nama_desa ?? 'Desa Sumberurip') ?>,
        "url": <?= json_encode(url('/')) ?>,
        "address": {
            "@type": "PostalAddress",
            "streetAddress": <?= json_encode($profil->alamat_kantor ?? '') ?>,
            "addressLocality": <?= json_encode($profil->kecamatan ?? '') ?>,
            "addressRegion": <?= json_encode($profil->kabupaten ?? '') ?>,
            "postalCode": <?= json_encode($profil->kode_pos ?? '') ?>,
            "addressCountry": "ID"
        },
        "telephone": <?= json_encode($profil->telepon ?? '') ?>,
        "email": <?= json_encode($profil->email ?? '') ?>
    }
    </script>

    <link rel="stylesheet" href="<?= asset('assets/app.css') ?>">
    <script type="module" src="<?= asset('assets/app.js') ?>"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/aos@2.3.1/dist/aos.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
        [x-cloak] { display: none !important; }
        .scrollbar-hide::-webkit-scrollbar { display: none; }
        .scrollbar-hide { scrollbar-width: none; -ms-overflow-style: none; }
        #back-to-top {
            opacity: 0;
            pointer-events: none;
            transform: translateY(12px);
            transition: opacity .25s ease, transform .25s ease;
        }
        #back-to-top.show {
            opacity: 1;
            pointer-events: auto;
            transform: translateY(0);
        }
        .kartu-hover {
            transition: transform .25s ease, box-shadow .25s ease;
        }
        .kartu-hover:hover {
            transform: translateY(-4px);
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-800" x-data="{ showTop: false }" @scroll.window="showTop = window.scrollY > 400">

    <?php /* NAVBAR  */ ?>
    <header 
        x-data="{ open: false, showNav: true, lastScroll: 0, menuOpen: false, akunOpen: false }"
        x-init="
            window.addEventListener('scroll', () => {
                if (window.innerWidth < 1024) {
                    showNav = true;
                    return;
                }
                let current = window.scrollY;
                if (current > lastScroll && current > 80) {
                    showNav = false;
                    open = false;
                } else {
                    showNav = true;
                }
                lastScroll = current;
            });
        "
        :class="showNav ? 'translate-y-0' : '-translate-y-full'"
        class="bg-green-800 text-white sticky top-0 z-50 shadow-md transition-transform duration-300"
    >
        <div class="max-w-6xl mx-auto px-6 py-3 flex items-center justify-between">
            <div class="flex items-center gap-3 flex-shrink-0">
                <div class="w-10 h-10 rounded-full flex items-center justify-center overflow-hidden">
                    <img src="<?= asset('images/logo-desa.png') ?>" alt="Logo <?= $profil->nama_desa ?? 'Desa Sumberurip' ?>" class="w-full h-full object-cover">
                </div>
                <div>
                    <p class="font-bold leading-tight"><?= $profil->nama_desa ?? 'Desa Sumberurip' ?></p>
                    <p class="text-xs text-green-200 leading-tight">Kec. <?= $profil->kecamatan ?? '' ?>, Kab. <?= $profil->kabupaten ?? '' ?></p>
                </div>
            </div>

            <div class="flex items-center gap-3 flex-shrink-0 ml-auto">
                <div class="relative hidden lg:block" @click.away="menuOpen = false">
                    <button @click="menuOpen = !menuOpen" type="button" class="flex items-center gap-1.5 hover:text-green-200 focus:outline-none">
                        Menu
                        <svg class="w-3.5 h-3.5 transition-transform" :class="menuOpen ? 'rotate-180' : ''" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div x-show="menuOpen" x-cloak x-transition.opacity class="absolute right-0 mt-2 w-72 bg-white text-gray-700 rounded-xl shadow-lg py-2 z-50 flex gap-1">
                        <div class="flex flex-col w-1/2">
                            <a href="#tentang" @click="menuOpen = false" class="block px-4 py-2 text-sm hover:bg-green-50 hover:text-green-800">Tentang</a>
                            <a href="#sejarah-potensi" @click="menuOpen = false" class="block px-4 py-2 text-sm hover:bg-green-50 hover:text-green-800">Sejarah & Potensi</a>
                            <a href="#statistik" @click="menuOpen = false" class="block px-4 py-2 text-sm hover:bg-green-50 hover:text-green-800">Statistik</a>
                            <a href="#perangkat" @click="menuOpen = false" class="block px-4 py-2 text-sm hover:bg-green-50 hover:text-green-800">Perangkat Desa</a>
                            <a href="<?= route('struktur.index') ?>" class="block px-4 py-2 text-sm hover:bg-green-50 hover:text-green-800">Struktur Organisasi</a>
                            <a href="#pengumuman" @click="menuOpen = false" class="block px-4 py-2 text-sm hover:bg-green-50 hover:text-green-800">Pengumuman</a>
                            <a href="#galeri" @click="menuOpen = false" class="block px-4 py-2 text-sm hover:bg-green-50 hover:text-green-800">Galeri</a>
                        </div>
                        <div class="flex flex-col w-1/2">
                            <a href="#lokasi" @click="menuOpen = false" class="block px-4 py-2 text-sm hover:bg-green-50 hover:text-green-800">Lokasi</a>
                            <a href="<?= route('apbdes.index') ?>" @click="menuOpen = false" class="block px-4 py-2 text-sm hover:bg-green-50 hover:text-green-800">APBDes</a>
                            <a href="<?= route('statistik.index') ?>" @click="menuOpen = false" class="block px-4 py-2 text-sm hover:bg-green-50 hover:text-green-800">Statistik Penduduk</a>
                            <a href="<?= route('layanan-surat.index') ?>" @click="menuOpen = false" class="block px-4 py-2 text-sm hover:bg-green-50 hover:text-green-800">Layanan Surat</a>
                            <a href="<?= route('pengaduan.index') ?>" @click="menuOpen = false" class="block px-4 py-2 text-sm hover:bg-green-50 hover:text-green-800">Pengaduan</a>
                            <a href="#komentar" @click="menuOpen = false" class="block px-4 py-2 text-sm hover:bg-green-50 hover:text-green-800">Komentar</a>
                            <a href="#kontak" @click="menuOpen = false" class="block px-4 py-2 text-sm hover:bg-green-50 hover:text-green-800">Kontak</a>
                        </div>
                    </div>
                </div>

                <span class="hidden lg:block w-px h-5 bg-white/20"></span>
                <?php if (is_logged_in()): ?>
                    <div class="relative hidden lg:block" @click.away="akunOpen = false">
                        <button @click="akunOpen = !akunOpen" type="button" class="flex items-center gap-1.5 text-xs text-green-200 hover:text-white focus:outline-none">
                            <svg class="w-4 h-4 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                            <span class="max-w-[90px] truncate" title="<?= auth()->user()->name ?>"><?= auth()->user()->name ?></span>
                            <svg class="w-3 h-3 transition-transform flex-shrink-0" :class="akunOpen ? 'rotate-180' : ''" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div x-show="akunOpen" x-cloak x-transition.opacity class="absolute right-0 mt-2 w-52 bg-white text-gray-700 rounded-xl shadow-lg py-2 z-50">
                            <?php if (auth()->user()->isAdmin()): ?>
                                <a href="<?= route('admin.edit') ?>" @click="akunOpen = false" class="block px-4 py-2 text-sm hover:bg-green-50 hover:text-green-800">Kelola Website</a>
                            <?php endif; ?>
                            <form method="POST" action="<?= route('logout') ?>">
                                <?= csrf_field() ?>
                                <button type="submit" class="w-full text-left px-4 py-2 text-sm hover:bg-green-50 hover:text-green-800">Logout</button>
                            </form>
                        </div>
                    </div>
                <?php else: ?>
                    <a href="<?= route('login') ?>" class="hidden lg:inline-block text-xs text-green-200 hover:text-white whitespace-nowrap">
                        Login
                    </a>
                    <a href="<?= route('register') ?>" class="hidden lg:inline-block text-xs text-green-200 hover:text-white whitespace-nowrap">
                        Daftar
                    </a>
                <?php endif; ?>
                <span class="hidden lg:block w-px h-5 bg-white/20"></span>
                <a href="#kontak" class="hidden lg:inline-block bg-white text-green-800 px-4 py-2 rounded-full text-sm font-semibold hover:bg-green-100 transition whitespace-nowrap">
                    Hubungi Kami
                </a>

                <button @click="open = !open" class="lg:hidden text-white focus:outline-none">
                    <svg x-show="!open" xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg x-show="open" xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>

        <div x-show="open" x-cloak class="lg:hidden bg-green-800 px-6 pb-4 flex flex-col gap-3 text-sm font-medium">
            <a href="#tentang" @click="open = false" class="hover:text-green-200">Tentang</a>
            <a href="#sejarah-potensi" @click="open = false" class="hover:text-green-200">Sejarah & Potensi</a>
            <a href="#statistik" @click="open = false" class="hover:text-green-200">Statistik</a>
            <a href="#pengumuman" @click="open = false" class="hover:text-green-200">Pengumuman</a>
            <a href="#perangkat" @click="open = false" class="hover:text-green-200">Perangkat Desa</a>
            <a href="<?= route('struktur.index') ?>" class="hover:text-green-200">Struktur Organisasi</a>
            <a href="#galeri" @click="open = false" class="hover:text-green-200">Galeri</a>
            <a href="#lokasi" @click="open = false" class="hover:text-green-200">Lokasi</a>
            <a href="#komentar" @click="open = false" class="hover:text-green-200">Komentar</a>
            <a href="<?= route('apbdes.index') ?>" @click="open = false" class="hover:text-green-200">APBDes</a>
            <a href="<?= route('statistik.index') ?>" @click="open = false" class="hover:text-green-200">Statistik Penduduk</a>
            <a href="<?= route('layanan-surat.index') ?>" @click="open = false" class="hover:text-green-200">Layanan Surat</a>
            <a href="<?= route('pengaduan.index') ?>" @click="open = false" class="hover:text-green-200">Pengaduan</a>
            <a href="#kontak" @click="open = false" class="hover:text-green-200">Kontak</a>
            <a href="#kontak" @click="open = false" class="bg-white text-green-800 px-4 py-2 rounded-full text-center font-semibold hover:bg-green-100 transition">
                Hubungi Kami
            </a>
            <?php if (is_logged_in()): ?>
                <?php if (auth()->user()->isAdmin()): ?>
                    <a href="<?= route('admin.edit') ?>" class="text-center text-yellow-300 text-xs pt-1">Kelola Website</a>
                <?php else: ?>
                    <span class="text-center text-green-300 text-xs pt-1">Halo, <?= auth()->user()->name ?></span>
                <?php endif; ?>
                <form method="POST" action="<?= route('logout') ?>">
                    <?= csrf_field() ?>
                    <button type="submit" class="w-full text-center text-green-300 text-xs">Logout</button>
                </form>
            <?php else: ?>
                <a href="<?= route('login') ?>" class="text-center text-green-300 text-xs pt-1">
                    Login
                </a>
                <a href="<?= route('register') ?>" class="text-center text-green-300 text-xs">
                    Daftar
                </a>
            <?php endif; ?>
        </div>
    </header>

    <?php /* HERO  */ ?>
    <section class="relative bg-gradient-to-br from-green-700 to-green-900 text-white overflow-hidden">
        <div class="max-w-6xl mx-auto px-6 py-20 md:py-28 grid md:grid-cols-2 gap-10 items-center relative z-10">
            <div>
                <span class="inline-block bg-white/10 text-green-100 text-xs font-semibold px-3 py-1 rounded-full mb-4">
                    Website Resmi Pemerintah Desa
                </span>
                <h1 class="text-3xl md:text-5xl font-extrabold leading-tight mb-4">
                    Selamat Datang di<br>
                    <span class="text-yellow-300"><?= $profil->nama_desa ?? 'Desa Sumberurip' ?></span>
                </h1>
                <p class="text-green-100 mb-8 max-w-md">
                    Melayani dengan transparan, membangun desa yang maju, mandiri, dan sejahtera bagi seluruh warga <?= $profil->kecamatan ?? '' ?>, <?= $profil->kabupaten ?? '' ?>.
                </p>
                <div class="flex gap-3 justify-center md:justify-start flex-wrap">
                    <a href="#tentang" class="bg-yellow-400 text-green-900 font-semibold px-6 py-3 rounded-full hover:bg-yellow-300 transition">
                        Jelajahi Desa
                    </a>
                    <a href="<?= route('pengaduan.index') ?>" class="border border-white/40 px-6 py-3 rounded-full hover:bg-white/10 transition">
                        Layanan Warga
                    </a>
                </div>
            </div>
            <!-- <div class="hidden md:block">
                <div class="bg-white/10 backdrop-blur rounded-3xl p-8 border border-white/20">
                    <div class="grid grid-cols-2 gap-4 text-center">
                        <div class="bg-white/10 rounded-2xl p-4">
                            <p class="text-3xl font-bold text-yellow-300"><?= $profil->jumlah_dusun ?? 0 ?></p>
                            <p class="text-xs text-green-100 mt-1">Dusun</p>
                        </div>
                        <div class="bg-white/10 rounded-2xl p-4">
                            <p class="text-3xl font-bold text-yellow-300"><?= number_format($profil->jumlah_kk ?? 0, 0, ',', '.') ?></p>
                            <p class="text-xs text-green-100 mt-1">Kepala Keluarga</p>
                        </div>
                        <div class="bg-white/10 rounded-2xl p-4">
                            <p class="text-3xl font-bold text-yellow-300"><?= number_format($profil->jumlah_penduduk ?? 0, 0, ',', '.') ?></p>
                            <p class="text-xs text-green-100 mt-1">Jiwa Penduduk</p>
                        </div>
                        <div class="bg-white/10 rounded-2xl p-4">
                            <p class="text-3xl font-bold text-yellow-300"><?= number_format($profil->luas_wilayah ?? 0, 0, ',', '.') ?></p>
                            <p class="text-xs text-green-100 mt-1">Ha Luas Wilayah</p>
                        </div>
                    </div>
                </div>
            </div> -->
        </div>
        <div class="absolute bottom-0 left-0 right-0 h-16 bg-gray-50" style="clip-path: ellipse(60% 100% at 50% 100%);"></div>
    </section>

    <?php /* TENTANG DESA  */ ?>
    <?php /* SAMBUTAN KEPALA DESA  */ ?>
    <?php if ($profil && $profil->sambutan): ?>
        <section id="sambutan" class="scroll-mt-24 max-w-6xl mx-auto px-6 py-16">
            <div class="bg-green-50 rounded-3xl p-8 md:p-12 grid md:grid-cols-3 gap-8 items-center" data-aos="fade-up">
                <div class="md:col-span-1 flex flex-col items-center text-center">
                    <div class="w-28 h-28 bg-green-200 rounded-full flex items-center justify-center text-4xl mb-4">👤</div>
                    <p class="font-bold text-green-900"><?= $profil->kepala_desa ?? 'Kepala Desa' ?></p>
                    <p class="text-xs text-gray-500">Kepala Desa <?= $profil->nama_desa ?? 'Sumberurip' ?></p>
                </div>
                <div class="md:col-span-2">
                    <h2 class="text-xl font-bold text-green-800 mb-3">Sambutan Kepala Desa</h2>
                    <p class="text-gray-600 leading-relaxed whitespace-pre-line"><?= $profil->sambutan ?></p>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <section id="tentang" class="scroll-mt-24 max-w-6xl mx-auto px-6 py-16 grid md:grid-cols-2 gap-10 items-center">
        <div class="bg-green-100 rounded-3xl h-72 flex items-center justify-center text-green-700" data-aos="fade-right">
            <?php if ($profil && $profil->foto_desa): ?>
                <img src="<?= asset($profil->foto_desa) ?>" alt="<?= $profil->nama_desa ?>" class="h-64 object-contain">
            <?php else: ?>
                <span class="text-sm">[ Foto / Peta Desa ]</span>
            <?php endif; ?>
        </div>
        <div data-aos="fade-left">
            <h2 class="text-2xl md:text-3xl font-bold text-green-800 mb-4">Tentang <?= $profil->nama_desa ?? 'Desa Sumberurip' ?></h2>
            <p class="text-gray-600 mb-4 leading-relaxed">
                <?= $profil->deskripsi ?? '' ?>
            </p>
            <ul class="space-y-2 text-sm text-gray-700">
                <li class="flex items-center gap-2">
                    <span class="w-2 h-2 bg-green-600 rounded-full"></span> Kepala Desa: <?= $profil->kepala_desa ?? '-' ?>
                </li>
                <li class="flex items-center gap-2">
                    <span class="w-2 h-2 bg-green-600 rounded-full"></span> Kode Pos: <?= $profil->kode_pos ?? '-' ?>
                </li>
                <li class="flex items-center gap-2">
                    <span class="w-2 h-2 bg-green-600 rounded-full"></span> Alamat Kantor Desa: <?= $profil->alamat_kantor ?? '-' ?>
                </li>
            </ul>
        </div>
    </section>

    <?php /* STATISTIK  */ ?>
    <section id="statistik" class="scroll-mt-24 bg-white border-y border-gray-100">
        <div class="max-w-6xl mx-auto px-6 py-14">
            <h2 class="text-2xl font-bold text-green-800 text-center mb-10">Data & Statistik Desa</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                <?php foreach ([
                    ['label' => 'Total Penduduk', 'value' => $profil->jumlah_penduduk ?? 0],
                    ['label' => 'Kepala Keluarga', 'value' => $profil->jumlah_kk ?? 0],
                    ['label' => 'Luas Wilayah (Ha)', 'value' => (int) ($profil->luas_wilayah ?? 0)],
                    ['label' => 'Jumlah Dusun', 'value' => $profil->jumlah_dusun ?? 0],
                ] as $stat): ?>
                    <div class="text-center p-6 rounded-2xl bg-green-50 hover:bg-green-100 transition kartu-hover" data-aos="zoom-in">
                        <p class="text-3xl font-extrabold text-green-700" data-counter="<?= $stat['value'] ?>">0</p>
                        <p class="text-sm text-gray-600 mt-1"><?= $stat['label'] ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="flex flex-wrap justify-center gap-4 mt-8">
                <a href="<?= route('statistik.index') ?>" class="inline-flex items-center gap-2 bg-green-700 text-white text-sm font-semibold px-5 py-2.5 rounded-full hover:bg-green-800 transition">
                    Lihat Statistik Penduduk Lengkap &rarr;
                </a>
                <a href="<?= route('apbdes.index') ?>" class="inline-flex items-center gap-2 bg-white border border-green-700 text-green-700 text-sm font-semibold px-5 py-2.5 rounded-full hover:bg-green-50 transition">
                    Lihat Transparansi APBDes &rarr;
                </a>
            </div>
        </div>
    </section>

    <?php /* FASILITAS & POTENSI EKONOMI DESA  */ ?>
    <?php if (count($fasilitas) > 0 || count($potensi) > 0): ?>
        <section id="fasilitas-potensi" class="scroll-mt-24 max-w-6xl mx-auto px-6 py-16">
            <?php if (count($fasilitas) > 0): ?>
                <h2 class="text-2xl font-bold text-green-800 mb-8">Fasilitas Desa</h2>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <?php foreach (array_slice($fasilitas, 0, 4) as $item): ?>
                        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 text-center hover:shadow-md transition kartu-hover" data-aos="fade-up">
                            <div class="text-3xl mb-2"><?= $item->ikon ?: '📌' ?></div>
                            <p class="text-xl font-extrabold text-green-700"><?= $item->jumlah ?></p>
                            <p class="text-xs text-gray-500 mt-1"><?= $item->nama ?> (<?= $item->satuan ?>)</p>
                        </div>
                    <?php endforeach; ?>
                </div>
                <?php if (count($fasilitas) > 4): ?>
                    <div class="text-center mt-6 mb-12">
                        <a href="<?= route('fasilitas.index') ?>" class="inline-flex items-center gap-2 text-green-700 text-sm font-semibold hover:underline">
                            Lihat Selengkapnya &rarr;
                        </a>
                    </div>
                <?php else: ?>
                    <div class="mb-12"></div>
                <?php endif; ?>
            <?php endif; ?>

            <?php if (count($potensi) > 0): ?>
                <h2 class="text-2xl font-bold text-green-800 mb-8">Potensi Ekonomi Desa</h2>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <?php foreach (array_slice($potensi, 0, 4) as $item): ?>
                        <div class="bg-green-50 rounded-2xl p-5 text-center hover:bg-green-100 transition kartu-hover" data-aos="fade-up">
                            <div class="text-3xl mb-2"><?= $item->ikon ?: '📌' ?></div>
                            <p class="text-lg font-bold text-green-800"><?= $item->nilai ?></p>
                            <p class="text-xs text-gray-500 mt-1"><?= $item->nama ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
                <?php if (count($potensi) > 4): ?>
                    <div class="text-center mt-6">
                        <a href="<?= route('fasilitas.index') ?>" class="inline-flex items-center gap-2 text-green-700 text-sm font-semibold hover:underline">
                            Lihat Selengkapnya &rarr;
                        </a>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </section>
    <?php endif; ?>

    <?php /* SEJARAH & POTENSI DESA (teaser, isi lengkap ada di halaman sendiri)  */ ?>
    <?php if (count($halamanHome) > 0): ?>
        <section id="sejarah-potensi" class="scroll-mt-24 max-w-6xl mx-auto px-6 py-16">
            <h2 class="text-2xl font-bold text-green-800 mb-8">Sejarah & Potensi Desa</h2>
            <div class="grid md:grid-cols-2 gap-6">
                <?php foreach ($halamanHome as $item): ?>
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-lg transition-all duration-300 flex flex-col kartu-hover" data-aos="fade-up">
                        <div class="h-40 bg-green-100 flex items-center justify-center text-green-600 text-xs">
                            <?php if ($item->gambar): ?>
                                <img src="<?= asset($item->gambar) ?>" alt="<?= $item->judul ?>" class="w-full h-full object-cover">
                            <?php else: ?>
                                [ Gambar ]
                            <?php endif; ?>
                        </div>
                        <div class="p-5 flex flex-col flex-1">
                            <h3 class="font-bold mb-2"><?= $item->judul ?></h3>
                            <p class="text-sm text-gray-500 mb-4 flex-1"><?= $item->ringkasan ?></p>
                            <a href="<?= route('halaman.show', $item->slug) ?>" class="text-green-700 text-sm font-semibold hover:underline">
                                Baca Selengkapnya &rarr;
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

    <?php /* PENGUMUMAN  */ ?>
    <section id="pengumuman" class="scroll-mt-24 max-w-6xl mx-auto px-6 py-16">
        <h2 class="text-2xl font-bold text-green-800 mb-8">Berita & Pengumuman</h2>
        <div class="grid md:grid-cols-3 gap-6">
            <?php if (count($berita) > 0): foreach ($berita as $item): ?>
                <a href="<?= route('berita.show', $item->slug) ?>" class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-lg hover:-translate-y-1 transition-all duration-300 flex flex-col" data-aos="fade-up">
                    <div class="h-36 bg-green-100 flex items-center justify-center text-green-600 text-xs">
                        <?php if ($item->gambar): ?>
                            <img src="<?= asset($item->gambar) ?>" alt="<?= $item->judul ?>" class="w-full h-full object-cover">
                        <?php else: ?>
                            [ Gambar Berita ]
                        <?php endif; ?>
                    </div>
                    <div class="p-5 flex flex-col flex-1">
                        <p class="text-xs text-green-600 font-semibold mb-1"><?= fmt_tanggal_indo($item->tanggal, 'd M Y') ?></p>
                        <h3 class="font-bold mb-2"><?= $item->judul ?></h3>
                        <p class="text-sm text-gray-500 mb-3 flex-1"><?= $item->ringkasan ?></p>
                        <span class="text-green-700 text-sm font-semibold">Baca Selengkapnya &rarr;</span>
                    </div>
                </a>
            <?php endforeach; else: ?>
                <p class="text-sm text-gray-500 col-span-3">Belum ada berita.</p>
            <?php endif; ?>
        </div>
    </section>


        <?php /* STRUKTUR ORGANISASI DESA -- pakai bagan cabang yang sama kayak halaman /struktur.php, biar konsisten  */ ?>
    <section id="perangkat" class="bg-green-800 text-white">
        <div class="max-w-6xl mx-auto px-6 py-16">
            <h2 class="text-2xl font-bold text-center mb-4">Struktur Organisasi <?= $profil->nama_desa ?? 'Desa Sumberurip' ?></h2>
            <p class="text-xs text-green-200 text-center mb-10">Susunan Organisasi dan Tata Kerja (SOTK) Pemerintahan Desa</p>

            <?php if (count($strukturRows) > 0): ?>
                <?php /* DESKTOP: bagan dengan cabang  */ ?>
                <div class="hidden lg:flex flex-col items-center overflow-x-auto pb-4">
                    <div class="flex items-start gap-10">
                        <?php foreach ($s['bpd'] as $item): ?>
                            <div class="home-chart-box home-bg-bpd">
                                <div class="head"><?= htmlspecialchars($item->jabatan) ?></div>
                                <div class="name"><?= htmlspecialchars($item->nama) ?></div>
                            </div>
                        <?php endforeach; ?>
                        <?php foreach ($s['kepala_desa'] as $item): ?>
                            <div class="home-chart-box home-bg-kades">
                                <div class="head"><?= htmlspecialchars($item->jabatan) ?></div>
                                <div class="name"><?= htmlspecialchars($item->nama) ?></div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="home-trunk" style="height:22px;"></div>
                    <?php foreach ($s['sekretaris'] as $item): ?>
                        <div class="home-chart-box home-bg-sekdes">
                            <div class="head"><?= htmlspecialchars($item->jabatan) ?></div>
                            <div class="name"><?= htmlspecialchars($item->nama) ?></div>
                        </div>
                    <?php endforeach; ?>

                    <div class="home-trunk" style="height:22px;"></div>
                    <div class="home-branch-groups-wrap">
                        <?php if (count($s['kasi']) > 0): ?>
                            <div class="home-branch-row <?= count($s['kasi']) === 1 ? 'single' : '' ?>">
                                <?php foreach ($s['kasi'] as $item): ?>
                                    <div class="home-branch-item">
                                        <div class="stub2"></div>
                                        <div class="home-chart-box home-bg-kasi">
                                            <div class="head"><?= htmlspecialchars($item->jabatan) ?></div>
                                            <div class="name"><?= htmlspecialchars($item->nama) ?></div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                        <?php if (count($s['kaur']) > 0): ?>
                            <div class="home-branch-row <?= count($s['kaur']) === 1 ? 'single' : '' ?>">
                                <?php foreach ($s['kaur'] as $item): ?>
                                    <div class="home-branch-item">
                                        <div class="stub2"></div>
                                        <div class="home-chart-box home-bg-kaur">
                                            <div class="head"><?= htmlspecialchars($item->jabatan) ?></div>
                                            <div class="name"><?= htmlspecialchars($item->nama) ?></div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <?php if (count($s['dusun']) > 0): ?>
                        <div class="home-trunk" style="height:22px;"></div>
                        <div class="home-branch-row <?= count($s['dusun']) === 1 ? 'single' : '' ?>">
                            <?php foreach ($s['dusun'] as $item): ?>
                                <div class="home-branch-item">
                                    <div class="stub2"></div>
                                    <div class="home-chart-box home-bg-dusun">
                                        <div class="head"><?= htmlspecialchars($item->jabatan) ?></div>
                                        <div class="name"><?= htmlspecialchars($item->nama) ?></div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <?php /* MOBILE/TABLET: list per kelompok  */ ?>
                <div class="lg:hidden space-y-6">
                    <?php foreach ($labelKelompokStruktur as $key => $label): ?>
                        <?php if (count($s[$key]) > 0): ?>
                            <div>
                                <h3 class="text-xs font-bold text-yellow-300 uppercase tracking-wide mb-2"><?= $label ?></h3>
                                <div class="grid sm:grid-cols-2 gap-3">
                                    <?php foreach ($s[$key] as $item): ?>
                                        <div class="bg-white/10 rounded-xl border border-white/10 px-4 py-3">
                                            <p class="font-semibold text-sm"><?= htmlspecialchars($item->jabatan) ?></p>
                                            <p class="text-xs text-green-200 mt-0.5"><?= htmlspecialchars($item->nama) ?></p>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>

                <p class="text-center mt-8">
                    <a href="<?= route('struktur.index') ?>" class="text-xs text-yellow-300 hover:underline">Lihat halaman struktur organisasi lengkap &rarr;</a>
                </p>
            <?php else: ?>
                <p class="text-sm text-green-200 text-center">Data struktur organisasi belum tersedia.</p>
            <?php endif; ?>
        </div>
    </section>

    <style>
        .home-chart-box {
            box-sizing: border-box;
            border: 1.5px solid #16a34a;
            border-radius: 10px;
            overflow: hidden;
            background: #fff;
            width: 150px;
            text-align: center;
            color: #1f2937;
            box-shadow: 0 1px 3px rgba(0,0,0,0.15);
            flex-shrink: 0;
        }
        .home-chart-box .head {
            font-weight: 700;
            font-size: 11.5px;
            padding: 7px 5px;
            color: #14532d;
            line-height: 1.25;
        }
        .home-chart-box .name {
            font-weight: 600;
            font-size: 11.5px;
            padding: 7px 5px;
            border-top: 1.5px solid #16a34a;
            color: #1f2937;
        }
        .home-bg-bpd .head { background: #bbf7d0; }
        .home-bg-kades .head, .home-bg-sekdes .head { background: #bfdbfe; }
        .home-bg-kasi .head, .home-bg-kaur .head { background: #fef3c7; }
        .home-bg-dusun .head { background: #fed7aa; }

        .home-trunk {
            width: 2px;
            background: rgba(255,255,255,0.4);
            margin: 0 auto;
        }
        .home-branch-row {
            box-sizing: border-box;
            display: inline-flex;
            gap: 14px;
            margin: 0 auto;
            position: relative;
            padding-top: 22px;
        }
        .home-branch-row::before {
            content: '';
            position: absolute;
            top: 0;
            left: 75px;
            right: 75px;
            height: 2px;
            background: rgba(255,255,255,0.4);
        }
        .home-branch-row.single::before { display: none; }
        .home-branch-item { position: relative; padding-top: 22px; }
        .home-branch-item .stub2 {
            position: absolute;
            top: 0; left: 50%;
            width: 2px; height: 22px;
            background: rgba(255,255,255,0.4);
            transform: translateX(-50%);
        }
        .home-branch-groups-wrap {
            display: inline-flex;
            gap: 40px;
            align-items: flex-start;
        }
    </style>
    <?php /* GALERI  */ ?>
    <section id="galeri" class="scroll-mt-24 max-w-6xl mx-auto px-6 py-16" x-data="{ lightboxOpen: false, activeIndex: 0, photos: [
        <?php foreach ($galeri as $foto): ?>
            { src: '<?= asset($foto->foto) ?>', judul: <?= json_encode($foto->judul) ?> },
        <?php endforeach; ?>
    ] }">
        <h2 class="text-2xl font-bold text-green-800 mb-8">Galeri Kegiatan Desa</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <?php if (count($galeri) > 0): foreach ($galeri as $__galeriIndex => $foto): ?>
                <button type="button" @click="activeIndex = <?= $__galeriIndex ?>; lightboxOpen = true" class="aspect-square bg-green-100 rounded-xl flex items-center justify-center text-green-600 text-xs overflow-hidden group cursor-zoom-in" data-aos="fade-up">
                    <img src="<?= asset($foto->foto) ?>" alt="<?= $foto->judul ?>" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                </button>
            <?php endforeach; else: ?>
                <p class="text-sm text-gray-500 col-span-4">Belum ada foto galeri.</p>
            <?php endif; ?>
        </div>

        <?php /* LIGHTBOX: overlay pembesar foto, tetap di halaman yang sama  */ ?>
        <div
            x-show="lightboxOpen"
            x-cloak
            @keydown.escape.window="lightboxOpen = false"
            @keydown.arrow-right.window="activeIndex = (activeIndex + 1) % photos.length"
            @keydown.arrow-left.window="activeIndex = (activeIndex - 1 + photos.length) % photos.length"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 z-[100] bg-black/90 flex items-center justify-center p-4"
            @click.self="lightboxOpen = false"
        >
            <?php /* Tombol tutup  */ ?>
            <button type="button" @click="lightboxOpen = false" class="absolute top-4 right-4 text-white/80 hover:text-white bg-white/10 hover:bg-white/20 rounded-full w-10 h-10 flex items-center justify-center text-xl transition">
                &times;
            </button>

            <?php /* Navigasi kiri  */ ?>
            <button type="button" @click="activeIndex = (activeIndex - 1 + photos.length) % photos.length" class="absolute left-4 top-1/2 -translate-y-1/2 text-white/80 hover:text-white bg-white/10 hover:bg-white/20 rounded-full w-10 h-10 flex items-center justify-center text-xl transition">
                &#8249;
            </button>

            <?php /* Foto: kotak di HP, box proporsional di layar lebih besar  */ ?>
            <div class="w-full max-w-[280px] sm:max-w-[340px] md:max-w-[400px]" style="max-width: min(90vw, 420px);">
                <div class="bg-black/30 rounded-2xl p-2">
                    <img :src="photos[activeIndex]?.src" :alt="photos[activeIndex]?.judul" class="w-full aspect-square object-cover rounded-xl" @click.stop>
                </div>
                <p class="text-white/80 text-center text-xs mt-3" x-text="photos[activeIndex]?.judul"></p>
                <p class="text-white/40 text-center text-xs mt-1" x-text="(activeIndex + 1) + ' / ' + photos.length"></p>
            </div>

            <?php /* Navigasi kanan  */ ?>
            <button type="button" @click="activeIndex = (activeIndex + 1) % photos.length" class="absolute right-4 top-1/2 -translate-y-1/2 text-white/80 hover:text-white bg-white/10 hover:bg-white/20 rounded-full w-10 h-10 flex items-center justify-center text-xl transition">
                &#8250;
            </button>
        </div>
    </section>

    <?php /* LOKASI DESA  */ ?>
    <section id="lokasi" class="scroll-mt-24 bg-green-800 text-white">
        <div class="max-w-6xl mx-auto px-6 py-16">
            <h2 class="text-2xl font-bold mb-2">Lokasi Desa</h2>
            <p class="text-sm text-green-200 mb-6">
                <?= $profil->alamat_kantor ?? ($profil->nama_desa . ', ' . $profil->kecamatan . ', ' . $profil->kabupaten) ?>
            </p>
            <div class="rounded-2xl overflow-hidden border border-white/10 h-96">
                <iframe
                    class="w-full h-full grayscale-[20%] contrast-[1.05]"
                    src="https://www.google.com/maps?q=<?= urlencode($profil->nama_desa . ' ' . $profil->kecamatan . ' ' . $profil->kabupaten) ?>&z=13&output=embed"
                    style="border:0;"
                    allowfullscreen=""
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>
        </div>
    </section>

    <?php /* KOMENTAR WARGA  */ ?>
    <section id="komentar" class="scroll-mt-24 max-w-6xl mx-auto px-6 py-16">
        <h2 class="text-2xl font-bold text-green-800 mb-2">Komentar Warga</h2>
        <p class="text-sm text-gray-500 mb-8">Sampaikan kesan, saran, atau masukan untuk desa kami.</p>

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

        <?php /* Daftar komentar  */ ?>
        <div class="space-y-3 max-h-96 overflow-y-auto pr-1 mb-6">
            <?php if (count($komentar) > 0): foreach ($komentar as $item): ?>
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4">
                    <p class="font-semibold text-sm text-gray-800"><?= $item->user->name ?? 'Warga' ?></p>
                    <p class="text-sm text-gray-600 mt-1"><?= $item->isi ?></p>
                    <p class="text-xs text-gray-400 mt-2"><?= time_ago($item->created_at) ?></p>
                </div>
            <?php endforeach; else: ?>
                <p class="text-sm text-gray-400">Belum ada komentar. Jadilah yang pertama!</p>
            <?php endif; ?>
        </div>

        <?php /* Form komentar / peringatan login, di bawah daftar komentar  */ ?>
        <div class="max-w-xl">
            <?php if (is_logged_in()): ?>
                <?php if ($sudahKomentar): ?>
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 text-sm text-gray-500">
                        Kamu sudah pernah mengirim komentar. Terima kasih atas partisipasinya!
                    </div>
                <?php else: ?>
                    <form method="POST" action="<?= route('komentar.store') ?>" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 space-y-4">
                        <?= csrf_field() ?>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Komentar Kamu</label>
                            <textarea name="isi" rows="4" required maxlength="500" class="w-full border border-gray-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500" placeholder="Tulis kesan atau masukan untuk desa..."></textarea>
                            <?php if (flash_error('isi')): $message = flash_error('isi'); ?> <p class="text-xs text-red-500 mt-1"><?= $message ?></p> <?php endif; ?>
                        </div>
                        <p class="text-xs text-gray-400">Catatan: komentar cuma bisa dikirim 1x, jadi pastikan sudah yakin sebelum kirim ya.</p>
                        <button type="submit" class="bg-green-700 text-white font-semibold px-6 py-2.5 rounded-lg hover:bg-green-800 transition">
                            Kirim Komentar
                        </button>
                    </form>
                <?php endif; ?>
            <?php else: ?>
                <div class="bg-yellow-50 border border-yellow-200 rounded-2xl p-6 text-sm text-gray-700 flex items-start gap-3">
                    <span class="text-yellow-500 text-lg leading-none">&#9888;</span>
                    <span>
                        <a href="<?= route('login') ?>" class="text-green-700 font-semibold hover:underline">Login</a> atau
                        <a href="<?= route('register') ?>" class="text-green-700 font-semibold hover:underline">daftar</a> dulu buat ninggalin komentar.
                    </span>
                </div>
            <?php endif; ?>~
        </div>
    </section>

    <?php /* KONTAK  */ ?>
    <section id="kontak" class="scroll-mt-24 bg-gray-100">
        <div class="max-w-6xl mx-auto px-6 py-16 grid md:grid-cols-2 gap-10">
            <div>
                <h2 class="text-2xl font-bold text-green-800 mb-4">Hubungi Kantor Desa</h2>
                <p class="text-gray-600 mb-6">Sampaikan pertanyaan, aduan, atau permohonan layanan administrasi kepada kami.</p>
                <ul class="space-y-3 text-sm text-gray-700">
                    <li>📍 <?= $profil->alamat_kantor ?? '-' ?></li>
                    <li>📞 <?= $profil->telepon ?? '-' ?></li>
                    <li>✉️ <?= $profil->email ?? '-' ?></li>
                    <li>🕒 <?= $profil->jam_operasional ?? '-' ?></li>
                </ul>
            </div>

            <?php if (session('success')): ?>
                <div class="md:col-span-2 bg-green-100 text-green-800 text-sm rounded-lg px-4 py-3">
                    <?= session('success') ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="<?= route('kontak.kirim') ?>" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 space-y-4">
                <?= csrf_field() ?>
                <input type="text" name="nama" value="<?= old('nama') ?>" placeholder="Nama Lengkap" class="w-full border border-gray-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
                <?php if (flash_error('nama')): $message = flash_error('nama'); ?> <p class="text-xs text-red-500"><?= $message ?></p> <?php endif; ?>

                <input type="email" name="email" value="<?= old('email') ?>" placeholder="Email" class="w-full border border-gray-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
                <?php if (flash_error('email')): $message = flash_error('email'); ?> <p class="text-xs text-red-500"><?= $message ?></p> <?php endif; ?>

                <textarea name="pesan" placeholder="Pesan Anda" rows="4" class="w-full border border-gray-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500"><?= old('pesan') ?></textarea>
                <?php if (flash_error('pesan')): $message = flash_error('pesan'); ?> <p class="text-xs text-red-500"><?= $message ?></p> <?php endif; ?>

                <button type="submit" class="w-full bg-green-700 text-white font-semibold py-2.5 rounded-lg hover:bg-green-800 transition">
                    Kirim Pesan
                </button>
            </form>
        </div>
    </section>

    <?php /* FOOTER  */ ?>
    <footer class="bg-green-900 text-green-200 text-sm">
        <div class="max-w-6xl mx-auto px-6 py-8 flex flex-col md:flex-row justify-between items-center gap-3">
            <p>&copy; <?= date('Y') ?> Pemerintah <?= $profil->nama_desa ?? 'Desa Sumberurip' ?> - Kecamatan <?= $profil->kecamatan ?? '' ?>, Kabupaten <?= $profil->kabupaten ?? '' ?></p>
            <p>Dibuat dengan Laravel</p>
        </div>
    </footer>

    <?php /* TOMBOL KE ATAS  */ ?>
    <button
        id="back-to-top"
        :class="{ show: showTop }"
        @click="window.scrollTo({ top: 0, behavior: 'smooth' })"
        class="fixed bottom-6 right-6 w-11 h-11 bg-green-700 hover:bg-green-800 text-white rounded-full shadow-lg flex items-center justify-center z-50"
        aria-label="Kembali ke atas"
    >
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7" />
        </svg>
    </button>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (window.AOS) {
                AOS.init({ duration: 700, once: true, offset: 60 });
            }

            const angkaStatistik = document.querySelectorAll('[data-counter]');
            const animasikanAngka = (el) => {
                const target = parseInt(el.getAttribute('data-counter'), 10) || 0;
                const durasi = 1200;
                const mulai = performance.now();
                function step(now) {
                    const progres = Math.min((now - mulai) / durasi, 1);
                    const nilai = Math.floor(progres * target);
                    el.textContent = nilai.toLocaleString('id-ID');
                    if (progres < 1) requestAnimationFrame(step);
                    else el.textContent = target.toLocaleString('id-ID');
                }
                requestAnimationFrame(step);
            };
            if (window.location.hash) {
                const target = document.querySelector(window.location.hash);
                if (target) {
                    const lompatKeTarget = () => target.scrollIntoView({ behavior: 'instant', block: 'start' });
                    lompatKeTarget();
                    setTimeout(lompatKeTarget, 150);
                    setTimeout(lompatKeTarget, 400);
                    window.addEventListener('load', () => setTimeout(lompatKeTarget, 50));
                }
            }

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        animasikanAngka(entry.target);
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.4 });
            angkaStatistik.forEach(el => observer.observe(el));
        });
    </script>

</body>
</html>