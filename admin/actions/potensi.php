<?php
require_once __DIR__ . '/../../config.php';
require_admin();
verify_csrf();

$method = request_method();
$id = $_GET['id'] ?? null;

if ($method === 'DELETE') {
    $stmt = $pdo->prepare('DELETE FROM potensi_ekonomis WHERE id = ?');
    $stmt->execute([$id]);
    flash('success', 'Potensi ekonomi berhasil dihapus.');
    redirect(route('admin.edit', ['tab' => 'potensi']));
}

$nama = trim($_POST['nama'] ?? '');
$nilai = trim($_POST['nilai'] ?? '');
$ikon = $_POST['ikon'] ?? null;
$urutan = (int) ($_POST['urutan'] ?? 0);

if ($nama === '' || $nilai === '') {
    set_errors(['nama' => 'Nama dan nilai wajib diisi.']);
    redirect(route('admin.edit', ['tab' => 'potensi']));
}

if ($method === 'PUT') {
    $stmt = $pdo->prepare('UPDATE potensi_ekonomis SET nama=?, nilai=?, ikon=?, urutan=? WHERE id=?');
    $stmt->execute([$nama, $nilai, $ikon, $urutan, $id]);
    flash('success', 'Potensi ekonomi berhasil diperbarui.');
} else {
    $stmt = $pdo->prepare('INSERT INTO potensi_ekonomis (nama, nilai, ikon, urutan) VALUES (?, ?, ?, ?)');
    $stmt->execute([$nama, $nilai, $ikon, $urutan]);
    flash('success', 'Potensi ekonomi berhasil ditambahkan.');
}

redirect(route('admin.edit', ['tab' => 'potensi']));
