<?php
require_once __DIR__ . '/../config.php';
require_admin();

$profil = $pdo->query('SELECT * FROM profil_desas LIMIT 1')->fetch();
if (!$profil) {
    $pdo->exec("INSERT INTO profil_desas (nama_desa, kecamatan, kabupaten) VALUES ('Desa Sumberurip', 'Pebayuran', 'Bekasi')");
    $profil = $pdo->query('SELECT * FROM profil_desas LIMIT 1')->fetch();
}

$perangkat = $pdo->query('SELECT * FROM perangkat_desas ORDER BY urutan')->fetchAll();

$strukturRows = $pdo->query('SELECT * FROM struktur_organisasi ORDER BY FIELD(kelompok, \'bpd\',\'kepala_desa\',\'sekretaris\',\'kasi\',\'kaur\',\'dusun\'), urutan')->fetchAll();
$struktur = ['bpd' => [], 'kepala_desa' => [], 'sekretaris' => [], 'kasi' => [], 'kaur' => [], 'dusun' => []];
foreach ($strukturRows as $row) {
    $struktur[$row->kelompok][] = $row;
}
$labelKelompokStruktur = [
    'bpd' => 'BPD',
    'kepala_desa' => 'Kepala Desa',
    'sekretaris' => 'Sekretaris Desa',
    'kasi' => 'Kasi (Kepala Seksi)',
    'kaur' => 'Kaur (Kepala Urusan)',
    'dusun' => 'Kepala Dusun',
];
$berita = $pdo->query('SELECT * FROM beritas ORDER BY tanggal DESC')->fetchAll();
$galeri = $pdo->query('SELECT * FROM galeris ORDER BY urutan')->fetchAll();
$pesan = $pdo->query('SELECT * FROM pesans ORDER BY created_at DESC')->fetchAll();
$halaman = $pdo->query('SELECT * FROM halaman_desas ORDER BY urutan')->fetchAll();

$pengaduan = $pdo->query('SELECT p.*, u.name AS user_name FROM pengaduans p LEFT JOIN users u ON u.id = p.user_id ORDER BY p.created_at DESC')->fetchAll();
foreach ($pengaduan as $item) {
    $item->nama_pelapor = $item->user_name ?: ($item->nama ?: 'Warga');
}

$apbdes = $pdo->query('SELECT * FROM apbdes ORDER BY tahun DESC, jenis, urutan')->fetchAll();
$statistik = $pdo->query('SELECT * FROM statistik_penduduks ORDER BY tahun DESC, kelompok, urutan')->fetchAll();

$layananSurat = $pdo->query('SELECT l.*, u.name AS user_name FROM layanan_surats l JOIN users u ON u.id = l.user_id ORDER BY l.created_at DESC')->fetchAll();
foreach ($layananSurat as $item) {
    $item->user = (object) ['name' => $item->user_name];
}

$fasilitas = $pdo->query('SELECT * FROM fasilitas_desas ORDER BY urutan')->fetchAll();
$potensi = $pdo->query('SELECT * FROM potensi_ekonomis ORDER BY urutan')->fetchAll();

