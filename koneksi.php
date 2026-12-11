<?php
// Aktifkan error reporting agar tidak muncul halaman blank putih jika terjadi kesalahan
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$username = "root";
$password = "root"; // Default password MAMP / MAMP PRO
$database = "latihan3a";

// Daftar port & socket yang umum digunakan oleh MAMP / MAMP PRO di macOS
$mampConfigs = [
    ['host' => '127.0.0.1', 'port' => 3360, 'socket' => null],                                       // Port MAMP PRO yang terdeteksi aktif
    ['host' => '127.0.0.1', 'port' => 8889, 'socket' => null],                                       // Port default MAMP (8889)
    ['host' => 'localhost', 'port' => 8889, 'socket' => '/Applications/MAMP/tmp/mysql/mysql.sock'], // Unix Socket MAMP
    ['host' => '127.0.0.1', 'port' => 3306, 'socket' => null],                                       // Port alternatif / MAMP PRO (3306)
    ['host' => 'localhost', 'port' => 3306, 'socket' => null],                                       // Default MySQL localhost
];

$koneksi = false;
$serverConnected = false;
$errorMessages = [];

foreach ($mampConfigs as $cfg) {
    try {
        // Coba konek ke server MySQL
        $conn = @mysqli_connect($cfg['host'], $username, $password, null, $cfg['port'], $cfg['socket']);
        if ($conn) {
            $serverConnected = true;
            // Cek apakah database latihan3a sudah ada
            if (@mysqli_select_db($conn, $database)) {
                $koneksi = $conn;
                break;
            } else {
                // MySQL aktif tapi database latihan3a belum ada
                die("
                <div style='font-family: Arial, sans-serif; max-width: 650px; margin: 40px auto; padding: 25px; border: 1px solid #f59e0b; background-color: #fffbeb; border-radius: 10px; color: #92400e; line-height: 1.6;'>
                    <h3 style='margin-top: 0; color: #b45309;'>⚠️ MySQL MAMP Terhubung, Tapi Database Belum Ada!</h3>
                    <p>Database <code>$database</code> belum dibuat di MySQL MAMP Anda.</p>
                    <p><strong>Solusi Otomatis:</strong></p>
                    <p>Silakan buka file <a href='setup.php' style='display:inline-block; padding: 8px 16px; background: #2563eb; color: #fff; text-decoration: none; border-radius: 6px; font-weight: bold;'>Jalankan Setup Database (setup.php)</a> untuk membuat database dan tabel otomatis.</p>
                </div>
                ");
            }
        } else {
            $errorMessages[] = "Percobaan ({$cfg['host']}:{$cfg['port']}): " . mysqli_connect_error();
        }
    } catch (Throwable $e) {
        $errorMessages[] = "Percobaan ({$cfg['host']}:{$cfg['port']}): " . $e->getMessage();
    }
}

if (!$koneksi) {
    die("
    <div style='font-family: Arial, sans-serif; max-width: 650px; margin: 40px auto; padding: 25px; border: 1px solid #f87171; background-color: #fef2f2; border-radius: 10px; color: #991b1b; line-height: 1.6;'>
        <h2 style='margin-top: 0; color: #b91c1c;'>⚠️ Gagal Terhubung ke MySQL MAMP!</h2>
        <p>PHP tidak dapat tersambung ke MySQL MAMP / MAMP PRO Anda. Ini terjadi karena MySQL belum berjalan atau MAMP PRO mengalami crash saat dibuka.</p>
        
        <h4 style='margin-bottom: 8px; color: #7f1d1d;'>Detail Error:</h4>
        <pre style='background: #fee2e2; padding: 12px; border-radius: 6px; font-size: 12px; overflow-x: auto; color: #7f1d1d;'>" . htmlspecialchars(implode("\n", $errorMessages)) . "</pre>
        
        <h4 style='margin-bottom: 8px; color: #7f1d1d;'>Langkah Solusi:</h4>
        <ol style='padding-left: 20px; margin: 0;'>
            <li>Gunakan <strong>MAMP biasa</strong> di <code>/Applications/MAMP/MAMP.app</code> jika MAMP PRO crash.</li>
            <li>Pastikan lampu status <strong>MySQL Server</strong> sudah hijau / aktif.</li>
        </ol>
    </div>
    ");
}
?>

