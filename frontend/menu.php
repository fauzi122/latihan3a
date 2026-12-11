<header class="border-b border-slate-200 bg-white">
    <div class="mx-auto flex max-w-6xl items-center justify-between px-5 py-4">
        <a href="index.php?page=beranda" class="flex items-center gap-3">
            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-600 text-sm font-bold text-white">L3</span>
            <span>
                <strong class="block text-slate-900">Perpustakaan Latihan 3A</strong>
                <small class="text-slate-500">Portal Koleksi Digital</small>
            </span>
        </a>
        <nav class="hidden items-center gap-1 md:flex">
            <?php
            $menus = [
                'beranda' => 'Beranda',
                'koleksi' => 'Koleksi Buku',
                'pengumuman' => 'Pengumuman',
            ];
            foreach ($menus as $menuPage => $menuLabel):
                $menuClass = $activePage === $menuPage
                    ? 'bg-blue-50 text-blue-700'
                    : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900';
            ?>
                <a href="index.php?page=<?= $menuPage ?>" class="rounded-lg px-4 py-2 text-sm font-semibold <?= $menuClass ?>">
                    <?= $menuLabel ?>
                </a>
            <?php endforeach; ?>
            <a href="login.php" class="ml-2 rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">
                Masuk
            </a>
        </nav>
    </div>
    <nav class="flex gap-1 overflow-x-auto border-t border-slate-100 px-3 py-2 md:hidden">
        <a href="index.php?page=beranda" class="whitespace-nowrap rounded-lg px-3 py-2 text-xs font-semibold text-slate-600">Beranda</a>
        <a href="index.php?page=koleksi" class="whitespace-nowrap rounded-lg px-3 py-2 text-xs font-semibold text-slate-600">Koleksi Buku</a>
        <a href="index.php?page=pengumuman" class="whitespace-nowrap rounded-lg px-3 py-2 text-xs font-semibold text-slate-600">Pengumuman</a>
        <a href="login.php" class="ml-auto whitespace-nowrap rounded-lg bg-blue-600 px-3 py-2 text-xs font-semibold text-white">Masuk</a>
    </nav>
</header>
