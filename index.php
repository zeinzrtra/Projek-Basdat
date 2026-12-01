<?php
require_once __DIR__ . '/config/db.php';

$pageTitle = "Dashboard";

// ambil data statistik
$mhsCount = pg_fetch_result(pg_query($conn, "SELECT COUNT(*) FROM mahasiswa"), 0, 0);
$pengurusCount = pg_fetch_result(pg_query($conn, "SELECT COUNT(*) FROM pengurus WHERE status_pengurus = 'Aktif'"), 0, 0);
$prokerCount = pg_fetch_result(pg_query($conn, "SELECT COUNT(*) FROM program_kerja"), 0, 0);
$kegiatanCount = pg_fetch_result(pg_query($conn, "SELECT COUNT(*) FROM kegiatan"), 0, 0);

// total anggaran dan realisasi LPJ
$budgetSql = "SELECT 
                COALESCE(SUM(p.anggaran), 0) AS total_anggaran,
                COALESCE(SUM(l.realisasi_anggaran), 0) AS total_realisasi
              FROM kegiatan k
              LEFT JOIN proposal p ON k.id_kegiatan = p.id_kegiatan
              LEFT JOIN laporan l ON k.id_kegiatan = l.id_kegiatan";
$budgetRow = pg_fetch_assoc(pg_query($conn, $budgetSql));
$totalAnggaran = (float) ($budgetRow['total_anggaran'] ?? 0);
$totalRealisasi = (float) ($budgetRow['total_realisasi'] ?? 0);
$persenSerapan = ($totalAnggaran > 0) ? round(($totalRealisasi / $totalAnggaran) * 100, 1) : 0;

// query proker & anggaran (Mission Objective #8)
$prokerQuery = "SELECT
                    pk.id_proker,
                    pk.nama_proker,
                    pk.target,
                    pk.status_proker,
                    d.nama_departemen,
                    COUNT(k.id_kegiatan) AS jumlah_kegiatan,
                    COALESCE(SUM(p.anggaran), 0) AS total_anggaran_proposal,
                    COALESCE(SUM(l.realisasi_anggaran), 0) AS total_realisasi_anggaran
                FROM program_kerja AS pk
                JOIN departemen AS d ON pk.id_departemen = d.id_departemen
                LEFT JOIN kegiatan AS k ON pk.id_proker = k.id_proker
                LEFT JOIN proposal AS p ON k.id_kegiatan = p.id_kegiatan
                LEFT JOIN laporan AS l ON k.id_kegiatan = l.id_kegiatan
                GROUP BY
                    pk.id_proker,
                    pk.nama_proker,
                    pk.target,
                    pk.status_proker,
                    d.nama_departemen
                ORDER BY pk.nama_proker";
$prokerResult = pg_query($conn, $prokerQuery);

// agenda kegiatan terdekat
$recentKegQuery = "SELECT 
                      k.id_kegiatan,
                      k.nama_kegiatan,
                      k.tanggal_mulai,
                      k.lokasi,
                      k.status_kegiatan,
                      pk.nama_proker,
                      p.anggaran,
                      p.status_proposal
                   FROM kegiatan k
                   JOIN program_kerja pk ON k.id_proker = pk.id_proker
                   LEFT JOIN proposal p ON k.id_kegiatan = p.id_kegiatan
                   ORDER BY k.tanggal_mulai ASC LIMIT 5";
$recentKegResult = pg_query($conn, $recentKegQuery);

require_once __DIR__ . '/layout/header.php';
?>

