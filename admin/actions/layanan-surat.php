<?php
require_once __DIR__ . '/../../config.php';
require_admin();
verify_csrf();

$method = request_method();
$id = $_GET['id'] ?? null;

if ($method === 'DELETE') {
    $stmt = $pdo->prepare('DELETE FROM layanan_surats WHERE id = ?');
    $stmt->execute([$id]);
    flash('success', 'Pengajuan surat berhasil dihapus.');
    redirect(route('admin.edit', ['tab' => 'layanan-surat']));
}

$status = $_POST['status'] ?? '';
$catatanAdmin = $_POST['catatan_admin'] ?? null;

$allowed = ['diajukan', 'diproses', 'selesai', 'ditolak'];
if (!in_array($status, $allowed, true)) {
    set_errors(['status' => 'Status tidak valid.']);
    redirect(route('admin.edit', ['tab' => 'layanan-surat']));
}

$fileSurat = null;
if (!empty($_FILES['file_surat_jadi']['name'])) {
    $fileSurat = upload_file($_FILES['file_surat_jadi'], 'surat-jadi', ['pdf', 'jpg', 'jpeg', 'png']);
}

if ($fileSurat) {
    $stmt = $pdo->prepare('UPDATE layanan_surats SET status=?, catatan_admin=?, file_surat_jadi=? WHERE id=?');
    $stmt->execute([$status, $catatanAdmin, $fileSurat, $id]);
} else {
    $stmt = $pdo->prepare('UPDATE layanan_surats SET status=?, catatan_admin=? WHERE id=?');
    $stmt->execute([$status, $catatanAdmin, $id]);
}

flash('success', 'Pengajuan surat berhasil diperbarui.');
redirect(route('admin.edit', ['tab' => 'layanan-surat']));
