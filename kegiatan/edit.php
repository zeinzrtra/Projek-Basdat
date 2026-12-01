<?php
require_once __DIR__ . '/../config/db.php';

$pageTitle = "Edit Kegiatan";
$id = trim($_GET['id'] ?? '');

if (!$id) {
    $_SESSION['gagal'] = "ID Kegiatan tidak ditemukan.";
    header('Location: /kegiatan/index.php');
    exit;
}

// ambil data kegiatan
$resKeg = pg_query_params($conn, "SELECT * FROM kegiatan WHERE id_kegiatan = $1", [$id]);
$kegiatan = pg_fetch_assoc($resKeg);

if (!$kegiatan) {
    $_SESSION['gagal'] = "Data kegiatan tidak ditemukan.";
    header('Location: /kegiatan/index.php');
    exit;
}

// ambil data proposal jika ada
$resProp = pg_query_params($conn, "SELECT * FROM proposal WHERE id_kegiatan = $1", [$id]);
$proposal = pg_fetch_assoc($resProp);

// ambil data laporan jika ada
$resLap = pg_query_params($conn, "SELECT * FROM laporan WHERE id_kegiatan = $1", [$id]);
$laporan = pg_fetch_assoc($resLap);

$pesanError = '';

// proses update data
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_proker       = trim($_POST['id_proker'] ?? '');
    $nama_kegiatan   = trim($_POST['nama_kegiatan'] ?? '');
    $tanggal_mulai   = trim($_POST['tanggal_mulai'] ?? '');
    $tanggal_selesai = trim($_POST['tanggal_selesai'] ?? '');
    $lokasi          = trim($_POST['lokasi'] ?? '');
    $deskripsi       = trim($_POST['deskripsi'] ?? '');
    $status_kegiatan = trim($_POST['status_kegiatan'] ?? 'Direncanakan');

    $status_proposal = trim($_POST['status_proposal'] ?? '');
    $anggaran        = trim($_POST['anggaran'] ?? '');
    $catatan         = trim($_POST['catatan'] ?? '');

    $has_laporan        = isset($_POST['has_laporan']);
    $realisasi_anggaran = trim($_POST['realisasi_anggaran'] ?? '');
    $ringkasan          = trim($_POST['ringkasan'] ?? '');
    $hasil_kegiatan     = trim($_POST['hasil_kegiatan'] ?? '');
    $evaluasi           = trim($_POST['evaluasi'] ?? '');

    if (!$id_proker || !$nama_kegiatan || !$tanggal_mulai || !$tanggal_selesai) {
        $pesanError = "Field bertanda bintang wajib diisi.";
    } elseif ($tanggal_selesai < $tanggal_mulai) {
        $pesanError = "Tanggal selesai tidak boleh sebelum tanggal mulai.";
    } else {
        pg_query($conn, "BEGIN");

        $queryUpKeg = "UPDATE kegiatan SET id_proker = $1, nama_kegiatan = $2, tanggal_mulai = $3, 
                       tanggal_selesai = $4, lokasi = $5, deskripsi = $6, status_kegiatan = $7 
                       WHERE id_kegiatan = $8";
        $resUp = @pg_query_params($conn, $queryUpKeg, [$id_proker, $nama_kegiatan, $tanggal_mulai, $tanggal_selesai, $lokasi, $deskripsi, $status_kegiatan, $id]);

        if (!$resUp) {
            pg_query($conn, "ROLLBACK");
            $pesanError = "Gagal update kegiatan: " . pg_last_error($conn);
        } else {
            if ($proposal) {
                $tglAcc = ($status_proposal === 'Disetujui' && empty($proposal['tanggal_persetujuan'])) ? date('Y-m-d') : $proposal['tanggal_persetujuan'];
                $queryUpProp = "UPDATE proposal SET status_proposal = $1, tanggal_persetujuan = $2, anggaran = $3, catatan = $4 WHERE id_proposal = $5";
                $resProp = @pg_query_params($conn, $queryUpProp, [$status_proposal, $tglAcc, (float)$anggaran, $catatan, $proposal['id_proposal']]);
                if (!$resProp) {
                    pg_query($conn, "ROLLBACK");
                    $pesanError = "Gagal update proposal: " . pg_last_error($conn);
                }
            }
            
            if ($has_laporan && empty($pesanError)) {
                if ($laporan) {
                    $queryUpLap = "UPDATE laporan SET tanggal_laporan = $1, ringkasan = $2, realisasi_anggaran = $3, hasil_kegiatan = $4, evaluasi = $5 WHERE id_laporan = $6";
                    $resLap = @pg_query_params($conn, $queryUpLap, [date('Y-m-d'), $ringkasan, (float)$realisasi_anggaran, $hasil_kegiatan, $evaluasi, $laporan['id_laporan']]);
                } else {
                    $idLapBaru = 'LAP' . substr($id, 3);
                    $queryInLap = "INSERT INTO laporan (id_laporan, id_kegiatan, tanggal_laporan, ringkasan, realisasi_anggaran, hasil_kegiatan, evaluasi) VALUES ($1, $2, $3, $4, $5, $6, $7)";
                    $resLap = @pg_query_params($conn, $queryInLap, [$idLapBaru, $id, date('Y-m-d'), $ringkasan, (float)$realisasi_anggaran, $hasil_kegiatan, $evaluasi]);
                }
                if (!$resLap) {
                    pg_query($conn, "ROLLBACK");
                    $pesanError = "Gagal update laporan LPJ: " . pg_last_error($conn);
                }
            }
        }

        if (empty($pesanError)) {
            pg_query($conn, "COMMIT");
            $_SESSION['sukses'] = "Data kegiatan berhasil diperbarui!";
            header('Location: /kegiatan/detail.php?id=' . urlencode($id));
            exit;
        }
    }
}

