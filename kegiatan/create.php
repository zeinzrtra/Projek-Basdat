<?php
require_once __DIR__ . '/../config/db.php';

$pageTitle = "Tambah Kegiatan";
$pesanError = '';

// proses simpan form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_kegiatan = strtoupper(trim($_POST['id_kegiatan'] ?? ''));
    $id_proker = trim($_POST['id_proker'] ?? '');
    $nama_kegiatan = trim($_POST['nama_kegiatan'] ?? '');
    $tanggal_mulai = trim($_POST['tanggal_mulai'] ?? '');
    $tanggal_selesai = trim($_POST['tanggal_selesai'] ?? '');
    $lokasi = trim($_POST['lokasi'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    $status_kegiatan = trim($_POST['status_kegiatan'] ?? 'Direncanakan');

    // opsi proposal
    $with_proposal = isset($_POST['with_proposal']);
    $id_proposal = strtoupper(trim($_POST['id_proposal'] ?? ''));
    $anggaran = trim($_POST['anggaran'] ?? '0');
    $status_proposal = trim($_POST['status_proposal'] ?? 'Diajukan');
    $catatan = trim($_POST['catatan'] ?? '');

    // validasi sederhana
    if (!$id_kegiatan || !$id_proker || !$nama_kegiatan || !$tanggal_mulai || !$tanggal_selesai) {
        $pesanError = "Semua field bertanda bintang wajib diisi.";
    } elseif ($tanggal_selesai < $tanggal_mulai) {
        $pesanError = "Tanggal selesai tidak boleh sebelum tanggal mulai.";
    } else {
        // mulai transaksi
        pg_query($conn, "BEGIN");

        $queryKegiatan = "INSERT INTO kegiatan (id_kegiatan, id_proker, nama_kegiatan, tanggal_mulai, tanggal_selesai, lokasi, deskripsi, status_kegiatan)
                          VALUES ($1, $2, $3, $4, $5, $6, $7, $8)";
        $paramsKeg = [$id_kegiatan, $id_proker, $nama_kegiatan, $tanggal_mulai, $tanggal_selesai, $lokasi, $deskripsi, $status_kegiatan];
        $resKeg = @pg_query_params($conn, $queryKegiatan, $paramsKeg);

        if (!$resKeg) {
            pg_query($conn, "ROLLBACK");
            $pesanError = "Gagal menambah kegiatan: " . pg_last_error($conn);
        } else {
            if ($with_proposal && $id_proposal) {
                $queryProp = "INSERT INTO proposal (id_proposal, id_kegiatan, tanggal_pengajuan, tanggal_persetujuan, status_proposal, anggaran, catatan)
                              VALUES ($1, $2, $3, $4, $5, $6, $7)";
                $tglAcc = ($status_proposal === 'Disetujui') ? date('Y-m-d') : null;
                $paramsProp = [$id_proposal, $id_kegiatan, date('Y-m-d'), $tglAcc, $status_proposal, (float) $anggaran, $catatan];
                $resProp = @pg_query_params($conn, $queryProp, $paramsProp);

                if (!$resProp) {
                    pg_query($conn, "ROLLBACK");
                    $pesanError = "Gagal menambah proposal: " . pg_last_error($conn);
                }
            }
        }

        if (empty($pesanError)) {
            pg_query($conn, "COMMIT");
            $_SESSION['sukses'] = "Kegiatan '$nama_kegiatan' berhasil ditambahkan!";
            header('Location: /kegiatan/index.php');
            exit;
        }
    }
}

// saran id otomatis
$cekId = pg_query($conn, "SELECT id_kegiatan FROM kegiatan ORDER BY id_kegiatan DESC LIMIT 1");
$rowId = pg_fetch_assoc($cekId);
$saranId = 'KEG03';
if ($rowId && preg_match('/KEG(\d+)/', $rowId['id_kegiatan'], $m)) {
    $saranId = 'KEG' . str_pad((int) $m[1] + 1, 2, '0', STR_PAD_LEFT);
}
$saranPropId = 'PROP' . substr($saranId, 3);

// ambil daftar proker untuk dropdown
$prokerList = pg_fetch_all(pg_query($conn, "SELECT pk.id_proker, pk.nama_proker, d.nama_departemen 
                                            FROM program_kerja pk 
                                            JOIN departemen d ON pk.id_departemen = d.id_departemen 
                                            ORDER BY d.nama_departemen, pk.nama_proker")) ?: [];

require_once __DIR__ . '/../layout/header.php';
?>

<div class="max-w-3xl mx-auto space-y-5">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-xl font-bold text-slate-800">Tambah Kegiatan Baru</h1>
            <p class="text-xs text-slate-500 mt-1">Isi formulir untuk mendaftarkan kegiatan program kerja.</p>
        </div>
        <a href="/kegiatan/index.php" class="text-xs font-medium text-slate-600 hover:text-slate-800">
            &larr; Kembali
        </a>
    </div>

    <?php if ($pesanError): ?>
        <div class="p-3.5 rounded bg-rose-50 border border-rose-200 text-rose-800 text-xs">
            <i class="bi bi-exclamation-circle-fill mr-1 text-rose-600"></i>
            <?= htmlspecialchars($pesanError) ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="/kegiatan/create.php"
        class="bg-white p-6 rounded-lg border border-slate-200 space-y-4 text-xs">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block font-medium text-slate-700 mb-1">
                    ID Kegiatan <span class="text-rose-500">*</span>
                </label>
                <input type="text" name="id_kegiatan" value="<?= htmlspecialchars($_POST['id_kegiatan'] ?? $saranId) ?>"
                    required
                    class="w-full px-3 py-2 border border-slate-300 rounded focus:ring-1 focus:ring-blue-600 focus:outline-none font-mono">
            </div>

            <div>
                <label class="block font-medium text-slate-700 mb-1">
                    Program Kerja <span class="text-rose-500">*</span>
                </label>
                <select name="id_proker" required
                    class="w-full px-3 py-2 border border-slate-300 rounded focus:ring-1 focus:ring-blue-600 focus:outline-none bg-white">
                    <option value="">-- Pilih Program Kerja --</option>
                    <?php foreach ($prokerList as $p): ?>
                        <option value="<?= htmlspecialchars($p['id_proker']) ?>" <?= (($_POST['id_proker'] ?? '') === $p['id_proker']) ? 'selected' : '' ?>>
                            [<?= htmlspecialchars($p['nama_departemen']) ?>] <?= htmlspecialchars($p['nama_proker']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="md:col-span-2">
                <label class="block font-medium text-slate-700 mb-1">
                    Nama Kegiatan <span class="text-rose-500">*</span>
                </label>
                <input type="text" name="nama_kegiatan" value="<?= htmlspecialchars($_POST['nama_kegiatan'] ?? '') ?>"
                    placeholder="Misal: Seminar BEM KM IPB" required
                    class="w-full px-3 py-2 border border-slate-300 rounded focus:ring-1 focus:ring-blue-600 focus:outline-none">
            </div>

            <div>
                <label class="block font-medium text-slate-700 mb-1">
                    Tanggal Mulai <span class="text-rose-500">*</span>
                </label>
                <input type="date" name="tanggal_mulai" value="<?= htmlspecialchars($_POST['tanggal_mulai'] ?? '') ?>"
                    required
                    class="w-full px-3 py-2 border border-slate-300 rounded focus:ring-1 focus:ring-blue-600 focus:outline-none">
            </div>

            <div>
                <label class="block font-medium text-slate-700 mb-1">
                    Tanggal Selesai <span class="text-rose-500">*</span>
                </label>
                <input type="date" name="tanggal_selesai"
                    value="<?= htmlspecialchars($_POST['tanggal_selesai'] ?? '') ?>" required
                    class="w-full px-3 py-2 border border-slate-300 rounded focus:ring-1 focus:ring-blue-600 focus:outline-none">
            </div>

            <div>
                <label class="block font-medium text-slate-700 mb-1">Lokasi</label>
                <input type="text" name="lokasi" value="<?= htmlspecialchars($_POST['lokasi'] ?? '') ?>"
                    placeholder="Ruangan / Gedung IPB"
                    class="w-full px-3 py-2 border border-slate-300 rounded focus:ring-1 focus:ring-blue-600 focus:outline-none">
            </div>

            <div>
                <label class="block font-medium text-slate-700 mb-1">
                    Status <span class="text-rose-500">*</span>
                </label>
                <select name="status_kegiatan" required
                    class="w-full px-3 py-2 border border-slate-300 rounded focus:ring-1 focus:ring-blue-600 focus:outline-none bg-white">
                    <option value="Direncanakan">Direncanakan</option>
                    <option value="Berlangsung">Berlangsung</option>
                    <option value="Selesai">Selesai</option>
                    <option value="Dibatalkan">Dibatalkan</option>
                </select>
            </div>

            <div class="md:col-span-2">
                <label class="block font-medium text-slate-700 mb-1">Deskripsi</label>
                <textarea name="deskripsi" rows="3" placeholder="Keterangan singkat kegiatan..."
                    class="w-full px-3 py-2 border border-slate-300 rounded focus:ring-1 focus:ring-blue-600 focus:outline-none"><?= htmlspecialchars($_POST['deskripsi'] ?? '') ?></textarea>
            </div>
        </div>

        <div class="pt-3 border-t border-slate-200">
            <label class="flex items-center gap-2 cursor-pointer font-medium text-slate-800">
                <input type="checkbox" id="with_proposal" name="with_proposal" value="1"
                    <?= isset($_POST['with_proposal']) ? 'checked' : '' ?>
                    onchange="document.getElementById('form-proposal').classList.toggle('hidden', !this.checked)"
                    class="w-4 h-4 text-blue-700 border-slate-300 rounded">
                <span>Input proposal anggaran sekaligus</span>
            </label>

            <div id="form-proposal"
                class="<?= isset($_POST['with_proposal']) ? '' : 'hidden' ?> p-4 bg-slate-50 rounded border border-slate-200 mt-3 space-y-3">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                    <div>
                        <label class="block font-medium text-slate-700 mb-1">ID Proposal</label>
                        <input type="text" name="id_proposal"
                            value="<?= htmlspecialchars($_POST['id_proposal'] ?? $saranPropId) ?>"
                            class="w-full px-3 py-2 border border-slate-300 rounded bg-white font-mono">
                    </div>

                    <div>
                        <label class="block font-medium text-slate-700 mb-1">Anggaran (Rp)</label>
                        <input type="number" name="anggaran" min="0" step="1000"
                            value="<?= htmlspecialchars($_POST['anggaran'] ?? '5000000') ?>"
                            class="w-full px-3 py-2 border border-slate-300 rounded bg-white">
                    </div>

                    <div>
                        <label class="block font-medium text-slate-700 mb-1">Status Proposal</label>
                        <select name="status_proposal"
                            class="w-full px-3 py-2 border border-slate-300 rounded bg-white">
                            <option value="Diajukan">Diajukan</option>
                            <option value="Direvisi">Direvisi</option>
                            <option value="Disetujui">Disetujui</option>
                            <option value="Ditolak">Ditolak</option>
                        </select>
                    </div>

                    <div class="md:col-span-3">
                        <label class="block font-medium text-slate-700 mb-1">Catatan</label>
                        <input type="text" name="catatan" value="<?= htmlspecialchars($_POST['catatan'] ?? '') ?>"
                            placeholder="Catatan proposal..."
                            class="w-full px-3 py-2 border border-slate-300 rounded bg-white">
                    </div>
                </div>
            </div>
        </div>

        <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-200">
            <a href="/kegiatan/index.php"
                class="px-4 py-2 rounded border border-slate-300 text-slate-600 hover:bg-slate-50">
                Batal
            </a>
            <button type="submit" class="px-4 py-2 rounded bg-blue-700 hover:bg-blue-800 text-white font-medium">
                Simpan
            </button>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>