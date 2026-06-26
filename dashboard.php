<?php
session_start();

if(!isset($_SESSION['name'])){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="container mt-5">

<h2>Welcome, <?php echo $_SESSION['name']; ?></h2>

<hr>

<a href="add.php" class="btn btn-success">Add User</a>

<a href="view.php" class="btn btn-primary">View Users</a>

<a href="logout.php" class="btn btn-danger">Logout</a>

</body>
</html>