<?php
require_once __DIR__ . '/../koneksi.php';
require_once __DIR__ . '/helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Metode tidak diizinkan.');
}

$judul = trim($_POST['judul'] ?? '');
$jenisBuku = trim($_POST['jenis_buku'] ?? '');
$penulis = trim($_POST['penulis'] ?? '');
$penerbit = trim($_POST['penerbit'] ?? '');
$idUser = (int) ($_POST['id_petugas'] ?? 0);
$showModal = true;

if ($judul === '' || $jenisBuku === '' || $penulis === '' || $penerbit === '' || $idUser < 1) {
    $pesan = 'Judul, jenis buku, penulis, penerbit, dan petugas wajib diisi.';
    return;
}

try {
    $coverBuku = uploadCoverBuku($_FILES['cover_buku'] ?? []);
} catch (RuntimeException $e) {
    $pesan = $e->getMessage();
    return;
}

try {
    mysqli_begin_transaction($koneksi);
    $idPetugas = ambilAtauBuatPetugas($koneksi, $idUser);
    $stmt = mysqli_prepare(
        $koneksi,
        'INSERT INTO buku (judul, jenis_buku, penulis, penerbit, cover_buku, id_petugas)
         VALUES (?, ?, ?, ?, ?, ?)'
    );
    mysqli_stmt_bind_param($stmt, 'sssssi', $judul, $jenisBuku, $penulis, $penerbit, $coverBuku, $idPetugas);
    mysqli_stmt_execute($stmt);
    mysqli_commit($koneksi);
    header('Location: index.php?page=buku');
    exit;
} catch (mysqli_sql_exception $e) {
    mysqli_rollback($koneksi);
    hapusCoverBuku($coverBuku);
    $pesan = 'Gagal menyimpan buku: ' . $e->getMessage();
}
