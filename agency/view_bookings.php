<?php
session_start();
include("../config/database.php");

if($_SESSION['role'] != 'agency') {
    echo "Access Denied";
    exit();
}

$agency_id = $_SESSION['user_id'];

$query = "SELECT b.*, c.vehicle_model 
          FROM bookings b
          JOIN cars c ON b.car_id = c.id
          WHERE c.agency_id = '$agency_id'";

$result = mysqli_query($conn, $query);
?>

<h2>Bookings</h2>

<table border ="1">
<tr>
    <th>Car</th>
    <th>Customer</th>
    <th>Start</th>
    <th>End</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)) { ?>
<tr>
    <td><?= $row['vehicle_model'] ?></td>
    <td><?= $row['customer_id'] ?></td>
    <td><?= $row['start_date'] ?></td>
    <td><?= $row['end_date'] ?></td>
</tr>
<?php } ?>
</table>