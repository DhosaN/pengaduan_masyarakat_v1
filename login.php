<?php

session_start();
require_once "config/database.php";

$db = new Database();
$conn = $db->connect();

if(isset($_POST['login'])){

$username = $_POST['username'];
$password = $_POST['password'];

$sql = "SELECT * FROM admin WHERE username='$username' AND password='$password'";

$result = $conn->query($sql);

if($result->num_rows > 0){

$_SESSION['admin'] = $username;

header("Location:admin_dashboard.php");

}else{

$error = "Username atau Password salah";

}

}

?>

<!DOCTYPE html>
<html>
<head>

<title>Login Admin</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
height:100vh;
background:linear-gradient(135deg,#4e73df,#224abe);
display:flex;
align-items:center;
justify-content:center;
}

.login-card{
width:400px;
border-radius:10px;
}

</style>

</head>

<body>

<div class="card login-card shadow-lg">

<div class="card-body p-4">

<h3 class="text-center mb-4">Login Admin</h3>

<?php if(isset($error)){ ?>

<div class="alert alert-danger">
<?php echo $error; ?>
</div>

<?php } ?>

<form method="POST">

<div class="mb-3">

<label class="form-label">Username</label>

<input type="text" name="username" class="form-control" placeholder="Masukkan username" required>

</div>

<div class="mb-3">

<label class="form-label">Password</label>

<input type="password" name="password" class="form-control" placeholder="Masukkan password" required>

</div>

<button name="login" class="btn btn-primary w-100">
Login
</button>

<a href="index.php" class="btn btn-secondary w-100 mt-2">
Kembali
</a>

</form>

</div>

</div>

</body>
</html>