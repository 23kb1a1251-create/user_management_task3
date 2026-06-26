<?php
session_start();
include("db.php");

if(isset($_POST['login'])){

    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn,$sql);

    if(mysqli_num_rows($result)>0){

        $user = mysqli_fetch_assoc($result);

        if(password_verify($password,$user['password'])){

            $_SESSION['name'] = $user['name'];

            header("Location: dashboard.php");
            exit();

        }else{

            echo "<script>alert('Wrong Password');</script>";

        }

    }else{

        echo "<script>alert('User Not Found');</script>";

    }

}
?>

<!DOCTYPE html>
<html>
<head>

<title>Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="container mt-5">

<h2 class="mb-4">Login</h2>

<form method="POST">

<input
type="email"
name="email"
class="form-control mb-3"
placeholder="Enter Email"
required>

<input
type="password"
name="password"
class="form-control mb-3"
placeholder="Enter Password"
required>

<button
type="submit"
name="login"
class="btn btn-primary">

Login

</button>

</form>

<br>

Don't have an account?
<a href="register.php">Register</a>

</body>
</html>