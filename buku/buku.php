<?php
require_once __DIR__ . '/../koneksi.php';
require_once __DIR__ . '/helpers.php';

$tabelBuku = mysqli_query($koneksi, "SHOW TABLES LIKE 'buku'");
if (!$tabelBuku) {
    die('Gagal memeriksa skema buku: ' . h(mysqli_error($koneksi)));
}
if (mysqli_num_rows($tabelBuku) === 0) {
    mysqli_free_result($tabelBuku);
    ?>
    <div class="rounded-xl border border-amber-200 bg-amber-50 p-5 text-sm text-amber-900">
        Tabel buku belum tersedia. Jalankan <a href="setup.php" class="font-semibold underline">setup database</a> terlebih dahulu.
    </div>
    <?php
    return;
}
mysqli_free_result($tabelBuku);

$modalMode = 'tambah';
$formBuku = [
    'id' => 0,
    'judul' => '',
    'jenis_buku' => '',
    'penulis' => '',
    'penerbit' => '',
    'cover_buku' => '',
    'id_petugas' => 0,
];

if ($showModal && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $modalMode = $_POST['aksi'] === 'edit' ? 'edit' : 'tambah';
    $formBuku = [
        'id' => (int) ($_POST['id'] ?? 0),
        'judul' => trim($_POST['judul'] ?? ''),
        'jenis_buku' => trim($_POST['jenis_buku'] ?? ''),
        'penulis' => trim($_POST['penulis'] ?? ''),
        'penerbit' => trim($_POST['penerbit'] ?? ''),
        'cover_buku' => '',
        'id_petugas' => (int) ($_POST['id_petugas'] ?? 0),
    ];
} elseif (isset($_GET['edit'])) {
    $idEdit = (int) $_GET['edit'];
    $stmtEdit = mysqli_prepare(
        $koneksi,
        'SELECT buku.id, buku.judul, buku.jenis_buku, buku.penulis, buku.penerbit,
                buku.cover_buku, petugas.id_user AS id_petugas
         FROM buku INNER JOIN petugas ON petugas.id = buku.id_petugas
         WHERE buku.id = ?'
    );
    mysqli_stmt_bind_param($stmtEdit, 'i', $idEdit);
    mysqli_stmt_execute($stmtEdit);
    $resultEdit = mysqli_stmt_get_result($stmtEdit);
    $dataEdit = mysqli_fetch_assoc($resultEdit);
    if ($dataEdit) {
        $formBuku = $dataEdit;
        $modalMode = 'edit';
        $showModal = true;
    } else {
        $pesan = 'Data buku tidak ditemukan.';
    }
    mysqli_free_result($resultEdit);
}

if ($modalMode === 'edit' && $formBuku['cover_buku'] === '') {
    $stmtCover = mysqli_prepare($koneksi, 'SELECT cover_buku FROM buku WHERE id = ?');
    mysqli_stmt_bind_param($stmtCover, 'i', $formBuku['id']);
    mysqli_stmt_execute($stmtCover);
    $resultCover = mysqli_stmt_get_result($stmtCover);
    $dataCover = mysqli_fetch_assoc($resultCover);
    if ($dataCover) {
        $formBuku['cover_buku'] = $dataCover['cover_buku'] ?? '';
    }
    mysqli_free_result($resultCover);
}

$users = mysqli_query($koneksi, 'SELECT id, nama FROM users ORDER BY nama ASC');
if (!$users) {
    die('Gagal mengambil daftar petugas: ' . h(mysqli_error($koneksi)));
}

$result = mysqli_query(
    $koneksi,
    'SELECT buku.id, buku.judul, buku.jenis_buku, buku.penulis, buku.penerbit,
            buku.cover_buku, users.nama AS nama_petugas
     FROM buku
     INNER JOIN petugas ON petugas.id = buku.id_petugas
     INNER JOIN users ON users.id = petugas.id_user
     ORDER BY buku.id DESC'
);
if (!$result) {
    die('Gagal mengambil data buku: ' . h(mysqli_error($koneksi)));
}
?>

