<?php
require_once __DIR__ . '/../../config.php';
require_admin();
verify_csrf();

$method = request_method();
$id = $_GET['id'] ?? null;

if ($method === 'DELETE') {
    $stmt = $pdo->prepare('DELETE FROM struktur_organisasi WHERE id = ?');
    $stmt->execute([$id]);
    flash('success', 'Data struktur organisasi berhasil dihapus.');
    redirect(route('admin.edit', ['tab' => 'struktur']));
}

$kelompok = $_POST['kelompok'] ?? '';
$jabatan = trim($_POST['jabatan'] ?? '');
$nama = trim($_POST['nama'] ?? '');
$urutan = (int) ($_POST['urutan'] ?? 0);

$allowedKelompok = ['bpd', 'kepala_desa', 'sekretaris', 'kasi', 'kaur', 'dusun'];
if (!in_array($kelompok, $allowedKelompok, true) || $jabatan === '' || $nama === '') {
    set_errors(['jabatan' => 'Kelompok, jabatan, dan nama wajib diisi.']);
    redirect(route('admin.edit', ['tab' => 'struktur']));
}

if ($method === 'PUT') {
    $stmt = $pdo->prepare('UPDATE struktur_organisasi SET kelompok=?, jabatan=?, nama=?, urutan=? WHERE id=?');
    $stmt->execute([$kelompok, $jabatan, $nama, $urutan, $id]);
    flash('success', 'Data struktur organisasi berhasil diperbarui.');
} else {
    $stmt = $pdo->prepare('INSERT INTO struktur_organisasi (kelompok, jabatan, nama, urutan) VALUES (?, ?, ?, ?)');
    $stmt->execute([$kelompok, $jabatan, $nama, $urutan]);
    flash('success', 'Data struktur organisasi berhasil ditambahkan.');
}

redirect(route('admin.edit', ['tab' => 'struktur']));
