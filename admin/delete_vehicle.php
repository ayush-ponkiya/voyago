<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

include("../includes/config.php");

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM vehicles WHERE id='$id'");

header("Location: vehicles.php");
exit();
?>
