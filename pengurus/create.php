<?php
require_once __DIR__ . '/../config/db.php';

$pageTitle = "Tugaskan Pengurus";
$pesanError = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_pengurus = strtoupper(trim($_POST['id_pengurus'] ?? ''));
    $nim = trim($_POST['nim'] ?? '');
    $id_periode = trim($_POST['id_periode'] ?? '');
    $id_departemen = trim($_POST['id_departemen'] ?? '');
    $id_jabatan = trim($_POST['id_jabatan'] ?? '');
    $tanggal_mulai = trim($_POST['tanggal_mulai'] ?? '');
    $tanggal_selesai = trim($_POST['tanggal_selesai'] ?? '');
    $status_pengurus = trim($_POST['status_pengurus'] ?? 'Aktif');

    if (!$id_pengurus || !$nim || !$id_periode || !$id_departemen || !$id_jabatan || !$tanggal_mulai) {
        $pesanError = "Field bertanda bintang wajib diisi.";
    } else {
        $query = "INSERT INTO pengurus (id_pengurus, nim, id_periode, id_departemen, id_jabatan, tanggal_mulai, tanggal_selesai, status_pengurus)
                  VALUES ($1, $2, $3, $4, $5, $6, $7, $8)";
        $params = [$id_pengurus, $nim, $id_periode, $id_departemen, $id_jabatan, $tanggal_mulai, $tanggal_selesai ?: null, $status_pengurus];
        $res = @pg_query_params($conn, $query, $params);

        if ($res) {
            $_SESSION['sukses'] = "Pengurus baru ($id_pengurus) berhasil ditugaskan!";
            header('Location: /pengurus/index.php');
            exit;
        } else {
            $pesanError = "Gagal menyimpan: " . pg_last_error($conn);
        }
    }
}

// saran id pengurus
$resId = pg_query($conn, "SELECT id_pengurus FROM pengurus ORDER BY id_pengurus DESC LIMIT 1");
$rowId = pg_fetch_assoc($resId);
$saranId = 'PENG04';
if ($rowId && preg_match('/PENG(\d+)/', $rowId['id_pengurus'], $m)) {
    $saranId = 'PENG' . str_pad((int) $m[1] + 1, 2, '0', STR_PAD_LEFT);
}

// ambil data master dropdown
$mhsList = pg_fetch_all(pg_query($conn, "SELECT nim, nama_mahasiswa, program_studi FROM mahasiswa ORDER BY nama_mahasiswa")) ?: [];
$periodeList = pg_fetch_all(pg_query($conn, "SELECT id_periode, tahun_mulai, tahun_selesai, status_periode FROM periode ORDER BY tahun_mulai DESC")) ?: [];
$deptList = pg_fetch_all(pg_query($conn, "SELECT id_departemen, nama_departemen FROM departemen ORDER BY nama_departemen")) ?: [];
$jabatanList = pg_fetch_all(pg_query($conn, "SELECT id_jabatan, nama_jabatan, tingkatan FROM jabatan ORDER BY tingkatan")) ?: [];

require_once __DIR__ . '/../layout/header.php';
?>

