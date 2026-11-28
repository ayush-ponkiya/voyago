<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

include("../includes/config.php");

$id = $_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM vehicles WHERE id='$id'");
$row = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {

    $name = $_POST['vehicle_name'];
    $type = $_POST['vehicle_type'];
    $reg = $_POST['registration_no'];
    $price = $_POST['price_per_day'];

    mysqli_query($conn, "UPDATE vehicles SET
        vehicle_name='$name',
        vehicle_type='$type',
        registration_no='$reg',
        price_per_day='$price'
        WHERE id='$id'");

    header("Location: vehicles.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Vehicle</title>
</head>
<body>

<h2>Edit Vehicle</h2>

<form method="POST">

Vehicle Name<br>
<input type="text" name="vehicle_name"
value="<?php echo $row['vehicle_name']; ?>" required><br><br>

Vehicle Type<br>
<input type="text" name="vehicle_type"
value="<?php echo $row['vehicle_type']; ?>" required><br><br>

Registration No<br>
<input type="text" name="registration_no"
value="<?php echo $row['registration_no']; ?>" required><br><br>

Price Per Day<br>
<input type="number" name="price_per_day"
value="<?php echo $row['price_per_day']; ?>" required><br><br>

<input type="submit" name="update" value="Update Vehicle">

</form>

</body>
</html>
