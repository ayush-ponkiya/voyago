<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>User Dashboard - Voyago</title>

    <link rel="stylesheet" href="../assets/css/dashboard.css">
</head>

<body>

<!-- Navbar -->
<nav class="navbar">

    <div class="logo">Voyago</div>

    <div class="nav-links">
        <a href="../index.php">Home</a>
        <a href="../vehicles.php">Vehicles</a>
        <a href="booking-history.php">Booking History</a>
        <a href="../logout.php" class="logout">Logout</a>
    </div>

</nav>


<!-- Dashboard -->
<div class="dashboard">

    <div class="welcome-box">

        <h1>
            Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?>
        </h1>

        <p>Welcome to your Voyago User Dashboard</p>

    </div>


    <div class="dashboard-cards">

        <div class="card">
            <h2>🚗 Vehicles</h2>

            <p>View available vehicles and book your vehicle.</p>

            <a href="../vehicles.php">View Vehicles</a>
        </div>


        <div class="card">
            <h2>📋 Booking History</h2>

            <p>View your previous and current bookings.</p>

            <a href="booking-history.php">My Booking History</a>
        </div>


        <div class="card">
            <h2>🏠 Home</h2>

            <p>Go back to the Voyago home page.</p>

            <a href="../index.php">Go Home</a>
        </div>

    </div>

</div>

</body>
</html>