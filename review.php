<?php
session_start();
include("includes/config.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (isset($_POST['submit'])) {

    $user = $_SESSION['user_id'];
    $vehicle = $_POST['vehicle_id'];
    $rating = $_POST['rating'];
    $review = $_POST['review'];

    mysqli_query($conn,"INSERT INTO reviews
    (user_id,vehicle_id,rating,review)
    VALUES
    ('$user','$vehicle','$rating','$review')");

    echo "Review Submitted Successfully!";
}

$result = mysqli_query($conn,"SELECT * FROM vehicles");
?>

<!DOCTYPE html>
<html>
<head>
<title>Vehicle Review</title>
</head>
<body>

<h2>Write a Review</h2>

<form method="POST">

<select name="vehicle_id" required>

<option value="">Select Vehicle</option>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<option value="<?php echo $row['id']; ?>">
<?php echo $row['vehicle_name']; ?>
</option>

<?php } ?>

</select>

<br><br>

Rating

<select name="rating">
<option>1</option>
<option>2</option>
<option>3</option>
<option>4</option>
<option selected>5</option>
</select>

<br><br>

<textarea name="review" rows="5" cols="40"></textarea>

<br><br>

<button name="submit">Submit Review</button>

</form>

</body>
</html>