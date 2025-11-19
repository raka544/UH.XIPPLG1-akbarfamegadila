<?php
include "config.php";

$id = $_GET['id'];
mysqli_query($koneksi, "DELETE FROM tbl_namaanda2 WHERE id='$id'");

header("Location: index.php");
?>
