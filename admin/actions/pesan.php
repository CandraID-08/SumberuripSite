<?php
require_once __DIR__ . '/../../config.php';
require_admin();
verify_csrf();

$id = $_GET['id'] ?? null;
$stmt = $pdo->prepare('DELETE FROM pesans WHERE id = ?');
$stmt->execute([$id]);

flash('success', 'Pesan berhasil dihapus.');
redirect(route('admin.edit', ['tab' => 'pesan']));
