<?php
include("db.php");

$id=$_GET['id'];

$result=mysqli_query($conn,"SELECT * FROM users WHERE id=$id");
$row=mysqli_fetch_assoc($result);

if(isset($_POST['update'])){

$name=$_POST['name'];
$email=$_POST['email'];

mysqli_query($conn,"UPDATE users SET
name='$name',
email='$email'
WHERE id=$id");

header("Location:view.php");
}
?>

<!DOCTYPE html>
<html>

<head>
<title>Edit User</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="container mt-5">

<h2>Edit User</h2>

<form method="POST">

<input
type="text"
name="name"
value="<?php echo $row['name'];?>"
class="form-control mb-3">

<input
type="email"
name="email"
value="<?php echo $row['email'];?>"
class="form-control mb-3">

<button
name="update"
class="btn btn-primary">
Update
</button>

</form>

</body>
</html>