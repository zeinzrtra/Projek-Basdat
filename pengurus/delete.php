<?php
require_once __DIR__ . '/../config/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$id = trim($_GET['id'] ?? '');

if (!$id) {
    $_SESSION['gagal'] = "ID Pengurus tidak valid.";
    header('Location: /pengurus/index.php');
    exit;
}

$resCek = pg_query_params($conn, "SELECT pg.id_pengurus, m.nama_mahasiswa FROM pengurus pg JOIN mahasiswa m ON pg.nim = m.nim WHERE pg.id_pengurus = $1", [$id]);
$pengurus = pg_fetch_assoc($resCek);

if (!$pengurus) {
    $_SESSION['gagal'] = "Data pengurus tidak ditemukan.";
    header('Location: /pengurus/index.php');
    exit;
}

$resDel = @pg_query_params($conn, "DELETE FROM pengurus WHERE id_pengurus = $1", [$id]);

if ($resDel) {
    $_SESSION['sukses'] = "Penugasan pengurus '{$pengurus['nama_mahasiswa']}' berhasil dihapus!";
} else {
    $_SESSION['gagal'] = "Gagal menghapus pengurus: " . pg_last_error($conn);
}

header('Location: /pengurus/index.php');
exit;
