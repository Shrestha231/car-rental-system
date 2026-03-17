<?php
session_start();
include("../config/database.php");

$query = "SELECT * FROM cars";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Available Cars</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body { background: #f5f7fa; }

        .card {
            border-radius: 15px;
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }

        .price {
            font-size: 20px;
            font-weight: bold;
            color: green;
        }

        .navbar {
            background: #1d2671;
        }

        .navbar-brand {
            color: white;
        }
    </style>
</head>

<body>

<nav class="navbar p-3">
    <span class="navbar-brand">🚗 Car Rental</span>
</nav>

<div class="container mt-5">

<h3>Available Cars</h3>

<div class="row">

<?php while($row = mysqli_fetch_assoc($result)) { ?>

<div class="col-md-4 mb-4">
<div class="card p-3">

<img src="https://via.placeholder.com/300x180" class="card-img-top">

<div class="card-body">

<h5><?php echo $row['vehicle_model']; ?></h5>

<p>Seats: <?php echo $row['seating_capacity']; ?></p>

<p class="price">₹<?php echo $row['rent_per_day']; ?>/day</p>

<!-- 🔥 LOGIC START -->

<?php if(!isset($_SESSION['role'])) { ?>

    <!-- NOT LOGGED IN -->
    <a href="../auth/login.php" class="btn btn-danger w-100">Login to Rent</a>

<?php } elseif($_SESSION['role'] == 'agency') { ?>

    <!-- AGENCY -->
    <button class="btn btn-secondary w-100" disabled>Agencies Cannot Book</button>

<?php } else { ?>

    <!-- CUSTOMER -->
    <form action="rent_car.php?id=<?php echo $row['id']; ?>" method="POST">

        <input type="date" name="start_date" class="form-control mb-2" required>

        <input type="date" name="end_date" class="form-control mb-2" required>

        <button class="btn btn-primary w-100">Rent Car</button>

    </form>

<?php } ?>

<!-- 🔥 LOGIC END -->

</div>
</div>
</div>

<?php } ?>

</div>
</div>

</body>
</html>