<?php
require_once __DIR__ . '/../config/db.php';

$pageTitle = "Edit Pengurus";
$id = trim($_GET['id'] ?? '');

if (!$id) {
    $_SESSION['gagal'] = "ID Pengurus tidak ditemukan.";
    header('Location: /pengurus/index.php');
    exit;
}

$resPg = pg_query_params($conn, "SELECT pg.*, m.nama_mahasiswa FROM pengurus pg JOIN mahasiswa m ON pg.nim = m.nim WHERE pg.id_pengurus = $1", [$id]);
$pengurus = pg_fetch_assoc($resPg);

if (!$pengurus) {
    $_SESSION['gagal'] = "Data pengurus tidak ditemukan.";
    header('Location: /pengurus/index.php');
    exit;
}

$pesanError = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_periode = trim($_POST['id_periode'] ?? '');
    $id_departemen = trim($_POST['id_departemen'] ?? '');
    $id_jabatan = trim($_POST['id_jabatan'] ?? '');
    $tanggal_mulai = trim($_POST['tanggal_mulai'] ?? '');
    $tanggal_selesai = trim($_POST['tanggal_selesai'] ?? '');
    $status_pengurus = trim($_POST['status_pengurus'] ?? 'Aktif');

    if (!$id_periode || !$id_departemen || !$id_jabatan || !$tanggal_mulai) {
        $pesanError = "Semua field bertanda bintang wajib diisi.";
    } else {
        $query = "UPDATE pengurus SET id_periode = $1, id_departemen = $2, id_jabatan = $3, 
                  tanggal_mulai = $4, tanggal_selesai = $5, status_pengurus = $6 
                  WHERE id_pengurus = $7";
        $params = [$id_periode, $id_departemen, $id_jabatan, $tanggal_mulai, $tanggal_selesai ?: null, $status_pengurus, $id];
        $res = @pg_query_params($conn, $query, $params);

        if ($res) {
            $_SESSION['sukses'] = "Data pengurus '{$pengurus['nama_mahasiswa']}' berhasil diperbarui!";
            header('Location: /pengurus/index.php');
            exit;
        } else {
            $pesanError = "Gagal memperbarui data: " . pg_last_error($conn);
        }
    }
}

$periodeList = pg_fetch_all(pg_query($conn, "SELECT id_periode, tahun_mulai, tahun_selesai, status_periode FROM periode ORDER BY tahun_mulai DESC")) ?: [];
$deptList = pg_fetch_all(pg_query($conn, "SELECT id_departemen, nama_departemen FROM departemen ORDER BY nama_departemen")) ?: [];
$jabatanList = pg_fetch_all(pg_query($conn, "SELECT id_jabatan, nama_jabatan, tingkatan FROM jabatan ORDER BY tingkatan")) ?: [];

require_once __DIR__ . '/../layout/header.php';
?>

<div class="max-w-2xl mx-auto space-y-5">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-xl font-bold text-slate-800">Edit Penugasan Pengurus</h1>
            <p class="text-xs text-slate-500 mt-1">Ubah jabatan untuk <strong
                    class="text-slate-900"><?= htmlspecialchars($pengurus['nama_mahasiswa']) ?></strong>.</p>
        </div>
        <a href="/pengurus/index.php" class="text-xs font-medium text-slate-600 hover:text-slate-800">
            &larr; Kembali
        </a>
    </div>

    <?php if ($pesanError): ?>
        <div class="p-3.5 rounded bg-rose-50 border border-rose-200 text-rose-800 text-xs">
            <i class="bi bi-exclamation-circle-fill mr-1 text-rose-600"></i>
            <?= htmlspecialchars($pesanError) ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="/pengurus/edit.php?id=<?= urlencode($id) ?>"
        class="bg-white p-6 rounded-lg border border-slate-200 space-y-4 text-xs">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block font-medium text-slate-700 mb-1">ID Pengurus</label>
                <input type="text" value="<?= htmlspecialchars($pengurus['id_pengurus']) ?>" disabled
                    class="w-full px-3 py-2 border border-slate-200 rounded bg-slate-50 text-slate-500 font-mono">
            </div>

            <div>
                <label class="block font-medium text-slate-700 mb-1">Nama Mahasiswa</label>
                <input type="text"
                    value="<?= htmlspecialchars($pengurus['nama_mahasiswa']) ?> (<?= htmlspecialchars($pengurus['nim']) ?>)"
                    disabled class="w-full px-3 py-2 border border-slate-200 rounded bg-slate-50 text-slate-500">
            </div>

            <div>
                <label class="block font-medium text-slate-700 mb-1">Periode</label>
                <select name="id_periode" required
                    class="w-full px-3 py-2 border border-slate-300 rounded focus:ring-1 focus:ring-blue-600 focus:outline-none bg-white">
                    <?php foreach ($periodeList as $p): ?>
                        <option value="<?= htmlspecialchars($p['id_periode']) ?>"
                            <?= ($pengurus['id_periode'] === $p['id_periode']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($p['id_periode']) ?> (<?= $p['tahun_mulai'] ?>/<?= $p['tahun_selesai'] ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label class="block font-medium text-slate-700 mb-1">Departemen</label>
                <select name="id_departemen" required
                    class="w-full px-3 py-2 border border-slate-300 rounded focus:ring-1 focus:ring-blue-600 focus:outline-none bg-white">
                    <?php foreach ($deptList as $d): ?>
                        <option value="<?= htmlspecialchars($d['id_departemen']) ?>"
                            <?= ($pengurus['id_departemen'] === $d['id_departemen']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($d['nama_departemen']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label class="block font-medium text-slate-700 mb-1">Jabatan</label>
                <select name="id_jabatan" required
                    class="w-full px-3 py-2 border border-slate-300 rounded focus:ring-1 focus:ring-blue-600 focus:outline-none bg-white">
                    <?php foreach ($jabatanList as $j): ?>
                        <option value="<?= htmlspecialchars($j['id_jabatan']) ?>"
                            <?= ($pengurus['id_jabatan'] === $j['id_jabatan']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($j['nama_jabatan']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label class="block font-medium text-slate-700 mb-1">Status</label>
                <select name="status_pengurus" required
                    class="w-full px-3 py-2 border border-slate-300 rounded focus:ring-1 focus:ring-blue-600 focus:outline-none bg-white">
                    <?php foreach (['Aktif', 'Tidak Aktif', 'Demisioner'] as $st): ?>
                        <option value="<?= $st ?>" <?= ($pengurus['status_pengurus'] === $st) ? 'selected' : '' ?>><?= $st ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label class="block font-medium text-slate-700 mb-1">Tanggal Mulai</label>
                <input type="date" name="tanggal_mulai" value="<?= htmlspecialchars($pengurus['tanggal_mulai']) ?>"
                    required
                    class="w-full px-3 py-2 border border-slate-300 rounded focus:ring-1 focus:ring-blue-600 focus:outline-none">
            </div>

            <div>
                <label class="block font-medium text-slate-700 mb-1">Tanggal Selesai</label>
                <input type="date" name="tanggal_selesai"
                    value="<?= htmlspecialchars($pengurus['tanggal_selesai'] ?? '') ?>"
                    class="w-full px-3 py-2 border border-slate-300 rounded focus:ring-1 focus:ring-blue-600 focus:outline-none">
            </div>
        </div>

        <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-200">
            <a href="/pengurus/index.php"
                class="px-4 py-2 rounded border border-slate-300 text-slate-600 hover:bg-slate-50">
                Batal
            </a>
            <button type="submit" class="px-4 py-2 rounded bg-blue-700 hover:bg-blue-800 text-white font-medium">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>