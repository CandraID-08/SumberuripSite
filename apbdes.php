<?php
require_once __DIR__ . '/config.php';

$profil = $pdo->query('SELECT * FROM profil_desas LIMIT 1')->fetch() ?: null;

$tahunTersedia = $pdo->query('SELECT DISTINCT tahun FROM apbdes ORDER BY tahun DESC')->fetchAll(PDO::FETCH_COLUMN);

$tahun = isset($_GET['tahun']) ? (int) $_GET['tahun'] : (int) ($tahunTersedia[0] ?? date('Y'));

$stmt = $pdo->prepare('SELECT * FROM apbdes WHERE tahun = ? ORDER BY jenis, urutan');
$stmt->execute([$tahun]);
$rows = $stmt->fetchAll();

$data = [];
foreach ($rows as $row) {
    $data[$row->jenis][] = $row;
}

$totalAnggaran = ['pendapatan' => 0, 'belanja' => 0, 'pembiayaan' => 0];
$totalRealisasi = ['pendapatan' => 0, 'belanja' => 0, 'pembiayaan' => 0];
foreach ($data as $jenis => $items) {
    foreach ($items as $item) {
        $totalAnggaran[$jenis] += (float) $item->anggaran;
        $totalRealisasi[$jenis] += (float) $item->realisasi;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Transparansi APBDes - <?= $profil->nama_desa ?? 'Desa Sumberurip' ?></title>
    <meta name="description" content="Informasi Anggaran Pendapatan dan Belanja Desa (APBDes) <?= $profil->nama_desa ?? 'Desa Sumberurip' ?> secara terbuka kepada masyarakat, sesuai prinsip keterbukaan informasi publik.">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 text-gray-800">

    <header class="bg-green-800 text-white">
        <div class="max-w-4xl mx-auto px-6 py-4 flex items-center justify-between">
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

    <main class="max-w-4xl mx-auto px-6 py-12">
        <h1 class="text-3xl font-extrabold text-green-800 mb-2">Transparansi APBDes</h1>
        <p class="text-gray-500 mb-6">Anggaran Pendapatan dan Belanja Desa <?= $profil->nama_desa ?? 'Desa Sumberurip' ?> dipublikasikan secara terbuka sebagai wujud akuntabilitas pengelolaan keuangan desa kepada masyarakat.</p>

        <?php /* Pemilih tahun  */ ?>
        <form method="GET" class="mb-8 flex items-center gap-3">
            <label class="text-sm font-medium text-gray-700">Tahun Anggaran:</label>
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
                Data APBDes untuk tahun <?= $tahun ?> belum tersedia. Silakan cek kembali nanti atau hubungi kantor desa.
            </div>
        <?php else: ?>
            <?php /* Ringkasan total  */ ?>
            <div class="grid sm:grid-cols-3 gap-4 mb-10">
                <?php foreach (['pendapatan' => 'Pendapatan', 'belanja' => 'Belanja', 'pembiayaan' => 'Pembiayaan'] as $key => $label): ?>
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                        <p class="text-xs text-gray-400 uppercase font-semibold mb-1"><?= $label ?></p>
                        <p class="text-lg font-bold text-green-800">Rp <?= number_format($totalAnggaran[$key], 0, ',', '.') ?></p>
                        <p class="text-xs text-gray-500 mt-1">Realisasi: Rp <?= number_format($totalRealisasi[$key], 0, ',', '.') ?></p>
                    </div>
                <?php endforeach; ?>
            </div>

            <?php /* Tabel rincian per jenis  */ ?>
            <?php foreach (['pendapatan' => 'Pendapatan Desa', 'belanja' => 'Belanja Desa', 'pembiayaan' => 'Pembiayaan Desa'] as $jenis => $label): ?>
                <?php if (isset($data[$jenis])): ?>
                    <div class="mb-10">
                        <h2 class="font-bold text-green-800 mb-4"><?= $label ?></h2>
                        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-x-auto">
                            <table class="w-full text-sm">
                                <thead class="bg-green-50 text-green-800">
                                    <tr>
                                        <th class="text-left px-4 py-3 font-semibold">Kategori</th>
                                        <th class="text-left px-4 py-3 font-semibold">Uraian</th>
                                        <th class="text-right px-4 py-3 font-semibold">Anggaran</th>
                                        <th class="text-right px-4 py-3 font-semibold">Realisasi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    <?php foreach ($data[$jenis] as $item): ?>
                                        <tr>
                                            <td class="px-4 py-3 text-gray-600"><?= $item->kategori ?></td>
                                            <td class="px-4 py-3"><?= $item->uraian ?></td>
                                            <td class="px-4 py-3 text-right">Rp <?= number_format($item->anggaran, 0, ',', '.') ?></td>
                                            <td class="px-4 py-3 text-right"><?= $item->realisasi !== null ? 'Rp ' . number_format($item->realisasi, 0, ',', '.') : '-' ?></td>
                                        </tr>
                                        <?php if ($item->keterangan): ?>
                                            <tr>
                                                <td colspan="4" class="px-4 pb-3 -mt-2 text-xs text-gray-400"><?= $item->keterangan ?></td>
                                            </tr>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                <?php endif; ?>
            <?php endforeach; ?>
        <?php endif; ?>

        <p class="text-xs text-gray-400 mt-6">Data ini disusun berdasarkan Peraturan Desa tentang APBDes dan bersifat informatif. Untuk salinan dokumen resmi, silakan hubungi kantor desa.</p>
    </main>

    <footer class="bg-green-900 text-green-200 text-sm text-center py-6">
        &copy; <?= date('Y') ?> Pemerintah <?= $profil->nama_desa ?? 'Desa Sumberurip' ?>
    </footer>

</body>
</html>
