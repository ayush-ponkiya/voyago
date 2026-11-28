<?php
session_start();
include("../includes/config.php");

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

$result = mysqli_query($conn, "
SELECT payments.*, users.full_name
FROM payments
JOIN bookings ON payments.booking_id = bookings.id
JOIN users ON bookings.user_id = users.id
ORDER BY payments.id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Payment List</title>
</head>
<body>

<h2>Payment List</h2>

<table border="1" cellpadding="10">

<tr>
    <th>ID</th>
    <th>Customer</th>
    <th>Method</th>
    <th>Transaction ID</th>
    <th>Amount</th>
    <th>Status</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['full_name']; ?></td>
<td><?php echo $row['payment_method']; ?></td>
<td><?php echo $row['transaction_id']; ?></td>
<td>₹<?php echo $row['amount']; ?></td>
<td><?php echo $row['payment_status']; ?></td>
</tr>

<?php } ?>

</table>

</body>
</html>