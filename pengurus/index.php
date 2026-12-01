<?php
require_once __DIR__ . '/../config/db.php';

$pageTitle = "Data Pengurus";

// filter dan pencarian
$filterDept = trim($_GET['dept'] ?? '');
$filterJabatan = trim($_GET['jabatan'] ?? '');
$search = trim($_GET['q'] ?? '');

$sql = "SELECT 
            pg.id_pengurus,
            pg.nim,
            pg.tanggal_mulai,
            pg.tanggal_selesai,
            pg.status_pengurus,
            m.nama_mahasiswa,
            m.program_studi,
            m.fakultas,
            m.email,
            m.no_telepon,
            d.nama_departemen,
            j.nama_jabatan,
            j.tingkatan,
            pr.id_periode,
            pr.tahun_mulai,
            pr.tahun_selesai
        FROM pengurus pg
        JOIN mahasiswa m ON pg.nim = m.nim
        JOIN departemen d ON pg.id_departemen = d.id_departemen
        JOIN jabatan j ON pg.id_jabatan = j.id_jabatan
        JOIN periode pr ON pg.id_periode = pr.id_periode
        WHERE 1=1 ";

$params = [];
$paramIndex = 1;

if ($filterDept !== '') {
    $sql .= " AND pg.id_departemen = $" . $paramIndex++;
    $params[] = $filterDept;
}

if ($filterJabatan !== '') {
    $sql .= " AND pg.id_jabatan = $" . $paramIndex++;
    $params[] = $filterJabatan;
}

if ($search !== '') {
    $sql .= " AND (m.nama_mahasiswa ILIKE $" . $paramIndex . " OR m.nim ILIKE $" . $paramIndex . ")";
    $params[] = '%' . $search . '%';
    $paramIndex++;
}

$sql .= " ORDER BY pr.tahun_mulai DESC, d.nama_departemen, j.tingkatan, m.nama_mahasiswa";

$result = pg_query_params($conn, $sql, $params);
$deptList = pg_fetch_all(pg_query($conn, "SELECT id_departemen, nama_departemen FROM departemen ORDER BY nama_departemen")) ?: [];
$jabatanList = pg_fetch_all(pg_query($conn, "SELECT id_jabatan, nama_jabatan FROM jabatan ORDER BY tingkatan")) ?: [];
$totalData = pg_num_rows($result);

require_once __DIR__ . '/../layout/header.php';
?>

<div class="space-y-5">
    <div
        class="bg-white p-5 rounded-lg border border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold text-slate-800">Struktur Pengurus BEM</h1>
            <p class="text-xs text-slate-500 mt-1">Daftar anggota pengurus, jabatan, dan masa bakti kepengurusan.</p>
        </div>
        <div>
            <a href="/pengurus/create.php"
                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded bg-blue-700 hover:bg-blue-800 text-white text-xs font-medium transition">
                <i class="bi bi-plus-lg"></i>
                <span>Tugaskan Pengurus</span>
            </a>
        </div>
    </div>

    <form method="GET" action="/pengurus/index.php"
        class="bg-white p-4 rounded-lg border border-slate-200 grid grid-cols-1 sm:grid-cols-4 gap-3 text-xs">
        <div class="sm:col-span-2">
            <label class="block font-medium text-slate-700 mb-1">Cari Nama / NIM</label>
            <div class="relative">
                <i class="bi bi-search absolute left-3 top-2.5 text-slate-400"></i>
                <input type="text" name="q" value="<?= htmlspecialchars($search) ?>"
                    placeholder="Ketik nama atau NIM..."
                    class="w-full pl-9 pr-3 py-2 border border-slate-300 rounded focus:ring-1 focus:ring-blue-600 focus:outline-none">
            </div>
        </div>

        <div>
            <label class="block font-medium text-slate-700 mb-1">Departemen / Biro</label>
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
            <label class="block font-medium text-slate-700 mb-1">Jabatan</label>
            <div class="flex gap-2">
                <select name="jabatan"
                    class="w-full px-3 py-2 border border-slate-300 rounded focus:ring-1 focus:ring-blue-600 focus:outline-none bg-white">
                    <option value="">Semua Jabatan</option>
                    <?php foreach ($jabatanList as $j): ?>
                        <option value="<?= htmlspecialchars($j['id_jabatan']) ?>" <?= $filterJabatan === $j['id_jabatan'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($j['nama_jabatan']) ?>
                        </option>
                    <?php endforeach; ?>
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
            <span>Menampilkan <strong><?= $totalData ?></strong> pengurus</span>
            <?php if ($filterDept || $filterJabatan || $search): ?>
                <a href="/pengurus/index.php" class="text-blue-700 hover:underline">Reset Filter</a>
            <?php endif; ?>
        </div>

        <?php if ($totalData === 0): ?>
            <div class="p-8 text-center text-slate-500 text-xs">
                Tidak ada data pengurus yang cocok dengan kriteria.
            </div>
        <?php else: ?>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-slate-50 text-slate-700 border-b border-slate-200">
                            <th class="px-4 py-3 font-semibold">Nama Mahasiswa & NIM</th>
                            <th class="px-4 py-3 font-semibold">Departemen & Jabatan</th>
                            <th class="px-4 py-3 font-semibold">Masa Bakti</th>
                            <th class="px-4 py-3 font-semibold">Kontak</th>
                            <th class="px-4 py-3 font-semibold">Status</th>
                            <th class="px-4 py-3 font-semibold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        <?php while ($row = pg_fetch_assoc($result)): ?>
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="px-4 py-3">
                                    <div class="font-semibold text-slate-900"><?= htmlspecialchars($row['nama_mahasiswa']) ?>
                                    </div>
                                    <div class="text-slate-500 text-[11px] font-mono mt-0.5">
                                        <?= htmlspecialchars($row['nim']) ?> &bull;
                                        <?= htmlspecialchars($row['program_studi']) ?>
                                    </div>
                                </td>

                                <td class="px-4 py-3">
                                    <div class="font-medium text-slate-900"><?= htmlspecialchars($row['nama_jabatan']) ?></div>
                                    <div class="text-slate-500 text-[11px]"><?= htmlspecialchars($row['nama_departemen']) ?>
                                    </div>
                                </td>

                                <td class="px-4 py-3">
                                    <div class="font-medium text-slate-800">Periode <?= htmlspecialchars($row['id_periode']) ?>
                                    </div>
                                    <div class="text-slate-400 text-[11px] mt-0.5">
                                        <?= formatTanggalIndo($row['tanggal_mulai']) ?> s.d.
                                        <?= formatTanggalIndo($row['tanggal_selesai']) ?>
                                    </div>
                                </td>

                                <td class="px-4 py-3 text-slate-500">
                                    <div><?= htmlspecialchars($row['email']) ?></div>
                                    <div class="text-[11px]"><?= htmlspecialchars($row['no_telepon'] ?: '-') ?></div>
                                </td>

                                <td class="px-4 py-3 font-medium text-slate-800">
                                    <?= htmlspecialchars($row['status_pengurus']) ?>
                                </td>

                                <td class="px-4 py-3 text-right">
                                    <div class="inline-flex items-center gap-1.5">
                                        <a href="/pengurus/edit.php?id=<?= urlencode($row['id_pengurus']) ?>"
                                            class="p-1 text-slate-500 hover:text-amber-600" title="Edit">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <button
                                            onclick="konfirmasiHapus('Hapus penugasan pengurus \'<?= htmlspecialchars(addslashes($row['nama_mahasiswa'])) ?>\'?', '/pengurus/delete.php?id=<?= urlencode($row['id_pengurus']) ?>')"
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