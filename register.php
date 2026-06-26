<?php
include("db.php");

if(isset($_POST['register'])){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users(name,email,password)
            VALUES('$name','$email','$password')";

    if(mysqli_query($conn,$sql)){
        echo "<script>
                alert('Registration Successful');
                window.location='login.php';
              </script>";
    }else{
        echo "<script>alert('Email already exists');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="container mt-5">

<h2 class="mb-4">Register</h2>

<form method="POST">

    <input
    type="text"
    name="name"
    class="form-control mb-3"
    placeholder="Enter Name"
    required>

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
    name="register"
    class="btn btn-success">

    Register

    </button>

</form>

<br>

Already have an account?
<a href="login.php">Login</a>

</body>
</html>