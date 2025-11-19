<?php
$host = "localhost";
$user = "root";
$pass = "";

// Koneksi tanpa database
$koneksi = mysqli_connect($host, $user, $pass);

if (!$koneksi) {
    die("Koneksi MySQL gagal: " . mysqli_connect_error());
}

echo "<h3>Setup Database dan Tabel</h3>";

// Nama database yang benar
$database_name = "uts_xipplg1_akbarfamegadila";

// 1. Buat database
$sql_create_db = "CREATE DATABASE IF NOT EXISTS `$database_name` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci";
if (mysqli_query($koneksi, $sql_create_db)) {
    echo "✅ Database <b>$database_name</b> berhasil dibuat<br>";
} else {
    echo "❌ Error creating database: " . mysqli_error($koneksi) . "<br>";
}

// Pilih database
mysqli_select_db($koneksi, $database_name);

// 2. Buat tabel
$sql_create_table = "CREATE TABLE IF NOT EXISTS `tbl_akbarfamegadila` (
  `nidn` CHAR(10) NOT NULL PRIMARY KEY,
  `nama_dosen` VARCHAR(50) NOT NULL,
  `tgl_mulai_tugas` DATE NOT NULL,
  `jenjang_pendidikan` VARCHAR(10) NOT NULL,
  `bidang_kellmuan` VARCHAR(50) NOT NULL,
  `foto_dosen` VARCHAR(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

if (mysqli_query($koneksi, $sql_create_table)) {
    echo "✅ Tabel <b>tbl_akbarfamegadila</b> berhasil dibuat<br>";
} else {
    echo "❌ Error creating table: " . mysqli_error($koneksi) . "<br>";
}

// 3. Cek apakah tabel sudah ada
$check_table = mysqli_query($koneksi, "SHOW TABLES LIKE 'tbl_akbarfamegadila'");
if (mysqli_num_rows($check_table) > 0) {
    echo "✅ Tabel tersedia di database<br>";
} else {
    echo "❌ Tabel tidak ditemukan<br>";
}

// 4. Tambah data contoh
$sql_insert_data = "INSERT IGNORE INTO `tbl_akbarfamegadila` (`nidn`, `nama_dosen`, `tgl_mulai_tugas`, `jenjang_pendidikan`, `bidang_kellmuan`, `foto_dosen`) VALUES
('1234567890', 'Dr. Ahmad Wijaya, M.Kom', '2018-03-15', 'S3', 'Ilmu Komputer', 'ahmad_wijaya.jpg'),
('0987654321', 'Diana Sari, M.T', '2020-08-01', 'S2', 'Sistem Informasi', 'diana_sari.jpg'),
('1122334455', 'Budi Santoso, M.Kom', '2019-01-10', 'S2', 'Teknologi Informasi', 'budi_santoso.jpg')";

if (mysqli_query($koneksi, $sql_insert_data)) {
    echo "✅ Data contoh berhasil ditambahkan<br>";
} else {
    echo "❌ Error inserting data: " . mysqli_error($koneksi) . "<br>";
}

// 5. Tampilkan data yang ada
echo "<h4>Data dalam tabel:</h4>";
$result = mysqli_query($koneksi, "SELECT * FROM tbl_akbarfamegadila");
if ($result && mysqli_num_rows($result) > 0) {
    echo "<table border='1' style='border-collapse: collapse;'>";
    echo "<tr><th>NIDN</th><th>Nama Dosen</th><th>Tanggal Tugas</th><th>Jenjang</th><th>Bidang</th></tr>";
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        echo "<td>" . $row['nidn'] . "</td>";
        echo "<td>" . $row['nama_dosen'] . "</td>";
        echo "<td>" . $row['tgl_mulai_tugas'] . "</td>";
        echo "<td>" . $row['jenjang_pendidikan'] . "</td>";
        echo "<td>" . $row['bidang_kellmuan'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "Tidak ada data dalam tabel<br>";
}

mysqli_close($koneksi);

echo "<hr>";
echo "<h3>Setup selesai! <a href='index.php'>Klik untuk ke halaman utama</a></h3>";
echo "<p>Jika masih error, periksa config.php pastikan:</p>";
echo "<pre>\$db = \"uts_xipplg1_akbarfamegadila\";</pre>";
?>