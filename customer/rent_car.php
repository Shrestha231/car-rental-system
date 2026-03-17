<?php
session_start();
include("../config/database.php");

$car_id = $_GET['car_id'];
$customer_id = $_SESSION['user_id'];

if(isset($_POST['rent'])){
    $booking_date = $_POST['booking_date'];
    $return_date = $_POST['return_date'];

    $query = "INSERT INTO bookings (customer_id, car_id, booking_date, return_date)
              VALUES ('$customer_id', '$car_id', '$booking_date', '$return_date')";

    if(mysqli_query($conn, $query)){
        echo "<script>alert('Car Booked Successfully!');</script>";
    }
}
?>

<link rel="stylesheet" href="../assets/css/style.css">

<div class="container">
    <div class="card">
        <h2>Book Your Car</h2>

        <form method="POST" onsubmit="return validateForm()">
            <label>Booking Date:</label>
            <input type="date" name="booking_date" id="bdate" required>

            <label>Return Date:</label>
            <input type="date" name="return_date" id="rdate" required>

            <button class="btn" name="rent">Confirm Booking</button>
        </form>
    </div>
</div>

<script>
function validateForm(){
    let b = document.getElementById("bdate").value;
    let r = document.getElementById("rdate").value;

    if(b > r){
        alert("Return date must be after booking date");
        return false;
    }
    return true;
}
</script>