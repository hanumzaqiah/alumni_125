<?php
include "../koneksi.php";
error_reporting(E_ALL);

/* ================== HAPUS ================== */
if(isset($_GET['hapus'])){
    $id = mysqli_real_escape_string($conn, $_GET['hapus']);
    mysqli_query($conn,"DELETE FROM hasil_pelacakan WHERE id='$id'");
    header("location:hasil_pelacakan.php");
    exit;
}

/* ================== UPDATE ================== */
if(isset($_POST['simpan'])){
    $id = mysqli_real_escape_string($conn,$_POST['id']);

    $jenis  = $_POST['jenis_pekerjaan'];
    $tempat = trim($_POST['tempat_bekerja']);

    /* ===== VALIDASI ===== */

    // PNS tidak boleh di PT/CV
    if($jenis == "PNS" && preg_match('/PT|CV|Tbk/i', $tempat)){
        echo "<script>alert('PNS harus di instansi, bukan perusahaan!');history.back();</script>";
        exit;
    }

    // Swasta tidak boleh di instansi pemerintah
    if($jenis == "Swasta" && preg_match('/Kementerian|Dinas|Pemprov|Pemkot/i', $tempat)){
        echo "<script>alert('Swasta tidak boleh di instansi pemerintah!');history.back();</script>";
        exit;
    }

    /* ===== AUTO KOSONG ===== */
    if(empty($jenis)){
        $tempat = "";
        $_POST['alamat_bekerja'] = "";
        $_POST['posisi'] = "";
    }

    /* ===== DEFAULT TEMPAT ===== */
    if(empty($tempat)){
        $tempat = "-";
    }

    /* ===== AUTO POSISI ===== */
    if(($jenis == "PNS" || $jenis == "Swasta") && empty($_POST['posisi'])){
        $_POST['posisi'] = "Guru";
    }

    /* ===== UPDATE ===== */
    mysqli_query($conn,"UPDATE hasil_pelacakan SET
        linkedin='".mysqli_real_escape_string($conn,$_POST['linkedin'])."',
        instagram='".mysqli_real_escape_string($conn,$_POST['instagram'])."',
        facebook='".mysqli_real_escape_string($conn,$_POST['facebook'])."',
        tiktok='".mysqli_real_escape_string($conn,$_POST['tiktok'])."',
        email='".mysqli_real_escape_string($conn,$_POST['email'])."',
        no_hp='".mysqli_real_escape_string($conn,$_POST['no_hp'])."',
        tempat_bekerja='".mysqli_real_escape_string($conn,$tempat)."',
        alamat_bekerja='".mysqli_real_escape_string($conn,$_POST['alamat_bekerja'])."',
        posisi='".mysqli_real_escape_string($conn,$_POST['posisi'])."',
        jenis_pekerjaan='".mysqli_real_escape_string($conn,$jenis)."',
        sosmed_perusahaan='".mysqli_real_escape_string($conn,$_POST['sosmed_perusahaan'])."'
        WHERE id='$id'
    ");

    header("location:hasil_pelacakan.php");
    exit;
}

/* ================== SEARCH ================== */
$search = mysqli_real_escape_string($conn, $_GET['search'] ?? "");

$query = "SELECT hp.*, a.nama 
FROM hasil_pelacakan hp
JOIN alumni a ON hp.id_alumni = a.id
WHERE 
    a.nama LIKE '%$search%' OR
    hp.linkedin LIKE '%$search%' OR
    hp.instagram LIKE '%$search%' OR
    hp.facebook LIKE '%$search%' OR
    hp.email LIKE '%$search%' OR
    hp.tempat_bekerja LIKE '%$search%' OR
    hp.posisi LIKE '%$search%'
ORDER BY hp.id DESC";

$data = mysqli_query($conn,$query);

$edit_id = $_GET['edit'] ?? "";
?>

<!DOCTYPE html>
<html>
<head>
<title>Hasil Pelacakan Alumni</title>

<style>
body{font-family:'Segoe UI';background:#eef3f8;margin:0;}
.header{background:linear-gradient(90deg,#1ba0e2,#007bff);color:white;padding:18px;text-align:center;font-size:24px;}
.card{background:white;margin:20px auto;padding:15px;border-radius:12px;box-shadow:0 6px 20px rgba(0,0,0,0.08);width:95%;overflow-x:auto;}
.top-bar{display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;}
.button{background:#1ba0e2;color:white;padding:8px 14px;border-radius:8px;text-decoration:none;font-size:13px;}
.search-box input{padding:8px;border-radius:8px;border:1px solid #ccc;}
.search-box button{padding:8px 12px;border:none;border-radius:8px;background:#1ba0e2;color:white;}
table{width:100%;border-collapse:collapse;table-layout:fixed;font-size:13px;}
th{background:#1ba0e2;color:white;padding:10px;}
td{padding:6px;border-bottom:1px solid #eee;text-align:center;word-wrap:break-word;}
input, select{width:100%;max-width:120px;padding:5px;font-size:12px;box-sizing:border-box;}
.valid{color:green;font-weight:600;}
.invalid{color:red;font-weight:600;}
.kosong{color:gray;}
</style>
</head>

<body>

<div class="header">Hasil Pelacakan Alumni</div>

<div class="card">

<div class="top-bar">
<a class="button" href="../dashboard.php">← Dashboard</a>

<form method="GET" class="search-box">
<input type="text" name="search" placeholder="Cari..." value="<?= $search ?>">
<button>Cari</button>
</form>
</div>

<table>
<tr>
<th>No</th>
<th>Nama</th>
<th>Pointer</th>
<th>LinkedIn</th>
<th>IG</th>
<th>FB</th>
<th>TikTok</th>
<th>Sosmed Perusahaan</th>
<th>Email</th>
<th>HP</th>
<th>Tempat</th>
<th>Alamat</th>
<th>Posisi</th>
<th>Jenis</th>
<th>Aksi</th>
</tr>

<?php $no=1; while($d=mysqli_fetch_assoc($data)){ ?>

<tr>

<?php if($edit_id==$d['id']){ ?>

<form method="POST">

<td><?= $no++ ?></td>
<td><?= $d['nama'] ?></td>
<td><a href="<?= $d['pointer_bukti'] ?>" target="_blank">🔍</a></td>

<td><input name="linkedin" value="<?= $d['linkedin'] ?>"></td>
<td><input name="instagram" value="<?= $d['instagram'] ?>"></td>
<td><input name="facebook" value="<?= $d['facebook'] ?>"></td>
<td><input name="tiktok" value="<?= $d['tiktok'] ?>"></td>

<td><input name="sosmed_perusahaan" value="<?= $d['sosmed_perusahaan'] ?>"></td>

<td><input name="email" value="<?= $d['email'] ?>"></td>
<td><input name="no_hp" value="<?= $d['no_hp'] ?>"></td>

<td><input name="tempat_bekerja" value="<?= $d['tempat_bekerja'] ?>"></td>
<td><input name="alamat_bekerja" value="<?= $d['alamat_bekerja'] ?>"></td>
<td><input name="posisi" value="<?= $d['posisi'] ?>"></td>

<td>
<select name="jenis_pekerjaan">
<option value="">Belum Kerja</option>
<option value="PNS" <?= $d['jenis_pekerjaan']=='PNS'?'selected':'' ?>>PNS</option>
<option value="Swasta" <?= $d['jenis_pekerjaan']=='Swasta'?'selected':'' ?>>Swasta</option>
<option value="Wirausaha" <?= $d['jenis_pekerjaan']=='Wirausaha'?'selected':'' ?>>Wirausaha</option>
</select>
</td>

<td>
<input type="hidden" name="id" value="<?= $d['id'] ?>">
<button name="simpan">💾</button>
<a href="hasil_pelacakan.php">❌</a>
</td>

</form>

<?php } else { ?>

<td><?= $no++ ?></td>
<td><?= $d['nama'] ?></td>
<td><a href="<?= $d['pointer_bukti'] ?>" target="_blank">🔍</a></td>

<td><?= $d['linkedin'] ?: '-' ?></td>
<td><?= $d['instagram'] ?: '-' ?></td>
<td><?= $d['facebook'] ?: '-' ?></td>
<td><?= $d['tiktok'] ?: '-' ?></td>

<td><?= $d['sosmed_perusahaan'] ?: '-' ?></td>

<td><?= $d['email'] ?: '-' ?></td>
<td><?= $d['no_hp'] ?: '-' ?></td>

<td><?= !empty($d['tempat_bekerja']) ? $d['tempat_bekerja'] : '-' ?></td>
<td><?= $d['alamat_bekerja'] ?: '-' ?></td>
<td><?= $d['posisi'] ?: '-' ?></td>

<td>
<?php
$jenis=$d['jenis_pekerjaan'];
$tempat=$d['tempat_bekerja'];

if(!$jenis) echo "<span class='kosong'>Belum Kerja</span>";
else if($jenis=="PNS" && preg_match('/PT|CV|Tbk/i',$tempat)) echo "<span class='invalid'>❌</span>";
else if($jenis=="Swasta" && preg_match('/Kementerian|Dinas|Pemprov|Pemkot/i',$tempat)) echo "<span class='invalid'>❌</span>";
else echo "<span class='valid'>$jenis</span>";
?>
</td>

<td>
<a href="?edit=<?= $d['id'] ?>">✏️</a>
<a href="?hapus=<?= $d['id'] ?>" onclick="return confirm('Yakin hapus?')">🗑️</a>
</td>

<?php } ?>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>