<?php
require_once __DIR__ . '/../../config.php';
require_admin();
verify_csrf();

if (request_method() !== 'PUT') {
    redirect(route('admin.edit', ['tab' => 'profil']));
}

$fields = [
    'nama_desa' => trim($_POST['nama_desa'] ?? ''),
    'kecamatan' => trim($_POST['kecamatan'] ?? ''),
    'kabupaten' => trim($_POST['kabupaten'] ?? ''),
    'deskripsi' => $_POST['deskripsi'] ?? null,
    'sambutan' => $_POST['sambutan'] ?? null,
    'kepala_desa' => $_POST['kepala_desa'] ?? null,
    'kode_pos' => $_POST['kode_pos'] ?? null,
    'alamat_kantor' => $_POST['alamat_kantor'] ?? null,
    'telepon' => $_POST['telepon'] ?? null,
    'email' => $_POST['email'] ?? null,
    'facebook' => $_POST['facebook'] ?? null,
    'instagram' => $_POST['instagram'] ?? null,
    'jam_operasional' => $_POST['jam_operasional'] ?? null,
    'jumlah_dusun' => (int) ($_POST['jumlah_dusun'] ?? 0),
    'jumlah_kk' => (int) ($_POST['jumlah_kk'] ?? 0),
    'jumlah_penduduk' => (int) ($_POST['jumlah_penduduk'] ?? 0),
    'luas_wilayah' => (float) ($_POST['luas_wilayah'] ?? 0),
];

if ($fields['nama_desa'] === '' || $fields['kecamatan'] === '' || $fields['kabupaten'] === '') {
    set_errors(['nama_desa' => 'Nama desa, kecamatan, dan kabupaten wajib diisi.']);
    redirect(route('admin.edit', ['tab' => 'profil']));
}

if (!empty($_FILES['foto_desa']['name'])) {
    $path = upload_file($_FILES['foto_desa'], 'desa');
    if ($path) {
        $fields['foto_desa'] = $path;
    }
}

$set = [];
$values = [];
foreach ($fields as $col => $val) {
    $set[] = "`$col` = ?";
    $values[] = $val;
}
$sql = 'UPDATE profil_desas SET ' . implode(', ', $set) . ' LIMIT 1';
$stmt = $pdo->prepare($sql);
$stmt->execute($values);

flash('success', 'Profil desa berhasil diperbarui.');
redirect(route('admin.edit', ['tab' => 'profil']));
