<!DOCTYPE html>
<html>
<head>
    <title>Car Rental System</title>

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="/car-rental-system/assets/css/style.css">

    <style>
        body {
            background: linear-gradient(135deg, #1d2671, #c33764);
            height: 100vh;
        }

        .hero {
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .card-box {
            background: white;
            padding: 40px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 20px 50px rgba(0,0,0,0.2);
        }

        .btn-custom {
            width: 150px;
        }

        .title {
            font-weight: bold;
            margin-bottom: 10px;
        }

        .subtitle {
            color: gray;
            margin-bottom: 20px;
        }
    </style>
</head>

<body>

<div class="hero">
    <div class="card-box">

        <h1 class="title">🚗 Car Rental System</h1>
        <p class="subtitle">Book your ride anytime, anywhere</p>

        <div class="d-flex justify-content-center gap-3">
            <a href="auth/login.php" class="btn btn-primary btn-custom">Login</a>
            <a href="auth/register_customer.php" class="btn btn-outline-primary btn-custom">Register</a>
        </div>

    </div>
</div>

</body>
</html>