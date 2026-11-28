<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();


if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
</head>
<body>

<h1>Admin Dashboard</h1>

<p>Welcome, <?php echo $_SESSION['admin']; ?></p>

<ul>
    <li><a href="users.php">Manage Users</a></li>
    <li><a href="vehicles.php">Manage Vehicles</a></li>
    <li><a href="bookings.php">Manage Bookings</a></li>
    <li><a href="logout.php">Logout</a></li>
</ul>

</body>
</html>