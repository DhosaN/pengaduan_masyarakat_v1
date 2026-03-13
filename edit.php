<?php

require_once "controllers/PengaduanController.php";

$controller = new PengaduanController();

$id = $_GET['id'];

$data = $controller->getById($id);

if(isset($_POST['update'])){

$nama = $_POST['nama'];
$laporan = $_POST['laporan'];
$status = $_POST['status'];

$controller->update($id,$nama,$laporan,$status);

header("Location:index.php");

}

?>

<!DOCTYPE html>
<html>
<head>

<title>Edit Pengaduan</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="card shadow">

<div class="card-header bg-warning">

Edit Pengaduan

</div>

<div class="card-body">

<form method="POST">

<div class="mb-3">

<label>Nama</label>

<input type="text" name="nama" value="<?php echo $data['nama']; ?>" class="form-control">

</div>

<div class="mb-3">

<label>Laporan</label>

<textarea name="laporan" class="form-control"><?php echo $data['laporan']; ?></textarea>

</div>

<div class="mb-3">

<label>Status</label>

<select name="status" class="form-control">

<option value="Diproses">Diproses</option>
<option value="Selesai">Selesai</option>

</select>

</div>

<button name="update" class="btn btn-success">
Update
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