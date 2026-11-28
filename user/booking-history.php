<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include("../includes/config.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT bookings.*, vehicles.vehicle_name
        FROM bookings
        JOIN vehicles ON bookings.vehicle_id = vehicles.id
        WHERE bookings.user_id='$user_id'
        ORDER BY bookings.id DESC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Booking History</title>
    <style>
        body{
            font-family: Arial;
            background:#f5f5f5;
            padding:20px;
        }
        table{
            width:100%;
            border-collapse:collapse;
            background:#fff;
        }
        th,td{
            border:1px solid #ccc;
            padding:10px;
            text-align:center;
        }
        th{
            background:#007bff;
            color:#fff;
        }
    </style>
</head>
<body>

<h2>My Booking History</h2>

<table>
<tr>
    <th>ID</th>
    <th>Vehicle</th>
    <th>Pickup Date</th>
    <th>Return Date</th>
    <th>Total Amount</th>
    <th>Status</th>
    <th>Invoice</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>

<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['vehicle_name']; ?></td>
    <td><?php echo $row['pickup_date']; ?></td>
    <td><?php echo $row['return_date']; ?></td>
    <td>₹<?php echo $row['total_amount']; ?></td>
    <td><?php echo $row['booking_status']; ?></td>
    <td>
    <a href="../invoice.php?booking_id=<?php echo $row['id']; ?>">
        View Invoice
    </a>
</td>
</tr>

<?php } ?>

</table>

<br><br>

<a href="dashboard.php">Back to Dashboard</a>

</body>
</html> 