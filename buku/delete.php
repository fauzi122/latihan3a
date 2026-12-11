<?php
require_once __DIR__ . '/../koneksi.php';
require_once __DIR__ . '/helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Metode tidak diizinkan.');
}

$id = (int) ($_POST['id'] ?? 0);
if ($id < 1) {
    http_response_code(400);
    exit('ID buku tidak valid.');
}

$stmtCover = mysqli_prepare($koneksi, 'SELECT cover_buku FROM buku WHERE id = ?');
mysqli_stmt_bind_param($stmtCover, 'i', $id);
mysqli_stmt_execute($stmtCover);
$resultCover = mysqli_stmt_get_result($stmtCover);
$dataCover = mysqli_fetch_assoc($resultCover);
mysqli_free_result($resultCover);

$stmt = mysqli_prepare($koneksi, 'DELETE FROM buku WHERE id = ?');
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);

if (mysqli_stmt_affected_rows($stmt) > 0) {
    hapusCoverBuku($dataCover['cover_buku'] ?? null);
}

header('Location: ../index.php?page=buku');
exit;
