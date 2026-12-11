<header class="sticky top-0 z-20 flex h-16 items-center justify-between border-b border-slate-200/80 bg-white/95 px-8 shadow-sm backdrop-blur">
    <div>
        <p class="text-xs font-medium text-slate-400">Panel Administrasi</p>
        <h1 class="text-lg font-bold text-slate-900"><?= htmlspecialchars($pageTitle ?? 'Dashboard') ?></h1>
    </div>
    <div class="flex items-center gap-3">
        <div class="text-right">
            <p class="text-sm font-semibold text-slate-700"><?= htmlspecialchars($_SESSION['user_name'] ?? 'Pengguna') ?></p>
            <p class="text-xs text-emerald-500">Online</p>
        </div>
        <div class="flex h-10 w-10 items-center justify-center rounded-full bg-blue-600 text-sm font-bold text-white">
            <?= htmlspecialchars(strtoupper(substr($_SESSION['user_name'] ?? 'P', 0, 2))) ?>
        </div>
        <a href="logout.php" class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-600 transition hover:border-red-200 hover:bg-red-50 hover:text-red-600">
            Keluar
        </a>
    </div>
</header>
