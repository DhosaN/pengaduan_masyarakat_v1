<?php

session_start();

if(!isset($_SESSION['admin'])){
header("Location:login.php");
}

require_once "controllers/PengaduanController.php";

$controller = new PengaduanController();
$data = $controller->getAll();

$total = 0;
$diproses = 0;
$selesai = 0;

$rows = [];

while($row = $data->fetch_assoc()){

$rows[] = $row;

$total++;

if($row['status']=="Diproses"){
$diproses++;
}

if($row['status']=="Selesai"){
$selesai++;
}

}

?>

<!DOCTYPE html>
<html>
<head>

<title>Dashboard Admin</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<!-- NAVBAR -->

<nav class="navbar navbar-dark bg-dark">

<div class="container">

<span class="navbar-brand">
Dashboard Admin
</span>

<a href="logout.php" class="btn btn-danger">
Logout
</a>

</div>

</nav>


<div class="container mt-4">

<h3 class="mb-4">Statistik Pengaduan</h3>

<div class="row">

<div class="col-md-4">

<div class="card text-white bg-primary shadow">

<div class="card-body">

<h5>Total Pengaduan</h5>

<h2><?php echo $total; ?></h2>

</div>

</div>

</div>


<div class="col-md-4">

<div class="card text-white bg-warning shadow">

<div class="card-body">

<h5>Diproses</h5>

<h2><?php echo $diproses; ?></h2>

</div>

</div>

</div>


<div class="col-md-4">

<div class="card text-white bg-success shadow">

<div class="card-body">

<h5>Selesai</h5>

<h2><?php echo $selesai; ?></h2>

</div>

</div>

</div>

</div>

<br>

<div class="card shadow">

<div class="card-header">

Daftar Laporan

</div>

<div class="card-body">

<table class="table table-striped">

<thead class="table-dark">

<tr>
<th>ID</th>
<th>Nama</th>
<th>Laporan</th>
<th>Status</th>
<th>Aksi</th>
</tr>

</thead>

<tbody>

<?php foreach($rows as $row) { ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['nama']; ?></td>

<td><?php echo $row['laporan']; ?></td>

<td><?php echo $row['status']; ?></td>

<td>

<td>

<a href="proses.php?id=<?php echo $row['id']; ?>&status=Diproses"
class="btn btn-warning btn-sm">
Proses
</a>

<a href="proses.php?id=<?php echo $row['id']; ?>&status=Selesai"
class="btn btn-success btn-sm">
Selesai
</a>

<a href="hapus.php?id=<?php echo $row['id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Yakin ingin menghapus pengaduan ini?')">
Hapus
</a>

</td>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</div>

</body>
</html>