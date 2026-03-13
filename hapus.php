<?php

require_once "controllers/PengaduanController.php";

$controller = new PengaduanController();

$id = $_GET['id'];

$controller->delete($id);

header("Location:index.php");

?>