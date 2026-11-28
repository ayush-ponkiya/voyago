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
    <title>User Dashboard</title>
</head>
<body>

<h1>Welcome, <?php echo $_SESSION['name']; ?>!</h1>

<p>You have successfully logged in to Voyago.</p>

<a href="../logout.php">Logout</a>

</body>
</html>