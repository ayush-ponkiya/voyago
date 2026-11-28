<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

include("../includes/config.php");

$totalUsers = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM users"));
$totalVehicles = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM vehicles"));
$totalBookings = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM bookings"));

$sum = mysqli_query($conn,"SELECT SUM(total_amount) total FROM bookings");
$revenue = mysqli_fetch_assoc($sum);
?>

<!DOCTYPE html>
<html>
<head>
<title>Reports</title>
</head>
<body>

<h2>Voyago Reports</h2>

<table border="1" cellpadding="10">

<tr>
<td>Total Users</td>
<td><?php echo $totalUsers; ?></td>
</tr>

<tr>
<td>Total Vehicles</td>
<td><?php echo $totalVehicles; ?></td>
</tr>

<tr>
<td>Total Bookings</td>
<td><?php echo $totalBookings; ?></td>
</tr>

<tr>
<td>Total Revenue</td>
<td>$<?php echo $revenue['total'] ?? 0; ?></td>
</tr>

</table>

</body>
</html>
