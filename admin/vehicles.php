<?php
session_start();
include("../includes/config.php");

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

$message = "";

if(isset($_POST['add_vehicle'])){

    $vehicle_name = $_POST['vehicle_name'];
    $vehicle_type = $_POST['vehicle_type'];
    $registration_no = $_POST['registration_no'];
    $price = $_POST['price_per_day'];

    $image = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];

    move_uploaded_file($tmp,"../uploads/vehicles/".$image);

    $sql="INSERT INTO vehicles
    (vehicle_name,vehicle_type,registration_no,price_per_day,image)
    VALUES
    ('$vehicle_name','$vehicle_type','$registration_no','$price','$image')";

    if(mysqli_query($conn,$sql)){
        $message="Vehicle Added Successfully";
    }else{
        $message=mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Vehicles</title>
</head>
<body>

<h2>Add Vehicle</h2>

<p style="color:green;"><?php echo $message; ?></p>

<form method="POST" enctype="multipart/form-data">

Vehicle Name<br>
<input type="text" name="vehicle_name" required><br><br>

Vehicle Type<br>
<input type="text" name="vehicle_type" required><br><br>

Registration No<br>
<input type="text" name="registration_no" required><br><br>

Price Per Day<br>
<input type="number" name="price_per_day" required><br><br>

Vehicle Image<br>
<input type="file" name="image" required><br><br>

<button name="add_vehicle">Add Vehicle</button>

</form>

<hr>

<h2>Vehicle List</h2>

<table border="1" cellpadding="10">

<tr>
<th>ID</th>
<th>Image</th>
<th>Name</th>
<th>Type</th>
<th>Price</th>
<th>Action</th>
</tr>

<?php

$result=mysqli_query($conn,"SELECT * FROM vehicles");

while($row=mysqli_fetch_assoc($result)){

?>

<tr>

<td><?php echo $row['id']; ?></td>

<td>
<img src="../uploads/vehicles/<?php echo $row['image']; ?>" width="100">
</td>

<td><?php echo $row['vehicle_name']; ?></td>

<td><?php echo $row['vehicle_type']; ?></td>

<td>₹<?php echo $row['price_per_day']; ?></td>

<td>

<a href="edit_vehicle.php?id=<?php echo $row['id']; ?>">Edit</a> |
<a href="delete_vehicle.php?id=<?php echo $row['id']; ?>"
onclick="return confirm('Are you sure you want to delete this vehicle?');">
Delete
</a>

</td>

</tr>

<?php } ?>

</table>

</body>
</html>