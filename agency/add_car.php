<?php
session_start();
include("../config/database.php");

// restrict access
if($_SESSION['role'] != 'agency') {
    echo "Access Denied";
    exit();
}

if(isset($_POST['add'])) {

    $agency_id = $_SESSION['user_id'];
    $model = $_POST['model'];
    $number = $_POST['number'];
    $seats = $_POST['seats'];
    $rent = $_POST['rent'];

    $query = "INSERT INTO cars (agency_id, vehicle_model, vehicle_number, seating_capacity, rent_per_day)
              VALUES ('$agency_id', '$model', '$number', '$seats', '$rent')";

    mysqli_query($conn, $query);

    echo "Car Added!";
}
?>

<form method="POST" class="container mt-5">

<h3>Add New Car</h3>

<input type="text" name="model" placeholder="Car Model" class="form-control mb-2" required>

<input type="text" name="number" placeholder="Vehicle Number" class="form-control mb-2" required>

<input type="number" name="seats" placeholder="Seating Capacity" class="form-control mb-2" required>

<input type="number" name="rent" placeholder="Rent Per Day" class="form-control mb-2" required>

<button name="add" class="btn btn-primary">Add Car</button>

</form>