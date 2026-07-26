<?php
require_once __DIR__ . '/config.php';

$profil = $pdo->query('SELECT * FROM profil_desas LIMIT 1')->fetch() ?: null;

$rows = $pdo->query("SELECT * FROM struktur_organisasi ORDER BY FIELD(kelompok, 'bpd','kepala_desa','sekretaris','kasi','kaur','dusun'), urutan")->fetchAll();
$s = ['bpd' => [], 'kepala_desa' => [], 'sekretaris' => [], 'kasi' => [], 'kaur' => [], 'dusun' => []];
foreach ($rows as $row) {
    $s[$row->kelompok][] = $row;
}
$labelKelompok = [
    'bpd' => 'BPD',
    'kepala_desa' => 'Kepala Desa',
    'sekretaris' => 'Sekretaris Desa',
    'kasi' => 'Kasi (Kepala Seksi)',
    'kaur' => 'Kaur (Kepala Urusan)',
    'dusun' => 'Kepala Dusun',
];
$adaData = count($rows) > 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Struktur Organisasi - <?= htmlspecialchars($profil->nama_desa ?? 'Desa Sumberurip') ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }

        /* ===== Org chart (tampilan desktop) ===== */
        .chart-box {
            box-sizing: border-box;
            border: 1.5px solid #16a34a;
            border-radius: 10px;
            overflow: hidden;
            background: #fff;
            width: 152px;
            text-align: center;
            box-shadow: 0 1px 3px rgba(0,0,0,0.06);
            flex-shrink: 0;
        }
        .chart-box .head {
            font-weight: 700;
            font-size: 11.5px;
            padding: 7px 5px;
            color: #14532d;
            line-height: 1.25;
        }
        .chart-box .name {
            font-weight: 600;
            font-size: 11.5px;
            padding: 7px 5px;
            border-top: 1.5px solid #16a34a;
        }
        .bg-bpd .head { background: #bbf7d0; }
        .bg-kades .head, .bg-sekdes .head { background: #bfdbfe; }
        .bg-kasi .head, .bg-kaur .head { background: #fef3c7; }
        .bg-dusun .head { background: #fed7aa; }

        .trunk {
            width: 2px;
            background: #94a3b8;
            margin: 0 auto;
        }
        .branch-row {
            box-sizing: border-box;
            display: inline-flex;
            gap: 14px;
            margin: 0 auto;
            position: relative;
            padding-top: 24px;
        }
        .branch-row::before {
            content: '';
            position: absolute;
            top: 0;
            left: 76px;
            right: 76px;
            height: 2px;
            background: #94a3b8;
        }
        .branch-row.single::before { display: none; }
        .branch-item { position: relative; padding-top: 24px; }
        .branch-item .stub2 {
            position: absolute;
            top: 0; left: 50%;
            width: 2px; height: 24px;
            background: #94a3b8;
            transform: translateX(-50%);
        }
        .branch-groups-wrap {
            display: inline-flex;
            gap: 40px;
            align-items: flex-start;
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-800">

    <header class="bg-green-900 text-white sticky top-0 z-40">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-4 flex items-center justify-between">
            <a href="<?= route('welcome') ?>" class="font-bold flex items-center gap-2">
                <span class="w-8 h-8 rounded-full flex items-center justify-center overflow-hidden">
    <img src="<?= asset('images/logo-desa.png') ?>" alt="Logo Desa" class="w-full h-full object-cover">
                </span>
                <?= htmlspecialchars($profil->nama_desa ?? 'Desa Sumberurip') ?>
            </a>
            <a href="<?= route('welcome') ?>" class="text-xs text-green-200 hover:text-white">&larr; Kembali ke beranda</a>
        </div>
    </header>

    <main class="max-w-6xl mx-auto px-4 sm:px-6 py-10">
        <div class="text-center mb-10">
            <p class="text-xs font-semibold text-green-700 uppercase tracking-wide mb-1">Struktur Organisasi</p>
            <h1 class="text-2xl md:text-3xl font-extrabold text-gray-900">Susunan Organisasi dan Tata Kerja (SOTK)</h1>
            <p class="text-sm text-gray-500 mt-2">Pemerintahan Desa <?= htmlspecialchars($profil->nama_desa ?? 'Sumberurip') ?>, Kecamatan <?= htmlspecialchars($profil->kecamatan ?? '') ?>, Kabupaten <?= htmlspecialchars($profil->kabupaten ?? '') ?></p>
        </div>

        <?php if (!$adaData): ?>
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-10 text-center text-gray-400 text-sm">
                Data struktur organisasi belum tersedia. Silakan hubungi kantor desa.
            </div>
        <?php else: ?>

        <div class="hidden lg:flex flex-col items-center overflow-x-auto pb-6">

            <div class="flex items-start gap-10">
                <?php foreach ($s['bpd'] as $item): ?>
                    <div class="chart-box bg-bpd">
                        <div class="head"><?= htmlspecialchars($item->jabatan) ?></div>
                        <div class="name"><?= htmlspecialchars($item->nama) ?></div>
                    </div>
                <?php endforeach; ?>
                <?php foreach ($s['kepala_desa'] as $item): ?>
                    <div class="chart-box bg-kades">
                        <div class="head"><?= htmlspecialchars($item->jabatan) ?></div>
                        <div class="name"><?= htmlspecialchars($item->nama) ?></div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="trunk" style="height:24px;"></div>
            <?php foreach ($s['sekretaris'] as $item): ?>
                <div class="chart-box bg-sekdes">
                    <div class="head"><?= htmlspecialchars($item->jabatan) ?></div>
                    <div class="name"><?= htmlspecialchars($item->nama) ?></div>
                </div>
            <?php endforeach; ?>

            <div class="trunk" style="height:24px;"></div>
            <div class="branch-groups-wrap">
                <?php if (count($s['kasi']) > 0): ?>
                    <div class="branch-row <?= count($s['kasi']) === 1 ? 'single' : '' ?>">
                        <?php foreach ($s['kasi'] as $item): ?>
                            <div class="branch-item">
                                <div class="stub2"></div>
                                <div class="chart-box bg-kasi">
                                    <div class="head"><?= htmlspecialchars($item->jabatan) ?></div>
                                    <div class="name"><?= htmlspecialchars($item->nama) ?></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                <?php if (count($s['kaur']) > 0): ?>
                    <div class="branch-row <?= count($s['kaur']) === 1 ? 'single' : '' ?>">
                        <?php foreach ($s['kaur'] as $item): ?>
                            <div class="branch-item">
                                <div class="stub2"></div>
                                <div class="chart-box bg-kaur">
                                    <div class="head"><?= htmlspecialchars($item->jabatan) ?></div>
                                    <div class="name"><?= htmlspecialchars($item->nama) ?></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <?php if (count($s['dusun']) > 0): ?>
                <div class="trunk" style="height:24px;"></div>
                <div class="branch-row <?= count($s['dusun']) === 1 ? 'single' : '' ?>">
                    <?php foreach ($s['dusun'] as $item): ?>
                        <div class="branch-item">
                            <div class="stub2"></div>
                            <div class="chart-box bg-dusun">
                                <div class="head"><?= htmlspecialchars($item->jabatan) ?></div>
                                <div class="name"><?= htmlspecialchars($item->nama) ?></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <p class="hidden lg:block text-center text-xs text-gray-400 mt-6">Geser layar kalau bagan terpotong di layar sempit.</p>

        <div class="lg:hidden space-y-6">
            <?php foreach ($labelKelompok as $key => $label): ?>
                <?php if (count($s[$key]) > 0): ?>
                    <div>
                        <h2 class="text-xs font-bold text-green-700 uppercase tracking-wide mb-2"><?= $label ?></h2>
                        <div class="grid sm:grid-cols-2 gap-3">
                            <?php foreach ($s[$key] as $item): ?>
                                <div class="bg-white rounded-xl border border-gray-100 shadow-sm px-4 py-3">
                                    <p class="font-semibold text-sm text-gray-800"><?= htmlspecialchars($item->jabatan) ?></p>
                                    <p class="text-xs text-gray-500 mt-0.5"><?= htmlspecialchars($item->nama) ?></p>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>

        <?php endif; ?>
    </main>

    <footer class="text-center text-xs text-gray-400 py-8">
        &copy; <?= date('Y') ?> Pemerintah Desa <?= htmlspecialchars($profil->nama_desa ?? 'Sumberurip') ?>
    </footer>
</body>
</html>