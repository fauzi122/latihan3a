<aside class="fixed inset-y-0 left-0 z-30 w-64 bg-slate-950 text-white shadow-2xl">
    <div class="flex h-16 items-center gap-3 px-6 border-b border-slate-800">
        <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-blue-600 text-sm font-bold shadow-lg shadow-blue-950">L3</div>
        <span class="text-lg font-bold tracking-tight">Latihan 3A</span>
    </div>
    <nav class="space-y-2 p-4">
        <?php
        $activeMenu = $activeMenu ?? '';
        $dashboardClass = $activeMenu === 'dashboard'
            ? 'bg-blue-600 text-white font-semibold'
            : 'text-slate-300 font-medium hover:bg-slate-800 hover:text-white';
        $userClass = $activeMenu === 'user'
            ? 'bg-blue-600 text-white font-semibold'
            : 'text-slate-300 font-medium hover:bg-slate-800 hover:text-white';
        $bukuClass = $activeMenu === 'buku'
            ? 'bg-blue-600 text-white font-semibold'
            : 'text-slate-300 font-medium hover:bg-slate-800 hover:text-white';
        ?>
        <a href="<?= $baseUrl ?>index.php?page=dashboard" class="flex items-center rounded-lg px-4 py-3 text-sm <?= $dashboardClass ?>">
            Dashboard
        </a>
        <a href="<?= $baseUrl ?>index.php?page=user" class="flex items-center rounded-lg px-4 py-3 text-sm <?= $userClass ?>">
            Manajemen User
        </a>
        <a href="<?= $baseUrl ?>index.php?page=buku" class="flex items-center rounded-lg px-4 py-3 text-sm <?= $bukuClass ?>">
            Manajemen Buku
        </a>
    </nav>
</aside>
