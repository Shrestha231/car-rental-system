<?php
session_start();
include '../config/database.php';

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn,$sql);
    $user = mysqli_fetch_assoc($result);

    if($user && password_verify($password,$user['password'])){
        
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];

        if($user['role'] == 'agency'){
            header("Location: agency_dashboard.php");
        } else {
            header("Location: customer_dashboard.php");
        }
    } else {
        echo "Invalid Login!";
    }
}
?>

<h2>Login</h2>

<form method="POST" action="login_process.php">

    <input type="email" name="email" placeholder="Enter Email" required><br>

    <input type="password" name="password" placeholder="Enter Password" required><br>

    <button name="login">Login</button>

</form>