<?php
include "../koneksi.php";

mysqli_query($conn, "TRUNCATE TABLE alumni");

echo "<script>
alert('Semua data berhasil dihapus!');
window.location='alumni.php';
</script>";
?>