// Tandai semua pesan sebagai sudah dibaca begitu halaman dibuka
$pdo->exec('UPDATE pesans SET sudah_dibaca = 1 WHERE sudah_dibaca = 0');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin - Desa Sumberurip</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-gray-100 text-gray-800" x-data="{ tab: (new URLSearchParams(window.location.search)).get('tab') || 'profil' }">

    <?php /* HEADER  */ ?>
    <header class="bg-green-900 text-white sticky top-0 z-40">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-4 flex items-center justify-between flex-wrap gap-y-2">
            <div>
                <p class="font-bold">Admin Desa Sumberurip</p>
                <p class="text-xs text-green-300">Kelola data website desa</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="<?= route('welcome') ?>" target="_blank" class="text-xs text-green-200 hover:text-white whitespace-nowrap">
                    Lihat Website &rarr;
                </a>
                <form method="POST" action="<?= route('logout') ?>">
                    <?= csrf_field() ?>
                    <button type="submit" class="text-xs bg-white/10 hover:bg-white/20 px-3 py-1.5 rounded-lg whitespace-nowrap">
                        Logout
                    </button>
                </form>
            </div>
        </div>

        <?php /* TAB BAR  */ ?>
        <div class="max-w-6xl mx-auto px-6 overflow-x-auto">
            <div class="flex gap-1 text-sm font-medium whitespace-nowrap">
                <button @click="tab = 'profil'" :class="tab === 'profil' ? 'bg-white text-green-900' : 'text-green-200 hover:bg-white/10'" class="px-4 py-2.5 rounded-t-lg transition">Profil Desa</button>
                <button @click="tab = 'perangkat'" :class="tab === 'perangkat' ? 'bg-white text-green-900' : 'text-green-200 hover:bg-white/10'" class="px-4 py-2.5 rounded-t-lg transition">Perangkat Desa</button>
                <button @click="tab = 'struktur'" :class="tab === 'struktur' ? 'bg-white text-green-900' : 'text-green-200 hover:bg-white/10'" class="px-4 py-2.5 rounded-t-lg transition">Struktur Organisasi</button>
                <button @click="tab = 'berita'" :class="tab === 'berita' ? 'bg-white text-green-900' : 'text-green-200 hover:bg-white/10'" class="px-4 py-2.5 rounded-t-lg transition">Berita</button>
                <button @click="tab = 'galeri'" :class="tab === 'galeri' ? 'bg-white text-green-900' : 'text-green-200 hover:bg-white/10'" class="px-4 py-2.5 rounded-t-lg transition">Galeri</button>
                <button @click="tab = 'halaman'" :class="tab === 'halaman' ? 'bg-white text-green-900' : 'text-green-200 hover:bg-white/10'" class="px-4 py-2.5 rounded-t-lg transition">Halaman (Sejarah, dll)</button>
                <button @click="tab = 'apbdes'" :class="tab === 'apbdes' ? 'bg-white text-green-900' : 'text-green-200 hover:bg-white/10'" class="px-4 py-2.5 rounded-t-lg transition">APBDes</button>
                <button @click="tab = 'statistik'" :class="tab === 'statistik' ? 'bg-white text-green-900' : 'text-green-200 hover:bg-white/10'" class="px-4 py-2.5 rounded-t-lg transition">Statistik Penduduk</button>
                <button @click="tab = 'fasilitas'" :class="tab === 'fasilitas' ? 'bg-white text-green-900' : 'text-green-200 hover:bg-white/10'" class="px-4 py-2.5 rounded-t-lg transition">Fasilitas Desa</button>
                <button @click="tab = 'potensi'" :class="tab === 'potensi' ? 'bg-white text-green-900' : 'text-green-200 hover:bg-white/10'" class="px-4 py-2.5 rounded-t-lg transition">Potensi Ekonomi</button>
                <button @click="tab = 'layanan-surat'" :class="tab === 'layanan-surat' ? 'bg-white text-green-900' : 'text-green-200 hover:bg-white/10'" class="px-4 py-2.5 rounded-t-lg transition">
                    Layanan Surat
                    <?php if (count_where($layananSurat, 'status', 'diajukan') > 0): ?>
                        <span class="ml-1 text-xs bg-yellow-400 text-green-900 px-1.5 py-0.5 rounded-full"><?= count_where($layananSurat, 'status', 'diajukan') ?></span>
                    <?php endif; ?>
                </button>
                <button @click="tab = 'pengaduan'" :class="tab === 'pengaduan' ? 'bg-white text-green-900' : 'text-green-200 hover:bg-white/10'" class="px-4 py-2.5 rounded-t-lg transition">
                    Pengaduan
                    <?php if (count_where($pengaduan, 'status', 'diterima') > 0): ?>
                        <span class="ml-1 text-xs bg-yellow-400 text-green-900 px-1.5 py-0.5 rounded-full"><?= count_where($pengaduan, 'status', 'diterima') ?></span>
                    <?php endif; ?>
                </button>
                <button @click="tab = 'pesan'" :class="tab === 'pesan' ? 'bg-white text-green-900' : 'text-green-200 hover:bg-white/10'" class="px-4 py-2.5 rounded-t-lg transition">
                    Pesan Masuk
                    <?php if (count($pesan) > 0): ?>
                        <span class="ml-1 text-xs bg-green-600 text-white px-1.5 py-0.5 rounded-full"><?= count($pesan) ?></span>
                    <?php endif; ?>
                </button>
            </div>
        </div>
    </header>

    <main class="max-w-6xl mx-auto px-6 py-6">

        <?php if (session('success')): ?>
            <div class="mb-5 bg-green-100 text-green-800 text-sm rounded-lg px-4 py-3">
                <?= session('success') ?>
            </div>
        <?php endif; ?>
        <?php if (errors_any()): ?>
            <div class="mb-5 bg-red-100 text-red-700 text-sm rounded-lg px-4 py-3">
                <?= errors_first() ?>
            </div>
        <?php endif; ?>

        <?php /* ==================== TAB: PROFIL DESA ====================  */ ?>
        <div x-show="tab === 'profil'" x-cloak>
            <h2 class="text-xl font-bold mb-4">Profil Desa</h2>
            <form method="POST" action="<?= route('admin.profil.update') ?>" enctype="multipart/form-data" class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 space-y-5">
                <?= csrf_field() ?>
                <?= method_field('PUT') ?>

                <div class="grid md:grid-cols-3 gap-5">
                    <div class="md:col-span-2 grid sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Desa</label>
                            <input type="text" name="nama_desa" value="<?= old('nama_desa', $profil->nama_desa) ?>" class="w-full border border-gray-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Kecamatan</label>
                            <input type="text" name="kecamatan" value="<?= old('kecamatan', $profil->kecamatan) ?>" class="w-full border border-gray-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Kabupaten</label>
                            <input type="text" name="kabupaten" value="<?= old('kabupaten', $profil->kabupaten) ?>" class="w-full border border-gray-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Kepala Desa</label>
                            <input type="text" name="kepala_desa" value="<?= old('kepala_desa', $profil->kepala_desa) ?>" class="w-full border border-gray-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Foto Desa</label>
                        <div class="w-full h-32 bg-green-50 rounded-lg flex items-center justify-center overflow-hidden mb-2">
                            <?php if ($profil->foto_desa): ?>
                                <img src="<?= asset($profil->foto_desa) ?>" class="w-full h-full object-cover">
                            <?php else: ?>
                                <span class="text-xs text-gray-400">Belum ada foto</span>
                            <?php endif; ?>
                        </div>
                        <input type="file" name="foto_desa" accept="image/*" class="text-xs w-full">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi Desa</label>
                    <textarea name="deskripsi" rows="4" class="w-full border border-gray-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500"><?= old('deskripsi', $profil->deskripsi) ?></textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Sambutan Kepala Desa</label>
                    <textarea name="sambutan" rows="5" placeholder="Sambutan singkat dari kepala desa untuk warga & pengunjung website..." class="w-full border border-gray-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500"><?= old('sambutan', $profil->sambutan) ?></textarea>
                    <p class="text-xs text-gray-400 mt-1">Tampil di beranda sebagai kata sambutan dari Kepala Desa.</p>
                </div>

                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Link Facebook</label>
                        <input type="text" name="facebook" value="<?= old('facebook', $profil->facebook) ?>" placeholder="https://facebook.com/..." class="w-full border border-gray-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Link Instagram</label>
                        <input type="text" name="instagram" value="<?= old('instagram', $profil->instagram) ?>" placeholder="https://instagram.com/..." class="w-full border border-gray-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
                    </div>
                </div>

                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Kode Pos</label>
                        <input type="text" name="kode_pos" value="<?= old('kode_pos', $profil->kode_pos) ?>" class="w-full border border-gray-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Telepon</label>
                        <input type="text" name="telepon" value="<?= old('telepon', $profil->telepon) ?>" class="w-full border border-gray-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                        <input type="email" name="email" value="<?= old('email', $profil->email) ?>" class="w-full border border-gray-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Jam Operasional</label>
                        <input type="text" name="jam_operasional" value="<?= old('jam_operasional', $profil->jam_operasional) ?>" class="w-full border border-gray-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Alamat Kantor Desa</label>
                    <textarea name="alamat_kantor" rows="2" class="w-full border border-gray-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500"><?= old('alamat_kantor', $profil->alamat_kantor) ?></textarea>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Jumlah Dusun</label>
                        <input type="number" name="jumlah_dusun" value="<?= old('jumlah_dusun', $profil->jumlah_dusun) ?>" class="w-full border border-gray-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Kepala Keluarga</label>
                        <input type="number" name="jumlah_kk" value="<?= old('jumlah_kk', $profil->jumlah_kk) ?>" class="w-full border border-gray-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Jumlah Penduduk</label>
                        <input type="number" name="jumlah_penduduk" value="<?= old('jumlah_penduduk', $profil->jumlah_penduduk) ?>" class="w-full border border-gray-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Luas Wilayah (Ha)</label>
                        <input type="number" step="0.01" name="luas_wilayah" value="<?= old('luas_wilayah', $profil->luas_wilayah) ?>" class="w-full border border-gray-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
                    </div>
                </div>

                <button type="submit" class="bg-green-700 text-white font-semibold px-6 py-2.5 rounded-lg hover:bg-green-800 transition">
                    Simpan Perubahan
                </button>
            </form>
        </div>

        <?php /* ==================== TAB: PERANGKAT DESA ====================  */ ?>
        <div x-show="tab === 'perangkat'" x-cloak x-data="{ showAdd: false }">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-bold">Perangkat Desa</h2>
                <button @click="showAdd = !showAdd" class="bg-green-700 text-white text-sm font-semibold px-4 py-2 rounded-lg hover:bg-green-800 transition">
                    <span x-text="showAdd ? 'Tutup Form' : '+ Tambah Perangkat'"></span>
                </button>
            </div>

            <?php /* Form tambah, toggle-able  */ ?>
            <div x-show="showAdd" x-cloak class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 mb-5">
                <form method="POST" action="<?= route('admin.perangkat.store') ?>" enctype="multipart/form-data" class="grid sm:grid-cols-2 gap-4">
                    <?= csrf_field() ?>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nama</label>
                        <input type="text" name="nama" class="w-full border border-gray-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Jabatan</label>
                        <input type="text" name="jabatan" class="w-full border border-gray-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Urutan Tampil</label>
                        <input type="number" name="urutan" value="0" class="w-full border border-gray-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Foto</label>
                        <input type="file" name="foto" accept="image/*" class="text-sm w-full">
                    </div>
                    <div class="sm:col-span-2">
                        <button type="submit" class="bg-green-700 text-white font-semibold px-6 py-2 rounded-lg hover:bg-green-800 transition text-sm">
                            Simpan
                        </button>
                    </div>
                </form>
            </div>

            <?php /* Daftar perangkat, tiap baris punya toggle edit sendiri  */ ?>
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 text-gray-500 text-left">
                        <tr>
                            <th class="px-5 py-3">Foto</th>
                            <th class="px-5 py-3">Nama</th>
                            <th class="px-5 py-3">Jabatan</th>
                            <th class="px-5 py-3">Urutan</th>
                            <th class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php if (count($perangkat) > 0): foreach ($perangkat as $orang): ?>
                            <tr x-data="{ editing: false }">
                                <td class="px-5 py-3" colspan="5">
                                    <div x-show="!editing" class="flex items-center gap-4">
                                        <div class="w-10 h-10 rounded-full bg-green-50 overflow-hidden flex items-center justify-center text-xs text-gray-400 flex-shrink-0">
                                            <?php if ($orang->foto): ?>
                                                <img src="<?= asset($orang->foto) ?>" class="w-full h-full object-cover">
                                            <?php else: ?>
                                                -
                                            <?php endif; ?>
                                        </div>
                                        <div class="flex-1">
                                            <p class="font-medium"><?= $orang->nama ?></p>
                                            <p class="text-gray-500 text-xs"><?= $orang->jabatan ?> &middot; urutan <?= $orang->urutan ?></p>
                                        </div>
                                        <button @click="editing = true" class="text-green-700 hover:underline text-xs">Edit</button>
                                        <form method="POST" action="<?= route('admin.perangkat.destroy', $orang) ?>" onsubmit="return confirm('Yakin hapus data ini?')">
                                            <?= csrf_field() ?>
                                            <?= method_field('DELETE') ?>
                                            <button type="submit" class="text-red-500 hover:underline text-xs">Hapus</button>
                                        </form>
                                    </div>

                                    <form x-show="editing" x-cloak method="POST" action="<?= route('admin.perangkat.update', $orang) ?>" enctype="multipart/form-data" class="grid sm:grid-cols-2 gap-3 py-2">
                                        <?= csrf_field() ?>
                                        <?= method_field('PUT') ?>
                                        <div>
                                            <label class="block text-xs font-medium text-gray-700 mb-1">Nama</label>
                                            <input type="text" name="nama" value="<?= $orang->nama ?>" class="w-full border border-gray-200 rounded-lg px-3 py-1.5 text-sm">
                                        </div>
                                        <div>
                                            <label class="block text-xs font-medium text-gray-700 mb-1">Jabatan</label>
                                            <input type="text" name="jabatan" value="<?= $orang->jabatan ?>" class="w-full border border-gray-200 rounded-lg px-3 py-1.5 text-sm">
                                        </div>
                                        <div>
                                            <label class="block text-xs font-medium text-gray-700 mb-1">Urutan</label>
                                            <input type="number" name="urutan" value="<?= $orang->urutan ?>" class="w-full border border-gray-200 rounded-lg px-3 py-1.5 text-sm">
                                        </div>
                                        <div>
                                            <label class="block text-xs font-medium text-gray-700 mb-1">Ganti Foto (opsional)</label>
                                            <input type="file" name="foto" accept="image/*" class="text-xs w-full">
                                        </div>
                                        <div class="sm:col-span-2 flex gap-2">
                                            <button type="submit" class="bg-green-700 text-white text-xs font-semibold px-4 py-1.5 rounded-lg hover:bg-green-800">Simpan</button>
                                            <button type="button" @click="editing = false" class="text-xs text-gray-500 px-4 py-1.5 hover:bg-gray-100 rounded-lg">Batal</button>
                                        </div>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; else: ?>
                            <tr><td class="px-5 py-6 text-center text-gray-400">Belum ada data perangkat desa.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <?php /* ==================== TAB: STRUKTUR ORGANISASI ====================  */ ?>
        <div x-show="tab === 'struktur'" x-cloak x-data="{ showAdd: false }">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-bold">Struktur Organisasi</h2>
                <button @click="showAdd = !showAdd" class="bg-green-700 text-white text-sm font-semibold px-4 py-2 rounded-lg hover:bg-green-800 transition">
                    <span x-text="showAdd ? 'Tutup Form' : '+ Tambah Jabatan'"></span>
                </button>
            </div>

            <p class="text-xs text-gray-500 mb-4">Data ini dipakai buat bagan struktur organisasi di halaman publik. Isi "Kelompok" sesuai posisinya di bagan (BPD & Kepala Desa sejajar di puncak, Sekretaris Desa di bawahnya, Kasi & Kaur jadi cabang kiri/kanan, Kepala Dusun di baris paling bawah).</p>

            <?php /* Form tambah, toggle-able  */ ?>
            <div x-show="showAdd" x-cloak class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 mb-5">
                <form method="POST" action="<?= route('admin.struktur.store') ?>" class="grid sm:grid-cols-2 gap-4">
                    <?= csrf_field() ?>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Kelompok</label>
                        <select name="kelompok" class="w-full border border-gray-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
                            <?php foreach ($labelKelompokStruktur as $key => $label): ?>
                                <option value="<?= $key ?>"><?= $label ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Urutan Tampil</label>
                        <input type="number" name="urutan" value="0" class="w-full border border-gray-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Jabatan</label>
                        <input type="text" name="jabatan" placeholder="Contoh: Kasi Pemerintahan" class="w-full border border-gray-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Pejabat</label>
                        <input type="text" name="nama" class="w-full border border-gray-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
                    </div>
                    <div class="sm:col-span-2">
                        <button type="submit" class="bg-green-700 text-white font-semibold px-6 py-2 rounded-lg hover:bg-green-800 transition text-sm">
                            Simpan
                        </button>
                    </div>
                </form>
            </div>

            <?php /* Daftar per kelompok  */ ?>
            <?php foreach ($labelKelompokStruktur as $key => $label): ?>
                <div class="mb-5">
                    <h3 class="text-sm font-bold text-gray-500 uppercase tracking-wide mb-2"><?= $label ?></h3>
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                        <?php if (count($struktur[$key]) > 0): ?>
                            <table class="w-full text-sm">
                                <tbody class="divide-y divide-gray-100">
                                    <?php foreach ($struktur[$key] as $item): ?>
                                        <tr x-data="{ editing: false }">
                                            <td class="px-5 py-3">
                                                <div x-show="!editing" class="flex items-center gap-4">
                                                    <div class="flex-1">
                                                        <p class="font-medium"><?= $item->jabatan ?></p>
                                                        <p class="text-gray-500 text-xs"><?= $item->nama ?> &middot; urutan <?= $item->urutan ?></p>
                                                    </div>
                                                    <button @click="editing = true" class="text-green-700 hover:underline text-xs">Edit</button>
                                                    <form method="POST" action="<?= route('admin.struktur.destroy', $item) ?>" onsubmit="return confirm('Yakin hapus data ini?')">
                                                        <?= csrf_field() ?>
                                                        <?= method_field('DELETE') ?>
                                                        <button type="submit" class="text-red-500 hover:underline text-xs">Hapus</button>
                                                    </form>
                                                </div>

                                                <form x-show="editing" x-cloak method="POST" action="<?= route('admin.struktur.update', $item) ?>" class="grid sm:grid-cols-2 gap-3 py-2">
                                                    <?= csrf_field() ?>
                                                    <?= method_field('PUT') ?>
                                                    <div>
                                                        <label class="block text-xs font-medium text-gray-700 mb-1">Kelompok</label>
                                                        <select name="kelompok" class="w-full border border-gray-200 rounded-lg px-3 py-1.5 text-sm">
                                                            <?php foreach ($labelKelompokStruktur as $k2 => $l2): ?>
                                                                <option value="<?= $k2 ?>" <?= $k2 === $item->kelompok ? 'selected' : '' ?>><?= $l2 ?></option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs font-medium text-gray-700 mb-1">Urutan</label>
                                                        <input type="number" name="urutan" value="<?= $item->urutan ?>" class="w-full border border-gray-200 rounded-lg px-3 py-1.5 text-sm">
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs font-medium text-gray-700 mb-1">Jabatan</label>
                                                        <input type="text" name="jabatan" value="<?= $item->jabatan ?>" class="w-full border border-gray-200 rounded-lg px-3 py-1.5 text-sm">
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs font-medium text-gray-700 mb-1">Nama Pejabat</label>
                                                        <input type="text" name="nama" value="<?= $item->nama ?>" class="w-full border border-gray-200 rounded-lg px-3 py-1.5 text-sm">
                                                    </div>
                                                    <div class="sm:col-span-2 flex gap-2">
                                                        <button type="submit" class="bg-green-700 text-white text-xs font-semibold px-4 py-1.5 rounded-lg hover:bg-green-800">Simpan</button>
                                                        <button type="button" @click="editing = false" class="text-xs text-gray-500 px-4 py-1.5 hover:bg-gray-100 rounded-lg">Batal</button>
                                                    </div>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php else: ?>
                            <p class="px-5 py-4 text-center text-gray-400 text-xs">Belum ada data <?= strtolower($label) ?>.</p>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>

            <a href="<?= route('struktur.index') ?>" target="_blank" class="text-xs text-green-700 hover:underline">Lihat bagan struktur di halaman publik &rarr;</a>
        </div>

        <?php /* ==================== TAB: BERITA ====================  */ ?>
        <div x-show="tab === 'berita'" x-cloak x-data="{ showAdd: false }">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-bold">Berita & Pengumuman</h2>
                <button @click="showAdd = !showAdd" class="bg-green-700 text-white text-sm font-semibold px-4 py-2 rounded-lg hover:bg-green-800 transition">
                    <span x-text="showAdd ? 'Tutup Form' : '+ Tambah Berita'"></span>
                </button>
            </div>

            <div x-show="showAdd" x-cloak class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 mb-5">
                <form method="POST" action="<?= route('admin.berita.store') ?>" enctype="multipart/form-data" class="space-y-4">
                    <?= csrf_field() ?>
                    <div class="grid sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Judul</label>
                            <input type="text" name="judul" class="w-full border border-gray-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal</label>
                            <input type="date" name="tanggal" value="<?= date('Y-m-d') ?>" class="w-full border border-gray-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Ringkasan</label>
                        <textarea name="ringkasan" rows="2" class="w-full border border-gray-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500"></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Isi Lengkap (opsional)</label>
                        <textarea name="isi" rows="4" class="w-full border border-gray-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500"></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Gambar</label>
                        <input type="file" name="gambar" accept="image/*" class="text-sm w-full">
                    </div>
                    <label class="flex items-center gap-2 text-sm text-gray-700">
                        <input type="checkbox" name="tampilkan" value="1" checked>
                        Tampilkan di website
                    </label>
                    <button type="submit" class="bg-green-700 text-white font-semibold px-6 py-2 rounded-lg hover:bg-green-800 transition text-sm">
                        Simpan
                    </button>
                </form>
            </div>

            <div class="space-y-3">
                <?php if (count($berita) > 0): foreach ($berita as $item): ?>
                    <div x-data="{ editing: false }" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                        <div x-show="!editing" class="flex items-center justify-between gap-4">
                            <div>
                                <p class="font-medium"><?= $item->judul ?></p>
                                <p class="text-xs text-gray-500"><?= fmt_tanggal($item->tanggal, 'd M Y') ?> &middot; <?= $item->tampilkan ? 'Tampil' : 'Disembunyikan' ?></p>
                            </div>
                            <div class="flex gap-3 text-xs flex-shrink-0">
                                <button @click="editing = true" class="text-green-700 hover:underline">Edit</button>
                                <form method="POST" action="<?= route('admin.berita.destroy', $item) ?>" onsubmit="return confirm('Yakin hapus berita ini?')">
                                    <?= csrf_field() ?>
                                    <?= method_field('DELETE') ?>
                                    <button type="submit" class="text-red-500 hover:underline">Hapus</button>
                                </form>
                            </div>
                        </div>

                        <form x-show="editing" x-cloak method="POST" action="<?= route('admin.berita.update', $item) ?>" enctype="multipart/form-data" class="space-y-3 pt-2">
                            <?= csrf_field() ?>
                            <?= method_field('PUT') ?>
                            <div class="grid sm:grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-xs font-medium text-gray-700 mb-1">Judul</label>
                                    <input type="text" name="judul" value="<?= $item->judul ?>" class="w-full border border-gray-200 rounded-lg px-3 py-1.5 text-sm">
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-700 mb-1">Tanggal</label>
                                    <input type="date" name="tanggal" value="<?= fmt_tanggal($item->tanggal, 'Y-m-d') ?>" class="w-full border border-gray-200 rounded-lg px-3 py-1.5 text-sm">
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Ringkasan</label>
                                <textarea name="ringkasan" rows="2" class="w-full border border-gray-200 rounded-lg px-3 py-1.5 text-sm"><?= $item->ringkasan ?></textarea>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Isi Lengkap</label>
                                <textarea name="isi" rows="4" class="w-full border border-gray-200 rounded-lg px-3 py-1.5 text-sm"><?= $item->isi ?></textarea>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Ganti Gambar (opsional)</label>
                                <input type="file" name="gambar" accept="image/*" class="text-xs w-full">
                            </div>
                            <label class="flex items-center gap-2 text-xs text-gray-700">
                                <input type="checkbox" name="tampilkan" value="1" <?= $item->tampilkan ? 'checked' : '' ?>>
                                Tampilkan di website
                            </label>
                            <div class="flex gap-2">
                                <button type="submit" class="bg-green-700 text-white text-xs font-semibold px-4 py-1.5 rounded-lg hover:bg-green-800">Simpan</button>
                                <button type="button" @click="editing = false" class="text-xs text-gray-500 px-4 py-1.5 hover:bg-gray-100 rounded-lg">Batal</button>
                            </div>
                        </form>
                    </div>
                <?php endforeach; else: ?>
                    <p class="text-center text-gray-400 py-10">Belum ada berita.</p>
                <?php endif; ?>
            </div>
        </div>

        <?php /* ==================== TAB: GALERI ====================  */ ?>
        <div x-show="tab === 'galeri'" x-cloak x-data="{ showAdd: false }">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-bold">Galeri</h2>
                <button @click="showAdd = !showAdd" class="bg-green-700 text-white text-sm font-semibold px-4 py-2 rounded-lg hover:bg-green-800 transition">
                    <span x-text="showAdd ? 'Tutup Form' : '+ Tambah Foto'"></span>
                </button>
            </div>

            <div x-show="showAdd" x-cloak class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 mb-5">
                <form method="POST" action="<?= route('admin.galeri.store') ?>" enctype="multipart/form-data" class="grid sm:grid-cols-2 gap-4">
                    <?= csrf_field() ?>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Judul (opsional)</label>
                        <input type="text" name="judul" class="w-full border border-gray-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Urutan Tampil</label>
                        <input type="number" name="urutan" value="0" class="w-full border border-gray-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Foto</label>
                        <input type="file" name="foto" accept="image/*" required class="text-sm w-full">
                    </div>
                    <div class="sm:col-span-2">
                        <button type="submit" class="bg-green-700 text-white font-semibold px-6 py-2 rounded-lg hover:bg-green-800 transition text-sm">
                            Simpan
                        </button>
                    </div>
                </form>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <?php if (count($galeri) > 0): foreach ($galeri as $foto): ?>
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                        <div class="aspect-square bg-green-50">
                            <img src="<?= asset($foto->foto) ?>" class="w-full h-full object-cover">
                        </div>
                        <div class="p-3">
                            <p class="text-xs text-gray-600 truncate mb-2"><?= $foto->judul ?: '(tanpa judul)' ?></p>
                            <form method="POST" action="<?= route('admin.galeri.destroy', $foto) ?>" onsubmit="return confirm('Yakin hapus foto ini?')">
                                <?= csrf_field() ?>
                                <?= method_field('DELETE') ?>
                                <button type="submit" class="text-xs text-red-500 hover:underline">Hapus</button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; else: ?>
                    <p class="col-span-4 text-center text-gray-400 py-10">Belum ada foto galeri.</p>
                <?php endif; ?>
            </div>
        </div>

        <?php /* ==================== TAB: HALAMAN (SEJARAH, POTENSI, DLL) ====================  */ ?>
        <div x-show="tab === 'halaman'" x-cloak x-data="{ showAdd: false }">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-bold">Halaman Tambahan (Sejarah, Pertanian, dll)</h2>
                <button @click="showAdd = !showAdd" class="bg-green-700 text-white text-sm font-semibold px-4 py-2 rounded-lg hover:bg-green-800 transition">
                    <span x-text="showAdd ? 'Tutup Form' : '+ Tambah Halaman'"></span>
                </button>
            </div>
            <p class="text-xs text-gray-500 mb-4">
                Ringkasan bakal tampil sebagai teaser di halaman utama (section "Sejarah & Potensi"), isi lengkap tampil di halaman terpisah pas warga klik "Baca Selengkapnya".
            </p>

            <div x-show="showAdd" x-cloak class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 mb-5">
                <form method="POST" action="<?= route('admin.halaman.store') ?>" enctype="multipart/form-data" class="space-y-4">
                    <?= csrf_field() ?>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Judul (misal: Sejarah Desa, Potensi Pertanian)</label>
                        <input type="text" name="judul" class="w-full border border-gray-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Ringkasan (buat teaser di halaman utama)</label>
                        <textarea name="ringkasan" rows="2" class="w-full border border-gray-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500"></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Isi Lengkap</label>
                        <textarea name="konten" rows="8" class="w-full border border-gray-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500"></textarea>
                    </div>
                    <div class="grid sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Gambar (opsional)</label>
                            <input type="file" name="gambar" accept="image/*" class="text-sm w-full">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Urutan Tampil</label>
                            <input type="number" name="urutan" value="0" class="w-full border border-gray-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
                        </div>
                    </div>
                    <label class="flex items-center gap-2 text-sm text-gray-700">
                        <input type="checkbox" name="tampil_di_home" value="1" checked>
                        Tampilkan teaser-nya di halaman utama
                    </label>
                    <button type="submit" class="bg-green-700 text-white font-semibold px-6 py-2 rounded-lg hover:bg-green-800 transition text-sm">
                        Simpan
                    </button>
                </form>
            </div>

            <div class="space-y-3">
                <?php if (count($halaman) > 0): foreach ($halaman as $item): ?>
                    <div x-data="{ editing: false }" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                        <div x-show="!editing" class="flex items-center justify-between gap-4">
                            <div>
                                <p class="font-medium"><?= $item->judul ?></p>
                                <p class="text-xs text-gray-500">
                                    <?= $item->tampil_di_home ? 'Tampil di beranda' : 'Disembunyikan dari beranda' ?>
                                    &middot; <a href="<?= route('halaman.show', $item->slug) ?>" target="_blank" class="text-green-700 hover:underline">Lihat halaman &rarr;</a>
                                </p>
                            </div>
                            <div class="flex gap-3 text-xs flex-shrink-0">
                                <button @click="editing = true" class="text-green-700 hover:underline">Edit</button>
                                <form method="POST" action="<?= route('admin.halaman.destroy', $item) ?>" onsubmit="return confirm('Yakin hapus halaman ini?')">
                                    <?= csrf_field() ?>
                                    <?= method_field('DELETE') ?>
                                    <button type="submit" class="text-red-500 hover:underline">Hapus</button>
                                </form>
                            </div>
                        </div>

                        <form x-show="editing" x-cloak method="POST" action="<?= route('admin.halaman.update', $item) ?>" enctype="multipart/form-data" class="space-y-3 pt-2">
                            <?= csrf_field() ?>
                            <?= method_field('PUT') ?>
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Judul</label>
                                <input type="text" name="judul" value="<?= $item->judul ?>" class="w-full border border-gray-200 rounded-lg px-3 py-1.5 text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Ringkasan</label>
                                <textarea name="ringkasan" rows="2" class="w-full border border-gray-200 rounded-lg px-3 py-1.5 text-sm"><?= $item->ringkasan ?></textarea>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Isi Lengkap</label>
                                <textarea name="konten" rows="8" class="w-full border border-gray-200 rounded-lg px-3 py-1.5 text-sm"><?= $item->konten ?></textarea>
                            </div>
                            <div class="grid sm:grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-xs font-medium text-gray-700 mb-1">Ganti Gambar (opsional)</label>
                                    <input type="file" name="gambar" accept="image/*" class="text-xs w-full">
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-700 mb-1">Urutan Tampil</label>
                                    <input type="number" name="urutan" value="<?= $item->urutan ?>" class="w-full border border-gray-200 rounded-lg px-3 py-1.5 text-sm">
                                </div>
                            </div>
                            <label class="flex items-center gap-2 text-xs text-gray-700">
                                <input type="checkbox" name="tampil_di_home" value="1" <?= $item->tampil_di_home ? 'checked' : '' ?>>
                                Tampilkan teaser-nya di halaman utama
                            </label>
                            <div class="flex gap-2">
                                <button type="submit" class="bg-green-700 text-white text-xs font-semibold px-4 py-1.5 rounded-lg hover:bg-green-800">Simpan</button>
                                <button type="button" @click="editing = false" class="text-xs text-gray-500 px-4 py-1.5 hover:bg-gray-100 rounded-lg">Batal</button>
                            </div>
                        </form>
                    </div>
                <?php endforeach; else: ?>
                    <p class="text-center text-gray-400 py-10">Belum ada halaman tambahan.</p>
                <?php endif; ?>
            </div>
        </div>

        <?php /* ==================== TAB: APBDES ====================  */ ?>
        <div x-show="tab === 'apbdes'" x-cloak x-data="{ showAdd: false }">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-bold">APBDes (Transparansi Anggaran)</h2>
                <button @click="showAdd = !showAdd" class="bg-green-700 text-white text-sm font-semibold px-4 py-2 rounded-lg hover:bg-green-800 transition">
                    <span x-text="showAdd ? 'Tutup Form' : '+ Tambah Baris Anggaran'"></span>
                </button>
            </div>
            <p class="text-xs text-gray-500 mb-4">
                Data ini tampil publik di halaman <a href="<?= route('apbdes.index') ?>" target="_blank" class="text-green-700 hover:underline">/apbdes</a>. Tambahkan baris per kategori & uraian anggaran, per tahun.
            </p>

            <div x-show="showAdd" x-cloak class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 mb-5">
                <form method="POST" action="<?= route('admin.apbdes.store') ?>" class="space-y-4">
                    <?= csrf_field() ?>
                    <div class="grid sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Tahun Anggaran</label>
                            <input type="number" name="tahun" value="<?= date('Y') ?>" required class="w-full border border-gray-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Jenis</label>
                            <select name="jenis" required class="w-full border border-gray-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
                                <option value="pendapatan">Pendapatan</option>
                                <option value="belanja">Belanja</option>
                                <option value="pembiayaan">Pembiayaan</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Urutan Tampil</label>
                            <input type="number" name="urutan" value="0" class="w-full border border-gray-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
                        </div>
                    </div>
                    <div class="grid sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Kategori (misal: Dana Desa, Bidang Pemerintahan)</label>
                            <input type="text" name="kategori" required class="w-full border border-gray-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Uraian</label>
                            <input type="text" name="uraian" required class="w-full border border-gray-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
                        </div>
                    </div>
                    <div class="grid sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Anggaran (Rp)</label>
                            <input type="number" step="0.01" name="anggaran" required class="w-full border border-gray-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Realisasi (Rp, opsional)</label>
                            <input type="number" step="0.01" name="realisasi" class="w-full border border-gray-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Keterangan (opsional)</label>
                        <textarea name="keterangan" rows="2" class="w-full border border-gray-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500"></textarea>
                    </div>
                    <button type="submit" class="bg-green-700 text-white font-semibold px-6 py-2 rounded-lg hover:bg-green-800 transition text-sm">
                        Simpan
                    </button>
                </form>
            </div>

            <div class="space-y-3">
                <?php if (count($apbdes) > 0): foreach ($apbdes as $item): ?>
                    <div x-data="{ editing: false }" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                        <div x-show="!editing" class="flex items-start justify-between gap-4">
                            <div>
                                <span class="inline-block text-xs bg-gray-100 text-gray-600 font-semibold px-2 py-0.5 rounded-full mb-1"><?= $item->tahun ?> &middot; <?= ucfirst($item->jenis) ?></span>
                                <p class="font-medium"><?= $item->kategori ?> — <?= $item->uraian ?></p>
                                <p class="text-xs text-gray-500 mt-1">
                                    Anggaran: Rp <?= number_format($item->anggaran, 0, ',', '.') ?>
                                    <?php if ($item->realisasi !== null): ?>
                                        &middot; Realisasi: Rp <?= number_format($item->realisasi, 0, ',', '.') ?>
                                    <?php endif; ?>
                                </p>
                            </div>
                            <div class="flex gap-3 text-xs flex-shrink-0">
                                <button @click="editing = true" class="text-green-700 hover:underline">Edit</button>
                                <form method="POST" action="<?= route('admin.apbdes.destroy', $item) ?>" onsubmit="return confirm('Yakin hapus baris anggaran ini?')">
                                    <?= csrf_field() ?>
                                    <?= method_field('DELETE') ?>
                                    <button type="submit" class="text-red-500 hover:underline">Hapus</button>
                                </form>
                            </div>
                        </div>

                        <form x-show="editing" x-cloak method="POST" action="<?= route('admin.apbdes.update', $item) ?>" class="space-y-3 pt-2">
                            <?= csrf_field() ?>
                            <?= method_field('PUT') ?>
                            <div class="grid sm:grid-cols-3 gap-3">
                                <div>
                                    <label class="block text-xs font-medium text-gray-700 mb-1">Tahun</label>
                                    <input type="number" name="tahun" value="<?= $item->tahun ?>" class="w-full border border-gray-200 rounded-lg px-3 py-1.5 text-sm">
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-700 mb-1">Jenis</label>
                                    <select name="jenis" class="w-full border border-gray-200 rounded-lg px-3 py-1.5 text-sm">
                                        <option value="pendapatan" <?= $item->jenis === 'pendapatan' ? 'selected' : '' ?>>Pendapatan</option>
                                        <option value="belanja" <?= $item->jenis === 'belanja' ? 'selected' : '' ?>>Belanja</option>
                                        <option value="pembiayaan" <?= $item->jenis === 'pembiayaan' ? 'selected' : '' ?>>Pembiayaan</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-700 mb-1">Urutan</label>
                                    <input type="number" name="urutan" value="<?= $item->urutan ?>" class="w-full border border-gray-200 rounded-lg px-3 py-1.5 text-sm">
                                </div>
                            </div>
                            <div class="grid sm:grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-xs font-medium text-gray-700 mb-1">Kategori</label>
                                    <input type="text" name="kategori" value="<?= $item->kategori ?>" class="w-full border border-gray-200 rounded-lg px-3 py-1.5 text-sm">
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-700 mb-1">Uraian</label>
                                    <input type="text" name="uraian" value="<?= $item->uraian ?>" class="w-full border border-gray-200 rounded-lg px-3 py-1.5 text-sm">
                                </div>
                            </div>
                            <div class="grid sm:grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-xs font-medium text-gray-700 mb-1">Anggaran (Rp)</label>
                                    <input type="number" step="0.01" name="anggaran" value="<?= $item->anggaran ?>" class="w-full border border-gray-200 rounded-lg px-3 py-1.5 text-sm">
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-700 mb-1">Realisasi (Rp)</label>
                                    <input type="number" step="0.01" name="realisasi" value="<?= $item->realisasi ?>" class="w-full border border-gray-200 rounded-lg px-3 py-1.5 text-sm">
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Keterangan</label>
                                <textarea name="keterangan" rows="2" class="w-full border border-gray-200 rounded-lg px-3 py-1.5 text-sm"><?= $item->keterangan ?></textarea>
                            </div>
                            <div class="flex gap-2">
                                <button type="submit" class="bg-green-700 text-white text-xs font-semibold px-4 py-1.5 rounded-lg hover:bg-green-800">Simpan</button>
                                <button type="button" @click="editing = false" class="text-xs text-gray-500 px-4 py-1.5 hover:bg-gray-100 rounded-lg">Batal</button>
                            </div>
                        </form>
                    </div>
                <?php endforeach; else: ?>
                    <p class="text-center text-gray-400 py-10">Belum ada data APBDes.</p>
                <?php endif; ?>
            </div>
        </div>

        <?php /* ==================== TAB: STATISTIK PENDUDUK ====================  */ ?>
        <div x-show="tab === 'statistik'" x-cloak x-data="{ showAdd: false }">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-bold">Statistik Penduduk</h2>
                <button @click="showAdd = !showAdd" class="bg-green-700 text-white text-sm font-semibold px-4 py-2 rounded-lg hover:bg-green-800 transition">
                    <span x-text="showAdd ? 'Tutup Form' : '+ Tambah Data'"></span>
                </button>
            </div>
            <p class="text-xs text-gray-500 mb-4">
                Data ini tampil publik dengan grafik di halaman <a href="<?= route('statistik.index') ?>" target="_blank" class="text-green-700 hover:underline">/statistik-penduduk</a>. Tambahkan per kelompok (jenis kelamin, usia, pekerjaan, pendidikan, agama) dan labelnya.
            </p>

            <div x-show="showAdd" x-cloak class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 mb-5">
                <form method="POST" action="<?= route('admin.statistik.store') ?>" class="space-y-4">
                    <?= csrf_field() ?>
                    <div class="grid sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Kelompok Data</label>
                            <select name="kelompok" required class="w-full border border-gray-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
                                <option value="jenis_kelamin">Jenis Kelamin</option>
                                <option value="usia">Kelompok Usia</option>
                                <option value="pekerjaan">Mata Pencaharian</option>
                                <option value="pendidikan">Tingkat Pendidikan</option>
                                <option value="agama">Agama</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Label (misal: Laki-laki, 0-14 tahun, Petani)</label>
                            <input type="text" name="label" required class="w-full border border-gray-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
                        </div>
                    </div>
                    <div class="grid sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Jumlah (jiwa)</label>
                            <input type="number" name="jumlah" required min="0" class="w-full border border-gray-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Tahun Data</label>
                            <input type="number" name="tahun" value="<?= date('Y') ?>" required class="w-full border border-gray-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Urutan Tampil</label>
                            <input type="number" name="urutan" value="0" class="w-full border border-gray-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
                        </div>
                    </div>
                    <button type="submit" class="bg-green-700 text-white font-semibold px-6 py-2 rounded-lg hover:bg-green-800 transition text-sm">
                        Simpan
                    </button>
                </form>
            </div>

            <div class="space-y-3">
                <?php if (count($statistik) > 0): foreach ($statistik as $item): ?>
                    <div x-data="{ editing: false }" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                        <div x-show="!editing" class="flex items-start justify-between gap-4">
                            <div>
                                <span class="inline-block text-xs bg-gray-100 text-gray-600 font-semibold px-2 py-0.5 rounded-full mb-1"><?= $item->tahun ?> &middot; <?= str_replace('_', ' ', ucfirst($item->kelompok)) ?></span>
                                <p class="font-medium"><?= $item->label ?>: <?= number_format($item->jumlah, 0, ',', '.') ?> jiwa</p>
                            </div>
                            <div class="flex gap-3 text-xs flex-shrink-0">
                                <button @click="editing = true" class="text-green-700 hover:underline">Edit</button>
                                <form method="POST" action="<?= route('admin.statistik.destroy', $item) ?>" onsubmit="return confirm('Yakin hapus data ini?')">
                                    <?= csrf_field() ?>
                                    <?= method_field('DELETE') ?>
                                    <button type="submit" class="text-red-500 hover:underline">Hapus</button>
                                </form>
                            </div>
                        </div>

                        <form x-show="editing" x-cloak method="POST" action="<?= route('admin.statistik.update', $item) ?>" class="space-y-3 pt-2">
                            <?= csrf_field() ?>
                            <?= method_field('PUT') ?>
                            <div class="grid sm:grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-xs font-medium text-gray-700 mb-1">Kelompok Data</label>
                                    <select name="kelompok" class="w-full border border-gray-200 rounded-lg px-3 py-1.5 text-sm">
                                        <option value="jenis_kelamin" <?= $item->kelompok === 'jenis_kelamin' ? 'selected' : '' ?>>Jenis Kelamin</option>
                                        <option value="usia" <?= $item->kelompok === 'usia' ? 'selected' : '' ?>>Kelompok Usia</option>
                                        <option value="pekerjaan" <?= $item->kelompok === 'pekerjaan' ? 'selected' : '' ?>>Mata Pencaharian</option>
                                        <option value="pendidikan" <?= $item->kelompok === 'pendidikan' ? 'selected' : '' ?>>Tingkat Pendidikan</option>
                                        <option value="agama" <?= $item->kelompok === 'agama' ? 'selected' : '' ?>>Agama</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-700 mb-1">Label</label>
                                    <input type="text" name="label" value="<?= $item->label ?>" class="w-full border border-gray-200 rounded-lg px-3 py-1.5 text-sm">
                                </div>
                            </div>
                            <div class="grid sm:grid-cols-3 gap-3">
                                <div>
                                    <label class="block text-xs font-medium text-gray-700 mb-1">Jumlah</label>
                                    <input type="number" name="jumlah" value="<?= $item->jumlah ?>" class="w-full border border-gray-200 rounded-lg px-3 py-1.5 text-sm">
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-700 mb-1">Tahun</label>
                                    <input type="number" name="tahun" value="<?= $item->tahun ?>" class="w-full border border-gray-200 rounded-lg px-3 py-1.5 text-sm">
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-700 mb-1">Urutan</label>
                                    <input type="number" name="urutan" value="<?= $item->urutan ?>" class="w-full border border-gray-200 rounded-lg px-3 py-1.5 text-sm">
                                </div>
                            </div>
                            <div class="flex gap-2">
                                <button type="submit" class="bg-green-700 text-white text-xs font-semibold px-4 py-1.5 rounded-lg hover:bg-green-800">Simpan</button>
                                <button type="button" @click="editing = false" class="text-xs text-gray-500 px-4 py-1.5 hover:bg-gray-100 rounded-lg">Batal</button>
                            </div>
                        </form>
                    </div>
                <?php endforeach; else: ?>
                    <p class="text-center text-gray-400 py-10">Belum ada data statistik penduduk.</p>
                <?php endif; ?>
            </div>
        </div>

        <?php /* ==================== TAB: FASILITAS DESA ====================  */ ?>
        <div x-show="tab === 'fasilitas'" x-cloak x-data="{ showAdd: false }">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-bold">Fasilitas Desa</h2>
                <button @click="showAdd = !showAdd" class="bg-green-700 text-white text-sm font-semibold px-4 py-2 rounded-lg hover:bg-green-800">
                    + Tambah Fasilitas
                </button>
            </div>

            <form x-show="showAdd" x-cloak method="POST" action="<?= route('admin.fasilitas.store') ?>" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 mb-4 space-y-3">
                <?= csrf_field() ?>
                <div class="grid sm:grid-cols-4 gap-3">
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-medium text-gray-700 mb-1">Nama Fasilitas</label>
                        <input type="text" name="nama" placeholder="Sekolah Dasar Negeri" required class="w-full border border-gray-200 rounded-lg px-3 py-1.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">Jumlah</label>
                        <input type="number" name="jumlah" value="0" required class="w-full border border-gray-200 rounded-lg px-3 py-1.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">Satuan</label>
                        <input type="text" name="satuan" placeholder="sekolah / buah / lokasi" required class="w-full border border-gray-200 rounded-lg px-3 py-1.5 text-sm">
                    </div>
                </div>
                <div class="grid sm:grid-cols-4 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">Ikon (emoji)</label>
                        <input type="text" name="ikon" placeholder="🏫" maxlength="10" class="w-full border border-gray-200 rounded-lg px-3 py-1.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">Urutan</label>
                        <input type="number" name="urutan" value="0" class="w-full border border-gray-200 rounded-lg px-3 py-1.5 text-sm">
                    </div>
                </div>
                <button type="submit" class="bg-green-700 text-white text-sm font-semibold px-4 py-2 rounded-lg hover:bg-green-800">Simpan</button>
            </form>

            <div class="grid sm:grid-cols-2 gap-3">
                <?php if (count($fasilitas) > 0): foreach ($fasilitas as $item): ?>
                    <div x-data="{ editing: false }" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4">
                        <div class="flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3">
                                <span class="text-2xl"><?= $item->ikon ?: '📌' ?></span>
                                <div>
                                    <p class="font-semibold text-sm"><?= $item->nama ?></p>
                                    <p class="text-xs text-gray-500"><?= $item->jumlah ?> <?= $item->satuan ?></p>
                                </div>
                            </div>
                            <button @click="editing = !editing" class="text-green-700 text-xs hover:underline flex-shrink-0">Edit</button>
                        </div>
                        <form x-show="editing" x-cloak method="POST" action="<?= route('admin.fasilitas.update', $item) ?>" class="space-y-3 pt-3 mt-3 border-t border-gray-100">
                            <?= csrf_field() ?>
                            <?= method_field('PUT') ?>
                            <div class="grid grid-cols-2 gap-2">
                                <input type="text" name="nama" value="<?= $item->nama ?>" class="col-span-2 w-full border border-gray-200 rounded-lg px-3 py-1.5 text-sm" placeholder="Nama">
                                <input type="number" name="jumlah" value="<?= $item->jumlah ?>" class="w-full border border-gray-200 rounded-lg px-3 py-1.5 text-sm" placeholder="Jumlah">
                                <input type="text" name="satuan" value="<?= $item->satuan ?>" class="w-full border border-gray-200 rounded-lg px-3 py-1.5 text-sm" placeholder="Satuan">
                                <input type="text" name="ikon" value="<?= $item->ikon ?>" class="w-full border border-gray-200 rounded-lg px-3 py-1.5 text-sm" placeholder="Ikon">
                                <input type="number" name="urutan" value="<?= $item->urutan ?>" class="w-full border border-gray-200 rounded-lg px-3 py-1.5 text-sm" placeholder="Urutan">
                            </div>
                            <div class="flex gap-2">
                                <button type="submit" class="bg-green-700 text-white text-xs font-semibold px-4 py-1.5 rounded-lg hover:bg-green-800">Simpan</button>
                                <button type="button" @click="editing = false" class="text-xs text-gray-500 px-4 py-1.5 hover:bg-gray-100 rounded-lg">Batal</button>
                            </div>
                        </form>
                        <form method="POST" action="<?= route('admin.fasilitas.destroy', $item) ?>" onsubmit="return confirm('Yakin hapus fasilitas ini?')" class="mt-2">
                            <?= csrf_field() ?>
                            <?= method_field('DELETE') ?>
                            <button type="submit" class="text-xs text-red-500 hover:underline">Hapus</button>
                        </form>
                    </div>
                <?php endforeach; else: ?>
                    <p class="text-center text-gray-400 py-10 sm:col-span-2">Belum ada data fasilitas desa.</p>
                <?php endif; ?>
            </div>
        </div>

        <?php /* ==================== TAB: POTENSI EKONOMI ====================  */ ?>
        <div x-show="tab === 'potensi'" x-cloak x-data="{ showAdd: false }">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-bold">Potensi Ekonomi Desa</h2>
                <button @click="showAdd = !showAdd" class="bg-green-700 text-white text-sm font-semibold px-4 py-2 rounded-lg hover:bg-green-800">
                    + Tambah Potensi
                </button>
            </div>

            <form x-show="showAdd" x-cloak method="POST" action="<?= route('admin.potensi.store') ?>" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 mb-4 space-y-3">
                <?= csrf_field() ?>
                <div class="grid sm:grid-cols-4 gap-3">
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-medium text-gray-700 mb-1">Nama Potensi</label>
                        <input type="text" name="nama" placeholder="Tanaman Padi" required class="w-full border border-gray-200 rounded-lg px-3 py-1.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">Nilai</label>
                        <input type="text" name="nilai" placeholder="486 ha" required class="w-full border border-gray-200 rounded-lg px-3 py-1.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">Ikon (emoji)</label>
                        <input type="text" name="ikon" placeholder="🌾" maxlength="10" class="w-full border border-gray-200 rounded-lg px-3 py-1.5 text-sm">
                    </div>
                </div>
                <div class="grid sm:grid-cols-4 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">Urutan</label>
                        <input type="number" name="urutan" value="0" class="w-full border border-gray-200 rounded-lg px-3 py-1.5 text-sm">
                    </div>
                </div>
                <button type="submit" class="bg-green-700 text-white text-sm font-semibold px-4 py-2 rounded-lg hover:bg-green-800">Simpan</button>
            </form>

            <div class="grid sm:grid-cols-2 gap-3">
                <?php if (count($potensi) > 0): foreach ($potensi as $item): ?>
                    <div x-data="{ editing: false }" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4">
                        <div class="flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3">
                                <span class="text-2xl"><?= $item->ikon ?: '📌' ?></span>
                                <div>
                                    <p class="font-semibold text-sm"><?= $item->nama ?></p>
                                    <p class="text-xs text-gray-500"><?= $item->nilai ?></p>
                                </div>
                            </div>
                            <button @click="editing = !editing" class="text-green-700 text-xs hover:underline flex-shrink-0">Edit</button>
                        </div>
                        <form x-show="editing" x-cloak method="POST" action="<?= route('admin.potensi.update', $item) ?>" class="space-y-3 pt-3 mt-3 border-t border-gray-100">
                            <?= csrf_field() ?>
                            <?= method_field('PUT') ?>
                            <div class="grid grid-cols-2 gap-2">
                                <input type="text" name="nama" value="<?= $item->nama ?>" class="col-span-2 w-full border border-gray-200 rounded-lg px-3 py-1.5 text-sm" placeholder="Nama">
                                <input type="text" name="nilai" value="<?= $item->nilai ?>" class="w-full border border-gray-200 rounded-lg px-3 py-1.5 text-sm" placeholder="Nilai">
                                <input type="text" name="ikon" value="<?= $item->ikon ?>" class="w-full border border-gray-200 rounded-lg px-3 py-1.5 text-sm" placeholder="Ikon">
                                <input type="number" name="urutan" value="<?= $item->urutan ?>" class="w-full border border-gray-200 rounded-lg px-3 py-1.5 text-sm" placeholder="Urutan">
                            </div>
                            <div class="flex gap-2">
                                <button type="submit" class="bg-green-700 text-white text-xs font-semibold px-4 py-1.5 rounded-lg hover:bg-green-800">Simpan</button>
                                <button type="button" @click="editing = false" class="text-xs text-gray-500 px-4 py-1.5 hover:bg-gray-100 rounded-lg">Batal</button>
                            </div>
                        </form>
                        <form method="POST" action="<?= route('admin.potensi.destroy', $item) ?>" onsubmit="return confirm('Yakin hapus potensi ini?')" class="mt-2">
                            <?= csrf_field() ?>
                            <?= method_field('DELETE') ?>
                            <button type="submit" class="text-xs text-red-500 hover:underline">Hapus</button>
                        </form>
                    </div>
                <?php endforeach; else: ?>
                    <p class="text-center text-gray-400 py-10 sm:col-span-2">Belum ada data potensi ekonomi.</p>
                <?php endif; ?>
            </div>
        </div>

        <?php /* ==================== TAB: LAYANAN SURAT ====================  */ ?>
        <div x-show="tab === 'layanan-surat'" x-cloak>
            <h2 class="text-xl font-bold mb-4">Layanan Surat Online</h2>
            <div class="space-y-3">
                <?php if (count($layananSurat) > 0): foreach ($layananSurat as $item): ?>
                    <div x-data="{ editing: false }" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <span class="inline-block text-xs bg-gray-100 text-gray-600 font-semibold px-2 py-0.5 rounded-full mb-1"><?= $item->jenis_surat ?></span>
                                <p class="font-medium"><?= $item->user->name ?? 'Warga' ?> <?php if ($item->nik): ?> &middot; NIK: <?= $item->nik ?> <?php endif; ?></p>
                                <p class="text-xs text-gray-500 mt-1">
                                    <?php if ($item->nomor_whatsapp): ?>
                                        <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $item->nomor_whatsapp) ?>" target="_blank" class="text-green-700 hover:underline">&#128241; <?= $item->nomor_whatsapp ?></a>
                                        &middot;
                                    <?php endif; ?>
                                    <?= $item->created_at->diffForHumans() ?>
                                </p>
                            </div>
                            <div class="flex items-center gap-2 flex-shrink-0">
                                <?php
                                    $statusWarna = [
                                        'diajukan' => 'bg-yellow-100 text-yellow-700',
                                        'diproses' => 'bg-blue-100 text-blue-700',
                                        'selesai' => 'bg-green-100 text-green-700',
                                        'ditolak' => 'bg-red-100 text-red-700',
                                    ][$item->status] ?? 'bg-gray-100 text-gray-700';
                                ?>
                                <span class="text-xs font-semibold px-2 py-1 rounded-full <?= $statusWarna ?>"><?= ucfirst($item->status) ?></span>
                                <button @click="editing = !editing" class="text-green-700 text-xs hover:underline">Kelola</button>
                            </div>
                        </div>
                        <p class="text-sm text-gray-600 mt-3"><?= $item->keperluan ?></p>
                        <?php if ($item->lampiran): ?>
                            <a href="<?= asset($item->lampiran) ?>" target="_blank" class="inline-block mt-2 text-xs text-green-700 hover:underline">Lihat lampiran dari warga &rarr;</a>
                        <?php endif; ?>

                        <form x-show="editing" x-cloak method="POST" action="<?= route('admin.layanan-surat.update', $item) ?>" enctype="multipart/form-data" class="space-y-3 pt-4 mt-4 border-t border-gray-100">
                            <?= csrf_field() ?>
                            <?= method_field('PUT') ?>
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Status</label>
                                <select name="status" class="w-full border border-gray-200 rounded-lg px-3 py-1.5 text-sm">
                                    <option value="diajukan" <?= $item->status === 'diajukan' ? 'selected' : '' ?>>Diajukan</option>
                                    <option value="diproses" <?= $item->status === 'diproses' ? 'selected' : '' ?>>Diproses</option>
                                    <option value="selesai" <?= $item->status === 'selesai' ? 'selected' : '' ?>>Selesai</option>
                                    <option value="ditolak" <?= $item->status === 'ditolak' ? 'selected' : '' ?>>Ditolak</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Catatan (bakal kelihatan ke warga)</label>
                                <textarea name="catatan_admin" rows="2" class="w-full border border-gray-200 rounded-lg px-3 py-1.5 text-sm"><?= $item->catatan_admin ?></textarea>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Upload Surat Jadi (PDF/gambar, kalau status Selesai)</label>
                                <input type="file" name="file_surat_jadi" accept=".pdf,image/*" class="text-xs w-full">
                                <?php if ($item->file_surat_jadi): ?>
                                    <a href="<?= asset($item->file_surat_jadi) ?>" target="_blank" class="text-xs text-green-700 hover:underline">File saat ini &rarr;</a>
                                <?php endif; ?>
                            </div>
                            <div class="flex gap-2">
                                <button type="submit" class="bg-green-700 text-white text-xs font-semibold px-4 py-1.5 rounded-lg hover:bg-green-800">Simpan</button>
                                <button type="button" @click="editing = false" class="text-xs text-gray-500 px-4 py-1.5 hover:bg-gray-100 rounded-lg">Batal</button>
                            </div>
                        </form>
                        <form method="POST" action="<?= route('admin.layanan-surat.destroy', $item) ?>" onsubmit="return confirm('Yakin hapus pengajuan surat ini?')" class="mt-2">
                            <?= csrf_field() ?>
                            <?= method_field('DELETE') ?>
                            <button type="submit" class="text-xs text-red-500 hover:underline">Hapus</button>
                        </form>
                    </div>
                <?php endforeach; else: ?>
                    <p class="text-center text-gray-400 py-10">Belum ada pengajuan surat masuk.</p>
                <?php endif; ?>
            </div>
        </div>

        <?php /* ==================== TAB: PENGADUAN ====================  */ ?>
        <div x-show="tab === 'pengaduan'" x-cloak>
            <h2 class="text-xl font-bold mb-4">Pengaduan Warga</h2>
            <div class="space-y-3">
                <?php if (count($pengaduan) > 0): foreach ($pengaduan as $item): ?>
                    <div x-data="{ editing: false }" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <div class="flex items-center gap-2 mb-1">
                                    <span class="inline-block text-xs bg-gray-100 text-gray-600 font-semibold px-2 py-0.5 rounded-full"><?= $item->kategori ?></span>
                                    <span class="inline-block text-xs bg-green-50 text-green-700 font-mono font-semibold px-2 py-0.5 rounded-full"><?= $item->kode_tiket ?></span>
                                </div>
                                <p class="font-medium"><?= $item->judul ?></p>
                                <p class="text-xs text-gray-500 mt-1">
                                    Oleh <?= $item->nama_pelapor ?>
                                    <?php if ($item->nomor_whatsapp): ?>
                                        &middot; <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $item->nomor_whatsapp) ?>" target="_blank" class="text-green-700 hover:underline"><?= $item->nomor_whatsapp ?></a>
                                    <?php endif; ?>
                                    &middot; <?= $item->created_at->diffForHumans() ?>
                                </p>
                            </div>
                            <div class="flex items-center gap-2 flex-shrink-0">
                                <?php
                                    $statusWarna = [
                                        'diterima' => 'bg-yellow-100 text-yellow-700',
                                        'diverifikasi' => 'bg-indigo-100 text-indigo-700',
                                        'diproses' => 'bg-blue-100 text-blue-700',
                                        'selesai' => 'bg-green-100 text-green-700',
                                        'ditolak' => 'bg-red-100 text-red-700',
                                    ][$item->status] ?? 'bg-gray-100 text-gray-700';
                                ?>
                                <span class="text-xs font-semibold px-2 py-1 rounded-full <?= $statusWarna ?>"><?= ucfirst($item->status) ?></span>
                                <button @click="editing = !editing" class="text-green-700 text-xs hover:underline">Kelola</button>
                            </div>
                        </div>
                        <p class="text-sm text-gray-600 mt-3"><?= $item->isi ?></p>
                        <?php if ($item->foto): ?>
                            <img src="<?= asset($item->foto) ?>" alt="Foto pengaduan" class="mt-3 rounded-lg max-h-48 object-cover">
                        <?php endif; ?>

                        <form x-show="editing" x-cloak method="POST" action="<?= route('admin.pengaduan.update', $item) ?>" class="space-y-3 pt-4 mt-4 border-t border-gray-100">
                            <?= csrf_field() ?>
                            <?= method_field('PUT') ?>
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Status</label>
                                <select name="status" class="w-full border border-gray-200 rounded-lg px-3 py-1.5 text-sm">
                                    <option value="diterima" <?= $item->status === 'diterima' ? 'selected' : '' ?>>Diterima</option>
                                    <option value="diverifikasi" <?= $item->status === 'diverifikasi' ? 'selected' : '' ?>>Diverifikasi</option>
                                    <option value="diproses" <?= $item->status === 'diproses' ? 'selected' : '' ?>>Diproses</option>
                                    <option value="selesai" <?= $item->status === 'selesai' ? 'selected' : '' ?>>Selesai</option>
                                    <option value="ditolak" <?= $item->status === 'ditolak' ? 'selected' : '' ?>>Ditolak</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Tanggapan (bakal kelihatan ke warga)</label>
                                <textarea name="tanggapan" rows="3" class="w-full border border-gray-200 rounded-lg px-3 py-1.5 text-sm"><?= $item->tanggapan ?></textarea>
                            </div>
                            <div class="flex gap-2">
                                <button type="submit" class="bg-green-700 text-white text-xs font-semibold px-4 py-1.5 rounded-lg hover:bg-green-800">Simpan</button>
                                <button type="button" @click="editing = false" class="text-xs text-gray-500 px-4 py-1.5 hover:bg-gray-100 rounded-lg">Batal</button>
                            </div>
                        </form>
                        <form method="POST" action="<?= route('admin.pengaduan.destroy', $item) ?>" onsubmit="return confirm('Yakin hapus pengaduan ini?')" class="mt-2">
                            <?= csrf_field() ?>
                            <?= method_field('DELETE') ?>
                            <button type="submit" class="text-xs text-red-500 hover:underline">Hapus</button>
                        </form>
                    </div>
                <?php endforeach; else: ?>
                    <p class="text-center text-gray-400 py-10">Belum ada pengaduan masuk.</p>
                <?php endif; ?>
            </div>
        </div>

        <?php /* ==================== TAB: PESAN MASUK ====================  */ ?>
        <div x-show="tab === 'pesan'" x-cloak>
            <h2 class="text-xl font-bold mb-4">Pesan Masuk</h2>
            <div class="space-y-3">
                <?php if (count($pesan) > 0): foreach ($pesan as $item): ?>
                    <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
                        <div class="flex justify-between items-start mb-2">
                            <div>
                                <p class="font-semibold"><?= $item->nama ?></p>
                                <p class="text-xs text-gray-400"><?= $item->email ?></p>
                            </div>
                            <p class="text-xs text-gray-400"><?= fmt_tanggal($item->created_at, 'd M Y, H:i') ?></p>
                        </div>
                        <p class="text-sm text-gray-600 mb-3"><?= $item->pesan ?></p>
                        <form method="POST" action="<?= route('admin.pesan.destroy', $item) ?>" onsubmit="return confirm('Yakin hapus pesan ini?')">
                            <?= csrf_field() ?>
                            <?= method_field('DELETE') ?>
                            <button type="submit" class="text-xs text-red-500 hover:underline">Hapus</button>
                        </form>
                    </div>
                <?php endforeach; else: ?>
                    <p class="text-center text-gray-400 py-10">Belum ada pesan masuk.</p>
                <?php endif; ?>
            </div>
        </div>

    </main>
</body>
</html>
