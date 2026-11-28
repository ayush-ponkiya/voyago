<?php
session_start();
include("includes/config.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id'])) {
    die("Vehicle not selected.");
}

$vehicle_id = $_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM vehicles WHERE id='$vehicle_id'");
$vehicle = mysqli_fetch_assoc($result);

$message = "";

if (isset($_POST['book'])) {

    $pickup_date = $_POST['pickup_date'];
    $return_date = $_POST['return_date'];

    $user_id = $_SESSION['user_id'];

    $price = $vehicle['price_per_day'];

    $days = (strtotime($return_date) - strtotime($pickup_date)) / 86400 + 1;

    if ($days <= 0) {
        $message = "Invalid dates selected.";
    } else {

        $total = $days * $price;

        mysqli_query($conn, "INSERT INTO bookings
        (user_id, vehicle_id, pickup_date, return_date, total_amount)
        VALUES
        ('$user_id','$vehicle_id','$pickup_date','$return_date','$total')");

        mysqli_query($conn, "UPDATE vehicles SET status='Booked' WHERE id='$vehicle_id'");

        $message = "Booking Successful!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Book Vehicle</title>
</head>
<body>

<h2>Book Vehicle</h2>

<h3><?php echo $vehicle['vehicle_name']; ?></h3>

<p>Price Per Day : ₹<?php echo $vehicle['price_per_day']; ?></p>

<p style="color:green;"><?php echo $message; ?></p>

<form method="POST">

Pickup Date<br>
<input type="date" name="pickup_date" required><br><br>

Return Date<br>
<input type="date" name="return_date" required><br><br>

<button type="submit" name="book">Confirm Booking</button>

</form>

<br>

<a href="vehicles.php">Back</a>

</body>
</html>