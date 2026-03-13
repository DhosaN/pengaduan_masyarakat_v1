<?php
require_once "controllers/PengaduanController.php";

$controller = new PengaduanController();
$data = $controller->getAll();
?>

<!DOCTYPE html>
<html>
<head>

<title>Sistem Pengaduan Masyarakat</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<!-- NAVBAR -->

<nav class="navbar navbar-dark bg-dark">
<div class="container">

<span class="navbar-brand">
Sistem Pengaduan Masyarakat
</span>

<a href="login.php" class="btn btn-outline-light">
Login Admin
</a>

</div>
</nav>


<div class="container mt-4">

<div class="d-flex justify-content-between mb-3">

<h3>Daftar Pengaduan</h3>

<a href="tambah.php" class="btn btn-primary">
Tambah Pengaduan
</a>

</div>

<div class="card shadow">

<div class="card-body">

<table class="table table-hover">

<thead class="table-dark">

<tr>
<th>ID</th>
<th>Nama</th>
<th>Laporan</th>
<th>Status</th>
</tr>

</thead>

<tbody>

<?php while($row = $data->fetch_assoc()) { ?>

<tr>

<td><?php echo $row['id']; ?></td>
<td><?php echo $row['nama']; ?></td>
<td><?php echo $row['laporan']; ?></td>

<td>

<?php

if($row['status']=="Menunggu"){
echo "<span class='badge bg-secondary'>Menunggu</span>";
}

elseif($row['status']=="Diproses"){
echo "<span class='badge bg-warning text-dark'>Diproses</span>";
}

else{
echo "<span class='badge bg-success'>Selesai</span>";
}

?>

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