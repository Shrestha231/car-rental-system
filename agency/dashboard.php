<?php
session_start();
if($_SESSION['role'] != 'agency') {
    echo "Access Denied";
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Agency Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body { background: #f4f6f9; }

        .card-box {
            border-radius: 15px;
            padding: 20px;
            color: white;
        }

        .blue { background: #007bff; }
        .green { background: #28a745; }
        .dark { background: #343a40; }

    </style>
</head>

<body>

<div class="container mt-5">

<h2>Agency Dashboard</h2>

<div class="row mt-4">

    <div class="col-md-4">
        <div class="card-box blue">
            <h4>Add New Car</h4>
            <a href="add_car.php" class="btn btn-light mt-2">Go</a>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card-box green">
            <h4>View My Cars</h4>
            <a href="my_cars.php" class="btn btn-light mt-2">Go</a>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card-box dark">
            <h4>View Bookings</h4>
            <a href="view_bookings.php" class="btn btn-light mt-2">Go</a>
        </div>
    </div>

</div>

</div>

</body>
</html>