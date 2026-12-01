<?php
require_once __DIR__ . '/../config/db.php';

$pageTitle = "Data Kegiatan";

// filter dan pencarian
$filterDept = trim($_GET['dept'] ?? '');
$filterStatus = trim($_GET['status'] ?? '');
$search = trim($_GET['q'] ?? '');

$sql = "SELECT 
            k.id_kegiatan,
            k.nama_kegiatan,
            k.tanggal_mulai,
            k.tanggal_selesai,
            k.lokasi,
            k.status_kegiatan,
            pk.id_proker,
            pk.nama_proker,
            d.nama_departemen,
            p.id_proposal,
            p.status_proposal,
            p.anggaran,
            l.id_laporan,
            l.realisasi_anggaran
        FROM kegiatan k
        JOIN program_kerja pk ON k.id_proker = pk.id_proker
        JOIN departemen d ON pk.id_departemen = d.id_departemen
        LEFT JOIN proposal p ON k.id_kegiatan = p.id_kegiatan
        LEFT JOIN laporan l ON k.id_kegiatan = l.id_kegiatan
        WHERE 1=1 ";

$params = [];
$paramIndex = 1;

if ($filterDept !== '') {
    $sql .= " AND pk.id_departemen = $" . $paramIndex++;
    $params[] = $filterDept;
}

if ($filterStatus !== '') {
    $sql .= " AND k.status_kegiatan = $" . $paramIndex++;
    $params[] = $filterStatus;
}

if ($search !== '') {
    $sql .= " AND (k.nama_kegiatan ILIKE $" . $paramIndex . " OR pk.nama_proker ILIKE $" . $paramIndex . ")";
    $params[] = '%' . $search . '%';
    $paramIndex++;
}

$sql .= " ORDER BY k.tanggal_mulai ASC";

$result = pg_query_params($conn, $sql, $params);
$deptList = pg_fetch_all(pg_query($conn, "SELECT id_departemen, nama_departemen FROM departemen ORDER BY nama_departemen")) ?: [];
$totalData = pg_num_rows($result);

require_once __DIR__ . '/../layout/header.php';
?>

