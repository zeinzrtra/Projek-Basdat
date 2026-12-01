<?php
$uri = $_SERVER['REQUEST_URI'] ?? '/';

function cekAktif($path, $uri)
{
    if ($path === '/' || $path === '/index.php') {
        return ($uri === '/' || $uri === '/index.php');
    }
    return strpos($uri, $path) !== false;
}
?>

<!-- Backdrop Gelap di Layar Mobile -->
<div id="sidebar-overlay" class="fixed inset-0 bg-slate-900/60 z-40 hidden md:hidden"></div>

<!-- Sidebar Utama -->
<aside id="sidebar-menu"
    class="fixed md:sticky top-0 left-0 z-50 h-screen w-64 bg-slate-900 text-white flex flex-col justify-between border-r border-slate-800 transition-transform duration-200 -translate-x-full md:translate-x-0 flex-shrink-0">

    <div>
        <!-- Logo / Brand Organisasi -->
        <div class="p-5 border-b border-slate-800 flex items-center justify-between">
            <a href="/index.php" class="flex items-center gap-3">
                <div class="w-8 h-8 rounded bg-blue-700 flex items-center justify-center font-bold text-white text-xs">
                    IPB
                </div>
                <div>
                    <div class="font-bold text-sm leading-tight text-white">
                        BEM KM IPB
                    </div>
                    <div class="text-[11px] text-slate-400">
                        Sistem Informasi
                    </div>
                </div>
            </a>
            <!-- Tombol Tutup di Mobile -->
            <button id="btn-close-sidebar" type="button" class="md:hidden text-slate-400 hover:text-white p-1">
                <i class="bi bi-x-lg text-base"></i>
            </button>
        </div>

        <!-- Menu Navigasi Samping -->
        <div class="p-3 space-y-1">
            <div class="px-3 pt-3 pb-1 text-[11px] font-semibold text-slate-400 tracking-wider">
                MENU UTAMA
            </div>

            <a href="/index.php"
                class="flex items-center gap-3 px-3 py-2.5 rounded text-xs font-medium transition <?= cekAktif('/index.php', $uri) ? 'bg-slate-800 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800/60 hover:text-white' ?>">
                <i class="bi bi-grid-1x2 text-sm"></i>
                <span>Dashboard</span>
            </a>

            <a href="/kegiatan/index.php"
                class="flex items-center gap-3 px-3 py-2.5 rounded text-xs font-medium transition <?= cekAktif('/kegiatan', $uri) ? 'bg-slate-800 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800/60 hover:text-white' ?>">
                <i class="bi bi-calendar3 text-sm"></i>
                <span>Kegiatan & Proker</span>
            </a>

            <a href="/pengurus/index.php"
                class="flex items-center gap-3 px-3 py-2.5 rounded text-xs font-medium transition <?= cekAktif('/pengurus', $uri) ? 'bg-slate-800 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800/60 hover:text-white' ?>">
                <i class="bi bi-people text-sm"></i>
                <span>Pengurus BEM</span>
            </a>
        </div>
    </div>

    <!-- Informasi Periode & Identitas di Bawah Sidebar -->
    <div class="p-4 border-t border-slate-800 space-y-3">
        <div class="p-3 bg-slate-800/70 rounded border border-slate-700/60 text-xs">
            <div class="text-[11px] text-slate-400">Tahun Akademik</div>
            <div class="font-medium text-slate-200 mt-0.5">Periode 2026/2027</div>
        </div>
        <div class="text-[11px] text-slate-400 px-1">
            Praktikum Basis Data &bull; Kelompok 5
        </div>
    </div>
</aside>
