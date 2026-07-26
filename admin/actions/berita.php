<?php
require_once __DIR__ . '/../../config.php';
require_admin();
verify_csrf();

$method = request_method();
$id = $_GET['id'] ?? null;

if ($method === 'DELETE') {
    $stmt = $pdo->prepare('DELETE FROM beritas WHERE id = ?');
    $stmt->execute([$id]);
    flash('success', 'Berita berhasil dihapus.');
    redirect(route('admin.edit', ['tab' => 'berita']));
}

$judul = trim($_POST['judul'] ?? '');
$tanggal = $_POST['tanggal'] ?? '';
$ringkasan = trim($_POST['ringkasan'] ?? '');
$isi = $_POST['isi'] ?? null;
$tampilkan = isset($_POST['tampilkan']) ? 1 : 0;

if ($judul === '' || $tanggal === '' || $ringkasan === '') {
    set_errors(['judul' => 'Judul, tanggal, dan ringkasan wajib diisi.']);
    redirect(route('admin.edit', ['tab' => 'berita']));
}

$gambar = null;
if (!empty($_FILES['gambar']['name'])) {
    $gambar = upload_file($_FILES['gambar'], 'berita');
}

if ($method === 'PUT') {
    if ($gambar) {
        $stmt = $pdo->prepare('UPDATE beritas SET judul=?, tanggal=?, ringkasan=?, isi=?, tampilkan=?, gambar=? WHERE id=?');
        $stmt->execute([$judul, $tanggal, $ringkasan, $isi, $tampilkan, $gambar, $id]);
    } else {
        $stmt = $pdo->prepare('UPDATE beritas SET judul=?, tanggal=?, ringkasan=?, isi=?, tampilkan=? WHERE id=?');
        $stmt->execute([$judul, $tanggal, $ringkasan, $isi, $tampilkan, $id]);
    }
    flash('success', 'Berita berhasil diperbarui.');
} else {
    $slug = str_slug($judul) . '-' . uniqid();
    $stmt = $pdo->prepare('INSERT INTO beritas (judul, slug, tanggal, ringkasan, isi, tampilkan, gambar) VALUES (?, ?, ?, ?, ?, ?, ?)');
    $stmt->execute([$judul, $slug, $tanggal, $ringkasan, $isi, $tampilkan, $gambar]);
    flash('success', 'Berita berhasil ditambahkan.');
}

redirect(route('admin.edit', ['tab' => 'berita']));
