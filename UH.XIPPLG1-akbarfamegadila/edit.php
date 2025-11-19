<?php
include "config.php";

$id = $_GET['id'];

// Ambil data dari database
$data = mysqli_query($koneksi, "SELECT * FROM tbl_namaanda2 WHERE id='$id'");
$row = mysqli_fetch_assoc($data);

if (!$row) {
    die("<h3>Data tidak ditemukan.</h3><a href='index.php' class='btn btn-secondary'>Kembali</a>");
}

if (isset($_POST['update'])) {
    $nip    = mysqli_real_escape_string($koneksi, $_POST['nip']);
    $nama   = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);

    mysqli_query($koneksi, "UPDATE tbl_namaanda2 SET nip='$nip', nama='$nama', alamat='$alamat' WHERE id='$id'");
    $success = "Data berhasil diupdate!";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Data Dosen</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>

<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow mx-auto" style="max-width:600px;">
        <div class="card-header bg-warning text-white">
            <h3 class="mb-0"><i class="bi bi-pencil-square"></i> Edit Data Dosen</h3>
        </div>

        <div class="card-body">
            <?php if(isset($success)) { ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?= $success ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php } ?>

            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">NIP</label>
                    <input type="text" name="nip" class="form-control" value="<?= htmlspecialchars($row['nip']) ?>" placeholder="Masukkan NIP" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama</label>
                    <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($row['nama']) ?>" placeholder="Masukkan Nama" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Alamat</label>
                    <textarea name="alamat" class="form-control" rows="4" placeholder="Masukkan Alamat" required><?= htmlspecialchars($row['alamat']) ?></textarea>
                </div>

                <div class="d-flex justify-content-between">
                    <button type="submit" name="update" class="btn btn-primary">
                        <i class="bi bi-save"></i> Update
                    </button>
                    <a href="index.php" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Bootstrap JS untuk alert dismiss -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</body>
</html>
