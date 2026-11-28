    <?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include("../includes/config.php");

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

$user_count = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM users"));
$vehicle_count = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM vehicles"));
$booking_count = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM bookings"));

$total = mysqli_query($conn, "SELECT SUM(total_amount) AS revenue FROM bookings");
$revenue = mysqli_fetch_assoc($total);
?>

<!DOCTYPE html>
<html>
<head>

<title>Admin Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-4">

<h2 class="mb-4">Voyago Admin Dashboard</h2>

<div class="row">

<div class="col-md-3">
<div class="card bg-primary text-white">
<div class="card-body">
<h5>Total Users</h5>
<h2><?php echo $user_count; ?></h2>
</div>
</div>
</div>

<div class="col-md-3">
<div class="card bg-success text-white">
<div class="card-body">
<h5>Total Vehicles</h5>
<h2><?php echo $vehicle_count; ?></h2>
</div>
</div>
</div>

<div class="col-md-3">
<div class="card bg-warning text-dark">
<div class="card-body">
<h5>Total Bookings</h5>
<h2><?php echo $booking_count; ?></h2>
</div>
</div>
</div>

<div class="col-md-3">
<div class="card bg-danger text-white">
<div class="card-body">
<h5>Total Revenue</h5>
<h2>$<?php echo $revenue['revenue'] ?? 0; ?></h2>
</div>
</div>
</div>

</div>

<hr>

<h4>Management</h4>

<div class="list-group">

<a href="vehicles.php" class="list-group-item list-group-item-action">
🚗 Manage Vehicles
</a>

<a href="bookings.php" class="list-group-item list-group-item-action">
📅 Manage Bookings
</a>

<a href="payments.php" class="list-group-item list-group-item-action">
💳 Payment List
</a>

<a href="users.php" class="list-group-item list-group-item-action">
👤 Manage Users
</a>

<a href="logout.php" class="list-group-item list-group-item-action text-danger">
🚪 Logout
</a>

</div>

</div>

</body>
</html>