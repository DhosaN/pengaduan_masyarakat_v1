<?php

require_once "controllers/PengaduanController.php";

$controller = new PengaduanController();

$id = $_GET['id'];
$status = $_GET['status'];

$data = $controller->getById($id);

$controller->update($id,$data['nama'],$data['laporan'],$status);

header("Location:admin_dashboard.php");

?>