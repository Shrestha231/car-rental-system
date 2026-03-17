<?php
include("../config/database.php");

if(isset($_POST['register'])) {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $role = "agency";

    $query = "INSERT INTO users (name, email, password, role)
              VALUES ('$name', '$email', '$password', '$role')";

    if(mysqli_query($conn, $query)) {
        echo "Agency Registered Successfully!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Agency Register</title>
</head>
<body>

<h2>Register as Agency</h2>

<form method="POST">

<input type="text" name="name" placeholder="Agency Name" required><br><br>

<input type="email" name="email" placeholder="Email" required><br><br>

<input type="password" name="password" placeholder="Password" required><br><br>

<button name="register">Register</button>

</form>

</body>
</html>