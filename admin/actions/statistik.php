<?php
require_once __DIR__ . '/../../config.php';
require_admin();
verify_csrf();

$method = request_method();
$id = $_GET['id'] ?? null;

if ($method === 'DELETE') {
    $stmt = $pdo->prepare('DELETE FROM statistik_penduduks WHERE id = ?');
    $stmt->execute([$id]);
    flash('success', 'Data statistik berhasil dihapus.');
    redirect(route('admin.edit', ['tab' => 'statistik']));
}

$kelompok = $_POST['kelompok'] ?? '';
$label = trim($_POST['label'] ?? '');
$jumlah = (int) ($_POST['jumlah'] ?? 0);
$tahun = (int) ($_POST['tahun'] ?? 0);
$urutan = (int) ($_POST['urutan'] ?? 0);

$allowedKelompok = ['jenis_kelamin', 'usia', 'pekerjaan', 'pendidikan', 'agama'];
if (!in_array($kelompok, $allowedKelompok, true) || $label === '' || $tahun < 2000) {
    set_errors(['label' => 'Data statistik tidak lengkap/valid.']);
    redirect(route('admin.edit', ['tab' => 'statistik']));
}

if ($method === 'PUT') {
    $stmt = $pdo->prepare('UPDATE statistik_penduduks SET kelompok=?, label=?, jumlah=?, tahun=?, urutan=? WHERE id=?');
    $stmt->execute([$kelompok, $label, $jumlah, $tahun, $urutan, $id]);
    flash('success', 'Data statistik berhasil diperbarui.');
} else {
    $stmt = $pdo->prepare('INSERT INTO statistik_penduduks (kelompok, label, jumlah, tahun, urutan) VALUES (?, ?, ?, ?, ?)');
    $stmt->execute([$kelompok, $label, $jumlah, $tahun, $urutan]);
    flash('success', 'Data statistik berhasil ditambahkan.');
}

redirect(route('admin.edit', ['tab' => 'statistik']));