<div class="max-w-2xl mx-auto space-y-5">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-xl font-bold text-slate-800">Tugaskan Pengurus Baru</h1>
            <p class="text-xs text-slate-500 mt-1">Registrasi fungsionaris ke struktur BEM KM IPB.</p>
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

    <form method="POST" action="/pengurus/create.php"
        class="bg-white p-6 rounded-lg border border-slate-200 space-y-4 text-xs">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block font-medium text-slate-700 mb-1">
                    ID Pengurus <span class="text-rose-500">*</span>
                </label>
                <input type="text" name="id_pengurus" value="<?= htmlspecialchars($_POST['id_pengurus'] ?? $saranId) ?>"
                    required
                    class="w-full px-3 py-2 border border-slate-300 rounded focus:ring-1 focus:ring-blue-600 focus:outline-none font-mono">
            </div>

            <div>
                <label class="block font-medium text-slate-700 mb-1">
                    Pilih Mahasiswa <span class="text-rose-500">*</span>
                </label>
                <select name="nim" required
                    class="w-full px-3 py-2 border border-slate-300 rounded focus:ring-1 focus:ring-blue-600 focus:outline-none bg-white">
                    <option value="">-- Pilih Mahasiswa --</option>
                    <?php foreach ($mhsList as $m): ?>
                        <option value="<?= htmlspecialchars($m['nim']) ?>" <?= (($_POST['nim'] ?? '') === $m['nim']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($m['nama_mahasiswa']) ?> (<?= htmlspecialchars($m['nim']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label class="block font-medium text-slate-700 mb-1">
                    Periode <span class="text-rose-500">*</span>
                </label>
                <select name="id_periode" required
                    class="w-full px-3 py-2 border border-slate-300 rounded focus:ring-1 focus:ring-blue-600 focus:outline-none bg-white">
                    <?php foreach ($periodeList as $p): ?>
                        <option value="<?= htmlspecialchars($p['id_periode']) ?>" <?= (($_POST['id_periode'] ?? 'P2026') === $p['id_periode']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($p['id_periode']) ?> (<?= $p['tahun_mulai'] ?>/<?= $p['tahun_selesai'] ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label class="block font-medium text-slate-700 mb-1">
                    Departemen <span class="text-rose-500">*</span>
                </label>
                <select name="id_departemen" required
                    class="w-full px-3 py-2 border border-slate-300 rounded focus:ring-1 focus:ring-blue-600 focus:outline-none bg-white">
                    <option value="">-- Pilih Departemen --</option>
                    <?php foreach ($deptList as $d): ?>
                        <option value="<?= htmlspecialchars($d['id_departemen']) ?>" <?= (($_POST['id_departemen'] ?? '') === $d['id_departemen']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($d['nama_departemen']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label class="block font-medium text-slate-700 mb-1">
                    Jabatan <span class="text-rose-500">*</span>
                </label>
                <select name="id_jabatan" required
                    class="w-full px-3 py-2 border border-slate-300 rounded focus:ring-1 focus:ring-blue-600 focus:outline-none bg-white">
                    <option value="">-- Pilih Jabatan --</option>
                    <?php foreach ($jabatanList as $j): ?>
                        <option value="<?= htmlspecialchars($j['id_jabatan']) ?>" <?= (($_POST['id_jabatan'] ?? '') === $j['id_jabatan']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($j['nama_jabatan']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label class="block font-medium text-slate-700 mb-1">
                    Status <span class="text-rose-500">*</span>
                </label>
                <select name="status_pengurus" required
                    class="w-full px-3 py-2 border border-slate-300 rounded focus:ring-1 focus:ring-blue-600 focus:outline-none bg-white">
                    <option value="Aktif">Aktif</option>
                    <option value="Tidak Aktif">Tidak Aktif</option>
                    <option value="Demisioner">Demisioner</option>
                </select>
            </div>

            <div>
                <label class="block font-medium text-slate-700 mb-1">
                    Tanggal Mulai <span class="text-rose-500">*</span>
                </label>
                <input type="date" name="tanggal_mulai"
                    value="<?= htmlspecialchars($_POST['tanggal_mulai'] ?? '2026-01-15') ?>" required
                    class="w-full px-3 py-2 border border-slate-300 rounded focus:ring-1 focus:ring-blue-600 focus:outline-none">
            </div>

            <div>
                <label class="block font-medium text-slate-700 mb-1">Tanggal Selesai</label>
                <input type="date" name="tanggal_selesai"
                    value="<?= htmlspecialchars($_POST['tanggal_selesai'] ?? '2027-01-15') ?>"
                    class="w-full px-3 py-2 border border-slate-300 rounded focus:ring-1 focus:ring-blue-600 focus:outline-none">
            </div>
        </div>

        <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-200">
            <a href="/pengurus/index.php"
                class="px-4 py-2 rounded border border-slate-300 text-slate-600 hover:bg-slate-50">
                Batal
            </a>
            <button type="submit" class="px-4 py-2 rounded bg-blue-700 hover:bg-blue-800 text-white font-medium">
                Simpan Penugasan
            </button>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>