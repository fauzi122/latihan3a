<?php
require_once __DIR__ . '/../koneksi.php';
require_once __DIR__ . '/helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Metode tidak diizinkan.');
}

$id = (int) ($_POST['id'] ?? 0);
$judul = trim($_POST['judul'] ?? '');
$jenisBuku = trim($_POST['jenis_buku'] ?? '');
$penulis = trim($_POST['penulis'] ?? '');
$penerbit = trim($_POST['penerbit'] ?? '');
$idUser = (int) ($_POST['id_petugas'] ?? 0);
$showModal = true;

if ($id < 1 || $judul === '' || $jenisBuku === '' || $penulis === '' || $penerbit === '' || $idUser < 1) {
    $pesan = 'Data buku tidak lengkap atau tidak valid.';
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
    $stmtCover = mysqli_prepare($koneksi, 'SELECT cover_buku FROM buku WHERE id = ?');
    mysqli_stmt_bind_param($stmtCover, 'i', $id);
    mysqli_stmt_execute($stmtCover);
    $resultCover = mysqli_stmt_get_result($stmtCover);
    $dataCover = mysqli_fetch_assoc($resultCover);
    mysqli_free_result($resultCover);
    if (!$dataCover) {
        throw new mysqli_sql_exception('Data buku tidak ditemukan.');
    }

    $idPetugas = ambilAtauBuatPetugas($koneksi, $idUser);
    $stmt = mysqli_prepare(
        $koneksi,
        'UPDATE buku SET judul = ?, jenis_buku = ?, penulis = ?, penerbit = ?,
         cover_buku = COALESCE(?, cover_buku), id_petugas = ? WHERE id = ?'
    );
    mysqli_stmt_bind_param($stmt, 'sssssii', $judul, $jenisBuku, $penulis, $penerbit, $coverBuku, $idPetugas, $id);
    mysqli_stmt_execute($stmt);
    mysqli_commit($koneksi);

    if ($coverBuku !== null) {
        hapusCoverBuku($dataCover['cover_buku']);
    }

    header('Location: index.php?page=buku');
    exit;
} catch (mysqli_sql_exception $e) {
    mysqli_rollback($koneksi);
    hapusCoverBuku($coverBuku);
    $pesan = 'Gagal memperbarui buku: ' . $e->getMessage();
}