<div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <p class="mb-1 text-sm font-medium text-blue-600">Manajemen Koleksi</p>
        <h2 class="text-2xl font-bold tracking-tight text-slate-900">Data Buku</h2>
        <p class="mt-1 text-sm text-slate-500">Kelola judul, jenis, penulis, penerbit, cover, dan petugas buku.</p>
    </div>
    <button type="button" id="bukaModalBuku" class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm shadow-blue-200 transition hover:bg-blue-700">
        <span class="text-lg leading-none">+</span> Tambah Buku
    </button>
</div>

<div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
    <div class="border-b border-slate-100 px-5 py-4">
        <h3 class="font-semibold text-slate-900">Daftar Buku</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-100">
            <thead class="bg-slate-50/80">
                <tr>
                    <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">No</th>
                    <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Cover</th>
                    <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Judul</th>
                    <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Jenis Buku</th>
                    <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Penulis</th>
                    <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Penerbit</th>
                    <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Petugas</th>
                    <th class="px-5 py-3 text-right text-xs font-semibold uppercase tracking-wider text-slate-500">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 bg-white">
                <?php if (mysqli_num_rows($result) > 0): ?>
                    <?php $no = 1; ?>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr class="transition hover:bg-slate-50">
                            <td class="px-5 py-4 text-sm text-slate-500"><?= $no++ ?></td>
                            <td class="px-5 py-4">
                                <?php if (!empty($row['cover_buku'])): ?>
                                    <img src="<?= h($row['cover_buku']) ?>" alt="Cover <?= h($row['judul']) ?>" class="h-14 w-10 rounded object-cover">
                                <?php else: ?>
                                    <span class="text-xs text-slate-400">Belum ada</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-5 py-4 text-sm font-semibold text-slate-800"><?= h($row['judul']) ?></td>
                            <td class="px-5 py-4 text-sm text-slate-600"><?= h($row['jenis_buku']) ?></td>
                            <td class="px-5 py-4 text-sm text-slate-600"><?= h($row['penulis']) ?></td>
                            <td class="px-5 py-4 text-sm text-slate-600"><?= h($row['penerbit']) ?></td>
                            <td class="px-5 py-4 text-sm text-slate-600"><?= h($row['nama_petugas']) ?></td>
                            <td class="px-5 py-4 text-right">
                                <a href="buku/edit.php?id=<?= (int) $row['id'] ?>" class="mr-1 rounded-md border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-700 transition hover:border-blue-200 hover:bg-blue-50 hover:text-blue-700">Edit</a>
                                <form action="buku/delete.php" method="post" class="inline" onsubmit="return confirm('Yakin ingin menghapus buku ini?')">
                                    <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                                    <button type="submit" class="rounded-md border border-red-100 px-3 py-1.5 text-xs font-semibold text-red-600 transition hover:bg-red-50">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="8" class="px-6 py-10 text-center text-sm text-slate-500">Belum ada data buku.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal <?= $showModal ? 'active' : '' ?>" id="modalBuku">
    <div class="modal-box">
        <div class="flex items-center justify-between border-b border-slate-100 px-6 py-5">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-blue-600">Form Buku</p>
                <h2 id="judulModalBuku" class="mt-1 text-xl font-bold text-slate-900"><?= $modalMode === 'edit' ? 'Edit Buku' : 'Tambah Buku' ?></h2>
            </div>
            <button type="button" id="tutupModalBukuAtas" class="flex h-9 w-9 items-center justify-center rounded-full text-xl text-slate-400 transition hover:bg-slate-100 hover:text-slate-700">&times;</button>
        </div>

        <?php if ($pesan !== ''): ?>
            <div class="mx-6 mt-5 rounded-lg border border-red-100 bg-red-50 px-4 py-3 text-sm text-red-600"><?= h($pesan) ?></div>
        <?php endif; ?>

        <form action="index.php?page=buku" method="post" enctype="multipart/form-data" class="p-6">
            <input type="hidden" name="aksi" id="aksiBuku" value="<?= h($modalMode) ?>">
            <input type="hidden" name="id" id="idBuku" value="<?= (int) $formBuku['id'] ?>">
            <div class="grid gap-4">
                <div>
                    <label for="judulBuku" class="mb-1.5 block text-sm font-medium text-slate-700">Judul</label>
                    <input type="text" id="judulBuku" name="judul" maxlength="255" value="<?= h($formBuku['judul']) ?>" required class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm outline-none transition focus:border-blue-400 focus:ring-2 focus:ring-blue-100">
                </div>
                <div>
                    <label for="jenisBuku" class="mb-1.5 block text-sm font-medium text-slate-700">Jenis Buku</label>
                    <input type="text" id="jenisBuku" name="jenis_buku" maxlength="100" value="<?= h($formBuku['jenis_buku']) ?>" required class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm outline-none transition focus:border-blue-400 focus:ring-2 focus:ring-blue-100">
                </div>
                <div>
                    <label for="penulisBuku" class="mb-1.5 block text-sm font-medium text-slate-700">Penulis</label>
                    <input type="text" id="penulisBuku" name="penulis" maxlength="255" value="<?= h($formBuku['penulis']) ?>" required class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm outline-none transition focus:border-blue-400 focus:ring-2 focus:ring-blue-100">
                </div>
                <div>
                    <label for="penerbitBuku" class="mb-1.5 block text-sm font-medium text-slate-700">Penerbit</label>
                    <input type="text" id="penerbitBuku" name="penerbit" maxlength="255" value="<?= h($formBuku['penerbit']) ?>" required class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm outline-none transition focus:border-blue-400 focus:ring-2 focus:ring-blue-100">
                </div>
                <div>
                    <label for="coverBuku" class="mb-1.5 block text-sm font-medium text-slate-700">Cover Buku</label>
                    <?php if (!empty($formBuku['cover_buku'])): ?>
                        <img src="<?= h($formBuku['cover_buku']) ?>" alt="Cover <?= h($formBuku['judul']) ?>" class="mb-2 h-24 w-16 rounded object-cover">
                    <?php endif; ?>
                    <input type="file" id="coverBuku" name="cover_buku" accept="image/jpeg,image/png,image/webp" class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm outline-none transition file:mr-3 file:rounded-md file:border-0 file:bg-blue-50 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-blue-700">
                    <p class="mt-1 text-xs text-slate-500">JPG, PNG, atau WEBP. Maksimal 2 MB. Kosongkan jika tidak ingin mengganti cover.</p>
                </div>
                <div>
                    <label for="petugasBuku" class="mb-1.5 block text-sm font-medium text-slate-700">Petugas (User)</label>
                    <select id="petugasBuku" name="id_petugas" required class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm outline-none transition focus:border-blue-400 focus:ring-2 focus:ring-blue-100">
                        <option value="">Pilih petugas</option>
                        <?php while ($user = mysqli_fetch_assoc($users)): ?>
                            <option value="<?= (int) $user['id'] ?>" <?= (int) $formBuku['id_petugas'] === (int) $user['id'] ? 'selected' : '' ?>><?= h($user['nama']) ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
            </div>
            <div class="mt-6 flex justify-end gap-2 border-t border-slate-100 pt-5">
                <button type="button" id="tutupModalBuku" class="rounded-lg border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">Batal</button>
                <button type="submit" class="rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script>
const modalBuku = document.getElementById('modalBuku');
const formBuku = document.querySelector('#modalBuku form');
const aksiBuku = document.getElementById('aksiBuku');
const idBuku = document.getElementById('idBuku');

document.getElementById('bukaModalBuku').addEventListener('click', () => {
    formBuku.reset();
    aksiBuku.value = 'tambah';
    idBuku.value = '0';
    document.getElementById('judulBuku').value = '';
    document.getElementById('jenisBuku').value = '';
    document.getElementById('penulisBuku').value = '';
    document.getElementById('penerbitBuku').value = '';
    document.getElementById('petugasBuku').value = '';
    document.getElementById('judulModalBuku').textContent = 'Tambah Buku';
    modalBuku.classList.add('active');
});
document.getElementById('tutupModalBuku').addEventListener('click', () => modalBuku.classList.remove('active'));
document.getElementById('tutupModalBukuAtas').addEventListener('click', () => modalBuku.classList.remove('active'));
</script>
<?php mysqli_free_result($result); mysqli_free_result($users); ?>
