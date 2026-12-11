<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$username = "root";
$password = "root";

$mampConfigs = [
    ['host' => '127.0.0.1', 'port' => 3360, 'socket' => null],
    ['host' => '127.0.0.1', 'port' => 8889, 'socket' => null],
    ['host' => 'localhost', 'port' => 8889, 'socket' => '/Applications/MAMP/tmp/mysql/mysql.sock'],
    ['host' => '127.0.0.1', 'port' => 3306, 'socket' => null],
    ['host' => 'localhost', 'port' => 3306, 'socket' => null],
];

$conn = false;
foreach ($mampConfigs as $cfg) {
    try {
        $testConn = @mysqli_connect($cfg['host'], $username, $password, null, $cfg['port'], $cfg['socket']);
        if ($testConn) {
            $conn = $testConn;
            break;
        }
    } catch (Throwable $e) {}
}

if (!$conn) {
    die("<div style='font-family:sans-serif; padding:20px; color:#b91c1c; background:#fef2f2; border-radius:8px; max-width:600px; margin:40px auto;'>
        <h3>⚠️ MySQL MAMP Belum Berjalan!</h3>
        <p>Pastikan MySQL di MAMP sudah aktif sebelum menjalankan setup.</p>
    </div>");
}

// Jalankan query dari database.sql
$sql = file_get_contents(__DIR__ . '/database.sql');
if ($sql === false) {
    mysqli_close($conn);
    http_response_code(500);
    die('Gagal membaca file database.sql.');
}

try {
    if (!mysqli_multi_query($conn, $sql)) {
        throw new mysqli_sql_exception(mysqli_error($conn));
    }

    do {
        if ($res = mysqli_store_result($conn)) {
            mysqli_free_result($res);
        }

        if (!mysqli_more_results($conn)) {
            break;
        }

        if (!mysqli_next_result($conn)) {
            throw new mysqli_sql_exception(mysqli_error($conn));
        }
    } while (true);

    if (!mysqli_select_db($conn, 'latihan3a')) {
        throw new mysqli_sql_exception(mysqli_error($conn));
    }

    $bukuColumns = [
        'jenis_buku' => "VARCHAR(100) NOT NULL DEFAULT ''",
        'penerbit' => "VARCHAR(255) NOT NULL DEFAULT ''",
        'cover_buku' => 'VARCHAR(255) DEFAULT NULL',
    ];
    $tableName = 'buku';
    $columnCount = 0;
    $columnCheck = mysqli_prepare(
        $conn,
        'SELECT COUNT(*) FROM information_schema.COLUMNS
         WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ?'
    );
    if (!$columnCheck) {
        throw new mysqli_sql_exception(mysqli_error($conn));
    }
    mysqli_stmt_bind_result($columnCheck, $columnCount);

    foreach ($bukuColumns as $columnName => $definition) {
        mysqli_stmt_bind_param($columnCheck, 'ss', $tableName, $columnName);
        mysqli_stmt_execute($columnCheck);
        mysqli_stmt_fetch($columnCheck);
        mysqli_stmt_free_result($columnCheck);

        if ((int) $columnCount === 0) {
            $query = "ALTER TABLE buku ADD COLUMN `{$columnName}` {$definition}";
            if (!mysqli_query($conn, $query)) {
                throw new mysqli_sql_exception(mysqli_error($conn));
            }
        }
    }
    mysqli_stmt_close($columnCheck);

    foreach (['users', 'petugas', 'buku'] as $table) {
        $result = mysqli_query($conn, "SHOW TABLES LIKE '" . mysqli_real_escape_string($conn, $table) . "'");
        if (!$result || mysqli_num_rows($result) !== 1) {
            throw new mysqli_sql_exception("Tabel {$table} belum berhasil dibuat.");
        }
        mysqli_free_result($result);
    }
} catch (mysqli_sql_exception $e) {
    mysqli_close($conn);
    http_response_code(500);
    die("<div style='font-family:sans-serif; padding:20px; color:#b91c1c; background:#fef2f2; border-radius:8px; max-width:600px; margin:40px auto;'>
        <h3>Setup Database Gagal</h3>
        <p>" . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . "</p>
    </div>");
}

mysqli_close($conn);

echo "<div style='font-family: Arial, sans-serif; max-width: 500px; margin: 50px auto; padding: 25px; border-radius: 12px; background: #ecfdf5; border: 1px solid #10b981; color: #065f46; text-align: center;'>
    <h2 style='margin-top:0; color: #047857;'>🎉 Setup Database Berhasil!</h2>
    <p>Database <b>latihan3a</b> dan tabel <b>users</b>, <b>petugas</b>, serta <b>buku</b> berhasil disiapkan.</p>
    <a href='index.php' style='display:inline-block; margin-top:15px; padding:10px 20px; background:#2563eb; color:#fff; text-decoration:none; border-radius:8px; font-weight:bold;'>Buka Aplikasi &rarr;</a>
</div>";
?>
