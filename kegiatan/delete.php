<?php
require_once __DIR__ . '/../config/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$id = trim($_GET['id'] ?? '');

if (!$id) {
    $_SESSION['gagal'] = "ID Kegiatan tidak valid.";
    header('Location: /kegiatan/index.php');
    exit;
}

// cek data kegiatan
$resCek = pg_query_params($conn, "SELECT nama_kegiatan FROM kegiatan WHERE id_kegiatan = $1", [$id]);
$kegiatan = pg_fetch_assoc($resCek);

if (!$kegiatan) {
    $_SESSION['gagal'] = "Kegiatan tidak ditemukan.";
    header('Location: /kegiatan/index.php');
    exit;
}

// hapus data (foreign key cascade otomatis menghapus proposal/laporan/panitia)
$delRes = @pg_query_params($conn, "DELETE FROM kegiatan WHERE id_kegiatan = $1", [$id]);

if ($delRes) {
    $_SESSION['sukses'] = "Kegiatan '{$kegiatan['nama_kegiatan']}' berhasil dihapus!";
} else {
    $_SESSION['gagal'] = "Gagal menghapus kegiatan: " . pg_last_error($conn);
}

header('Location: /kegiatan/index.php');
exit;
