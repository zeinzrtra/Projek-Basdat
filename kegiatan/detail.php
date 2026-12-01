<?php
require_once __DIR__ . '/../config/db.php';

$id = trim($_GET['id'] ?? '');

if (!$id) {
    $_SESSION['gagal'] = "ID Kegiatan tidak ditemukan.";
    header('Location: /kegiatan/index.php');
    exit;
}

// ambil data lengkap
$sql = "SELECT 
            k.*,
            pk.nama_proker,
            pk.deskripsi AS deskripsi_proker,
            pk.target,
            pk.status_proker,
            d.nama_departemen,
            d.deskripsi AS deskripsi_dept,
            pr.id_periode,
            pr.tahun_mulai,
            pr.tahun_selesai,
            p.id_proposal,
            p.tanggal_pengajuan,
            p.tanggal_persetujuan,
            p.status_proposal,
            p.anggaran,
            p.catatan AS catatan_proposal,
            l.id_laporan,
            l.tanggal_laporan,
            l.ringkasan,
            l.realisasi_anggaran,
            l.hasil_kegiatan,
            l.evaluasi
        FROM kegiatan k
        JOIN program_kerja pk ON k.id_proker = pk.id_proker
        JOIN departemen d ON pk.id_departemen = d.id_departemen
        JOIN periode pr ON pk.id_periode = pr.id_periode
        LEFT JOIN proposal p ON k.id_kegiatan = p.id_kegiatan
        LEFT JOIN laporan l ON k.id_kegiatan = l.id_kegiatan
        WHERE k.id_kegiatan = $1";

$res = pg_query_params($conn, $sql, [$id]);
$data = pg_fetch_assoc($res);

if (!$data) {
    $_SESSION['gagal'] = "Data kegiatan tidak ditemukan.";
    header('Location: /kegiatan/index.php');
    exit;
}

// susunan panitia
$panRes = pg_query_params(
    $conn,
    "SELECT pan.peran, m.nama_mahasiswa, m.nim, j.nama_jabatan, d.nama_departemen
     FROM panitia pan
     JOIN pengurus pg ON pan.id_pengurus = pg.id_pengurus
     JOIN mahasiswa m ON pg.nim = m.nim
     JOIN jabatan j ON pg.id_jabatan = j.id_jabatan
     JOIN departemen d ON pg.id_departemen = d.id_departemen
     WHERE pan.id_kegiatan = $1
     ORDER BY pan.peran",
    [$id]
);
$panitiaList = pg_fetch_all($panRes) ?: [];

$pageTitle = "Detail: " . $data['nama_kegiatan'];
require_once __DIR__ . '/../layout/header.php';
?>

