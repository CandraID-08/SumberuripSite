<?php
require_once __DIR__ . '/config.php';

$profil = $pdo->query('SELECT * FROM profil_desas LIMIT 1')->fetch() ?: null;

$tahunTersedia = $pdo->query('SELECT DISTINCT tahun FROM statistik_penduduks ORDER BY tahun DESC')->fetchAll(PDO::FETCH_COLUMN);

$tahun = isset($_GET['tahun']) ? (int) $_GET['tahun'] : (int) ($tahunTersedia[0] ?? date('Y'));

$stmt = $pdo->prepare('SELECT * FROM statistik_penduduks WHERE tahun = ? ORDER BY kelompok, urutan');
$stmt->execute([$tahun]);
$rows = $stmt->fetchAll();

$data = [];
foreach ($rows as $row) {
    $data[$row->kelompok][] = $row;
}

$labelKelompok = [
    'jenis_kelamin' => 'Jenis Kelamin',
    'usia' => 'Kelompok Usia',
    'pekerjaan' => 'Mata Pencaharian',
    'pendidikan' => 'Tingkat Pendidikan',
    'agama' => 'Agama',
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Statistik Penduduk - <?= $profil->nama_desa ?? 'Desa Sumberurip' ?></title>
    <meta name="description" content="Data dan statistik kependudukan <?= $profil->nama_desa ?? 'Desa Sumberurip' ?>: jenis kelamin, usia, pekerjaan, pendidikan, dan agama penduduk.">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 text-gray-800">

    <header class="bg-green-800 text-white">
        <div class="max-w-5xl mx-auto px-6 py-4 flex items-center justify-between">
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

    <main class="max-w-5xl mx-auto px-6 py-12">
        <h1 class="text-3xl font-extrabold text-green-800 mb-2">Statistik Penduduk</h1>
        <p class="text-gray-500 mb-6">Data kependudukan <?= $profil->nama_desa ?? 'Desa Sumberurip' ?> berdasarkan jenis kelamin, kelompok usia, mata pencaharian, pendidikan, dan agama.</p>

        <form method="GET" class="mb-8 flex items-center gap-3">
            <label class="text-sm font-medium text-gray-700">Tahun Data:</label>
            <select name="tahun" onchange="this.form.submit()" class="border border-gray-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
                <?php if (count($tahunTersedia) > 0): foreach ($tahunTersedia as $t): ?>
                    <option value="<?= $t ?>" <?= (int) $t === $tahun ? 'selected' : '' ?>><?= $t ?></option>
                <?php endforeach; else: ?>
                    <option value="<?= $tahun ?>"><?= $tahun ?></option>
                <?php endif; ?>
            </select>
        </form>

        <?php if (empty($data)): ?>
            <div class="bg-yellow-50 border border-yellow-200 rounded-2xl p-6 text-sm text-gray-600">
                Data statistik penduduk untuk tahun <?= $tahun ?> belum tersedia. Silakan cek kembali nanti atau hubungi kantor desa.
            </div>
        <?php else: ?>
            <div class="grid md:grid-cols-2 gap-6">
                <?php foreach ($data as $kelompok => $items): ?>
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                        <h2 class="font-bold text-green-800 mb-1"><?= $labelKelompok[$kelompok] ?? ucfirst($kelompok) ?></h2>
                        <p class="text-xs text-gray-400 mb-4">Total: <?= number_format(array_sum(array_column($items, 'jumlah')), 0, ',', '.') ?> jiwa</p>
                        <canvas id="chart-<?= $kelompok ?>" height="220"></canvas>
                        <ul class="mt-4 space-y-1 text-sm">
                            <?php foreach ($items as $item): ?>
                                <li class="flex justify-between border-b border-gray-50 py-1">
                                    <span class="text-gray-600"><?= $item->label ?></span>
                                    <span class="font-semibold"><?= number_format($item->jumlah, 0, ',', '.') ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endforeach; ?>
            </div>

            <script>
                const palet = ['#15803d', '#22c55e', '#86efac', '#facc15', '#fb923c', '#38bdf8', '#a78bfa', '#f472b6'];

                <?php foreach ($data as $kelompok => $items): ?>
                    new Chart(document.getElementById('chart-<?= $kelompok ?>'), {
                        type: 'doughnut',
                        data: {
                            labels: <?= json_encode(array_column($items, 'label')) ?>,
                            datasets: [{
                                data: <?= json_encode(array_column($items, 'jumlah')) ?>,
                                backgroundColor: palet,
                            }]
                        },
                        options: {
                            plugins: { legend: { position: 'bottom', labels: { boxWidth: 12, font: { size: 11 } } } }
                        }
                    });
                <?php endforeach; ?>
            </script>
        <?php endif; ?>

        <p class="text-xs text-gray-400 mt-8">Data bersifat estimasi berdasarkan pemutakhiran data desa terakhir. Untuk data resmi terbaru, silakan hubungi kantor desa.</p>
    </main>

    <footer class="bg-green-900 text-green-200 text-sm text-center py-6">
        &copy; <?= date('Y') ?> Pemerintah <?= $profil->nama_desa ?? 'Desa Sumberurip' ?>
    </footer>

</body>
</html>
