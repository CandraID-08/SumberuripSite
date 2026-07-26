<?php
require_once __DIR__ . '/../../config.php';
require_admin();
verify_csrf();

$method = request_method();
$id = $_GET['id'] ?? null;

if ($method === 'DELETE') {
    $stmt = $pdo->prepare('DELETE FROM pengaduans WHERE id = ?');
    $stmt->execute([$id]);
    flash('success', 'Pengaduan berhasil dihapus.');
    redirect(route('admin.edit', ['tab' => 'pengaduan']));
}

$status = $_POST['status'] ?? '';
$tanggapan = $_POST['tanggapan'] ?? null;

$allowed = ['diterima', 'diverifikasi', 'diproses', 'selesai', 'ditolak'];
if (!in_array($status, $allowed, true)) {
    set_errors(['status' => 'Status tidak valid.']);
    redirect(route('admin.edit', ['tab' => 'pengaduan']));
}

$stmt = $pdo->prepare('UPDATE pengaduans SET status=?, tanggapan=? WHERE id=?');
$stmt->execute([$status, $tanggapan, $id]);

flash('success', 'Pengaduan berhasil diperbarui.');
redirect(route('admin.edit', ['tab' => 'pengaduan']));
