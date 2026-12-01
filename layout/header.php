<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/time.php';
$currentUri = $_SERVER['REQUEST_URI'] ?? '/';
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? htmlspecialchars($pageTitle) . ' - ' : '' ?>BEM KM IPB</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="bg-slate-50 text-slate-800 min-h-screen flex flex-col md:flex-row">
    <?php require_once __DIR__ . '/navbar.php'; ?>

    <div class="flex-1 min-w-0 flex flex-col min-h-screen">
        <!-- Header Ringkas Khusus Mobile -->
        <div class="md:hidden bg-slate-900 text-white px-4 py-3 flex items-center justify-between border-b border-slate-800 sticky top-0 z-40">
            <div class="flex items-center gap-2.5">
                <div class="w-7 h-7 rounded bg-blue-700 flex items-center justify-center font-bold text-white text-xs">
                    IPB
                </div>
                <div class="font-bold text-xs">BEM KM IPB</div>
            </div>
            <button id="btn-toggle-sidebar" type="button" class="text-slate-300 hover:text-white p-1 rounded focus:outline-none">
                <i class="bi bi-list text-xl"></i>
            </button>
        </div>

        <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <?php if (!empty($_SESSION['sukses'])): ?>
                <div id="alert-box"
                    class="mb-5 px-4 py-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <i class="bi bi-check-circle-fill text-emerald-600"></i>
                        <span><?= htmlspecialchars($_SESSION['sukses']) ?></span>
                    </div>
                    <button type="button" onclick="document.getElementById('alert-box').remove()"
                        class="text-slate-400 hover:text-slate-600">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>
                <?php unset($_SESSION['sukses']); ?>
            <?php endif; ?>

            <?php if (!empty($_SESSION['gagal'])): ?>
                <div id="alert-box"
                    class="mb-5 px-4 py-3 rounded-lg bg-rose-50 border border-rose-200 text-rose-800 text-sm flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <i class="bi bi-exclamation-triangle-fill text-rose-600"></i>
                        <span><?= htmlspecialchars($_SESSION['gagal']) ?></span>
                    </div>
                    <button type="button" onclick="document.getElementById('alert-box').remove()"
                        class="text-slate-400 hover:text-slate-600">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>
                <?php unset($_SESSION['gagal']); ?>
            <?php endif; ?>
