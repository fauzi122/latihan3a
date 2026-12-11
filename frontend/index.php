<?php
$activePage = $_GET['page'] ?? 'beranda';
if (!in_array($activePage, ['beranda', 'koleksi', 'pengumuman'], true)) {
    $activePage = 'beranda';
}

$pageTitles = [
    'beranda' => 'Beranda',
    'koleksi' => 'Koleksi Buku',
    'pengumuman' => 'Pengumuman',
];

$jumlahBuku = 0;
$books = [];

if ($activePage === 'beranda' || $activePage === 'koleksi') {
    require_once __DIR__ . '/../koneksi.php';

    if ($activePage === 'beranda') {
        $resultBuku = mysqli_query($koneksi, 'SELECT COUNT(*) AS total FROM buku');
        if (!$resultBuku) {
            error_log('Gagal menghitung koleksi buku: ' . mysqli_error($koneksi));
            http_response_code(500);
            exit('Jumlah koleksi buku gagal dimuat.');
        }
        $dataBuku = mysqli_fetch_assoc($resultBuku);
        $jumlahBuku = (int) $dataBuku['total'];
        mysqli_free_result($resultBuku);
    } else {
        $resultBuku = mysqli_query(
            $koneksi,
            'SELECT judul, jenis_buku, penulis, penerbit, cover_buku
             FROM buku ORDER BY judul ASC'
        );
        if (!$resultBuku) {
            error_log('Gagal mengambil koleksi buku: ' . mysqli_error($koneksi));
            http_response_code(500);
            exit('Koleksi buku gagal dimuat.');
        }
        while ($rowBuku = mysqli_fetch_assoc($resultBuku)) {
            $books[] = $rowBuku;
        }
        mysqli_free_result($resultBuku);
    }

    mysqli_close($koneksi);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitles[$activePage]) ?> - Perpustakaan Latihan 3A</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800">
    <?php require __DIR__ . '/menu.php'; ?>

    <main class="mx-auto min-h-[calc(100vh-170px)] max-w-6xl px-5 py-10">
        <?php if ($activePage === 'beranda'): ?>
            <section class="overflow-hidden rounded-3xl bg-slate-900 text-white">
                <div class="grid items-center md:grid-cols-2">
                    <div class="p-8 md:p-12">
                        <p class="text-sm font-semibold uppercase tracking-widest text-blue-300">Perpustakaan Sekolah</p>
                        <h1 class="mt-4 text-4xl font-bold leading-tight">Temukan buku favoritmu dan mulai membaca</h1>
                        <p class="mt-4 max-w-lg text-slate-300">Jelajahi koleksi buku, lihat pengumuman terbaru, dan akses layanan perpustakaan dengan mudah.</p>
                        <a href="index.php?page=koleksi" class="mt-7 inline-flex rounded-lg bg-blue-600 px-5 py-3 text-sm font-semibold hover:bg-blue-700">
                            Lihat Koleksi Buku
                        </a>
                    </div>
                    <div class="min-h-72 bg-gradient-to-br from-blue-600 to-blue-400 p-10">
                        <div class="mx-auto grid max-w-sm grid-cols-3 gap-3">
                            <?php for ($i = 0; $i < 6; $i++): ?>
                                <div class="<?= $i % 2 === 0 ? 'h-28' : 'h-36' ?> rounded-md border-2 border-white/30 bg-white/20 shadow-lg"></div>
                            <?php endfor; ?>
                        </div>
                    </div>
                </div>
            </section>

            <section class="mt-8 grid gap-5 md:grid-cols-3">
                <a href="index.php?page=koleksi" class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm hover:border-blue-200">
                    <p class="text-3xl font-bold text-blue-600"><?= number_format($jumlahBuku, 0, ',', '.') ?></p>
                    <h2 class="mt-2 font-bold text-slate-900">Judul Koleksi</h2>
                    <p class="mt-1 text-sm text-slate-500">Beragam buku untuk mendukung kegiatan belajar.</p>
                </a>
                <a href="index.php?page=pengumuman" class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm hover:border-blue-200">
                    <p class="text-3xl font-bold text-blue-600">3</p>
                    <h2 class="mt-2 font-bold text-slate-900">Pengumuman Aktif</h2>
                    <p class="mt-1 text-sm text-slate-500">Informasi terbaru seputar perpustakaan.</p>
                </a>
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <p class="text-3xl font-bold text-emerald-600">Buka</p>
                    <h2 class="mt-2 font-bold text-slate-900">Jam Layanan</h2>
                    <p class="mt-1 text-sm text-slate-500">Senin - Jumat, 08.00 - 15.00 WIB.</p>
                </div>
            </section>
        <?php elseif ($activePage === 'koleksi'): ?>
            <div class="mb-8">
                <p class="text-sm font-semibold text-blue-600">Katalog Perpustakaan</p>
                <h1 class="mt-1 text-3xl font-bold text-slate-900">Koleksi Buku</h1>
            </div>
            <?php if ($books === []): ?>
                <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-12 text-center">
                    <h2 class="font-semibold text-slate-800">Belum ada koleksi buku</h2>
                    <p class="mt-2 text-sm text-slate-500">Buku yang ditambahkan melalui manajemen buku akan tampil di sini.</p>
                </div>
            <?php else: ?>
                <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    <?php foreach ($books as $book): ?>
                        <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                            <div class="flex h-64 items-center justify-center bg-slate-100">
                                <?php if (!empty($book['cover_buku'])): ?>
                                    <img src="<?= htmlspecialchars($book['cover_buku'], ENT_QUOTES, 'UTF-8') ?>" alt="Cover <?= htmlspecialchars($book['judul'], ENT_QUOTES, 'UTF-8') ?>" class="h-full w-full object-contain">
                                <?php else: ?>
                                    <div class="flex h-full w-full items-center justify-center bg-gradient-to-br from-slate-800 to-blue-700 p-5 text-center text-white">
                                        <span class="text-lg font-semibold"><?= htmlspecialchars($book['judul'], ENT_QUOTES, 'UTF-8') ?></span>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="p-5">
                                <span class="rounded-md bg-blue-50 px-2 py-1 text-xs font-semibold text-blue-700">
                                    <?= htmlspecialchars($book['jenis_buku'] ?: 'Umum', ENT_QUOTES, 'UTF-8') ?>
                                </span>
                                <h2 class="mt-3 font-bold text-slate-900"><?= htmlspecialchars($book['judul'], ENT_QUOTES, 'UTF-8') ?></h2>
                                <p class="mt-1 text-sm text-slate-600">Penulis: <?= htmlspecialchars($book['penulis'], ENT_QUOTES, 'UTF-8') ?></p>
                                <p class="mt-1 text-sm text-slate-500">Penerbit: <?= htmlspecialchars($book['penerbit'], ENT_QUOTES, 'UTF-8') ?></p>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <div class="mb-8">
                <p class="text-sm font-semibold text-blue-600">Informasi Terbaru</p>
                <h1 class="mt-1 text-3xl font-bold text-slate-900">Pengumuman</h1>
            </div>
            <div class="space-y-4">
                <?php
                $announcements = [
                    ['Jadwal Peminjaman Semester Baru', 'Peminjaman buku untuk semester baru telah dibuka mulai 4 Desember 2026.', '4 Desember 2026'],
                    ['Pemeliharaan Koleksi Digital', 'Pemeliharaan sistem katalog akan dilakukan pada akhir pekan.', '2 Desember 2026'],
                    ['Syarat Pendaftaran Anggota', 'Siswa dapat mendaftar sebagai anggota dengan membawa kartu identitas.', '28 November 2026'],
                ];
                foreach ($announcements as $announcement):
                ?>
                    <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                        <time class="text-xs font-semibold text-blue-600"><?= htmlspecialchars($announcement[2]) ?></time>
                        <h2 class="mt-2 text-lg font-bold text-slate-900"><?= htmlspecialchars($announcement[0]) ?></h2>
                        <p class="mt-2 text-sm leading-6 text-slate-600"><?= htmlspecialchars($announcement[1]) ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>

    <?php require __DIR__ . '/footer.php'; ?>
</body>
</html>
