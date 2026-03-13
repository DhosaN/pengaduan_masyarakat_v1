<?php

require_once "controllers/PengaduanController.php";

$controller = new PengaduanController();

if(isset($_POST['simpan'])){

$nama = $_POST['nama'];
$laporan = $_POST['laporan'];

$controller->create($nama,$laporan);

header("Location:index.php");

}

?>

<!DOCTYPE html>
<html>
<head>

<title>Tambah Pengaduan</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="card shadow">

<div class="card-header bg-primary text-white">

Tambah Pengaduan

</div>

<div class="card-body">

<form method="POST">

<div class="mb-3">

<label class="form-label">Nama Pelapor</label>

<input type="text" name="nama" class="form-control" required>

</div>

<div class="mb-3">

<label class="form-label">Isi Laporan</label>

<textarea name="laporan" class="form-control" rows="4" required></textarea>

</div>

<button class="btn btn-success" name="simpan">
Simpan
</button>

<a href="index.php" class="btn btn-secondary">
Kembali
</a>

</form>

</div>

</div>

</div>

</body>
</html>