<?php
require_once __DIR__ . '/../koneksi.php';

$result = mysqli_query($koneksi, 'SELECT id, nama, username, email, kode, created_at FROM users ORDER BY id ASC');
if (!$result) {
    die('Query gagal: ' . mysqli_error($koneksi));
}
?>

<div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <p class="mb-1 text-sm font-medium text-blue-600">Manajemen Akun</p>
        <h2 class="text-2xl font-bold tracking-tight text-slate-900">Data Pengguna</h2>
        <p class="mt-1 text-sm text-slate-500">Kelola nama, username, email, kode, dan password pengguna.</p>
    </div>
    <button type="button" id="bukaModal" class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm shadow-blue-200 transition hover:bg-blue-700">
        <span class="text-lg leading-none">+</span> Tambah Pengguna
    </button>
</div>

<div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
    <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
        <h3 class="font-semibold text-slate-900">Daftar Pengguna</h3>
        <input id="pencarianUser" type="search" placeholder="Cari pengguna..." class="w-56 rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-sm outline-none transition focus:border-blue-400 focus:bg-white focus:ring-2 focus:ring-blue-100">
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-100">
            <thead class="bg-slate-50/80">
                <tr>
                    <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">No</th>
                    <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Nama</th>
                    <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Username</th>
                    <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Email</th>
                    <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Kode</th>
                    <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Terdaftar Pada</th>
                    <th class="px-5 py-3 text-right text-xs font-semibold uppercase tracking-wider text-slate-500">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 bg-white">
                <?php if (mysqli_num_rows($result) > 0): ?>
                    <?php $no = 1; ?>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr class="barisUser transition hover:bg-slate-50">
                            <td class="px-5 py-4 text-sm text-slate-500"><?= $no++ ?></td>
                            <td class="px-5 py-4 text-sm font-semibold text-slate-800"><?= htmlspecialchars($row['nama']) ?></td>
                            <td class="px-5 py-4 text-sm text-slate-600"><?= htmlspecialchars($row['username']) ?></td>
                            <td class="px-5 py-4 text-sm text-slate-600"><?= htmlspecialchars($row['email']) ?></td>
                            <td class="px-5 py-4"><span class="rounded-md bg-slate-100 px-2 py-1 text-xs font-semibold text-slate-700"><?= htmlspecialchars($row['kode']) ?></span></td>
                            <td class="whitespace-nowrap px-5 py-4 text-sm text-slate-500"><?= htmlspecialchars($row['created_at']) ?></td>
                            <td class="px-5 py-4 text-right">
                                <button type="button" class="tombolEdit mr-1 rounded-md border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-700 transition hover:border-blue-200 hover:bg-blue-50 hover:text-blue-700"
                                    data-id="<?= (int) $row['id'] ?>"
                                    data-nama="<?= htmlspecialchars($row['nama'], ENT_QUOTES) ?>"
                                    data-username="<?= htmlspecialchars($row['username'], ENT_QUOTES) ?>"
                                    data-email="<?= htmlspecialchars($row['email'], ENT_QUOTES) ?>"
                                    data-kode="<?= htmlspecialchars($row['kode'], ENT_QUOTES) ?>">Edit</button>
                                <a href="index.php?page=user&hapus=<?= (int) $row['id'] ?>" class="rounded-md border border-red-100 px-3 py-1.5 text-xs font-semibold text-red-600 transition hover:bg-red-50" onclick="return confirm('Yakin ingin menghapus pengguna ini?')">Hapus</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="7" class="px-6 py-10 text-center text-sm text-slate-500">Belum ada data pengguna.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal <?= $showModal ? 'active' : '' ?>" id="modalTambah">
    <div class="modal-box">
        <div class="flex items-center justify-between border-b border-slate-100 px-6 py-5">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-blue-600">Form Pengguna</p>
                <h2 id="judulModal" class="mt-1 text-xl font-bold text-slate-900">Tambah Pengguna</h2>
            </div>
            <button type="button" id="tutupModalAtas" class="flex h-9 w-9 items-center justify-center rounded-full text-xl text-slate-400 transition hover:bg-slate-100 hover:text-slate-700">&times;</button>
        </div>

        <?php if ($pesan !== ''): ?>
            <div class="mx-6 mt-5 rounded-lg border border-red-100 bg-red-50 px-4 py-3 text-sm text-red-600"><?= htmlspecialchars($pesan) ?></div>
        <?php endif; ?>

        <form action="index.php?page=user" method="post" class="p-6">
            <input type="hidden" name="aksi" value="tambah">
            <input type="hidden" name="id" value="0">
            <div class="grid gap-4 sm:grid-cols-2">
                <div class="sm:col-span-2"><label class="mb-1.5 block text-sm font-medium text-slate-700">Nama</label><input type="text" name="nama" maxlength="100" required class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm outline-none transition focus:border-blue-400 focus:ring-2 focus:ring-blue-100"></div>
                <div><label class="mb-1.5 block text-sm font-medium text-slate-700">Username</label><input type="text" name="username" maxlength="50" required class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm outline-none transition focus:border-blue-400 focus:ring-2 focus:ring-blue-100"></div>
                <div><label class="mb-1.5 block text-sm font-medium text-slate-700">Kode</label><input type="text" name="kode" maxlength="50" required class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm outline-none transition focus:border-blue-400 focus:ring-2 focus:ring-blue-100"></div>
                <div class="sm:col-span-2"><label class="mb-1.5 block text-sm font-medium text-slate-700">Email</label><input type="email" name="email" maxlength="100" required class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm outline-none transition focus:border-blue-400 focus:ring-2 focus:ring-blue-100"></div>
                <div class="sm:col-span-2"><label class="mb-1.5 block text-sm font-medium text-slate-700">Password</label><input type="password" name="password" maxlength="255" required class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm outline-none transition focus:border-blue-400 focus:ring-2 focus:ring-blue-100"></div>
            </div>
            <div class="mt-6 flex justify-end gap-2 border-t border-slate-100 pt-5">
                <button type="button" id="tutupModal" class="rounded-lg border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">Batal</button>
                <button type="submit" class="rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script>