<div class="max-w-4xl mx-auto space-y-5">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 text-xs">
        <div class="text-slate-500">
            <a href="/kegiatan/index.php" class="hover:text-blue-700">Kegiatan</a> /
            <span class="font-mono text-slate-800"><?= htmlspecialchars($data['id_kegiatan']) ?></span>
        </div>
        <div class="flex items-center gap-2">
            <a href="/kegiatan/edit.php?id=<?= urlencode($id) ?>"
                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded border border-slate-300 text-slate-700 hover:bg-slate-50">
                <i class="bi bi-pencil-square"></i>
                <span>Edit</span>
            </a>
            <button
                onclick="konfirmasiHapus('Hapus kegiatan ini beserta proposal dan LPJ?', '/kegiatan/delete.php?id=<?= urlencode($id) ?>')"
                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded border border-rose-200 text-rose-700 hover:bg-rose-50">
                <i class="bi bi-trash"></i>
                <span>Hapus</span>
            </button>
            <a href="/kegiatan/index.php"
                class="px-3 py-1.5 rounded border border-slate-200 text-slate-600 hover:bg-slate-50">
                Kembali
            </a>
        </div>
    </div>

    <!-- Kotak Rincian -->
    <div class="bg-white rounded-lg border border-slate-200 p-6 space-y-5">
        <div class="border-b border-slate-200 pb-4 flex flex-col md:flex-row md:items-start justify-between gap-3">
            <div>
                <div class="text-xs text-slate-500 mb-1">
                    <span class="font-mono font-medium"><?= htmlspecialchars($data['id_kegiatan']) ?></span> &bull;
                    <?= htmlspecialchars($data['nama_departemen']) ?>
                </div>
                <h1 class="text-xl font-bold text-slate-800">
                    <?= htmlspecialchars($data['nama_kegiatan']) ?>
                </h1>
                <p class="text-xs text-slate-600 mt-1">
                    <?= nl2br(htmlspecialchars($data['deskripsi'] ?: 'Tidak ada deskripsi.')) ?>
                </p>
            </div>
            <div class="text-xs text-slate-600">
                Status: <strong class="text-slate-900"><?= htmlspecialchars($data['status_kegiatan']) ?></strong>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-3 text-xs">
            <div class="p-3 rounded bg-slate-50 border border-slate-200">
                <div class="text-slate-500 mb-0.5"><i class="bi bi-calendar3"></i> Jadwal</div>
                <div class="font-semibold text-slate-800"><?= formatTanggalIndo($data['tanggal_mulai']) ?></div>
                <?php if ($data['tanggal_mulai'] !== $data['tanggal_selesai']): ?>
                    <div class="text-slate-500 mt-0.5">s.d. <?= formatTanggalIndo($data['tanggal_selesai']) ?></div>
                <?php endif; ?>
            </div>

            <div class="p-3 rounded bg-slate-50 border border-slate-200">
                <div class="text-slate-500 mb-0.5"><i class="bi bi-geo-alt"></i> Lokasi</div>
                <div class="font-semibold text-slate-800"><?= htmlspecialchars($data['lokasi'] ?: 'TBA') ?></div>
                <div class="text-slate-500 mt-0.5">Kampus IPB</div>
            </div>

            <div class="p-3 rounded bg-slate-50 border border-slate-200">
                <div class="text-slate-500 mb-0.5"><i class="bi bi-journal-text"></i> Program Kerja</div>
                <div class="font-semibold text-slate-800"><?= htmlspecialchars($data['nama_proker']) ?></div>
                <div class="text-slate-500 mt-0.5">Target: <?= htmlspecialchars($data['target'] ?: '-') ?></div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs pt-2">
            <div class="p-4 rounded border border-slate-200 space-y-2">
                <div class="flex items-center justify-between pb-1.5 border-b border-slate-100">
                    <span class="font-semibold text-slate-800">Proposal Anggaran</span>
                    <?php if ($data['id_proposal']): ?>
                        <span class="text-[11px] text-slate-600 bg-slate-100 px-2 py-0.5 rounded">
                            <?= htmlspecialchars($data['status_proposal']) ?>
                        </span>
                    <?php endif; ?>
                </div>
                <?php if ($data['id_proposal']): ?>
                    <div class="text-lg font-bold text-slate-900"><?= formatRupiah($data['anggaran']) ?></div>
                    <div class="text-slate-600 space-y-0.5">
                        <div>Pengajuan: <?= formatTanggalIndo($data['tanggal_pengajuan']) ?></div>
                        <div>Disetujui: <?= formatTanggalIndo($data['tanggal_persetujuan']) ?></div>
                        <?php if ($data['catatan_proposal']): ?>
                            <div class="p-2 bg-slate-50 rounded mt-1 italic">
                                "<?= htmlspecialchars($data['catatan_proposal']) ?>"</div>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <div class="py-3 text-center text-slate-400">Belum ada proposal.</div>
                <?php endif; ?>
            </div>

            <div class="p-4 rounded border border-slate-200 space-y-2">
                <div class="flex items-center justify-between pb-1.5 border-b border-slate-100">
                    <span class="font-semibold text-slate-800">Laporan LPJ</span>
                    <?php if ($data['id_laporan']): ?>
                        <span
                            class="text-[11px] text-emerald-800 bg-emerald-50 px-2 py-0.5 rounded border border-emerald-200">
                            Terlapor
                        </span>
                    <?php endif; ?>
                </div>
                <?php if ($data['id_laporan']): ?>
                    <div class="text-lg font-bold text-slate-900"><?= formatRupiah($data['realisasi_anggaran']) ?></div>
                    <?php $serapan = ($data['anggaran'] > 0) ? round(($data['realisasi_anggaran'] / $data['anggaran']) * 100, 1) : 0; ?>
                    <div class="text-slate-600 space-y-0.5">
                        <div>Serapan: <strong><?= $serapan ?>%</strong> dari proposal</div>
                        <div>Tanggal: <?= formatTanggalIndo($data['tanggal_laporan']) ?></div>
                        <?php if ($data['ringkasan']): ?>
                            <div class="p-2 bg-slate-50 rounded mt-1"><strong>Ringkasan:</strong>
                                <?= htmlspecialchars($data['ringkasan']) ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <div class="py-3 text-center text-slate-400">Belum ada laporan LPJ.</div>
                <?php endif; ?>
            </div>
        </div>

        <div class="pt-3 border-t border-slate-200 text-xs">
            <div class="font-semibold text-slate-800 mb-2">Kepanitiaan Terkait</div>
            <?php if (empty($panitiaList)): ?>
                <div class="text-slate-400 italic">Belum ada data kepanitiaan.</div>
            <?php else: ?>
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-2.5">
                    <?php foreach ($panitiaList as $pan): ?>
                        <div class="p-2.5 rounded border border-slate-200 bg-slate-50">
                            <div class="font-semibold text-blue-800"><?= htmlspecialchars($pan['peran']) ?></div>
                            <div class="font-medium text-slate-900"><?= htmlspecialchars($pan['nama_mahasiswa']) ?></div>
                            <div class="text-slate-500 text-[11px]"><?= htmlspecialchars($pan['nim']) ?> &bull;
                                <?= htmlspecialchars($pan['nama_jabatan']) ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>