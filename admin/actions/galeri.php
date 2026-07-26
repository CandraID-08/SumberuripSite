<?php
require_once __DIR__ . '/../../config.php';
require_admin();
verify_csrf();

$method = request_method();
$id = $_GET['id'] ?? null;

if ($method === 'DELETE') {
    $stmt = $pdo->prepare('DELETE FROM galeris WHERE id = ?');
    $stmt->execute([$id]);
    flash('success', 'Foto galeri berhasil dihapus.');
    redirect(route('admin.edit', ['tab' => 'galeri']));
}

$judul = trim($_POST['judul'] ?? '') ?: null;
$urutan = (int) ($_POST['urutan'] ?? 0);

if (empty($_FILES['foto']['name'])) {
    set_errors(['foto' => 'Foto wajib diunggah.']);
    redirect(route('admin.edit', ['tab' => 'galeri']));
}

$foto = upload_file($_FILES['foto'], 'galeri');
if (!$foto) {
    set_errors(['foto' => 'Format foto tidak didukung (gunakan jpg/jpeg/png/webp).']);
    redirect(route('admin.edit', ['tab' => 'galeri']));
}

$stmt = $pdo->prepare('INSERT INTO galeris (judul, foto, urutan) VALUES (?, ?, ?)');
$stmt->execute([$judul, $foto, $urutan]);

flash('success', 'Foto galeri berhasil ditambahkan.');
redirect(route('admin.edit', ['tab' => 'galeri']));
