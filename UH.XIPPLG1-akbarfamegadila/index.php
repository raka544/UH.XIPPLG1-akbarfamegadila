<?php 
include "config.php";

// Cek koneksi
if (!$koneksi) {
    die("Koneksi database gagal");
}

// Variabel pencarian
$keyword = "";
if (isset($_GET['search'])) {
    $keyword = mysqli_real_escape_string($koneksi, $_GET['search']);
}

// Query dengan pengecekan error
$query = "SELECT * FROM tbl_akbarfamegadila
          WHERE nama_dosen LIKE '%$keyword%' 
          OR nidn LIKE '%$keyword%'
          OR bidang_kellmuan LIKE '%$keyword%'";

$result = mysqli_query($koneksi, $query);

if (!$result) {
    die("<h3>Error Query: " . mysqli_error($koneksi) . "</h3>
         <p>Jalankan <a href='setup.php'>setup.php</a> terlebih dahulu.</p>");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Dosen - Ujian Harian</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        .container { max-width: 1200px; }
        .table th { background-color: #343a40; color: white; }
        .btn-group .btn { margin: 0 2px; }
    </style>
</head>

<body class="bg-light">

<div class="container mt-4">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <div class="d-flex justify-content-between align-items-center">
                <h2 class="mb-0">📊 Data Dosen</h2>
                <a href="tambah.php" class="btn btn-success">+ Tambah Data Dosen</a>
            </div>
        </div>

        <div class="card-body">
            <!-- Form Pencarian -->
            <form class="mb-4" method="GET">
                <div class="input-group">
                    <input type="text" name="search" class="form-control" 
                           placeholder="Cari berdasarkan NIDN, Nama Dosen, atau Bidang Keilmuan..." 
                           value="<?= htmlspecialchars($keyword) ?>">
                    <button class="btn btn-primary" type="submit">🔍 Cari</button>
                    <?php if($keyword): ?>
                        <a href="index.php" class="btn btn-outline-secondary">Clear</a>
                    <?php endif; ?>
                </div>
            </form>

            <!-- Tabel Data -->
            <div class="table-responsive">
                <table class="table table-bordered table-hover table-striped align-middle">
                    <thead class="table-dark text-center">
                        <tr>
                            <th width="5%">No</th>
                            <th width="12%">NIDN</th>
                            <th width="20%">Nama Dosen</th>
                            <th width="12%">Tanggal Mulai Tugas</th>
                            <th width="10%">Jenjang</th>
                            <th width="20%">Bidang Keilmuan</th>
                            <th width="21%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php 
                    if (mysqli_num_rows($result) == 0) { 
                    ?>
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                <div class="text-muted">
                                    <h5>📭 Tidak ada data</h5>
                                    <p>Silakan tambah data dosen terlebih dahulu</p>
                                    <a href="tambah.php" class="btn btn-primary">Tambah Data Pertama</a>
                                </div>
                            </td>
                        </tr>
                    <?php 
                    } else {
                        $no = 1;
                        while ($row = mysqli_fetch_assoc($result)) { 
                    ?>
                        <tr>
                            <td class="text-center"><?= $no++ ?></td>
                            <td class="text-center"><?= htmlspecialchars($row['nidn']) ?></td>
                            <td><?= htmlspecialchars($row['nama_dosen']) ?></td>
                            <td class="text-center"><?= date('d/m/Y', strtotime($row['tgl_mulai_tugas'])) ?></td>
                            <td class="text-center">
                                <span class="badge bg-<?= $row['jenjang_pendidikan'] == 'S3' ? 'danger' : 'info' ?>">
                                    <?= htmlspecialchars($row['jenjang_pendidikan']) ?>
                                </span>
                            </td>
                            <td><?= htmlspecialchars($row['bidang_kellmuan']) ?></td>
                            <td class="text-center">
                                <div class="btn-group">
                                    <a href="detail.php?nidn=<?= $row['nidn'] ?>" class="btn btn-info btn-sm">👁 Detail</a>
                                    <a href="edit.php?nidn=<?= $row['nidn'] ?>" class="btn btn-warning btn-sm">✏ Edit</a>
                                    <a href="hapus.php?nidn=<?= $row['nidn'] ?>" 
                                       onclick="return confirm('Yakin menghapus data dosen <?= htmlspecialchars($row['nama_dosen']) ?>?')" 
                                       class="btn btn-danger btn-sm">🗑 Hapus</a>
                                </div>
                            </td>
                        </tr>
                    <?php 
                        } 
                    }
                    ?>
                    </tbody>
                </table>
            </div>

            <!-- Info Jumlah Data -->
            <div class="mt-3 text-muted">
                <small>Total: <strong><?= mysqli_num_rows($result) ?> data dosen</strong></small>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <div class="text-center mt-4 text-muted">
        <small>Ujian Harian PPLG - Kelas XI PPLG 1 - Akbar Famega Dila</small>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>