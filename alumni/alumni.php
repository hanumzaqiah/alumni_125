<?php
include "../koneksi.php";

/* 🔥 data terbaru di atas */
$data = mysqli_query($conn,"SELECT * FROM alumni ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>

<head>
<title>Data Alumni</title>

<style>
body {
    font-family: 'Segoe UI', sans-serif;
    background: #eef3f8;
    margin:0;
}

.header {
    background: linear-gradient(90deg, #1ba0e2, #007bff);
    color:white;
    padding:22px;
    text-align:center;
    font-size:26px;
    font-weight:600;
}

.container {
    padding:20px;
}

.card {
    background:white;
    padding:25px;
    border-radius:18px;
    box-shadow:0 6px 20px rgba(0,0,0,0.08);
}

.title {
    font-size:20px;
    font-weight:600;
    margin-bottom:10px;
}

.button {
    background:#1ba0e2;
    color:white;
    padding:8px 14px;
    border-radius:10px;
    text-decoration:none;
    font-size:13px;
    display:inline-block;
    margin-right:5px;
}

.button:hover {
    background:#0d8ad1;
}

/* tombol merah */
.button-danger{
    background:red;
}
.button-danger:hover{
    background:darkred;
}

/* import */
.import-box{
    margin-top:15px;
    display:flex;
    flex-wrap:wrap;
    gap:10px;
    align-items:center;
}

.import-box input[type="file"]{
    padding:6px;
}

.import-box button{
    background:#28a745;
    color:white;
    border:none;
    padding:8px 12px;
    border-radius:8px;
    cursor:pointer;
}

table {
    width:100%;
    border-collapse:collapse;
    font-size:13px;
}

th {
    background:#1ba0e2;
    color:white;
    padding:12px;
}

td {
    padding:10px;
    border-bottom:1px solid #eee;
    text-align:center;
}

tr:hover {
    background:#f4faff;
}

td.nama {
    white-space: normal;
    word-break: break-word;
    max-width: 150px;
}

td:not(.nama) {
    white-space: nowrap;
}

td.aksi {
    min-width:120px;
}

.table-container {
    overflow-x:auto;
}
</style>

</head>

<body>

<div class="header">
Data Alumni
</div>

<div class="container">
<div class="card">

<div class="title">Daftar Alumni</div>

<a class="button" href="../dashboard.php">← Dashboard</a>
<a class="button" href="tambah_alumni.php">+ Tambah Alumni</a>

<!-- 🔥 HAPUS SEMUA -->
<a class="button button-danger"
href="hapus_semua.php"
onclick="return confirm('Yakin hapus SEMUA data alumni?')">
🗑️ Hapus Semua
</a>

<!-- 🔥 IMPORT CSV -->
<div class="import-box">
<form method="POST" action="import_excel.php" enctype="multipart/form-data">
    
    <input type="file" name="file_excel" accept=".csv" required>

    <label>
        <input type="checkbox" name="hapus_dulu">
        Hapus data lama dulu
    </label>

    <button name="import">📥 Import CSV</button>

</form>
</div>

<br>

<div class="table-container">
<table>

<tr>
<th>No</th>
<th>Nama</th>
<th>NIM</th>
<th>Tahun Masuk</th>
<th>Tanggal Lulus</th>
<th>Fakultas</th>
<th>Program Studi</th>
<th>Status</th>
<th>Persentase</th>
<th>Aksi</th>
</tr>

<?php 
$no = 1;
while($d = mysqli_fetch_assoc($data)){ 
?>

<tr>
<td><?= $no++; ?></td>

<td class="nama"><?= htmlspecialchars($d['nama']); ?></td>
<td><?= htmlspecialchars($d['nim']); ?></td>
<td><?= htmlspecialchars($d['tahun_masuk']); ?></td>
<td><?= htmlspecialchars($d['tanggal_lulus']); ?></td>
<td><?= htmlspecialchars($d['fakultas']); ?></td>
<td><?= htmlspecialchars($d['program_studi']); ?></td>
<td><?= htmlspecialchars($d['status']); ?></td>
<td><?= htmlspecialchars($d['persentase']); ?>%</td>

<td class="aksi">
<a class="button" href="edit_alumni.php?id=<?= $d['id']; ?>">Edit</a>
<a class="button" 
href="hapus_alumni.php?id=<?= $d['id']; ?>"
onclick="return confirm('Yakin hapus data ini?')">
Hapus
</a>
</td>
</tr>

<?php } ?>

</table>
</div>

</div>
</div>

</body>
</html>