$prokerList = pg_fetch_all(pg_query($conn, "SELECT pk.id_proker, pk.nama_proker, d.nama_departemen 
                                            FROM program_kerja pk 
                                            JOIN departemen d ON pk.id_departemen = d.id_departemen 
                                            ORDER BY d.nama_departemen, pk.nama_proker")) ?: [];

require_once __DIR__ . '/../layout/header.php';
?>

<div class="max-w-3xl mx-auto space-y-5">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-xl font-bold text-slate-800">Edit Kegiatan</h1>
            <p class="text-xs text-slate-500 mt-1">Ubah rincian kegiatan <span class="font-mono font-medium"><?= htmlspecialchars($id) ?></span>.</p>
        </div>
        <a href="/kegiatan/detail.php?id=<?= urlencode($id) ?>" class="text-xs font-medium text-slate-600 hover:text-slate-800">
            &larr; Kembali
        </a>
    </div>

    <?php if ($pesanError): ?>
        <div class="p-3.5 rounded bg-rose-50 border border-rose-200 text-rose-800 text-xs">
            <i class="bi bi-exclamation-circle-fill mr-1 text-rose-600"></i>
            <?= htmlspecialchars($pesanError) ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="/kegiatan/edit.php?id=<?= urlencode($id) ?>" class="bg-white p-6 rounded-lg border border-slate-200 space-y-4 text-xs">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block font-medium text-slate-700 mb-1">ID Kegiatan</label>
                <input type="text" value="<?= htmlspecialchars($kegiatan['id_kegiatan']) ?>" disabled
                       class="w-full px-3 py-2 border border-slate-200 rounded bg-slate-50 text-slate-500 font-mono">
            </div>

            <div>
                <label class="block font-medium text-slate-700 mb-1">Program Kerja</label>
                <select name="id_proker" required class="w-full px-3 py-2 border border-slate-300 rounded focus:ring-1 focus:ring-blue-600 focus:outline-none bg-white">
                    <?php foreach ($prokerList as $p): ?>
                        <option value="<?= htmlspecialchars($p['id_proker']) ?>" <?= ($kegiatan['id_proker'] === $p['id_proker']) ? 'selected' : '' ?>>
                            [<?= htmlspecialchars($p['nama_departemen']) ?>] <?= htmlspecialchars($p['nama_proker']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="md:col-span-2">
                <label class="block font-medium text-slate-700 mb-1">Nama Kegiatan</label>
                <input type="text" name="nama_kegiatan" value="<?= htmlspecialchars($_POST['nama_kegiatan'] ?? $kegiatan['nama_kegiatan']) ?>" required
                       class="w-full px-3 py-2 border border-slate-300 rounded focus:ring-1 focus:ring-blue-600 focus:outline-none">
            </div>

            <div>
                <label class="block font-medium text-slate-700 mb-1">Tanggal Mulai</label>
                <input type="date" name="tanggal_mulai" value="<?= htmlspecialchars($_POST['tanggal_mulai'] ?? $kegiatan['tanggal_mulai']) ?>" required
                       class="w-full px-3 py-2 border border-slate-300 rounded focus:ring-1 focus:ring-blue-600 focus:outline-none">
            </div>

            <div>
                <label class="block font-medium text-slate-700 mb-1">Tanggal Selesai</label>
                <input type="date" name="tanggal_selesai" value="<?= htmlspecialchars($_POST['tanggal_selesai'] ?? $kegiatan['tanggal_selesai']) ?>" required
                       class="w-full px-3 py-2 border border-slate-300 rounded focus:ring-1 focus:ring-blue-600 focus:outline-none">
            </div>

            <div>
                <label class="block font-medium text-slate-700 mb-1">Lokasi</label>
                <input type="text" name="lokasi" value="<?= htmlspecialchars($_POST['lokasi'] ?? $kegiatan['lokasi']) ?>"
                       class="w-full px-3 py-2 border border-slate-300 rounded focus:ring-1 focus:ring-blue-600 focus:outline-none">
            </div>

            <div>
                <label class="block font-medium text-slate-700 mb-1">Status Kegiatan</label>
                <select name="status_kegiatan" required class="w-full px-3 py-2 border border-slate-300 rounded focus:ring-1 focus:ring-blue-600 focus:outline-none bg-white">
                    <?php 
                        $statusOptions = ['Direncanakan', 'Berlangsung', 'Selesai', 'Dibatalkan'];
                        $currentStatus = $_POST['status_kegiatan'] ?? $kegiatan['status_kegiatan'];
                        foreach ($statusOptions as $st): 
                    ?>
                        <option value="<?= $st ?>" <?= ($currentStatus === $st) ? 'selected' : '' ?>><?= $st ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="md:col-span-2">
                <label class="block font-medium text-slate-700 mb-1">Deskripsi</label>
                <textarea name="deskripsi" rows="3" class="w-full px-3 py-2 border border-slate-300 rounded focus:ring-1 focus:ring-blue-600 focus:outline-none"><?= htmlspecialchars($_POST['deskripsi'] ?? $kegiatan['deskripsi']) ?></textarea>
            </div>
        </div>

        <?php if ($proposal): ?>
            <div class="pt-3 border-t border-slate-200">
                <div class="font-medium text-slate-800 mb-2">Proposal Anggaran</div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-3 p-3 bg-slate-50 rounded border border-slate-200">
                    <div>
                        <label class="block font-medium text-slate-700 mb-1">Status Proposal</label>
                        <select name="status_proposal" class="w-full px-3 py-2 border border-slate-300 rounded bg-white">
                            <?php 
                                $propStatuses = ['Diajukan', 'Direvisi', 'Disetujui', 'Ditolak'];
                                $curProp = $_POST['status_proposal'] ?? $proposal['status_proposal'];
                                foreach ($propStatuses as $ps): 
                            ?>
                                <option value="<?= $ps ?>" <?= ($curProp === $ps) ? 'selected' : '' ?>><?= $ps ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div>
                        <label class="block font-medium text-slate-700 mb-1">Pagu Anggaran (Rp)</label>
                        <input type="number" name="anggaran" step="1000" min="0" value="<?= htmlspecialchars($_POST['anggaran'] ?? $proposal['anggaran']) ?>"
                               class="w-full px-3 py-2 border border-slate-300 rounded bg-white">
                    </div>

                    <div class="md:col-span-3">
                        <label class="block font-medium text-slate-700 mb-1">Catatan</label>
                        <input type="text" name="catatan" value="<?= htmlspecialchars($_POST['catatan'] ?? $proposal['catatan']) ?>"
                               class="w-full px-3 py-2 border border-slate-300 rounded bg-white">
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <div class="pt-3 border-t border-slate-200">
            <label class="flex items-center gap-2 cursor-pointer font-medium text-slate-800">
                <input type="checkbox" id="has_laporan" name="has_laporan" value="1" 
                       <?= ($laporan || isset($_POST['has_laporan'])) ? 'checked' : '' ?>
                       onchange="document.getElementById('form-lpj').classList.toggle('hidden', !this.checked)"
                       class="w-4 h-4 text-blue-700 border-slate-300 rounded">
                <span>Kelola Laporan Pertanggungjawaban (LPJ)</span>
            </label>

            <div id="form-lpj" class="<?= ($laporan || isset($_POST['has_laporan'])) ? '' : 'hidden' ?> p-3.5 bg-slate-50 rounded border border-slate-200 mt-3 space-y-3">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    <div>
                        <label class="block font-medium text-slate-700 mb-1">Realisasi Anggaran (Rp)</label>
                        <input type="number" name="realisasi_anggaran" step="1000" min="0" value="<?= htmlspecialchars($_POST['realisasi_anggaran'] ?? ($laporan['realisasi_anggaran'] ?? '0')) ?>"
                               class="w-full px-3 py-2 border border-slate-300 rounded bg-white">
                    </div>

                    <div class="md:col-span-2">
                        <label class="block font-medium text-slate-700 mb-1">Ringkasan Pelaksanaan</label>
                        <textarea name="ringkasan" rows="2" class="w-full px-3 py-2 border border-slate-300 rounded bg-white"><?= htmlspecialchars($_POST['ringkasan'] ?? ($laporan['ringkasan'] ?? '')) ?></textarea>
                    </div>

                    <div>
                        <label class="block font-medium text-slate-700 mb-1">Hasil Kegiatan</label>
                        <textarea name="hasil_kegiatan" rows="2" class="w-full px-3 py-2 border border-slate-300 rounded bg-white"><?= htmlspecialchars($_POST['hasil_kegiatan'] ?? ($laporan['hasil_kegiatan'] ?? '')) ?></textarea>
                    </div>

                    <div>
                        <label class="block font-medium text-slate-700 mb-1">Evaluasi</label>
                        <textarea name="evaluasi" rows="2" class="w-full px-3 py-2 border border-slate-300 rounded bg-white"><?= htmlspecialchars($_POST['evaluasi'] ?? ($laporan['evaluasi'] ?? '')) ?></textarea>
                    </div>
                </div>
            </div>
        </div>

        <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-200">
            <a href="/kegiatan/detail.php?id=<?= urlencode($id) ?>" class="px-4 py-2 rounded border border-slate-300 text-slate-600 hover:bg-slate-50">
                Batal
            </a>
            <button type="submit" class="px-4 py-2 rounded bg-blue-700 hover:bg-blue-800 text-white font-medium">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
