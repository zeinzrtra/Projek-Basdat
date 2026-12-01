<?php
$host = 'localhost';
$port = '2427';
$dbname = 'bemkmipb';
$user = 'postgres/user kalian';
$password = 'Password Kalian';

$conn = pg_connect("host=$host port=$port dbname=$dbname user=$user password=$password");

if (!$conn) {
    die("Koneksi gagal: " . pg_last_error());
}
?>
