<?php
session_start();
include("includes/config.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['booking_id'])) {
    die("Booking ID not found.");
}

$booking_id = $_GET['booking_id'];

$result = mysqli_query($conn, "SELECT * FROM bookings WHERE id='$booking_id'");
$booking = mysqli_fetch_assoc($result);

$message = "";

if (isset($_POST['pay'])) {

    $payment_method = $_POST['payment_method'];
    $transaction_id = $_POST['transaction_id'];
    $amount = $booking['total_amount'];

    $sql = "INSERT INTO payments
            (booking_id, payment_method, transaction_id, amount, payment_status)
            VALUES
            ('$booking_id','$payment_method','$transaction_id','$amount','Paid')";

    if (mysqli_query($conn, $sql)) {

        mysqli_query($conn, "UPDATE bookings
                             SET booking_status='Paid'
                             WHERE id='$booking_id'");

        $message = "Payment Successful!";
    } else {
        $message = "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Payment</title>
</head>
<body>

<h2>Payment</h2>

<p><strong>Booking ID:</strong> <?php echo $booking['id']; ?></p>

<p><strong>Total Amount:</strong> ₹<?php echo $booking['total_amount']; ?></p>

<p style="color:green;"><?php echo $message; ?></p>

<form method="POST">

<label>Payment Method</label><br>

<select name="payment_method" required>
    <option value="">Select</option>
    <option>UPI</option>
    <option>Card</option>
    <option>Net Banking</option>
    <option>Cash</option>
</select>

<br><br>

<label>Transaction ID</label><br>

<input type="text" name="transaction_id" required>

<br><br>

<button type="submit" name="pay">Pay Now</button>

</form>

</body>
</html>