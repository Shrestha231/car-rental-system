<?php
session_start();
include("../config/database.php");

if(isset($_POST['login'])) {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE email='$email' AND password='$password'";
    $result = mysqli_query($conn, $query);

    if(mysqli_num_rows($result) == 1) {

        $user = mysqli_fetch_assoc($result);

        // STORE SESSION
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];

        // REDIRECT BASED ON ROLE
        if($user['role'] == 'agency') {
            header("Location: ../agency/dashboard.php");
        } else {
            header("Location: ../customer/dashboard.php");
        }

    } else {
        echo "Invalid Login";
    }
}
?>