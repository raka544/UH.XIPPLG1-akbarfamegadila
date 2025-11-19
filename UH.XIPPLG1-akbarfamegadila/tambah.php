<?php
include "config.php";

if (isset($_POST['simpan'])) {
    $nip    = $_POST['nip'];
    $nama   = $_POST['nama'];
    $alamat = $_POST['alamat'];

    $insert = mysqli_query($koneksi, "INSERT INTO tbl_namaanda2 VALUES('', '$nip', '$nama', '$alamat')");

    if ($insert) {
        header("Location: index.php");
    }
}
?>

<h2>Tambah Data</h2>

<form method="POST">
    <label>NIP :</label><br>
    <input type="text" name="nip"><br><br>

    <label>Nama :</label><br>
    <input type="text" name="nama"><br><br>

    <label>Alamat :</label><br>
    <textarea name="alamat"></textarea><br><br>

    <button type="submit" name="simpan">Simpan</button>
</form>
