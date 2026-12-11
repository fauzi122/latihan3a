<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$page = $_GET['page'] ?? 'beranda';
$publicPages = ['beranda', 'koleksi', 'pengumuman'];

if (in_array($page, $publicPages, true)) {
    require __DIR__ . '/frontend/index.php';
    exit;
}

require_once __DIR__ . '/koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$page = $_GET['page'] ?? 'dashboard';
if (!in_array($page, ['dashboard', 'user', 'buku'], true)) {
    $page = 'dashboard';
}

$pesan = '';
$showModal = false;

if ($page === 'user' && isset($_GET['hapus'])) {
    $hapusId = (int) $_GET['hapus'];
    if ($hapusId > 0) {
        mysqli_query($koneksi, "DELETE FROM users WHERE id=$hapusId");
    }
    header('Location: index.php?page=user');
    exit;
}

if ($page === 'user' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $showModal = true;
    $aksi = $_POST['aksi'] ?? 'tambah';
    $id = (int) ($_POST['id'] ?? 0);
    $nama = trim($_POST['nama'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $kode = trim($_POST['kode'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($nama === '' || $username === '' || $email === '' || $kode === '') {
        $pesan = 'Nama, username, email, dan kode wajib diisi.';
    } elseif ($aksi === 'tambah' && $password === '') {
        $pesan = 'Password wajib diisi.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesan = 'Format email tidak valid.';
    } else {
        $nama = mysqli_real_escape_string($koneksi, $nama);
        $username = mysqli_real_escape_string($koneksi, $username);
        $email = mysqli_real_escape_string($koneksi, $email);
        $kode = mysqli_real_escape_string($koneksi, $kode);

        if ($aksi === 'edit' && $id > 0) {
            if ($password !== '') {
                $passwordHash = mysqli_real_escape_string($koneksi, password_hash($password, PASSWORD_DEFAULT));
                $query = "UPDATE users SET nama='$nama', username='$username', email='$email', kode='$kode', password='$passwordHash' WHERE id=$id";
            } else {
                $query = "UPDATE users SET nama='$nama', username='$username', email='$email', kode='$kode' WHERE id=$id";
            }
        } else {
            $passwordHash = mysqli_real_escape_string($koneksi, password_hash($password, PASSWORD_DEFAULT));
            $query = "INSERT INTO users (nama, username, email, kode, password) VALUES ('$nama', '$username', '$email', '$kode', '$passwordHash')";
        }

        if (mysqli_query($koneksi, $query)) {
            header('Location: index.php?page=user');
            exit;
        }

        $pesan = 'Gagal menyimpan pengguna: ' . mysqli_error($koneksi);
    }
}

if ($page === 'buku' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksiBuku = $_POST['aksi'] ?? '';
    if ($aksiBuku === 'tambah') {
        require __DIR__ . '/buku/tambah.php';
    } elseif ($aksiBuku === 'edit') {
        require __DIR__ . '/buku/update.php';
    } else {
        http_response_code(400);
        exit('Aksi buku tidak valid.');
    }
}

if ($page === 'dashboard') {
    $activeMenu = 'dashboard';
    $pageTitle = 'Dashboard';
    $totalUser = 0;
    $totalBuku = 0;

    if ($result = mysqli_query($koneksi, 'SELECT COUNT(*) AS total FROM users')) {
        $data = mysqli_fetch_assoc($result);
        $totalUser = (int) $data['total'];
        mysqli_free_result($result);
    }
    $tabelBuku = mysqli_query($koneksi, "SHOW TABLES LIKE 'buku'");
    if ($tabelBuku && mysqli_num_rows($tabelBuku) > 0) {
        $result = mysqli_query($koneksi, 'SELECT COUNT(*) AS total FROM buku');
        if ($result) {
            $data = mysqli_fetch_assoc($result);
            $totalBuku = (int) $data['total'];
            mysqli_free_result($result);
        }
    }
    if ($tabelBuku) {
        mysqli_free_result($tabelBuku);
    }
} else {
    if ($page === 'user') {
        $activeMenu = 'user';
        $pageTitle = 'Manajemen Pengguna';
    } else {
        $activeMenu = 'buku';
        $pageTitle = 'Manajemen Buku';
    }
}

$baseUrl = '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?> - Latihan 3A</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .modal { display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.55); backdrop-filter: blur(4px); align-items: center; justify-content: center; z-index: 50; padding: 20px; }
        .modal-box { width: 440px; max-width: 100%; max-height: 92vh; overflow-y: auto; background: white; border-radius: 16px; box-shadow: 0 20px 50px rgba(15, 23, 42, 0.25); }
        .modal.active { display: flex; }
    </style>
</head>
<body class="bg-slate-100 text-slate-800">
    <div class="min-h-screen flex">
        <?php require_once __DIR__ . '/layout/sidebar.php'; ?>

        <div class="ml-64 flex min-h-screen w-[calc(100%-16rem)] flex-col">
            <?php require_once __DIR__ . '/layout/header.php'; ?>

            <main class="flex-1 p-6 lg:p-8">
                <?php if ($page === 'dashboard'): ?>
                    <div class="mb-6">
                        <p class="mb-1 text-sm font-medium text-blue-600">Ringkasan Sistem</p>
                        <h2 class="text-2xl font-bold tracking-tight text-slate-900">Dashboard</h2>
                        <p class="mt-1 text-sm text-slate-500">Informasi singkat aktivitas aplikasi.</p>
                    </div>

                    <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                        <a href="index.php?page=user" class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:border-blue-200 hover:shadow-md">
                            <p class="text-sm font-medium text-slate-500">Total Pengguna</p>
                            <p class="mt-2 text-4xl font-bold text-blue-600"><?= $totalUser ?></p>
                            <p class="mt-3 text-sm font-semibold text-blue-600">Kelola data pengguna &rarr;</p>
                        </a>

                        <a href="index.php?page=buku" class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:border-blue-200 hover:shadow-md">
                            <p class="text-sm font-medium text-slate-500">Total Buku</p>
                            <p class="mt-2 text-4xl font-bold text-blue-600"><?= $totalBuku ?></p>
                            <p class="mt-3 text-sm font-semibold text-blue-600">Kelola data buku &rarr;</p>
                        </a>

                        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                            <p class="text-sm font-medium text-slate-500">Status Sistem</p>
                            <p class="mt-2 text-2xl font-bold text-emerald-600">Aktif</p>
                            <p class="mt-3 text-sm text-slate-500">Database terhubung</p>
                        </div>

                        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                            <p class="text-sm font-medium text-slate-500">Menu Tersedia</p>
                            <p class="mt-2 text-2xl font-bold text-slate-900">Pengguna & Buku</p>
                            <p class="mt-3 text-sm text-slate-500">Tambah, edit, dan hapus data</p>
                        </div>
                    </div>
                <?php elseif ($page === 'user'): ?>
                    <?php require_once __DIR__ . '/user/users.php'; ?>
                <?php else: ?>
                    <?php require_once __DIR__ . '/buku/buku.php'; ?>
                <?php endif; ?>
            </main>

            <?php require_once __DIR__ . '/layout/footer.php'; ?>
        </div>
    </div>
</body>
</html>
<?php mysqli_close($koneksi); ?>