const modal = document.getElementById('modalTambah');
document.getElementById('bukaModal').addEventListener('click', () => {
    document.querySelector('input[name="aksi"]').value = 'tambah';
    document.querySelector('input[name="id"]').value = '0';
    ['nama', 'username', 'email', 'kode', 'password'].forEach(name => document.querySelector('input[name="' + name + '"]').value = '');
    document.querySelector('input[name="password"]').required = true;
    document.getElementById('judulModal').textContent = 'Tambah Pengguna';
    modal.classList.add('active');
});
document.getElementById('tutupModal').addEventListener('click', () => modal.classList.remove('active'));
document.getElementById('tutupModalAtas').addEventListener('click', () => modal.classList.remove('active'));
document.querySelectorAll('.tombolEdit').forEach(button => {
    button.addEventListener('click', () => {
        document.querySelector('input[name="id"]').value = button.dataset.id;
        document.querySelector('input[name="nama"]').value = button.dataset.nama;
        document.querySelector('input[name="username"]').value = button.dataset.username;
        document.querySelector('input[name="email"]').value = button.dataset.email;
        document.querySelector('input[name="kode"]').value = button.dataset.kode;
        document.querySelector('input[name="aksi"]').value = 'edit';
        document.querySelector('input[name="password"]').value = '';
        document.querySelector('input[name="password"]').required = false;
        document.getElementById('judulModal').textContent = 'Edit Pengguna';
        modal.classList.add('active');
    });
});
document.getElementById('pencarianUser').addEventListener('input', event => {
    const kata = event.target.value.toLowerCase();
    document.querySelectorAll('.barisUser').forEach(baris => {
        baris.style.display = baris.textContent.toLowerCase().includes(kata) ? '' : 'none';
    });
});
</script>
<?php mysqli_free_result($result); ?>