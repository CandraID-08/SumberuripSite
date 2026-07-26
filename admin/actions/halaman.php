<?php
require_once __DIR__ . '/../../config.php';
require_admin();
verify_csrf();

$method = request_method();
$id = $_GET['id'] ?? null;

if ($method === 'DELETE') {
    $stmt = $pdo->prepare('DELETE FROM halaman_desas WHERE id = ?');
    $stmt->execute([$id]);
    flash('success', 'Halaman berhasil dihapus.');
    redirect(route('admin.edit', ['tab' => 'halaman']));
}

$judul = trim($_POST['judul'] ?? '');
$ringkasan = $_POST['ringkasan'] ?? null;
$konten = $_POST['konten'] ?? null;
$tampilDiHome = isset($_POST['tampil_di_home']) ? 1 : 0;
$urutan = (int) ($_POST['urutan'] ?? 0);

if ($judul === '') {
    set_errors(['judul' => 'Judul wajib diisi.']);
    redirect(route('admin.edit', ['tab' => 'halaman']));
}

$gambar = null;
if (!empty($_FILES['gambar']['name'])) {
    $gambar = upload_file($_FILES['gambar'], 'halaman');
}

if ($method === 'PUT') {
    if ($gambar) {
        $stmt = $pdo->prepare('UPDATE halaman_desas SET judul=?, ringkasan=?, konten=?, tampil_di_home=?, urutan=?, gambar=? WHERE id=?');
        $stmt->execute([$judul, $ringkasan, $konten, $tampilDiHome, $urutan, $gambar, $id]);
    } else {
        $stmt = $pdo->prepare('UPDATE halaman_desas SET judul=?, ringkasan=?, konten=?, tampil_di_home=?, urutan=? WHERE id=?');
        $stmt->execute([$judul, $ringkasan, $konten, $tampilDiHome, $urutan, $id]);
    }
    flash('success', 'Halaman berhasil diperbarui.');
} else {
    $slug = str_slug($judul) . '-' . uniqid();
    $stmt = $pdo->prepare('INSERT INTO halaman_desas (judul, slug, ringkasan, konten, tampil_di_home, urutan, gambar) VALUES (?, ?, ?, ?, ?, ?, ?)');
    $stmt->execute([$judul, $slug, $ringkasan, $konten, $tampilDiHome, $urutan, $gambar]);
    flash('success', 'Halaman berhasil ditambahkan.');
}

redirect(route('admin.edit', ['tab' => 'halaman']));
