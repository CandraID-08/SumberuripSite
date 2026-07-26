<?php
require_once __DIR__ . '/../../config.php';
require_admin();
verify_csrf();

$method = request_method();
$id = $_GET['id'] ?? null;

if ($method === 'DELETE') {
    $stmt = $pdo->prepare('DELETE FROM apbdes WHERE id = ?');
    $stmt->execute([$id]);
    flash('success', 'Data APBDes berhasil dihapus.');
    redirect(route('admin.edit', ['tab' => 'apbdes']));
}

$tahun = (int) ($_POST['tahun'] ?? 0);
$jenis = $_POST['jenis'] ?? '';
$kategori = trim($_POST['kategori'] ?? '');
$uraian = trim($_POST['uraian'] ?? '');
$anggaran = (float) ($_POST['anggaran'] ?? 0);
$realisasi = $_POST['realisasi'] !== '' && isset($_POST['realisasi']) ? (float) $_POST['realisasi'] : null;
$keterangan = $_POST['keterangan'] ?? null;
$urutan = (int) ($_POST['urutan'] ?? 0);

if (!in_array($jenis, ['pendapatan', 'belanja', 'pembiayaan'], true) || $kategori === '' || $uraian === '' || $tahun < 2000) {
    set_errors(['tahun' => 'Data APBDes tidak lengkap/valid.']);
    redirect(route('admin.edit', ['tab' => 'apbdes']));
}

if ($method === 'PUT') {
    $stmt = $pdo->prepare('UPDATE apbdes SET tahun=?, jenis=?, kategori=?, uraian=?, anggaran=?, realisasi=?, keterangan=?, urutan=? WHERE id=?');
    $stmt->execute([$tahun, $jenis, $kategori, $uraian, $anggaran, $realisasi, $keterangan, $urutan, $id]);
    flash('success', 'Data APBDes berhasil diperbarui.');
} else {
    $stmt = $pdo->prepare('INSERT INTO apbdes (tahun, jenis, kategori, uraian, anggaran, realisasi, keterangan, urutan) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
    $stmt->execute([$tahun, $jenis, $kategori, $uraian, $anggaran, $realisasi, $keterangan, $urutan]);
    flash('success', 'Data APBDes berhasil ditambahkan.');
}

redirect(route('admin.edit', ['tab' => 'apbdes']));
