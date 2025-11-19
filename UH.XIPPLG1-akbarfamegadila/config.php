<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "uts_xipplg1_akbarfamegadila"; // Pastikan sama dengan yang di error

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>