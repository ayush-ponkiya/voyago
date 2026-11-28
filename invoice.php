<?php
session_start();
include("includes/config.php");

if (!isset($_GET['booking_id'])) {
    die("Booking ID not found.");
}

$booking_id = intval($_GET['booking_id']);

$sql = "SELECT bookings.*, users.full_name, users.email,
               vehicles.vehicle_name, vehicles.registration_no
        FROM bookings
        JOIN users ON bookings.user_id = users.id
        JOIN vehicles ON bookings.vehicle_id = vehicles.id
        WHERE bookings.id = $booking_id";

$result = mysqli_query($conn, $sql);

if (!$result || mysqli_num_rows($result) == 0) {
    die("Booking not found.");
}

$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
<title>Booking Invoice</title>

<style>
body{
    font-family:Arial;
    margin:40px;
}
table{
    width:100%;
    border-collapse:collapse;
}
th,td{
    border:1px solid #000;
    padding:10px;
}
button{
    padding:10px 20px;
}
</style>

</head>

<body>

<h1>AyushDrive</h1>
<h3>Booking Invoice</h3>

<table>

<tr>
<td>Invoice No</td>
<td><?php echo $row['id']; ?></td>
</tr>

<tr>
<td>Customer Name</td>
<td><?php echo $row['full_name']; ?></td>
</tr>

<tr>
<td>Email</td>
<td><?php echo $row['email']; ?></td>
</tr>

<tr>
<td>Vehicle</td>
<td><?php echo $row['vehicle_name']; ?></td>
</tr>

<tr>
<td>Registration No</td>
<td><?php echo $row['registration_no']; ?></td>
</tr>

<tr>
<td>Pickup Date</td>
<td><?php echo $row['pickup_date']; ?></td>
</tr>

<tr>
<td>Return Date</td>
<td><?php echo $row['return_date']; ?></td>
</tr>

<tr>
<td>Total Amount</td>
<td>$<?php echo $row['total_amount']; ?></td>
</tr>

<tr>
<td>Status</td>
<td><?php echo $row['booking_status']; ?></td>
</tr>

</table>

<br>

<button onclick="window.print()">Print Invoice</button>

</body>
</html>