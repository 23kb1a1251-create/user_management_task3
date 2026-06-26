<?php
include("db.php");

if(isset($_POST['save'])){

$name=$_POST['name'];
$email=$_POST['email'];
$password=password_hash($_POST['password'],PASSWORD_DEFAULT);

$sql="INSERT INTO users(name,email,password)
VALUES('$name','$email','$password')";

mysqli_query($conn,$sql);

header("Location:view.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add User</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-5">

<h2>Add User</h2>

<form method="POST">

<input type="text"
name="name"
class="form-control mb-3"
placeholder="Name"
required>

<input type="email"
name="email"
class="form-control mb-3"
placeholder="Email"
required>

<input type="password"
name="password"
class="form-control mb-3"
placeholder="Password"
required>

<button name="save" class="btn btn-success">
Save User
</button>

</form>

<br>

<a href="dashboard.php">Back</a>

</body>
</html>