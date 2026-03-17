<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include '../config/database.php';

if (isset($_POST['submit'])) {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $password = $_POST['password'];

    // 🔒 Encrypt password
    $hashed_password = md5($password);

    // ❗ Check if email already exists
    $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");

    if(mysqli_num_rows($check) > 0) {
        echo "<script>alert('Email already exists');</script>";
    } else {

        // insert query
        $sql = "INSERT INTO users (name, email, phone, password, role) 
                VALUES ('$name', '$email', '$phone', '$hashed_password', 'customer')";

        if (mysqli_query($conn, $sql)) {

            // ✅ Redirect after success
            echo "<script>alert('Registration Successful'); window.location='login.php';</script>";

        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Customer Registration</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

<div class="card p-4 shadow">
<h3 class="mb-3">Customer Registration</h3>

<form method="POST">

<input type="text" name="name" class="form-control mb-2" placeholder="Name" required>

<input type="email" name="email" class="form-control mb-2" placeholder="Email" required>

<input type="text" name="phone" class="form-control mb-2" placeholder="Phone" required>

<input type="password" name="password" class="form-control mb-2" placeholder="Password" required>

<button type="submit" name="submit" class="btn btn-primary w-100">Register</button>

</form>

</div>

</div>

</body>
</html>