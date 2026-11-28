<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include("../includes/config.php");

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

// Update booking status
if (isset($_GET['action']) && isset($_GET['id'])) {

    $id = intval($_GET['id']);
    $action = $_GET['action'];

    if ($action == "approve") {
        mysqli_query($conn, "UPDATE bookings SET booking_status='Approved' WHERE id='$id'");
    }

    if ($action == "reject") {
        mysqli_query($conn, "UPDATE bookings SET booking_status='Rejected' WHERE id='$id'");
    }

    header("Location: bookings.php");
    exit();
}

$sql = "SELECT
            bookings.*,
            users.full_name,
            vehicles.vehicle_name
        FROM bookings
        INNER JOIN users ON bookings.user_id = users.id
        INNER JOIN vehicles ON bookings.vehicle_id = vehicles.id
        ORDER BY bookings.id DESC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Bookings</title>
    <style>
        body{
            font-family:Arial;
            background:#f4f4f4;
            margin:20px;
        }
        table{
            width:100%;
            border-collapse:collapse;
            background:#fff;
        }
        th,td{
            border:1px solid #ddd;
            padding:10px;
            text-align:center;
        }
        th{
            background:#007bff;
            color:#fff;
        }
        .approve{
            background:green;
            color:white;
            padding:6px 10px;
            text-decoration:none;
            border-radius:4px;
        }
        .reject{
            background:red;
            color:white;
            padding:6px 10px;
            text-decoration:none;
            border-radius:4px;
        }
    </style>
</head>
<body>

<h2>Manage Bookings</h2>

<table>

<tr>
    <th>ID</th>
    <th>Customer</th>
    <th>Vehicle</th>
    <th>Pickup</th>
    <th>Return</th>
    <th>Amount</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['full_name']; ?></td>

<td><?php echo $row['vehicle_name']; ?></td>

<td><?php echo $row['pickup_date']; ?></td>

<td><?php echo $row['return_date']; ?></td>

<td>₹<?php echo $row['total_amount']; ?></td>

<td><?php echo $row['booking_status']; ?></td>

<td>
<a class="approve" href="bookings.php?action=approve&id=<?php echo $row['id']; ?>">Approve</a>

<a class="reject" href="bookings.php?action=reject&id=<?php echo $row['id']; ?>">Reject</a>
</td>

</tr>

<?php } ?>

</table>

</body>
</html>