<div class="space-y-6">
    <div
        class="bg-white p-5 rounded-lg border border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold text-slate-800">Dashboard Manajemen BEM</h1>
            <p class="text-xs text-slate-500 mt-1">
                Sistem informasi monitoring kegiatan, pengurus, dan serapan anggaran BEM KM IPB University.
            </p>
        </div>
        <div class="flex items-center gap-2">
            <a href="/kegiatan/create.php"
                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded bg-blue-700 hover:bg-blue-800 text-white text-xs font-medium transition">
                <i class="bi bi-plus-lg"></i>
                <span>Tambah Kegiatan</span>
            </a>
            <a href="/pengurus/create.php"
                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded border border-slate-300 hover:bg-slate-50 text-slate-700 text-xs font-medium transition">
                <i class="bi bi-person-plus"></i>
                <span>Tugaskan Pengurus</span>
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-4 rounded-lg border border-slate-200">
            <div class="flex items-center justify-between text-slate-500 text-xs">
                <span>Pengurus Aktif</span>
                <i class="bi bi-people text-slate-400"></i>
            </div>
            <div class="text-2xl font-bold text-slate-800 mt-1"><?= $pengurusCount ?></div>
            <div class="text-[11px] text-slate-400 mt-0.5">Dari total <?= $mhsCount ?> mahasiswa</div>
        </div>

        <div class="bg-white p-4 rounded-lg border border-slate-200">
            <div class="flex items-center justify-between text-slate-500 text-xs">
                <span>Program Kerja</span>
                <i class="bi bi-journal-text text-slate-400"></i>
            </div>
            <div class="text-2xl font-bold text-slate-800 mt-1"><?= $prokerCount ?></div>
            <div class="text-[11px] text-slate-400 mt-0.5">Terdaftar di 3 departemen</div>
        </div>

        <div class="bg-white p-4 rounded-lg border border-slate-200">
            <div class="flex items-center justify-between text-slate-500 text-xs">
                <span>Kegiatan Terjadwal</span>
                <i class="bi bi-calendar3 text-slate-400"></i>
            </div>
            <div class="text-2xl font-bold text-slate-800 mt-1"><?= $kegiatanCount ?></div>
            <div class="text-[11px] text-slate-400 mt-0.5">Periode 2026/2027</div>
        </div>

        <div class="bg-white p-4 rounded-lg border border-slate-200">
            <div class="flex items-center justify-between text-slate-500 text-xs">
                <span>Serapan Anggaran</span>
                <i class="bi bi-cash-stack text-slate-400"></i>
            </div>
            <div class="text-2xl font-bold text-slate-800 mt-1"><?= $persenSerapan ?>%</div>
            <div class="text-[11px] text-slate-400 mt-0.5"><?= formatRupiah($totalRealisasi) ?> /
                <?= formatRupiah($totalAnggaran) ?>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg border border-slate-200 overflow-hidden">
        <div class="px-5 py-3.5 border-b border-slate-200 flex items-center justify-between">
            <div>
                <h2 class="text-sm font-bold text-slate-800">Laporan Ketercapaian Proker & Anggaran</h2>
                <p class="text-xs text-slate-500 mt-0.5">Kueri SQL Mission Objective #8 (Fase 3 & Lampiran 2)</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50 text-slate-700 border-b border-slate-200">
                        <th class="px-4 py-3 font-semibold">Kode</th>
                        <th class="px-4 py-3 font-semibold">Nama Program Kerja</th>
                        <th class="px-4 py-3 font-semibold">Departemen</th>
                        <th class="px-4 py-3 font-semibold">Target</th>
                        <th class="px-4 py-3 font-semibold text-center">Kegiatan</th>
                        <th class="px-4 py-3 font-semibold text-right">Pagu Proposal</th>
                        <th class="px-4 py-3 font-semibold text-right">Realisasi LPJ</th>
                        <th class="px-4 py-3 font-semibold">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    <?php while ($p = pg_fetch_assoc($prokerResult)): ?>
                        <tr class="hover:bg-slate-50/50 transition">
                            <td class="px-4 py-3 font-mono text-slate-500"><?= htmlspecialchars($p['id_proker']) ?></td>
                            <td class="px-4 py-3 font-medium text-slate-900"><?= htmlspecialchars($p['nama_proker']) ?></td>
                            <td class="px-4 py-3 text-slate-600"><?= htmlspecialchars($p['nama_departemen']) ?></td>
                            <td class="px-4 py-3 text-slate-600"><?= htmlspecialchars($p['target'] ?: '-') ?></td>
                            <td class="px-4 py-3 text-center font-medium"><?= $p['jumlah_kegiatan'] ?></td>
                            <td class="px-4 py-3 text-right font-medium text-slate-900">
                                <?= formatRupiah($p['total_anggaran_proposal']) ?>
                            </td>
                            <td class="px-4 py-3 text-right font-medium text-emerald-700">
                                <?= formatRupiah($p['total_realisasi_anggaran']) ?>
                            </td>
                            <td class="px-4 py-3 font-medium"><?= htmlspecialchars($p['status_proker']) ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="bg-white rounded-lg border border-slate-200 p-5 space-y-3">
        <div class="flex items-center justify-between pb-2 border-b border-slate-100">
            <h2 class="text-sm font-bold text-slate-800">Agenda Kegiatan Terdekat</h2>
            <a href="/kegiatan/index.php" class="text-xs text-blue-700 hover:underline">
                Lihat Semua &rarr;
            </a>
        </div>

        <div class="divide-y divide-slate-100">
            <?php while ($rk = pg_fetch_assoc($recentKegResult)): ?>
                <div class="py-2.5 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs">
                    <div>
                        <a href="/kegiatan/detail.php?id=<?= urlencode($rk['id_kegiatan']) ?>"
                            class="font-semibold text-slate-900 hover:text-blue-700">
                            <?= htmlspecialchars($rk['nama_kegiatan']) ?>
                        </a>
                        <div class="text-slate-500 mt-0.5">
                            <i class="bi bi-calendar3"></i> <?= formatTanggalIndo($rk['tanggal_mulai']) ?> &bull;
                            <i class="bi bi-geo-alt"></i> <?= htmlspecialchars($rk['lokasi'] ?: 'TBA') ?> &bull;
                            <?= htmlspecialchars($rk['nama_proker']) ?>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="font-medium text-slate-800"><?= formatRupiah($rk['anggaran']) ?></span>
                        <a href="/kegiatan/detail.php?id=<?= urlencode($rk['id_kegiatan']) ?>"
                            class="px-2.5 py-1 rounded border border-slate-300 text-slate-600 hover:bg-slate-50">
                            Detail
                        </a>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/layout/footer.php'; ?>