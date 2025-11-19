<?php
include "config.php";

$id = $_GET['id'];

// Query data
$data = mysqli_query($koneksi, "SELECT * FROM tbl_namaanda WHERE id='$id'");
$row = mysqli_fetch_assoc($data);

// Jika data tidak ditemukan
if (!$row) {
    die("<h3>Data tidak ditemukan.</h3><a href='index.php' class='btn btn-secondary'>Kembali</a>");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Detail Data Dosen</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>

<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow w-50 mx-auto">
        <div class="card-header bg-info text-white">
            <h3 class="mb-0">Detail Data Dosen</h3>
        </div>
        <div class="card-body">
            <p><strong>NIP:</strong> <?= htmlspecialchars($row['nip']) ?></p>
            <p><strong>Nama:</strong> <?= htmlspecialchars($row['nama']) ?></p>
            <p><strong>Alamat:</strong> <?= nl2br(htmlspecialchars($row['alamat'])) ?></p>
        </div>
        <div class="card-footer text-end">
            <a href="index.php" class="btn btn-secondary">Kembali</a>
        </div>
    </div>
</div>

</body>
</html>
