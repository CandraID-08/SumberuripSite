<?php
require_once __DIR__ . '/../../config.php';
require_admin();
verify_csrf();

$method = request_method();
$id = $_GET['id'] ?? null;

if ($method === 'DELETE') {
    $stmt = $pdo->prepare('DELETE FROM perangkat_desas WHERE id = ?');
    $stmt->execute([$id]);
    flash('success', 'Data perangkat desa berhasil dihapus.');
    redirect(route('admin.edit', ['tab' => 'perangkat']));
}

$nama = trim($_POST['nama'] ?? '');
$jabatan = trim($_POST['jabatan'] ?? '');
$urutan = (int) ($_POST['urutan'] ?? 0);

if ($nama === '' || $jabatan === '') {
    set_errors(['nama' => 'Nama dan jabatan wajib diisi.']);
    redirect(route('admin.edit', ['tab' => 'perangkat']));
}

$foto = null;
if (!empty($_FILES['foto']['name'])) {
    $foto = upload_file($_FILES['foto'], 'perangkat');
}

if ($method === 'PUT') {
    if ($foto) {
        $stmt = $pdo->prepare('UPDATE perangkat_desas SET nama=?, jabatan=?, urutan=?, foto=? WHERE id=?');
        $stmt->execute([$nama, $jabatan, $urutan, $foto, $id]);
    } else {
        $stmt = $pdo->prepare('UPDATE perangkat_desas SET nama=?, jabatan=?, urutan=? WHERE id=?');
        $stmt->execute([$nama, $jabatan, $urutan, $id]);
    }
    flash('success', 'Data perangkat desa berhasil diperbarui.');
} else {
    $stmt = $pdo->prepare('INSERT INTO perangkat_desas (nama, jabatan, urutan, foto) VALUES (?, ?, ?, ?)');
    $stmt->execute([$nama, $jabatan, $urutan, $foto]);
    flash('success', 'Data perangkat desa berhasil ditambahkan.');
}

redirect(route('admin.edit', ['tab' => 'perangkat']));
