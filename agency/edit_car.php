<?php
session_start();
include("../config/database.php");

if($_SESSION['role'] != 'agency') {
    echo "Access Denied";
    exit();
}

$id = $_GET['id'];

if(isset($_POST['update'])) {
    $model = $_POST['model'];
    $rent = $_POST['rent'];

    mysqli_query($conn, "UPDATE cars SET vehicle_model='$model', rent_per_day='$rent' WHERE id='$id'");
}

$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM cars WHERE id='$id'"));
?>

<form method="POST">
    Model: <input value="<?= $data['vehicle_model'] ?>" name="model"><br>
    Rent: <input value="<?= $data['rent_per_day'] ?>" name="rent"><br>
    <button name="update">Update</button>
</form>