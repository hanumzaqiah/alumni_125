<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "../koneksi.php";

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// ambil data FORM (SUDAH FIX)
$nama = mysqli_real_escape_string($conn, $_POST['nama'] ?? '');
$nim = mysqli_real_escape_string($conn, $_POST['nim'] ?? '');
$tahun_masuk = mysqli_real_escape_string($conn, $_POST['tahun_masuk'] ?? '');
$tanggal_lulus = mysqli_real_escape_string($conn, $_POST['tanggal_lulus'] ?? '');
$fakultas = mysqli_real_escape_string($conn, $_POST['fakultas'] ?? '');
$program_studi = mysqli_real_escape_string($conn, $_POST['program_studi'] ?? '');

// INSERT sesuai database kamu
$sql = "INSERT INTO alumni 
(nama, nim, tahun_masuk, tanggal_lulus, fakultas, program_studi, status, persentase)
VALUES 
('$nama', '$nim', '$tahun_masuk', '$tanggal_lulus', '$fakultas', '$program_studi', 'Belum Dilacak', 0)";

$result = mysqli_query($conn, $sql);

if (!$result) {
    die("SQL ERROR: " . mysqli_error($conn));
}

header("Location: alumni.php");
exit();
?>