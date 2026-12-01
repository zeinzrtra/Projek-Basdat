<?php
date_default_timezone_set('Asia/Jakarta');

function formatTanggalIndo($tanggal)
{
    if (!$tanggal)
        return '-';
    $bulan = [
        1 => 'Januari',
        'Februari',
        'Maret',
        'April',
        'Mei',
        'Juni',
        'Juli',
        'Agustus',
        'September',
        'Oktober',
        'November',
        'Desember'
    ];
    $time = strtotime($tanggal);
    if (!$time)
        return $tanggal;
    $tgl = date('j', $time);
    $bln = $bulan[(int) date('n', $time)];
    $thn = date('Y', $time);
    return "$tgl $bln $thn";
}

function formatRupiah($angka)
{
    return 'Rp ' . number_format((float) $angka, 0, ',', '.');
}
?>