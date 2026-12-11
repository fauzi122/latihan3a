<?php

function ambilAtauBuatPetugas(mysqli $koneksi, int $idUser): int
{
    $stmt = mysqli_prepare(
        $koneksi,
        'INSERT INTO petugas (id_user) VALUES (?) ON DUPLICATE KEY UPDATE id = LAST_INSERT_ID(id)'
    );
    mysqli_stmt_bind_param($stmt, 'i', $idUser);
    mysqli_stmt_execute($stmt);

    return (int) mysqli_insert_id($koneksi);
}

function h(string $nilai): string
{
    return htmlspecialchars($nilai, ENT_QUOTES, 'UTF-8');
}

function uploadCoverBuku(array $file): ?string
{
    if (!isset($file['error']) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if ($file['error'] !== UPLOAD_ERR_OK || !isset($file['tmp_name'], $file['size']) || !is_uploaded_file($file['tmp_name'])) {
        throw new RuntimeException('Gagal menerima file cover.');
    }
    if ((int) $file['size'] > 2 * 1024 * 1024) {
        throw new RuntimeException('Ukuran cover maksimal 2 MB.');
    }

    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    $imageInfo = @getimagesize($file['tmp_name']);
    $extensions = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    if (!$imageInfo || $imageInfo['mime'] !== $mime || !isset($extensions[$mime])) {
        throw new RuntimeException('Cover harus berupa gambar JPG, PNG, atau WEBP yang valid.');
    }
    if ($imageInfo[0] > 5000 || $imageInfo[1] > 5000) {
        throw new RuntimeException('Dimensi cover maksimal 5000 x 5000 piksel.');
    }

    $directory = dirname(__DIR__) . '/uploads/covers';
    if (!is_dir($directory) && !mkdir($directory, 0755, true) && !is_dir($directory)) {
        throw new RuntimeException('Folder penyimpanan cover tidak dapat dibuat.');
    }

    $filename = bin2hex(random_bytes(16)) . '.' . $extensions[$mime];
    if (!move_uploaded_file($file['tmp_name'], $directory . '/' . $filename)) {
        throw new RuntimeException('Cover gagal disimpan.');
    }

    return 'uploads/covers/' . $filename;
}

function hapusCoverBuku(?string $path): void
{
    if ($path === null || $path === '') {
        return;
    }
    if (!preg_match('~\Auploads/covers/[a-f0-9]{32}\.(?:jpg|png|webp)\z~', $path)) {
        error_log('Path cover buku diabaikan karena tidak sesuai format penyimpanan aplikasi.');
        return;
    }

    $filePath = dirname(__DIR__) . '/' . $path;
    if (is_file($filePath) && !unlink($filePath)) {
        error_log('Gagal menghapus file cover buku: ' . $path);
    }
}
