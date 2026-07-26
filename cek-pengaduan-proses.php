<?php
require_once __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(route('pengaduan.cek'));
}
verify_csrf();

$kodeTiket = strtoupper(trim($_POST['kode_tiket'] ?? ''));

if ($kodeTiket === '') {
    set_errors(['kode_tiket' => 'Kode tiket wajib diisi.']);
    redirect(route('pengaduan.cek'));
}

$stmt = $pdo->prepare('SELECT * FROM pengaduans WHERE kode_tiket = ?');
$stmt->execute([$kodeTiket]);
$pengaduan = $stmt->fetch();

if (!$pengaduan) {
    set_errors(['kode_tiket' => 'Kode tiket gak ditemukan. Cek lagi penulisannya.']);
    redirect(route('pengaduan.cek'));
}

redirect(route('pengaduan.status', $pengaduan->kode_tiket));
