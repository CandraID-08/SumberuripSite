<?php
require_once __DIR__ . '/../../config.php';
require_admin();
verify_csrf();

$method = request_method();
$id = $_GET['id'] ?? null;

if ($method === 'DELETE') {
    $stmt = $pdo->prepare('DELETE FROM fasilitas_desas WHERE id = ?');
    $stmt->execute([$id]);
    flash('success', 'Fasilitas desa berhasil dihapus.');
    redirect(route('admin.edit', ['tab' => 'fasilitas']));
}

$nama = trim($_POST['nama'] ?? '');
$jumlah = (int) ($_POST['jumlah'] ?? 0);
$satuan = trim($_POST['satuan'] ?? '') ?: 'unit';
$ikon = $_POST['ikon'] ?? null;
$urutan = (int) ($_POST['urutan'] ?? 0);

if ($nama === '') {
    set_errors(['nama' => 'Nama fasilitas wajib diisi.']);
    redirect(route('admin.edit', ['tab' => 'fasilitas']));
}

if ($method === 'PUT') {
    $stmt = $pdo->prepare('UPDATE fasilitas_desas SET nama=?, jumlah=?, satuan=?, ikon=?, urutan=? WHERE id=?');
    $stmt->execute([$nama, $jumlah, $satuan, $ikon, $urutan, $id]);
    flash('success', 'Fasilitas desa berhasil diperbarui.');
} else {
    $stmt = $pdo->prepare('INSERT INTO fasilitas_desas (nama, jumlah, satuan, ikon, urutan) VALUES (?, ?, ?, ?, ?)');
    $stmt->execute([$nama, $jumlah, $satuan, $ikon, $urutan]);
    flash('success', 'Fasilitas desa berhasil ditambahkan.');
}

redirect(route('admin.edit', ['tab' => 'fasilitas']));