<div class="space-y-5">
    <div
        class="bg-white p-5 rounded-lg border border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold text-slate-800">Manajemen Kegiatan BEM</h1>
            <p class="text-xs text-slate-500 mt-1">Daftar agenda kegiatan, proposal anggaran, dan laporan pelaksanaan.
            </p>
        </div>
        <div>
            <a href="/kegiatan/create.php"
                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded bg-blue-700 hover:bg-blue-800 text-white text-xs font-medium transition">
                <i class="bi bi-plus-lg"></i>
                <span>Tambah Kegiatan</span>
            </a>
        </div>
    </div>

    <form method="GET" action="/kegiatan/index.php"
        class="bg-white p-4 rounded-lg border border-slate-200 grid grid-cols-1 sm:grid-cols-4 gap-3 text-xs">
        <div class="sm:col-span-2">
            <label class="block font-medium text-slate-700 mb-1">Cari Kegiatan / Proker</label>
            <div class="relative">
                <i class="bi bi-search absolute left-3 top-2.5 text-slate-400"></i>
                <input type="text" name="q" value="<?= htmlspecialchars($search) ?>" placeholder="Ketik kata kunci..."
                    class="w-full pl-9 pr-3 py-2 border border-slate-300 rounded focus:ring-1 focus:ring-blue-600 focus:outline-none">
            </div>
        </div>

        <div>
            <label class="block font-medium text-slate-700 mb-1">Departemen</label>
            <select name="dept"
                class="w-full px-3 py-2 border border-slate-300 rounded focus:ring-1 focus:ring-blue-600 focus:outline-none bg-white">
                <option value="">Semua Departemen</option>
                <?php foreach ($deptList as $d): ?>
                    <option value="<?= htmlspecialchars($d['id_departemen']) ?>" <?= $filterDept === $d['id_departemen'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($d['nama_departemen']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div>
            <label class="block font-medium text-slate-700 mb-1">Status Kegiatan</label>
            <div class="flex gap-2">
                <select name="status"
                    class="w-full px-3 py-2 border border-slate-300 rounded focus:ring-1 focus:ring-blue-600 focus:outline-none bg-white">
                    <option value="">Semua Status</option>
                    <option value="Direncanakan" <?= $filterStatus === 'Direncanakan' ? 'selected' : '' ?>>Direncanakan
                    </option>
                    <option value="Berlangsung" <?= $filterStatus === 'Berlangsung' ? 'selected' : '' ?>>Berlangsung
                    </option>
                    <option value="Selesai" <?= $filterStatus === 'Selesai' ? 'selected' : '' ?>>Selesai</option>
                    <option value="Dibatalkan" <?= $filterStatus === 'Dibatalkan' ? 'selected' : '' ?>>Dibatalkan</option>
                </select>
                <button type="submit"
                    class="px-3 py-2 rounded bg-slate-800 hover:bg-slate-700 text-white font-medium transition">
                    Cari
                </button>
            </div>
        </div>
    </form>

    <div class="bg-white rounded-lg border border-slate-200 overflow-hidden">
        <div class="px-5 py-3 border-b border-slate-200 flex items-center justify-between text-xs text-slate-600">
            <span>Menampilkan <strong><?= $totalData ?></strong> kegiatan</span>
            <?php if ($filterDept || $filterStatus || $search): ?>
                <a href="/kegiatan/index.php" class="text-blue-700 hover:underline">Reset Filter</a>
            <?php endif; ?>
        </div>

        <?php if ($totalData === 0): ?>
            <div class="p-8 text-center text-slate-500 text-xs">
                Tidak ada data kegiatan yang cocok dengan pencarian.
            </div>
        <?php else: ?>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-slate-50 text-slate-700 border-b border-slate-200">
                            <th class="px-4 py-3 font-semibold">Kegiatan</th>
                            <th class="px-4 py-3 font-semibold">Program Kerja</th>
                            <th class="px-4 py-3 font-semibold">Jadwal & Lokasi</th>
                            <th class="px-4 py-3 font-semibold">Status</th>
                            <th class="px-4 py-3 font-semibold">Proposal Anggaran</th>
                            <th class="px-4 py-3 font-semibold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        <?php while ($row = pg_fetch_assoc($result)): ?>
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="px-4 py-3">
                                    <a href="/kegiatan/detail.php?id=<?= urlencode($row['id_kegiatan']) ?>"
                                        class="font-semibold text-slate-900 hover:text-blue-700 block">
                                        <?= htmlspecialchars($row['nama_kegiatan']) ?>
                                    </a>
                                    <span
                                        class="text-slate-400 font-mono text-[11px]"><?= htmlspecialchars($row['id_kegiatan']) ?></span>
                                </td>

                                <td class="px-4 py-3">
                                    <div class="font-medium text-slate-800"><?= htmlspecialchars($row['nama_proker']) ?></div>
                                    <div class="text-slate-500 text-[11px]"><?= htmlspecialchars($row['nama_departemen']) ?>
                                    </div>
                                </td>

                                <td class="px-4 py-3">
                                    <div><?= formatTanggalIndo($row['tanggal_mulai']) ?></div>
                                    <div class="text-slate-400 text-[11px] mt-0.5">
                                        <i class="bi bi-geo-alt"></i> <?= htmlspecialchars($row['lokasi'] ?: 'TBA') ?>
                                    </div>
                                </td>

                                <td class="px-4 py-3 font-medium text-slate-800">
                                    <?= htmlspecialchars($row['status_kegiatan']) ?>
                                </td>

                                <td class="px-4 py-3">
                                    <?php if ($row['id_proposal']): ?>
                                        <div class="font-medium text-slate-900"><?= formatRupiah($row['anggaran']) ?></div>
                                        <div class="text-slate-500 text-[11px]">Status:
                                            <?= htmlspecialchars($row['status_proposal']) ?>
                                        </div>
                                    <?php else: ?>
                                        <span class="text-slate-400 italic">Belum ada</span>
                                    <?php endif; ?>
                                </td>

                                <td class="px-4 py-3 text-right">
                                    <div class="inline-flex items-center gap-1.5">
                                        <a href="/kegiatan/detail.php?id=<?= urlencode($row['id_kegiatan']) ?>"
                                            class="p-1 text-slate-500 hover:text-blue-700" title="Detail">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="/kegiatan/edit.php?id=<?= urlencode($row['id_kegiatan']) ?>"
                                            class="p-1 text-slate-500 hover:text-amber-600" title="Edit">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <button
                                            onclick="konfirmasiHapus('Yakin ingin menghapus kegiatan \'<?= htmlspecialchars(addslashes($row['nama_kegiatan'])) ?>\'?', '/kegiatan/delete.php?id=<?= urlencode($row['id_kegiatan']) ?>')"
                                            class="p-1 text-slate-500 hover:text-rose-600" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>